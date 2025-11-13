<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KycVerification;
use App\Models\User;
use App\Models\Wallet;
use App\Services\BridgeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class KycManagementController extends Controller
{
    public function index()
    {
        if (!Auth::guard('admin')->check()) {
            return redirect()->route('admin-login');
        }

        $kycVerifications = KycVerification::with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('admin.kyc.index', compact('kycVerifications'));
    }

    public function show($id)
    {
        if (!Auth::guard('admin')->check()) {
            return redirect()->route('admin-login');
        }

        $kycVerification = KycVerification::with('user')->findOrFail($id);
        return view('admin.kyc.show', compact('kycVerification'));
    }

    public function approve(Request $request, $id)
    {
        if (!Auth::guard('admin')->check()) {
            return redirect()->route('admin-login');
        }

        $request->validate([
            'admin_notes' => 'nullable|string|max:1000',
        ]);

        $kycVerification = KycVerification::findOrFail($id);
        $user = $kycVerification->user;

        // Update KYC status first
        $kycVerification->update([
            'status' => 'approved',
            'admin_notes' => $request->admin_notes,
            'reviewed_at' => now(),
            'reviewed_by' => Auth::guard('admin')->id(),
        ]);

        try {
            $bridge = new BridgeService();

            // Create Bridge customer if not exists
            if (!$user->bridge_customer_id) {
                $bridgeCustomer = $bridge->createCustomer([
                    'full_name' => $user->name,
                    'email' => $user->email,
                    'type' => $kycVerification->verification_type === 'kyb' ? 'business' : 'individual',
                ]);

                $bridgeCustomerId = $bridgeCustomer['id'] ?? $bridgeCustomer['customer_id'] ?? null;

                if ($bridgeCustomerId) {
                    $user->updateQuietly(['bridge_customer_id' => $bridgeCustomerId]);
                } else {
                    Log::error('Bridge customer creation failed during KYC approval', [
                        'user_id' => $user->id,
                        'response' => $bridgeCustomer,
                    ]);
                    return back()->with('error', 'Failed to create Bridge customer for user.');
                }
            }

            // Create wallet only if user doesn't already have one
            if (!$user->wallet) {
                $walletResponse = $bridge->createWallet($user->bridge_customer_id, 'solana');

                if (!empty($walletResponse['address'])) {
                    Wallet::create([
                        'user_id' => $user->id,
                        'wallet_address' => $walletResponse['address'],
                        'currency' => 'USD',
                        'balance' => 0,
                        'is_active' => true,
                    ]);
                } else {
                    Log::error('Bridge wallet creation failed during KYC approval', [
                        'user_id' => $user->id,
                        'bridge_customer_id' => $user->bridge_customer_id,
                        'response' => $walletResponse,
                    ]);
                }
            }
        } catch (\Exception $e) {
            Log::error('Error during KYC approval wallet creation: ' . $e->getMessage(), [
                'user_id' => $user->id,
            ]);
        }

        return redirect()->route('admin.kyc.index')
            ->with('success', "KYC verification for {$user->name} has been approved and wallet created successfully.");
    }

    public function reject(Request $request, $id)
    {
        if (!Auth::guard('admin')->check()) {
            return redirect()->route('admin-login');
        }

        $request->validate([
            'rejection_reason' => 'required|string|max:1000',
            'admin_notes' => 'nullable|string|max:1000',
        ]);

        $kycVerification = KycVerification::findOrFail($id);

        $kycVerification->update([
            'status' => 'rejected',
            'rejection_reason' => $request->rejection_reason,
            'admin_notes' => $request->admin_notes,
            'reviewed_at' => now(),
            'reviewed_by' => Auth::guard('admin')->id(),
        ]);

        return redirect()->route('admin.kyc.index')
            ->with('success', "KYC verification for {$kycVerification->user->name} has been rejected.");
    }

    public function underReview(Request $request, $id)
    {
        if (!Auth::guard('admin')->check()) {
            return redirect()->route('admin-login');
        }

        $request->validate([
            'admin_notes' => 'nullable|string|max:1000',
        ]);

        $kycVerification = KycVerification::findOrFail($id);

        $kycVerification->update([
            'status' => 'under_review',
            'admin_notes' => $request->admin_notes,
            'reviewed_at' => now(),
            'reviewed_by' => Auth::guard('admin')->id(),
        ]);

        return redirect()->route('admin.kyc.index')
            ->with('success', "KYC verification for {$kycVerification->user->name} has been marked as under review.");
    }

    public function downloadDocument($id, $type)
    {
        if (!Auth::guard('admin')->check()) {
            return redirect()->route('admin-login');
        }

        $kycVerification = KycVerification::findOrFail($id);

        $fieldMap = [
            'government_id' => 'government_id_path',
            'selfie' => 'selfie_path',
            'proof_of_address' => 'proof_of_address_path',
            'certificate_of_incorporation' => 'certificate_of_incorporation_path',
            'business_bank_statement' => 'business_bank_statement_path',
            'business_address_proof' => 'business_address_proof_path',
            'tax_identification' => 'tax_identification_path',
            'ownership_list' => 'ownership_list_path',
            'signatory_id' => 'signatory_id_path',
            'signatory_selfie' => 'signatory_selfie_path',
        ];

        if (!isset($fieldMap[$type]) || !$kycVerification->{$fieldMap[$type]}) {
            abort(404);
        }

        $filePath = $kycVerification->{$fieldMap[$type]};

        if (!Storage::disk('public')->exists($filePath)) {
            abort(404);
        }

        return Storage::disk('public')->download($filePath);
    }

    public function bulkAction(Request $request)
    {
        if (!Auth::guard('admin')->check()) {
            return redirect()->route('admin-login');
        }

        $request->validate([
            'action' => 'required|in:approve,reject,under_review',
            'kyc_ids' => 'required|array',
            'kyc_ids.*' => 'exists:kyc_verifications,id',
            'rejection_reason' => 'required_if:action,reject|nullable|string|max:1000',
            'admin_notes' => 'nullable|string|max:1000',
        ]);

        $action = $request->action;
        $kycIds = $request->kyc_ids;
        $adminNotes = $request->admin_notes;

        $updateData = [
            'reviewed_at' => now(),
            'reviewed_by' => Auth::guard('admin')->id(),
            'admin_notes' => $adminNotes,
        ];

        if ($action === 'approve') {
            $updateData['status'] = 'approved';
        } elseif ($action === 'reject') {
            $updateData['status'] = 'rejected';
            $updateData['rejection_reason'] = $request->rejection_reason;
        } elseif ($action === 'under_review') {
            $updateData['status'] = 'under_review';
        }

        KycVerification::whereIn('id', $kycIds)->update($updateData);

        $count = count($kycIds);
        $actionText = str_replace('_', ' ', $action);

        return redirect()->route('admin.kyc.index')
            ->with('success', "{$count} KYC verifications have been {$actionText} successfully.");
    }
}

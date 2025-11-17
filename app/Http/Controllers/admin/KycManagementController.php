<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KycVerification;
use App\Models\User;
use App\Models\Wallet;
use App\Models\PlatformWallet;
use App\Models\Transaction;
use App\Services\TransactionFee;

use App\Services\BridgeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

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

    \DB::beginTransaction();

    try {
        $bridge = new BridgeService();
        $platformWallet = PlatformWallet::first(); // Paynex platform wallet

        // Update KYC status locally
        $kycVerification->update([
            'status' => 'approved',
            'admin_notes' => $request->admin_notes,
            'reviewed_at' => now(),
            'reviewed_by' => Auth::guard('admin')->id(),
        ]);

        // Ensure Bridge customer exists
        if (!$user->bridge_customer_id) {
            $bridgeCustomer = $bridge->createCustomer([
                'full_name' => $user->name,
                'email' => $user->email,
                'type' => $kycVerification->verification_type === 'kyb' ? 'business' : 'individual',
            ]);

            $bridgeCustomerId = $bridgeCustomer['id'] ?? $bridgeCustomer['customer_id'] ?? null;

            if (!$bridgeCustomerId) {
                throw new \Exception('Failed to create Bridge customer.');
            }

            $user->updateQuietly(['bridge_customer_id' => $bridgeCustomerId]);
        }

        // Submit KYC/KYB documents to Bridge
        $bridgeCustomerData = [
            'full_name' => $user->name,
            'email' => $user->email,
            'type' => $kycVerification->verification_type === 'kyb' ? 'business' : 'individual',

            // KYC/KYB fields
            'date_of_birth' => $kycVerification->date_of_birth,
            'nationality' => $kycVerification->nationality,
            'residential_address' => $kycVerification->residential_address,
            'phone_number' => $kycVerification->phone_number,
            'occupation' => $kycVerification->occupation,
            'source_of_funds' => $kycVerification->source_of_funds,

            // KYB fields
            'legal_business_name' => $kycVerification->legal_business_name,
            'country_of_incorporation' => $kycVerification->country_of_incorporation,
            'registration_number' => $kycVerification->registration_number,
            'date_of_incorporation' => $kycVerification->date_of_incorporation,
            'business_entity_type' => $kycVerification->business_entity_type,
            'registered_business_address' => $kycVerification->registered_business_address,
            'business_email' => $kycVerification->business_email,
            'business_phone' => $kycVerification->business_phone,
            'nature_of_business' => $kycVerification->nature_of_business,
            'expected_monthly_volume' => $kycVerification->expected_monthly_volume,

            // Signatory
            'signatory_full_name' => $kycVerification->signatory_full_name,
            'signatory_role' => $kycVerification->signatory_role,
            'signatory_id_type' => $kycVerification->signatory_id_type,
            'signatory_id_number' => $kycVerification->signatory_id_number,

            // Documents
            'documents' => [
                'government_id' => storage_path('app/public/' . $kycVerification->government_id_path),
                'selfie' => storage_path('app/public/' . $kycVerification->selfie_path),
                'proof_of_address' => storage_path('app/public/' . $kycVerification->proof_of_address_path),
                'certificate_of_incorporation' => $kycVerification->certificate_of_incorporation_path ? storage_path('app/public/' . $kycVerification->certificate_of_incorporation_path) : null,
                'business_bank_statement' => $kycVerification->business_bank_statement_path ? storage_path('app/public/' . $kycVerification->business_bank_statement_path) : null,
                'business_address_proof' => $kycVerification->business_address_proof_path ? storage_path('app/public/' . $kycVerification->business_address_proof_path) : null,
                'tax_identification' => $kycVerification->tax_identification_path ? storage_path('app/public/' . $kycVerification->tax_identification_path) : null,
                'ownership_list' => $kycVerification->ownership_list_path ? storage_path('app/public/' . $kycVerification->ownership_list_path) : null,
                'signatory_id' => $kycVerification->signatory_id_path ? storage_path('app/public/' . $kycVerification->signatory_id_path) : null,
                'signatory_selfie' => $kycVerification->signatory_selfie_path ? storage_path('app/public/' . $kycVerification->signatory_selfie_path) : null,
            ],
        ];

        // Submit KYC/KYB to Bridge
        $bridgeResponse = $bridge->submitKyc($user->bridge_customer_id, $bridgeCustomerData);

        $kycVerification->update([
            'bridge_kyc_status' => $bridgeResponse['status'] ?? 'pending',
        ]);

        // Ensure Bridge wallets exist for USD and USDC
        $currencies = ['USD', 'USDC'];
        foreach ($currencies as $currency) {
            $existingWallet = $user->wallets()->where('currency', $currency)->first();

            if (!$existingWallet) {
                $walletResponse = $bridge->createWallet($user->bridge_customer_id, 'solana');

                if (!empty($walletResponse['address'])) {
                    Wallet::create([
                        'user_id' => $user->id,
                        'wallet_address' => $walletResponse['address'],
                        'currency' => $currency,
                        'balance' => 0,
                        'is_active' => true,
                    ]);
                } else {
                    throw new \Exception("Failed to create Bridge wallet for {$currency}.");
                }
            }
        }

        // Determine user type and fee
        $userType = $user->type ?? ($kycVerification->verification_type === 'kyb' ? 'business' : 'individual');
        $fee = TransactionFee::accountCreationFee($userType);

        // Debit USD wallet for verification fee
        $usdWallet = $user->wallets()->where('currency', 'USD')->first();
        $usdWallet->balance -= $fee; // allows negative
        $usdWallet->save();

        // Credit platform wallet
        $platformWallet->balance += $fee;
        $platformWallet->save();

        // Record transaction
        Transaction::create([
            'wallet_id' => $usdWallet->id,
            'reference' => Str::uuid(),
            'type' => 'withdrawal',
            'amount' => $fee,
            'fee' => 0,
            'currency' => 'USD',
            'status' => 'completed',
            'to_address' => $platformWallet->wallet_address,
            'metadata' => ['note' => 'Verification fee on KYC/KYB approval'],
        ]);

        // Optional: Bridge on-chain transfer (USD wallet)
        if ($user->bridge_customer_id && $usdWallet->wallet_address && $platformWallet->wallet_address) {
            $bridge->makeTransfer([
                'from_customer_id' => $user->bridge_customer_id,
                'to_wallet_address' => $platformWallet->wallet_address,
                'amount' => $fee,
                'currency' => 'USD',
            ]);
        }

        \DB::commit();
    } catch (\Exception $e) {
        \DB::rollBack();
        Log::error('Error during KYC/KYB approval: ' . $e->getMessage(), [
            'user_id' => $user->id,
        ]);
        return back()->with('error', 'An error occurred during KYC/KYB approval.');
    }

    return redirect()->route('admin.kyc.index')
        ->with('success', "KYC/KYB verification for {$user->name} approved and fee applied.");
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

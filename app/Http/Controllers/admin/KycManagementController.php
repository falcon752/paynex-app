<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\KycVerification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class KycManagementController extends Controller
{
    /**
     * Display a listing of KYC verifications for admin management
     */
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

    /**
     * Show the form for reviewing a KYC verification
     */
    public function show($id)
    {
        if (!Auth::guard('admin')->check()) {
            return redirect()->route('admin-login');
        }

        $kycVerification = KycVerification::with('user')->findOrFail($id);
        return view('admin.kyc.show', compact('kycVerification'));
    }

    /**
     * Approve a KYC verification
     */
    public function approve(Request $request, $id)
    {
        if (!Auth::guard('admin')->check()) {
            return redirect()->route('admin-login');
        }

        $request->validate([
            'admin_notes' => 'nullable|string|max:1000'
        ]);

        $kycVerification = KycVerification::findOrFail($id);
        
        $kycVerification->update([
            'status' => 'approved',
            'admin_notes' => $request->admin_notes,
            'reviewed_at' => now(),
            'reviewed_by' => Auth::guard('admin')->id()
        ]);

        return redirect()->route('admin.kyc.index')
            ->with('success', "KYC verification for {$kycVerification->user->first_name} {$kycVerification->user->last_name} has been approved successfully.");
    }

    /**
     * Reject a KYC verification
     */
    public function reject(Request $request, $id)
    {
        if (!Auth::guard('admin')->check()) {
            return redirect()->route('admin-login');
        }

        $request->validate([
            'rejection_reason' => 'required|string|max:1000',
            'admin_notes' => 'nullable|string|max:1000'
        ]);

        $kycVerification = KycVerification::findOrFail($id);
        
        $kycVerification->update([
            'status' => 'rejected',
            'rejection_reason' => $request->rejection_reason,
            'admin_notes' => $request->admin_notes,
            'reviewed_at' => now(),
            'reviewed_by' => Auth::guard('admin')->id()
        ]);

        return redirect()->route('admin.kyc.index')
            ->with('success', "KYC verification for {$kycVerification->user->first_name} {$kycVerification->user->last_name} has been rejected.");
    }

    /**
     * Mark KYC verification as under review
     */
    public function underReview(Request $request, $id)
    {
        if (!Auth::guard('admin')->check()) {
            return redirect()->route('admin-login');
        }

        $request->validate([
            'admin_notes' => 'nullable|string|max:1000'
        ]);

        $kycVerification = KycVerification::findOrFail($id);
        
        $kycVerification->update([
            'status' => 'under_review',
            'admin_notes' => $request->admin_notes,
            'reviewed_at' => now(),
            'reviewed_by' => Auth::guard('admin')->id()
        ]);

        return redirect()->route('admin.kyc.index')
            ->with('success', "KYC verification for {$kycVerification->user->first_name} {$kycVerification->user->last_name} has been marked as under review.");
    }

    /**
     * Download a document from KYC verification
     */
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

    /**
     * Bulk action on KYC verifications
     */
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
            'admin_notes' => 'nullable|string|max:1000'
        ]);

        $action = $request->action;
        $kycIds = $request->kyc_ids;
        $adminNotes = $request->admin_notes;

        $updateData = [
            'reviewed_at' => now(),
            'reviewed_by' => Auth::guard('admin')->id(),
            'admin_notes' => $adminNotes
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

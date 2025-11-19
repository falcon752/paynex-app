<?php

namespace App\Http\Controllers;

use App\Services\BridgeService;
use Illuminate\Support\Facades\Auth;

class KycLinkController extends Controller
{
// KycLinkController.php
public function redirectToKyc()
{
    $user = Auth::user();
    if (!$user->bridge_customer_id) return back()->with('error', 'No Bridge customer ID found.');

    $bridge = new BridgeService();
    $endorsement = $user->user_type === 'business' ? 'sepa' : null;

    $kycData = $bridge->getOrCreateKycLink($user); // pass full User model


    if (!$kycData || empty($kycData['url'])) {
        return back()->with('error', 'Unable to generate KYC link. Try again.');
    }

    return redirect()->away($kycData['url']);
}


    /** Optional webhook or manual status update */
    public function updateStatus()
    {
        $user = Auth::user();
        if (!$user->kyc_link_id) return;

        $bridge = new BridgeService();
        $statusData = $bridge->getKycStatus($user->kyc_link_id);

        if ($statusData) {
            $user->update([
                'kyc_status' => $statusData['kyc_status'] ?? 'not_started'
            ]);
        }
    }
}

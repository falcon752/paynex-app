<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PlatformWallet;
use App\Models\Transaction;
use App\Services\PlatformWithdrawService;

class PlatformWithdrawalController extends Controller
{
    /**
     * Show the platform wallet withdrawal page.
     */
    public function index()
    {
        $platformWallet = PlatformWallet::where('currency', 'USD')->first();

        // Get recent platform withdrawals (latest 10)
        $recentWithdrawals = Transaction::where('type', 'platform_withdrawal')
            ->where('currency', 'USD')
            ->orderByDesc('created_at')
            ->take(10)
            ->get();

        // Correct Blade path
        return view('admin.withdraw.index', compact('platformWallet', 'recentWithdrawals'));
    }


    /**
     * Process a withdrawal request.
     */
    public function withdraw(Request $request)
    {
        $platformWallet = PlatformWallet::where('currency', 'USD')->first();

        $request->validate([
            'amount' => 'required|numeric|min:0.01|max:' . ($platformWallet->balance ?? 0),
            'toAddress' => 'required|string',
        ]);

        try {
            $result = PlatformWithdrawService::withdraw(
                (float)$request->amount,
                $request->toAddress
            );

            return redirect()->route('admin.platform.withdrawal.index')
                ->with('success', $result['message']);

        } catch (\Exception $e) {
            return redirect()->route('admin.platform.withdrawal.index')
                ->with('error', $e->getMessage());
        }
    }
}

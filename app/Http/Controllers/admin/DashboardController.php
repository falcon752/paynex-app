<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\KycVerification;
use App\Models\Admin;
use App\Models\PlatformWallet;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function dashboard()
    {
        // Get total users
        $totalUsers = User::count();
        
        // Get users registered this month
        $newUsersThisMonth = User::whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->count();
        
        // Get total KYC verifications
        $totalKycVerifications = KycVerification::count();
        
        // Get pending KYC verifications
        $pendingKycVerifications = KycVerification::where('status', 'pending')->count();
        
        // Get approved KYC verifications
        $approvedKycVerifications = KycVerification::where('status', 'approved')->count();
        
        // Get rejected KYC verifications
        $rejectedKycVerifications = KycVerification::where('status', 'rejected')->count();
        
        // Get recent KYC verifications (last 10)
        $recentKycVerifications = KycVerification::with('user')
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();
        
        // Get recent user registrations (last 10)
        $recentUsers = User::orderBy('created_at', 'desc')
            ->take(10)
            ->get();
        
        // Get KYC verification statistics for the last 6 months
        $kycStats = KycVerification::selectRaw('
                DATE_FORMAT(created_at, "%Y-%m") as month,
                COUNT(*) as total,
                SUM(CASE WHEN status = "approved" THEN 1 ELSE 0 END) as approved,
                SUM(CASE WHEN status = "rejected" THEN 1 ELSE 0 END) as rejected,
                SUM(CASE WHEN status = "pending" THEN 1 ELSE 0 END) as pending
            ')
            ->where('created_at', '>=', Carbon::now()->subMonths(6))
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // Fetch the Platform Wallet (assuming only one main wallet)
        $platformWallet = PlatformWallet::first(); // <-- ADD THIS

        $dashboardData = [
            'totalUsers' => $totalUsers,
            'newUsersThisMonth' => $newUsersThisMonth,
            'totalKycVerifications' => $totalKycVerifications,
            'pendingKycVerifications' => $pendingKycVerifications,
            'approvedKycVerifications' => $approvedKycVerifications,
            'rejectedKycVerifications' => $rejectedKycVerifications,
            'recentKycVerifications' => $recentKycVerifications,
            'recentUsers' => $recentUsers,
            'kycStats' => $kycStats,
        ];

        // Pass the platform wallet to the view
        return view('admin.dashboard', compact('dashboardData', 'platformWallet')); // <-- UPDATED
    }
    public function exhibitorDashboard()
    {
        // Get the authenticated exhibitor with country relationship
        $exhibitor = auth()->user()->load('country');
        
        // Get basic statistics for the exhibitor
        $statistics = [
            'total_events' => $exhibitor->events()->count(),
            'university' => $exhibitor->university ?? 'Not specified',
            'country' => $exhibitor->country ? $exhibitor->country->name : 'Not specified',
        ];

        // Get upcoming events that this exhibitor is linked to
        $upcoming_events = $exhibitor->events()
            ->where('events.start_time', '>', now())
            ->where('events.is_active', true)
            ->orderBy('events.start_time', 'asc')
            ->take(5)
            ->get();

        return view('admin.exhibitor-dashboard', compact('statistics', 'upcoming_events', 'exhibitor'));
    }
}

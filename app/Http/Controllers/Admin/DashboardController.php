<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Campaign;
use App\Models\Donation;

class DashboardController extends Controller
{
    public function index()
    {
        $totalCollected = Campaign::sum('collected_amount');
        $activeCampaignsCount = Campaign::where('status', 'active')->count();
        $totalDonors = Donation::where('status', 'verified')->count();
        $pendingDonationsCount = Donation::where('status', 'pending')->count();

        $recentDonations = Donation::with('campaign')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalCollected',
            'activeCampaignsCount',
            'totalDonors',
            'pendingDonationsCount',
            'recentDonations'
        ));
    }
}

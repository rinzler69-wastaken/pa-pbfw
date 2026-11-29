<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\Category;
use App\Models\Donation;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function index()
    {
        $featuredCampaigns = Campaign::with('category')
            ->where('status', 'active')
            ->orderBy('deadline')
            ->take(3)
            ->get();

        $urgentCampaign = $featuredCampaigns->first();

        $totalCollected = Campaign::sum('collected_amount');
        $totalCampaigns = Campaign::where('status', 'active')->count();
        $totalDonors = Donation::where('status', 'verified')->count();

        return view('landing.index', compact(
            'featuredCampaigns',
            'urgentCampaign',
            'totalCollected',
            'totalCampaigns',
            'totalDonors'
        ));
    }

    public function causes(Request $request)
    {
        $categories = Category::orderBy('name')->get();
        $activeCategory = $request->query('category');

        $campaigns = Campaign::with('category')
            ->where('status', 'active')
            ->when($activeCategory, function ($query) use ($activeCategory) {
                $query->whereHas('category', function ($q) use ($activeCategory) {
                    $q->where('slug', $activeCategory);
                });
            })
            ->orderBy('deadline')
            ->get();

        return view('landing.causes', compact('categories', 'campaigns', 'activeCategory'));
    }

    public function show(Campaign $campaign)
    {
        $campaign->load([
            'category',
            'donations' => function ($query) {
                $query->where('status', 'verified')->latest()->take(10);
            },
        ]);

        $donorCount = $campaign->donations()->where('status', 'verified')->count();

        return view('landing.cause-detail', compact('campaign', 'donorCount'));
    }
}

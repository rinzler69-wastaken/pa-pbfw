<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\Donation;
use Illuminate\Http\Request;

class DonationController extends Controller
{
    public function create(Request $request)
    {
        $campaigns = Campaign::where('status', 'active')
            ->orderBy('title')
            ->get();

        $selectedCampaignId = $request->query('campaign_id');

        return view('landing.donate', compact('campaigns', 'selectedCampaignId'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'campaign_id' => ['required', 'exists:campaigns,id'],
            'amount' => ['required', 'integer', 'min:10000'],
            'donor_name' => ['required', 'string', 'max:255'],
            'donor_email' => ['required', 'email', 'max:255'],
            'donor_phone' => ['nullable', 'string', 'max:30'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'payment_method' => ['required', 'in:qris,bca,mandiri,bri'],
        ]);

        $validated['is_anonymous'] = $request->boolean('is_anonymous');
        $validated['status'] = 'pending';

        Donation::create($validated);

        return redirect()
            ->route('donate', ['campaign_id' => $validated['campaign_id']])
            ->with('success', 'Terima kasih! Donasi Anda sebesar Rp ' . number_format($validated['amount'], 0, ',', '.') . ' telah tercatat dan sedang menunggu verifikasi admin.');
    }
}

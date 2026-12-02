<?php

namespace App\Http\Controllers;

use App\Mail\DonationReceiptMail;
use App\Models\Campaign;
use App\Models\Donation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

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

        $donation = Donation::create($validated);

        try {
            Mail::to($donation->donor_email)->send(new DonationReceiptMail($donation));
        } catch (\Throwable $e) {
            // Mail failure should not block donation submission
        }

        return redirect()
            ->route('donate.receipt', $donation)
            ->with('success', 'Terima kasih! Donasi Anda sebesar Rp ' . number_format($validated['amount'], 0, ',', '.') . ' telah tercatat dan bukti kwitansi telah dikirim ke ' . $donation->donor_email . '.');
    }

    public function receipt(Donation $donation)
    {
        $donation->load('campaign');

        return view('landing.receipt', compact('donation'));
    }

    public function sendReceiptEmail(Donation $donation)
    {
        Mail::to($donation->donor_email)->send(new DonationReceiptMail($donation));

        return back()->with('success', 'Bukti kwitansi berhasil dikirim ulang ke email ' . $donation->donor_email . '.');
    }

    public function receipts(Request $request)
    {
        $email = $request->query('email');
        $donations = collect();

        if ($email) {
            $donations = Donation::with('campaign')
                ->where('donor_email', $email)
                ->latest()
                ->get();
        }

        return view('landing.receipts', compact('email', 'donations'));
    }
}

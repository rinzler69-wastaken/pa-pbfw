<?php

namespace App\Http\Controllers;

use App\Mail\DonationReceiptMail;
use App\Models\Campaign;
use App\Models\Donation;
use App\Services\MidtransService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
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

    public function store(Request $request, MidtransService $midtrans)
    {
        $validated = $request->validate([
            'campaign_id' => ['required', 'exists:campaigns,id'],
            'amount' => ['required', 'integer', 'min:10000'],
            'donor_name' => ['required', 'string', 'max:255'],
            'donor_email' => ['required', 'email', 'max:255'],
            'donor_phone' => ['nullable', 'string', 'max:30'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'payment_method' => ['required', 'in:midtrans,qris,bca,mandiri,bri'],
        ]);

        $validated['is_anonymous'] = $request->boolean('is_anonymous');
        $validated['status'] = 'pending';

        $donation = Donation::create($validated);

        $openSnap = false;
        if ($midtrans->isConfigured()) {
            try {
                $midtrans->createSnapToken($donation);
                $openSnap = true;
            } catch (\Throwable $e) {
                Log::error('Failed to create Midtrans Snap token', [
                    'donation_id' => $donation->id,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        try {
            Mail::to($donation->donor_email)->send(new DonationReceiptMail($donation));
        } catch (\Throwable $e) {
            // Mail failure should not block donation submission
        }

        $message = $openSnap
            ? 'Donasi Anda telah tercatat. Silakan selesaikan pembayaran melalui Midtrans.'
            : 'Terima kasih! Donasi Anda sebesar Rp ' . number_format($validated['amount'], 0, ',', '.') . ' telah tercatat dan bukti kwitansi telah dikirim ke ' . $donation->donor_email . '.';

        return redirect()
            ->route('donate.receipt', $donation)
            ->with('success', $message)
            ->with('open_snap', $openSnap);
    }

    public function receipt(Donation $donation, MidtransService $midtrans)
    {
        $donation->load('campaign');

        return view('landing.receipt', [
            'donation' => $donation,
            'midtransConfigured' => $midtrans->isConfigured(),
            'snapJsUrl' => $midtrans->snapJsUrl(),
        ]);
    }

    public function syncStatus(Request $request, Donation $donation, MidtransService $midtrans)
    {
        if (! $midtrans->isConfigured() || ! $donation->midtrans_order_id) {
            if ($request->expectsJson()) {
                return response()->json(['status' => $donation->status]);
            }

            return back()->with('error', 'Transaksi ini belum terhubung dengan Midtrans.');
        }

        try {
            $statusPayload = $midtrans->getTransactionStatus($donation->midtrans_order_id);
            $updated = $midtrans->applyTransactionStatus($donation, $statusPayload);

            if ($request->expectsJson()) {
                return response()->json([
                    'status' => $updated->status,
                    'transaction_status' => $updated->midtrans_transaction_status,
                ]);
            }

            return back()->with('success', 'Status pembayaran diperbarui: ' . strtoupper($updated->status));
        } catch (\Throwable $e) {
            if ($request->expectsJson()) {
                return response()->json(['message' => $e->getMessage()], 502);
            }

            return back()->with('error', 'Gagal memeriksa status Midtrans: ' . $e->getMessage());
        }
    }

    public function notification(Request $request, MidtransService $midtrans)
    {
        $orderId = (string) $request->input('order_id', '');
        $statusCode = (string) $request->input('status_code', '');
        $grossAmount = (string) $request->input('gross_amount', '');
        $signatureKey = (string) $request->input('signature_key', '');

        if (! $midtrans->verifySignature($orderId, $statusCode, $grossAmount, $signatureKey)) {
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        $donation = Donation::where('midtrans_order_id', $orderId)->first();
        if (! $donation) {
            return response()->json(['message' => 'Donation not found'], 404);
        }

        $updated = $midtrans->applyTransactionStatus($donation, $request->all());

        return response()->json([
            'message' => 'Notification processed',
            'status' => $updated->status,
        ]);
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

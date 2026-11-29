<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Donation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DonationController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');

        $donations = Donation::with('campaign')
            ->when($status, fn ($query) => $query->where('status', $status))
            ->latest()
            ->get();

        return view('admin.donations.index', compact('donations', 'status'));
    }

    public function verify(Donation $donation)
    {
        if ($donation->status !== 'pending') {
            return back()->with('error', 'Donasi ini sudah diproses sebelumnya.');
        }

        DB::transaction(function () use ($donation) {
            $donation->update(['status' => 'verified']);
            $donation->campaign()->increment('collected_amount', $donation->amount);
        });

        return back()->with('success', 'Donasi #' . $donation->id . ' berhasil diverifikasi dan dana kampanye diperbarui.');
    }

    public function reject(Donation $donation)
    {
        if ($donation->status !== 'pending') {
            return back()->with('error', 'Donasi ini sudah diproses sebelumnya.');
        }

        $donation->update(['status' => 'rejected']);

        return back()->with('success', 'Donasi #' . $donation->id . ' telah ditolak.');
    }
}

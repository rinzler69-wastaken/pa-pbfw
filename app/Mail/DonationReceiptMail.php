<?php

namespace App\Mail;

use App\Models\Donation;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class DonationReceiptMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Donation $donation)
    {
        $this->donation->loadMissing('campaign');
    }

    public function envelope(): Envelope
    {
        $receiptCode = '#KW-' . str_pad($this->donation->id, 4, '0', STR_PAD_LEFT);

        return new Envelope(
            subject: "Bukti Kwitansi Donasi {$receiptCode} - Platform Penggalangan Dana",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.donation-receipt',
        );
    }
}

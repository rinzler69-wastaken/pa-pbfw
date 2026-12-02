<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Bukti Kwitansi Donasi</title>
</head>
<body style="font-family: Arial, sans-serif; color: #333; line-height: 1.6; max-width: 600px; margin: 0 auto; padding: 20px;">
  <h2 style="color: #0d6efd; margin-bottom: 4px;">Bukti Kwitansi Donasi</h2>
  <p style="margin-top: 0; color: #666;">Nomor Kwitansi: <strong>#KW-{{ str_pad($donation->id, 4, '0', STR_PAD_LEFT) }}</strong></p>

  <p>Halo <strong>{{ $donation->donor_name }}</strong>,</p>
  <p>Terima kasih atas kebaikan dan partisipasi Anda. Berikut adalah rincian bukti kwitansi donasi Anda:</p>

  <table style="width: 100%; border-collapse: collapse; margin: 16px 0;">
    <tr>
      <td style="padding: 8px; border: 1px solid #ddd; background: #f8f9fa;"><strong>Program Donasi</strong></td>
      <td style="padding: 8px; border: 1px solid #ddd;">{{ $donation->campaign->title ?? '-' }}</td>
    </tr>
    <tr>
      <td style="padding: 8px; border: 1px solid #ddd; background: #f8f9fa;"><strong>Nama Tercatat</strong></td>
      <td style="padding: 8px; border: 1px solid #ddd;">{{ $donation->display_name }}</td>
    </tr>
    <tr>
      <td style="padding: 8px; border: 1px solid #ddd; background: #f8f9fa;"><strong>Nominal Donasi</strong></td>
      <td style="padding: 8px; border: 1px solid #ddd;"><strong>Rp {{ number_format($donation->amount, 0, ',', '.') }}</strong></td>
    </tr>
    <tr>
      <td style="padding: 8px; border: 1px solid #ddd; background: #f8f9fa;"><strong>Metode Pembayaran</strong></td>
      <td style="padding: 8px; border: 1px solid #ddd; text-transform: uppercase;">{{ $donation->payment_method }}</td>
    </tr>
    <tr>
      <td style="padding: 8px; border: 1px solid #ddd; background: #f8f9fa;"><strong>Status</strong></td>
      <td style="padding: 8px; border: 1px solid #ddd;">{{ ucfirst($donation->status) }}</td>
    </tr>
    <tr>
      <td style="padding: 8px; border: 1px solid #ddd; background: #f8f9fa;"><strong>Tanggal</strong></td>
      <td style="padding: 8px; border: 1px solid #ddd;">{{ $donation->created_at->format('d M Y, H:i') }}</td>
    </tr>
  </table>

  <p>Anda juga dapat melihat atau mencetak kwitansi ini melalui tautan berikut:</p>
  <p><a href="{{ route('donate.receipt', $donation) }}" style="color: #0d6efd;">{{ route('donate.receipt', $donation) }}</a></p>

  <hr style="border: none; border-top: 1px solid #eee; margin: 24px 0;">
  <p style="font-size: 12px; color: #888;">Email ini dikirim otomatis oleh sistem Platform Penggalangan Dana Online.</p>
</body>
</html>

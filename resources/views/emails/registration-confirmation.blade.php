<!DOCTYPE html>
<html lang="id">
<body style="font-family: Arial, sans-serif; color: #1f2937; line-height: 1.6;">
    <h2>Halo, {{ $registration->name }}!</h2>
    <p>Terima kasih telah mendaftar. Pendaftaran Anda sudah kami terima dengan rincian berikut:</p>

    <table cellpadding="6" style="border-collapse: collapse;">
        <tr>
            <td><strong>Kelas</strong></td>
            <td>{{ $registration->course->title }}</td>
        </tr>
        <tr>
            <td><strong>Instruktur</strong></td>
            <td>{{ $registration->course->instructor }}</td>
        </tr>
        <tr>
            <td><strong>Biaya</strong></td>
            <td>{{ $registration->course->price_label }}</td>
        </tr>
        <tr>
            <td><strong>Status</strong></td>
            <td>Menunggu konfirmasi admin</td>
        </tr>
    </table>

    <p>Tim kami akan menghubungi Anda melalui email atau nomor telepon yang didaftarkan.</p>
    <p>Salam,<br>{{ config('app.name') }}</p>
</body>
</html>
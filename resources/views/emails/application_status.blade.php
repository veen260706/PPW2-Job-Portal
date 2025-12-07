@component('mail::message')
# Status Lamaran

Halo {{ $application->user->name }},

Status lamaran kamu untuk **{{ $application->job->title }}** telah diperbarui.

@if($status === 'accepted')
🎉 **Selamat! Lamaran kamu diterima.**  
Tim HR akan segera menghubungi kamu untuk proses selanjutnya.
@elseif($status === 'rejected')
😔 **Maaf, lamaran kamu belum bisa kami terima.**  
Tetap semangat! Kamu bisa coba melamar posisi lainnya.
@else
⚠️ Status lamaran kamu telah diperbarui menjadi: **{{ ucfirst($status) }}**
@endif

@component('mail::button', ['url' => config('app.url')])
Lihat Detail Lamaran
@endcomponent

Terima kasih sudah melamar di perusahaan kami!  
Salam hangat,  
**Tim HRD**

@endcomponent
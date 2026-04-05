@component('mail::message')
# Pendaftaran Berhasil

Halo **{{ $team->school_name }}**,

Selamat! Pendaftaran tim Anda untuk **JUMBARA** berhasil.

**Nomor Kelompok/Antrian:**  
# {{ $team->group_number }}

Terima kasih,  
Panitia JUMBARA
@endcomponent

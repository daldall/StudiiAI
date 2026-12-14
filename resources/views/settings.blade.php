@extends('layouts.app')

@section('content')
<div class="workspace-shell" style="padding-top: 72px !important; padding-bottom: 72px !important;">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-8 col-xl-7">
            <div class="parlo-card">
                <span class="section-tag">Konfigurasi</span>
                <h1 class="section-title">Halaman ini sudah dihapus</h1>
                <p class="section-desc mb-4">
                    Pengaturan API key tidak lagi tersedia. Gunakan file <code>.env</code> jika ingin mengaktifkan Gemini, lalu kembali ke dashboard.
                </p>
                <a href="{{ route('dashboard') }}" class="btn-parlo-white text-decoration-none">
                    Kembali ke dashboard
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
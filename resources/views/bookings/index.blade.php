<x-app-layout>
    <div style="background:#FFFFFF;border-radius:18px;border:1px solid #E2E8F0;padding:24px;">
        <h1 style="margin:0;font-size:20px;font-weight:700;color:#1E1B3A;">
            Fitur Booking Management Dinonaktifkan
        </h1>
        <p style="margin:8px 0 18px;font-size:13px;color:#64748B;">
            Halaman dan fitur manajemen booking telah dihapus dari aplikasi.
        </p>

        <div style="display:flex;flex-wrap:wrap;gap:10px;">
            @if (Route::has('dashboard'))
                <a href="{{ route('dashboard') }}"
                   style="display:inline-flex;align-items:center;padding:9px 15px;border-radius:10px;background:#1E1B3A;color:#FFFFFF;font-size:13px;font-weight:600;text-decoration:none;">
                    Kembali ke Dashboard
                </a>
            @endif

            @if (Route::has('rooms.index'))
                <a href="{{ route('rooms.index') }}"
                   style="display:inline-flex;align-items:center;padding:9px 15px;border-radius:10px;border:1px solid #CBD5E1;background:#FFFFFF;color:#334155;font-size:13px;font-weight:600;text-decoration:none;">
                    Kelola Ruangan
                </a>
            @endif
        </div>
    </div>
</x-app-layout>
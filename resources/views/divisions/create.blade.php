<x-app-layout>
    <div style="display:flex;align-items:center;justify-content:space-between;gap:14px;margin-bottom:20px;">
        <div>
            <h1 style="margin:0;font-size:24px;font-weight:700;color:#0F172A;">Tambah Divisi</h1>
            <p style="margin:4px 0 0;font-size:13px;color:#64748B;">Tambahkan divisi baru agar tersedia pada formulir pemesanan</p>
        </div>
        <a href="{{ route('divisions.index') }}"
           style="padding:8px 14px;border-radius:10px;border:1px solid #CBD5E1;background:#FFFFFF;color:#334155;font-size:13px;font-weight:600;text-decoration:none;">
            Kembali
        </a>
    </div>

    <div style="background:#FFFFFF;border-radius:14px;border:1px solid #E2E8F0;padding:24px;max-width:560px;box-shadow:0 1px 3px rgba(15,23,42,0.04);">
        @if ($errors->any())
            <div style="margin-bottom:16px;border-radius:10px;border:1px solid #FECDD3;background:#FFF1F2;padding:12px 14px;font-size:12.5px;color:#9F1239;">
                <ul style="margin:0;padding-left:18px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('divisions.store') }}" style="display:flex;flex-direction:column;gap:16px;">
            @csrf

            <div>
                <label for="name" style="display:block;font-size:12.5px;font-weight:600;color:#0F3D6E;margin-bottom:6px;">
                    Nama Divisi <span style="color:#E11D48;">*</span>
                </label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required
                       placeholder="Contoh: SDM / Operasional"
                       style="width:100%;padding:9px 12px;border-radius:10px;border:1px solid #CBD5E1;font-size:13px;color:#0F172A;">
            </div>

            <div>
                <label for="description" style="display:block;font-size:12.5px;font-weight:600;color:#0F3D6E;margin-bottom:6px;">
                    Keterangan
                </label>
                <input id="description" type="text" name="description" value="{{ old('description') }}"
                       placeholder="Deskripsi singkat divisi (opsional)"
                       style="width:100%;padding:9px 12px;border-radius:10px;border:1px solid #CBD5E1;font-size:13px;color:#0F172A;">
            </div>

            <div>
                <label style="display:inline-flex;align-items:center;gap:8px;cursor:pointer;">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                    <span style="font-size:12.5px;font-weight:500;color:#334155;">Divisi Aktif (tampil di formulir)</span>
                </label>
            </div>

            <div style="display:flex;align-items:center;gap:10px;padding-top:6px;">
                <button type="submit"
                        style="padding:10px 18px;border-radius:10px;border:none;background:#0F3D6E;color:#FFFFFF;font-size:13px;font-weight:600;cursor:pointer;">
                    Simpan Divisi
                </button>
                <a href="{{ route('divisions.index') }}"
                   style="padding:10px 16px;border-radius:10px;border:1px solid #CBD5E1;background:#FFFFFF;color:#475569;font-size:13px;font-weight:600;text-decoration:none;">
                    Batal
                </a>
            </div>
        </form>
    </div>
</x-app-layout>

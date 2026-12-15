<x-app-layout>
    <div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:14px;margin-bottom:20px;">
        <div>
            <h1 style="margin:0;font-size:24px;font-weight:700;color:#0F172A;">
                Kelola Divisi
            </h1>
            <p style="margin:4px 0 0;font-size:13px;color:#64748B;">
                Tambah, ubah, aktifkan/nonaktifkan, atau hapus daftar divisi yang tampil pada formulir booking
            </p>
        </div>

        <a href="{{ route('divisions.create') }}"
           style="display:inline-flex;align-items:center;padding:10px 16px;border-radius:12px;background:#0F3D6E;color:#FFFFFF;font-size:13px;font-weight:600;text-decoration:none;">
            + Tambah Divisi
        </a>
    </div>

    <div style="background:#FFFFFF;border-radius:14px;border:1px solid #E2E8F0;overflow:hidden;box-shadow:0 1px 3px rgba(15,23,42,0.04);">
        <div style="overflow-x:auto;">
            <table style="width:100%;border-collapse:collapse;font-size:13px;text-align:left;">
                <thead>
                    <tr style="background:#F8FAFC;border-bottom:1px solid #E2E8F0;color:#475569;">
                        <th style="padding:12px 16px;">Nama Divisi</th>
                        <th style="padding:12px 16px;">Keterangan</th>
                        <th style="padding:12px 16px;">Total Booking</th>
                        <th style="padding:12px 16px;">Status</th>
                        <th style="padding:12px 16px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($divisions as $division)
                        <tr style="border-bottom:1px solid #F1F5F9;">
                            <td style="padding:12px 16px;font-weight:700;color:#0F172A;">
                                {{ $division->name }}
                            </td>
                            <td style="padding:12px 16px;color:#475569;">
                                {{ $division->description ?: '-' }}
                            </td>
                            <td style="padding:12px 16px;color:#334155;">
                                {{ $division->bookings_count ?? 0 }} Booking
                            </td>
                            <td style="padding:12px 16px;">
                                @if ($division->is_active)
                                    <span style="padding:3px 10px;border-radius:999px;font-size:11px;font-weight:600;background:#0F3D6E;color:#FFFFFF;">
                                        Aktif
                                    </span>
                                @else
                                    <span style="padding:3px 10px;border-radius:999px;font-size:11px;font-weight:600;background:#F1F5F9;color:#475569;">
                                        Nonaktif
                                    </span>
                                @endif
                            </td>
                            <td style="padding:12px 16px;">
                                <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                                    <form method="POST" action="{{ route('divisions.update', $division) }}" style="margin:0;">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="toggle_active" value="1">
                                        <input type="hidden" name="is_active" value="{{ $division->is_active ? 0 : 1 }}">
                                        <button type="submit"
                                                style="padding:5px 11px;border-radius:8px;border:1px solid #CBD5E1;background:#F8FAFC;color:#0F3D6E;font-size:11.5px;font-weight:600;cursor:pointer;">
                                            {{ $division->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>

                                    <a href="{{ route('divisions.edit', $division) }}"
                                       style="padding:5px 11px;border-radius:8px;border:1px solid #0F3D6E;background:#FFFFFF;color:#0F3D6E;font-size:11.5px;font-weight:600;text-decoration:none;">
                                        Edit
                                    </a>

                                    <form method="POST" action="{{ route('divisions.destroy', $division) }}" style="margin:0;"
                                          onsubmit="return confirm('Hapus divisi {{ $division->name }}? Data riwayat booking lama tetap tersimpan.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                style="padding:5px 11px;border-radius:8px;border:1px solid #FECDD3;background:#FFF1F2;color:#BE123C;font-size:11.5px;font-weight:600;cursor:pointer;">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="padding:28px 16px;text-align:center;color:#64748B;">
                                Belum ada data divisi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if (method_exists($divisions, 'hasPages') && $divisions->hasPages())
        <div style="margin-top:16px;">
            {{ $divisions->links() }}
        </div>
    @endif
</x-app-layout>

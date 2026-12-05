@extends('layouts.admin')
@section('title', 'Arsip Surat Masuk')
@section('page_title', 'Arsip Surat Masuk')
@section('breadcrumb', 'Administrasi / Surat Masuk / Arsip')

@section('content')

{{-- Header Info --}}
<div style="background: linear-gradient(135deg, #7c3aed, #5b21b6); border-radius:12px; padding:24px 28px; margin-bottom:24px; color:#fff; display:flex; align-items:center; gap:16px;">
    <div style="background:rgba(255,255,255,0.2); border-radius:10px; padding:12px; display:flex; align-items:center; justify-content:center;">
        <svg viewBox="0 0 24 24" style="width:28px;height:28px;stroke:#fff;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round;"><path d="M21 8v13H3V8"/><path d="M1 3h22v5H1z"/><line x1="10" y1="12" x2="14" y2="12"/></svg>
    </div>
    <div>
        <h2 style="font-size:18px;font-weight:700;margin:0 0 4px 0;">Arsip Surat Masuk</h2>
        <p style="font-size:13px;margin:0;opacity:0.85;">Lemari arsip digital — menampilkan seluruh surat masuk yang telah diarsipkan ({{ $letters->total() }} surat)</p>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Daftar Surat Diarsipkan</h3>
        <a href="{{ route('admin.letters.incoming.index') }}" class="btn btn-secondary" style="display:flex;align-items:center;gap:6px;">
            <svg viewBox="0 0 24 24" style="width:16px;height:16px;stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round;"><polyline points="15 18 9 12 15 6"/></svg>
            Kembali ke Surat Masuk
        </a>
    </div>
    <div class="card-body">

        {{-- Flash Messages --}}
        @if(session('success'))
            <div style="background:#d1fae5;border:1px solid #6ee7b7;color:#065f46;padding:12px 16px;border-radius:8px;margin-bottom:16px;">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div style="background:#fee2e2;border:1px solid #fca5a5;color:#991b1b;padding:12px 16px;border-radius:8px;margin-bottom:16px;">
                {{ session('error') }}
            </div>
        @endif

        {{-- Filter Form --}}
        <form method="GET" style="display:flex; gap:10px; flex-wrap:wrap; margin-bottom:20px;">
            <input type="text" name="search" class="form-control" placeholder="Cari nomor, pengirim, perihal..."
                   value="{{ request('search') }}" style="width:260px;">

            <select name="year" class="form-control" style="width:130px;">
                <option value="">Semua Tahun</option>
                @foreach($years as $y)
                    <option value="{{ $y }}" @selected(request('year') == $y)>{{ $y }}</option>
                @endforeach
            </select>

            @if($letterTypes->isNotEmpty())
            <select name="letter_type" class="form-control" style="width:160px;">
                <option value="">Semua Jenis</option>
                @foreach($letterTypes as $lt)
                    <option value="{{ $lt }}" @selected(request('letter_type') == $lt)>{{ $lt }}</option>
                @endforeach
            </select>
            @endif

            <button type="submit" class="btn btn-secondary">Filter</button>
            @if(request()->anyFilled(['search', 'year', 'letter_type']))
                <a href="{{ route('admin.letters.incoming.archive.index') }}" class="btn btn-secondary">Reset</a>
            @endif
        </form>

        {{-- Tabel Arsip --}}
        <div class="desktop-table-view table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>No. Agenda</th>
                        <th>No. Surat</th>
                        <th>Pengirim</th>
                        <th>Perihal</th>
                        <th>Jenis</th>
                        <th>Tgl Terima</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($letters as $letter)
                    <tr>
                        <td>{{ $letter->agenda_number ?? '-' }}</td>
                        <td style="font-weight:500;">{{ $letter->letter_number }}</td>
                        <td>{{ $letter->sender }}</td>
                        <td>{{ $letter->subject }}</td>
                        <td>{{ $letter->letter_type ?? '-' }}</td>
                        <td>{{ $letter->received_date->format('d/m/Y') }}</td>
                        <td>
                            <span style="background:#f3e8ff;color:#7c3aed;border:1px solid #c4b5fd;font-size:11px;padding:3px 8px;border-radius:20px;font-weight:600;display:inline-block;">
                                📁 Diarsipkan
                            </span>
                        </td>
                        <td>
                            <div style="display:flex; gap:6px; flex-wrap:wrap;">
                                {{-- Detail --}}
                                <a href="{{ route('admin.letters.incoming.show', $letter) }}" class="btn btn-secondary btn-sm">Detail</a>

                                {{-- Lampiran --}}
                                @if($letter->file_path)
                                    <a href="{{ route('file.serve', $letter->file_path) }}" target="_blank" class="btn btn-sm" style="background:#eff6ff;color:#1d4ed8;border:1px solid #93c5fd;">
                                        📎 Lampiran
                                    </a>
                                @endif

                                {{-- Kembalikan dari Arsip --}}
                                <form action="{{ route('admin.letters.incoming.unarchive', $letter) }}" method="POST" class="form-unarchive-archive">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="btn btn-sm" style="background:#ecfdf5;color:#065f46;border:1px solid #6ee7b7;" title="Kembalikan dari arsip">
                                        ↩ Kembalikan
                                    </button>
                                </form>

                                {{-- Hapus --}}
                                <form action="{{ route('admin.letters.incoming.destroy', $letter) }}" method="POST" class="form-delete-archive">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" title="Hapus surat ini">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center" style="padding:40px; color:#64748b;">
                            <div style="display:flex;flex-direction:column;align-items:center;gap:8px;">
                                <svg viewBox="0 0 24 24" style="width:40px;height:40px;stroke:#94a3b8;fill:none;stroke-width:1.5;"><path d="M21 8v13H3V8"/><path d="M1 3h22v5H1z"/><line x1="10" y1="12" x2="14" y2="12"/></svg>
                                <span>Tidak ada surat yang diarsipkan.</span>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Mobile Card Layout --}}
        <div class="mobile-card-list">
            @forelse($letters as $letter)
                <div class="mobile-data-card">
                    <div class="mobile-card-header">
                        <div>
                            <div class="mobile-card-title">{{ $letter->subject }}</div>
                            <div style="font-size:12px;color:var(--text-secondary);margin-top:2px;">{{ $letter->letter_number }}</div>
                        </div>
                        <div>
                            <span style="background:#f3e8ff;color:#7c3aed;border:1px solid #c4b5fd;font-size:11px;padding:3px 8px;border-radius:20px;font-weight:600;display:inline-block;">
                                📁 Diarsipkan
                            </span>
                        </div>
                    </div>
                    <div class="mobile-card-body">
                        <div class="mobile-card-row">
                            <span class="mobile-card-label">Pengirim</span>
                            <span class="mobile-card-value" style="font-weight:600;">{{ $letter->sender }}</span>
                        </div>
                        <div class="mobile-card-row">
                            <span class="mobile-card-label">No. Agenda</span>
                            <span class="mobile-card-value">{{ $letter->agenda_number ?? '-' }}</span>
                        </div>
                        <div class="mobile-card-row">
                            <span class="mobile-card-label">Jenis Surat</span>
                            <span class="mobile-card-value">{{ $letter->letter_type ?? '-' }}</span>
                        </div>
                        <div class="mobile-card-row">
                            <span class="mobile-card-label">Tgl Diterima</span>
                            <span class="mobile-card-value">{{ $letter->received_date->format('d/m/Y') }}</span>
                        </div>
                    </div>
                    <div class="mobile-card-actions">
                        <a href="{{ route('admin.letters.incoming.show', $letter) }}" class="btn btn-secondary btn-sm" style="flex:1;justify-content:center;">Detail</a>
                        @if($letter->file_path)
                            <a href="{{ route('file.serve', $letter->file_path) }}" target="_blank" class="btn btn-sm" style="background:#eff6ff;color:#1d4ed8;border:1px solid #93c5fd;flex:1;justify-content:center;">
                                📎 Lampiran
                            </a>
                        @endif
                        <form action="{{ route('admin.letters.incoming.unarchive', $letter) }}" method="POST" class="form-unarchive-archive" style="display:inline-flex;">
                            @csrf @method('PATCH')
                            <button type="submit" class="btn btn-sm" style="background:#ecfdf5;color:#065f46;border:1px solid #6ee7b7;" title="Kembalikan dari arsip">
                                ↩ Kembalikan
                            </button>
                        </form>
                        <form action="{{ route('admin.letters.incoming.destroy', $letter) }}" method="POST" class="form-delete-archive" style="display:inline-flex;">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" title="Hapus surat ini">Hapus</button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="mobile-card-empty">
                    Tidak ada surat yang diarsipkan.
                </div>
            @endforelse
        </div>
        <div style="margin-top:20px;">{{ $letters->links() }}</div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Konfirmasi Kembalikan dari halaman arsip
    document.querySelectorAll('.form-unarchive-archive').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            if (confirm('Kembalikan surat ini dari arsip?\n\nStatus surat akan dikembalikan ke kondisi sebelum diarsipkan dan surat tidak akan muncul lagi di halaman Arsip Surat.')) {
                form.submit();
            }
        });
    });

    // Konfirmasi Hapus dari halaman arsip
    document.querySelectorAll('.form-delete-archive').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            if (confirm('Apakah Anda yakin ingin menghapus surat ini?\n\nData yang dihapus tidak dapat ditampilkan kembali, termasuk dari halaman Arsip Surat.')) {
                form.submit();
            }
        });
    });
});
</script>
@endsection

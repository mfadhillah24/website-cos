@extends('layouts.admin')

@section('title', 'Data Anggota')
@section('page_title', 'Data Anggota')
@section('breadcrumb', 'Anggota / Daftar')

@section('content')
<div class="card">
    <div class="card-header" style="flex-wrap:wrap; gap:12px;">
        <h2 class="card-title">Daftar Anggota</h2>
        <div style="display:flex; align-items:center; gap:12px; flex-wrap:wrap; width:100%; justify-content:space-between;">
            <form method="GET" style="display:flex; align-items:center; gap:8px; flex-wrap:wrap; flex:1 1 auto;">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama / email..." class="form-control" style="flex:1 1 160px; min-width:130px; max-width:220px;">
                <select name="status" class="form-control" style="flex:1 1 130px; min-width:120px; max-width:160px;">
                    <option value="">Semua Status</option>
                    @foreach ($statuses as $st)
                        <option value="{{ $st->id }}" {{ request('status') == $st->id ? 'selected' : '' }}>{{ $st->name }}</option>
                    @endforeach
                </select>
                <select name="division" class="form-control" style="flex:1 1 130px; min-width:120px; max-width:160px;">
                    <option value="">Semua Bidang</option>
                    @foreach ($divisions as $div)
                        <option value="{{ $div->id }}" {{ request('division') == $div->id ? 'selected' : '' }}>{{ $div->name }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-secondary">Filter</button>
                @if(request()->hasAny(['search','status','division']))
                    <a href="{{ route('admin.members.index') }}" class="btn btn-secondary">Reset</a>
                @endif
            </form>
            <a href="{{ route('admin.members.create') }}" class="btn btn-primary" style="white-space:nowrap;">Tambah Anggota</a>
        </div>
    </div>

    <div class="desktop-table-view table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Nama & Bidang COS</th>
                    <th>NTA</th>
                    <th>Status</th>
                    <th>Kontak</th>
                    <th>Akun User</th>
                    <th style="text-align:right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($members as $member)
                    <tr>
                        <td>
                            <div class="font-semibold">{{ $member->name }}</div>
                            <div class="text-xs text-muted mt-1">{{ $member->primaryDivision->division->name ?? 'Tanpa Bidang COS' }} • Angkt. {{ $member->angkatan ?? '-' }}</div>
                            @if($member->is_founder)
                                <div class="mt-1"><span class="badge badge-yellow">Pendiri</span></div>
                            @endif
                        </td>
                        <td>
                            @if($member->nta)
                                <span style="font-family: monospace; font-size: 11px; font-weight: 600; color: var(--navy-800); background: var(--gray-50); border: 1px solid var(--gray-200); padding: 3px 7px; border-radius: 6px; display: inline-block;">{{ $member->nta }}</span>
                            @else
                                <span class="text-xs text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge badge-gray">{{ $member->status->name }}</span>
                        </td>
                        <td class="text-xs text-muted">
                            <div>{{ $member->email ?? '-' }}</div>
                            <div class="mt-1">{{ $member->phone ?? '-' }}</div>
                        </td>
                        <td>
                            @if ($member->user)
                                <span class="badge badge-blue">Terkait</span>
                                <div class="text-xs text-muted mt-1">{{ $member->user->email }}</div>
                            @else
                                <span class="text-xs text-muted">Tidak Terkait</span>
                            @endif
                        </td>
                        <td>
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('admin.members.show', $member) }}" class="btn btn-secondary btn-sm">Detail</a>
                                <a href="{{ route('admin.members.edit', $member) }}" class="btn btn-secondary btn-sm">Edit</a>
                                <form method="POST" action="{{ route('admin.members.destroy', $member) }}" style="display:inline;">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Hapus anggota {{ $member->name }}?')">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align:center; padding:40px;" class="text-muted">Belum ada data anggota.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Mobile Card List --}}
    <div class="mobile-card-list">
        @forelse ($members as $member)
            <div class="mobile-data-card">
                <div class="mobile-card-header">
                    <div>
                        <div class="mobile-card-title">{{ $member->name }}</div>
                        <div style="font-size:12px; color:var(--text-secondary); margin-top:2px;">
                            {{ $member->primaryDivision->division->name ?? 'Tanpa Bidang COS' }} • Angkt. {{ $member->angkatan ?? '-' }}
                        </div>
                        @if($member->is_founder)
                            <div style="margin-top:4px;"><span class="badge badge-yellow" style="font-size:10.5px;">🏆 Pendiri</span></div>
                        @endif
                    </div>
                    <div>
                        <span class="badge badge-gray">{{ $member->status->name }}</span>
                    </div>
                </div>

                <div class="mobile-card-body">
                    @if($member->nta)
                    <div class="mobile-card-row">
                        <span class="mobile-card-label">NTA</span>
                        <span class="mobile-card-value">
                            <span style="font-family: monospace; font-size: 11px; font-weight: 600; color: var(--navy-800); background: var(--gray-50); border: 1px solid var(--gray-200); padding: 2px 6px; border-radius: 4px;">{{ $member->nta }}</span>
                        </span>
                    </div>
                    @endif
                    <div class="mobile-card-row">
                        <span class="mobile-card-label">Kontak</span>
                        <span class="mobile-card-value" style="font-size:12px;">{{ $member->phone ?? $member->email ?? '-' }}</span>
                    </div>
                    <div class="mobile-card-row">
                        <span class="mobile-card-label">Akun Sistem</span>
                        <span class="mobile-card-value">
                            @if ($member->user)
                                <span class="badge badge-blue" style="font-size:11px;">Terkait</span>
                            @else
                                <span class="text-muted" style="font-size:11px;">Tidak Terkait</span>
                            @endif
                        </span>
                    </div>
                </div>

                <div class="mobile-card-actions">
                    <a href="{{ route('admin.members.show', $member) }}" class="btn btn-secondary btn-sm">Detail</a>
                    <a href="{{ route('admin.members.edit', $member) }}" class="btn btn-secondary btn-sm">Edit</a>
                    <form method="POST" action="{{ route('admin.members.destroy', $member) }}">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Hapus anggota {{ $member->name }}?')">Hapus</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="mobile-card-empty">Belum ada data anggota.</div>
        @endforelse
    </div>

    @if ($members->hasPages())
        <div class="card-footer">
            <div class="pagination">{{ $members->links('pagination::simple-bootstrap-4') }}</div>
        </div>
    @endif
</div>
@endsection

@extends('layouts.admin')

@section('title', 'Agenda Organisasi')
@section('page_title', 'Agenda Organisasi')

@section('content')
<div class="card">
    <div class="card-header">
        <h2 class="card-title">Daftar Agenda Organisasi</h2>
        <a href="{{ route('admin.agendas.create') }}" class="btn btn-primary">Tambah Baru</a>
    </div>

    <div class="desktop-table-view table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Judul</th>
                    <th>Tipe</th>
                    <th>Tanggal</th>
                    <th>Waktu</th>
                    <th>Status</th>
                    <th style="text-align:right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($agendas as $agenda)
                    <tr>
                        <td>{{ $agenda->title }}</td>
                        <td>{{ $agenda->type }}</td>
                        <td>{{ $agenda->agenda_date }}</td>
                        <td>{{ $agenda->start_time }}</td>
                        <td>{{ $agenda->status }}</td>
                        
                        <td style="text-align:right">
                            <a href="{{ route('admin.agendas.show', $agenda) }}" class="btn btn-secondary btn-sm">Lihat</a>
                            <a href="{{ route('admin.agendas.edit', $agenda) }}" class="btn btn-secondary btn-sm">Edit</a>
                            <form method="POST" action="{{ route('admin.agendas.destroy', $agenda) }}" style="display:inline;">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" style="text-align:center; padding:20px;">Belum ada data.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Mobile Card List --}}
    <div class="mobile-card-list">
        @forelse ($agendas as $agenda)
            <div class="mobile-data-card">
                <div class="mobile-card-header">
                    <div>
                        <div class="mobile-card-title">{{ $agenda->title }}</div>
                        @if($agenda->type)
                            <div style="font-size:12px; color:var(--text-secondary); margin-top:2px;">Tipe: {{ $agenda->type }}</div>
                        @endif
                    </div>
                    <div>
                        <span class="badge badge-blue">{{ ucfirst($agenda->status) }}</span>
                    </div>
                </div>
                <div class="mobile-card-body">
                    <div class="mobile-card-row">
                        <span class="mobile-card-label">Tanggal</span>
                        <span class="mobile-card-value">{{ $agenda->agenda_date }}</span>
                    </div>
                    @if($agenda->start_time)
                    <div class="mobile-card-row">
                        <span class="mobile-card-label">Waktu</span>
                        <span class="mobile-card-value">{{ $agenda->start_time }}</span>
                    </div>
                    @endif
                </div>
                <div class="mobile-card-actions">
                    <a href="{{ route('admin.agendas.show', $agenda) }}" class="btn btn-secondary btn-sm">Lihat</a>
                    <a href="{{ route('admin.agendas.edit', $agenda) }}" class="btn btn-secondary btn-sm">Edit</a>
                    <form method="POST" action="{{ route('admin.agendas.destroy', $agenda) }}">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="mobile-card-empty">Belum ada data agenda.</div>
        @endforelse
    </div>
</div>
@endsection
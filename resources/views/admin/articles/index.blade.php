@extends('layouts.admin')

@section('title', 'Artikel & Berita')
@section('page_title', 'Artikel & Berita')
@section('breadcrumb', 'Publikasi / Artikel')

@section('content')
<div class="card">
    <div class="card-header" style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;">
        <h2 class="card-title">Daftar Artikel</h2>
        @can('manage_news')
        <a href="{{ route('admin.articles.create') }}" class="btn btn-primary">
            <svg viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Tulis Artikel
        </a>
        @endcan
    </div>

    {{-- Desktop Table View (Hidden on mobile < 768px) --}}
    <div class="table-wrap hidden md:block">
        <table>
            <thead>
                <tr>
                    <th style="min-width: 260px;">Judul Artikel</th>
                    <th>Kategori</th>
                    <th>Status</th>
                    <th>Tanggal Publikasi</th>
                    <th style="text-align:right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($articles as $article)
                    <tr>
                        <td>
                            <div class="font-semibold text-gray-900">{{ Str::limit($article->title, 60) }}</div>
                            <div class="text-xs text-muted" style="margin-top: 3px;">Oleh: {{ $article->author->name ?? 'Sistem' }}</div>
                        </td>
                        <td>
                            <span class="badge badge-gray">{{ $article->category->name }}</span>
                        </td>
                        <td>
                            @if($article->status === 'published')
                                <span class="badge badge-green">Dipublikasi</span>
                            @else
                                <span class="badge badge-gray">Draft</span>
                            @endif
                        </td>
                        <td>
                            <div class="text-sm">
                                {{ $article->published_at ? $article->published_at->format('d M Y, H:i') : '-' }}
                            </div>
                        </td>
                        <td>
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('admin.articles.show', $article) }}" class="btn btn-secondary btn-sm">Lihat</a>
                                @can('manage_news')
                                <a href="{{ route('admin.articles.edit', $article) }}" class="btn btn-secondary btn-sm">Edit</a>
                                <form method="POST" action="{{ route('admin.articles.destroy', $article) }}" style="display:inline;">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm"
                                        onclick="return confirm('Hapus artikel ini?')">Hapus</button>
                                </form>
                                @endcan
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align:center; padding:40px;" class="text-muted">
                            Belum ada artikel.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Mobile Card View (Visible on mobile < 768px) --}}
    <div class="block md:hidden">
        @forelse ($articles as $article)
            <div style="padding: 16px; border-bottom: 1px solid var(--border-color); display: flex; flex-direction: column; gap: 10px;">
                {{-- Badges row --}}
                <div style="display: flex; align-items: center; justify-content: space-between; gap: 8px;">
                    <span class="badge badge-gray" style="font-size: 11px;">{{ $article->category->name }}</span>
                    @if($article->status === 'published')
                        <span class="badge badge-green" style="font-size: 11px;">Dipublikasi</span>
                    @else
                        <span class="badge badge-gray" style="font-size: 11px;">Draft</span>
                    @endif
                </div>

                {{-- Title & Author --}}
                <div>
                    <h3 style="font-size: 14.5px; font-weight: 600; color: var(--text-primary); line-height: 1.4; margin-bottom: 4px;">
                        {{ $article->title }}
                    </h3>
                    <div style="font-size: 12px; color: var(--text-secondary); display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
                        <span>👤 {{ $article->author->name ?? 'Sistem' }}</span>
                        <span>📅 {{ $article->published_at ? $article->published_at->format('d M Y, H:i') : 'Draft' }}</span>
                    </div>
                </div>

                {{-- Action buttons --}}
                <div style="display: flex; gap: 8px; align-items: center; margin-top: 4px; padding-top: 10px; border-top: 1px dashed var(--gray-200);">
                    <a href="{{ route('admin.articles.show', $article) }}" class="btn btn-secondary btn-sm" style="flex: 1; justify-content: center;">
                        Lihat
                    </a>
                    @can('manage_news')
                    <a href="{{ route('admin.articles.edit', $article) }}" class="btn btn-secondary btn-sm" style="flex: 1; justify-content: center;">
                        Edit
                    </a>
                    <form method="POST" action="{{ route('admin.articles.destroy', $article) }}" style="flex: 1; margin: 0;">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" style="width: 100%; justify-content: center;"
                            onclick="return confirm('Hapus artikel ini?')">Hapus</button>
                    </form>
                    @endcan
                </div>
            </div>
        @empty
            <div style="text-align: center; padding: 36px 16px; color: var(--text-secondary); font-size: 13px;">
                Belum ada artikel.
            </div>
        @endforelse
    </div>
</div>
@endsection

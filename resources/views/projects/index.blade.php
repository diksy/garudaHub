@extends('layouts.app')

@section('title', 'Daftar Proyek')

@section('content')
<div class="card">
    <h1>Daftar Proyek IT</h1>
    <form class="search" method="GET" action="{{ route('home') }}">
        <input type="text" name="q" placeholder="Cari judul proyek atau kategori..." value="{{ $search }}">
        <button type="submit">Cari</button>
    </form>
    @if($search !== '')
        <p class="muted" style="margin-top: 10px;">
            Hasil pencarian untuk: <b>{{ $search }}</b> ({{ $projects->total() }} proyek ditemukan)
            <a href="{{ route('home') }}" style="margin-left: 8px;">[Reset]</a>
        </p>
    @endif
</div>

@forelse($projects as $p)
    <div class="card">
        <h2>
            <a href="{{ route('projects.show', $p->id) }}">{{ $p->judul }}</a>
            <span class="badge {{ $p->status === 'terbuka' ? 'open' : 'closed' }}">{{ $p->status }}</span>
        </h2>
        <p class="muted">
            Kategori: <b>{{ $p->kategori }}</b> |
            Klien: <b>{{ $p->client->name }}</b> |
            Budget: Rp {{ number_format($p->budget_min, 0, ',', '.') }} - Rp {{ number_format($p->budget_max, 0, ',', '.') }} |
            Batas: {{ $p->batas_lelang->format('d M Y') }} |
            <b>{{ $p->bids_count }} penawaran</b>
        </p>
        <p>{{ \Illuminate\Support\Str::limit($p->deskripsi, 160) }}</p>
    </div>
@empty
    <div class="card">
        <p>Belum ada proyek yang cocok atau tersedia saat ini.</p>
    </div>
@endforelse

<div style="margin-top: 16px;">
    {{ $projects->links() }}
</div>
@endsection

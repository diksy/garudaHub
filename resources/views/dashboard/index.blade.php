@extends('layouts.app')

@section('title', 'Dasbor')

@section('content')
@if($user->role === 'klien')
    <div class="card">
        <h1>Proyek Saya</h1>
        <p>
            <a class="btn" href="{{ route('projects.create') }}">+ Pasang Proyek Baru</a>
        </p>

        @if($projects->isEmpty())
            <p class="muted">Anda belum memiliki proyek yang dipasang.</p>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Judul Proyek</th>
                        <th>Kategori</th>
                        <th>Status</th>
                        <th>Batas Waktu</th>
                        <th>Jumlah Penawaran</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($projects as $p)
                        <tr>
                            <td>
                                <a href="{{ route('projects.show', $p->id) }}"><b>{{ $p->judul }}</b></a>
                            </td>
                            <td>{{ $p->kategori }}</td>
                            <td>
                                <span class="badge {{ $p->status === 'terbuka' ? 'open' : 'closed' }}">{{ $p->status }}</span>
                            </td>
                            <td>{{ $p->batas_lelang->format('d M Y') }}</td>
                            <td>{{ $p->bids_count }} penawaran</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@elseif($user->role === 'developer')
    <div class="card">
        <h1>Penawaran Saya</h1>
        <p class="muted">Berikut adalah daftar penawaran lelang yang telah Anda ajukan.</p>

        @if($bids->isEmpty())
            <p class="muted">Anda belum mengajukan penawaran apa pun. <a href="{{ route('home') }}">Jelajahi proyek</a> sekarang.</p>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Proyek</th>
                        <th>Harga Tawaran</th>
                        <th>Estimasi Durasi</th>
                        <th>Hasil Lelang</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($bids as $b)
                        <tr>
                            <td>
                                <a href="{{ route('projects.show', $b->project_id) }}"><b>{{ $b->project->judul }}</b></a>
                            </td>
                            <td>Rp {{ number_format($b->harga, 0, ',', '.') }}</td>
                            <td>{{ $b->durasi }} hari</td>
                            <td>
                                @if($b->is_winner)
                                    <span class="badge win">Pemenang</span>
                                @elseif($b->project->status === 'terbuka')
                                    <span class="badge open">Menunggu</span>
                                @else
                                    <span class="badge closed">Tidak Terpilih</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endif
@endsection

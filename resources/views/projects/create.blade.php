@extends('layouts.app')

@section('title', 'Pasang Proyek Baru')

@section('content')
<div class="card">
    <h1>Pasang Proyek IT Baru</h1>
    <form method="POST" action="{{ route('projects.store') }}">
        @csrf
        <label for="judul">Judul Proyek</label>
        <input type="text" id="judul" name="judul" value="{{ old('judul') }}" placeholder="Contoh: Sistem Informasi Manajemen Rumah Sakit" required autofocus>

        <label for="deskripsi">Deskripsi Kebutuhan</label>
        <textarea id="deskripsi" name="deskripsi" placeholder="Tuliskan spesifikasi teknis, fitur utama, dan kriteria penyelesaian..." required>{{ old('deskripsi') }}</textarea>

        <label for="kategori">Kategori</label>
        <input type="text" id="kategori" name="kategori" value="{{ old('kategori') }}" placeholder="Contoh: Web, Mobile, Data, AI, Desain..." required>

        <div class="row">
            <div>
                <label for="budget_min">Budget Minimum (Rp)</label>
                <input type="number" id="budget_min" name="budget_min" min="0" value="{{ old('budget_min', 0) }}" required>
            </div>
            <div>
                <label for="budget_max">Budget Maksimum (Rp)</label>
                <input type="number" id="budget_max" name="budget_max" min="0" value="{{ old('budget_max', 0) }}" required>
            </div>
            <div>
                <label for="batas_lelang">Batas Waktu Lelang</label>
                <input type="date" id="batas_lelang" name="batas_lelang" value="{{ old('batas_lelang') }}" required>
            </div>
        </div>

        <p style="margin-top: 18px;">
            <button type="submit">Pasang Proyek</button>
            <a href="{{ route('dashboard') }}" class="btn sec" style="margin-left: 8px;">Batal</a>
        </p>
    </form>
</div>
@endsection

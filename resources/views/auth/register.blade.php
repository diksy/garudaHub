@extends('layouts.app')

@section('title', 'Daftar Akun')

@section('content')
<div class="card" style="max-width:480px; margin:auto;">
    <h1>Daftar Akun Baru</h1>
    <form method="POST" action="{{ route('register') }}">
        @csrf
        <label for="name">Nama Lengkap</label>
        <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" required>

        <label for="password">Password (minimal 6 karakter)</label>
        <input type="password" id="password" name="password" required>

        <label for="role">Daftar sebagai</label>
        <select id="role" name="role" required>
            <option value="klien" {{ old('role') === 'klien' ? 'selected' : '' }}>Klien (Pemasang Proyek)</option>
            <option value="developer" {{ old('role') === 'developer' ? 'selected' : '' }}>Developer (Penawar Proyek)</option>
        </select>

        <p style="margin-top: 18px;">
            <button type="submit">Daftar</button>
            <span style="margin-left: 10px;">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></span>
        </p>
    </form>
</div>
@endsection

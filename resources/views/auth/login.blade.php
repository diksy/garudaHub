@extends('layouts.app')

@section('title', 'Masuk')

@section('content')
<div class="card" style="max-width:480px; margin:auto;">
    <h1>Masuk ke Akun</h1>
    <form method="POST" action="{{ route('login') }}">
        @csrf
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>

        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>

        <p style="margin-top: 18px;">
            <button type="submit">Masuk</button>
            <span style="margin-left: 10px;">Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a></span>
        </p>
    </form>
</div>
@endsection

@extends('layouts.app')

@section('title', 'Admin Panel')

@section('content')
<div class="card">
    <h1>Manajemen Pengguna</h1>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Peran</th>
                <th>Terdaftar</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $u)
                <tr>
                    <td>{{ $u->id }}</td>
                    <td><b>{{ $u->name }}</b></td>
                    <td>{{ $u->email }}</td>
                    <td>
                        @if($u->id === auth()->id())
                            <span class="badge {{ $u->role === 'admin' ? 'win' : ($u->role === 'klien' ? 'open' : 'closed') }}">{{ $u->role }}</span>
                        @else
                            <form method="POST" action="{{ route('admin.user.role', $u->id) }}" class="inline">
                                @csrf
                                @method('PATCH')
                                <select name="role" onchange="this.form.submit()">
                                    <option value="klien" {{ $u->role === 'klien' ? 'selected' : '' }}>klien</option>
                                    <option value="developer" {{ $u->role === 'developer' ? 'selected' : '' }}>developer</option>
                                    <option value="admin" {{ $u->role === 'admin' ? 'selected' : '' }}>admin</option>
                                </select>
                            </form>
                        @endif
                    </td>
                    <td>{{ $u->created_at->format('d/m/Y') }}</td>
                    <td>
                        @if($u->id !== auth()->id())
                            <form method="POST" action="{{ route('admin.user.destroy', $u->id) }}" class="inline" onsubmit="return confirm('Hapus pengguna ini beserta semua data proyek/tawarannya?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="sm danger">Hapus</button>
                            </form>
                        @else
                            <span class="muted">(Akun Anda)</span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="card">
    <h1>Manajemen Proyek</h1>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Judul Proyek</th>
                <th>Klien</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($projects as $p)
                <tr>
                    <td>{{ $p->id }}</td>
                    <td>
                        <a href="{{ route('projects.show', $p->id) }}"><b>{{ $p->judul }}</b></a>
                    </td>
                    <td>{{ $p->client->name }}</td>
                    <td>
                        <span class="badge {{ $p->status === 'terbuka' ? 'open' : 'closed' }}">{{ $p->status }}</span>
                    </td>
                    <td>
                        <form method="POST" action="{{ route('admin.project.destroy', $p->id) }}" class="inline" onsubmit="return confirm('Hapus proyek ini beserta penawarannya?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="sm danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection

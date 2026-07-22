@extends('layouts.app')

@section('title', 'Daftar Post')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Daftar Post</h1>
    <a href="{{ route('posts.create') }}" class="btn btn-primary">Tambah Post</a>
</div>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>No</th>
            <th>Judul</th>
            <th>Status</th>
            <th>Tanggal</th>
            <th width="240">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($posts as $post)
            <tr>
                <td>{{ $loop->iteration + ($posts->currentPage() - 1) * $posts->perPage() }}</td>
                <td>{{ $post->title }}</td>
                <td><span class="badge bg-{{ $post->status === 'published' ? 'success' : 'secondary' }}">{{ $post->status }}</span></td>
                <td>{{ $post->created_at->format('d-m-Y H:i') }}</td>
                <td>
                    <a href="{{ route('posts.show', $post) }}" class="btn btn-sm btn-info">Lihat</a>
                    <a href="{{ route('posts.edit', $post) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('posts.destroy', $post) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus post ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5" class="text-center">Belum ada data post.</td>
            </tr>
        @endforelse
    </tbody>
</table>

{{ $posts->links() }}
@endsection

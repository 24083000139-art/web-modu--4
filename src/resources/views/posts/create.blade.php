@extends('layouts.app')

@section('title', 'Tambah Post')

@section('content')
<h1>Tambah Post</h1>

<form method="POST" action="{{ route('posts.store') }}">
    @csrf
    <div class="mb-3">
        <label class="form-label">Judul</label>
        <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Isi</label>
        <textarea name="body" class="form-control" rows="8" required>{{ old('body') }}</textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">Status</label>
        <select name="status" class="form-select" required>
            <option value="draft" @selected(old('status') === 'draft')>Draft</option>
            <option value="published" @selected(old('status') === 'published')>Published</option>
        </select>
    </div>

    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="{{ route('posts.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection

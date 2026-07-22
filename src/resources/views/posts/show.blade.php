@extends('layouts.app')

@section('title', $post->title)

@section('content')
<article>
    <h1>{{ $post->title }}</h1>
    <p class="text-muted">Status: {{ $post->status }} | Dibuat: {{ $post->created_at->format('d-m-Y H:i') }}</p>
    <div class="card mb-3">
        <div class="card-body">
            {!! nl2br(e($post->body)) !!}
        </div>
    </div>
    <a href="{{ route('posts.index') }}" class="btn btn-secondary">Kembali</a>
</article>
@endsection

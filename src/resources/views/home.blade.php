@extends('layouts.app')

@section('title', 'Home')

@section('content')
<div class="p-5 bg-light rounded">
    <h1>Halo, {{ $nama }}</h1>
    <p class="lead">Aplikasi ini dibuat dengan Laravel 10, Docker Compose, dan PostgreSQL Neon.tech.</p>
</div>
@endsection

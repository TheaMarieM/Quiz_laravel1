@extends('layouts.app')
@section('title','Edit Movie')

@section('content')
<div class="card">
  <div class="card-body">
    <h5 class="card-title">Edit: {{ $movie->title }}</h5>

    @if($errors->any())
      <div class="alert alert-danger">
        <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
      </div>
    @endif

    <form action="{{ route('movies.update', $movie) }}" method="POST">
      @csrf @method('PUT')
      <div class="mb-3">
        <label class="form-label">Title</label>
        <input type="text" name="title" class="form-control" required maxlength="255" value="{{ old('title', $movie->title) }}">
      </div>

      <div class="mb-3">
        <label class="form-label">Poster URL</label>
        <input type="url" name="poster_url" class="form-control" value="{{ old('poster_url', $movie->poster_url) }}">
      </div>

      <div class="mb-3">
        <label class="form-label">Genre</label>
        <input type="text" name="genre" class="form-control" value="{{ old('genre', $movie->genre) }}">
      </div>

      <div class="mb-3">
        <label class="form-label">Release Year</label>
        <input type="number" name="release_year" class="form-control" min="1888" max="{{ date('Y') }}" value="{{ old('release_year', $movie->release_year) }}">
      </div>

      <button class="btn btn-primary">Update movie</button>
    </form>
  </div>
</div>
@endsection

@extends('layouts.app')
@section('title','Add Movie')

@section('content')
<div class="card">
  <div class="card-body">
    <h5 class="card-title">Add New Movie</h5>

    @if($errors->any())
      <div class="alert alert-danger">
        <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
      </div>
    @endif

    <form action="{{ route('movies.store') }}" method="POST">
      @csrf
      <div class="mb-3">
        <label class="form-label">Title</label>
        <input type="text" name="title" class="form-control" required maxlength="255" value="{{ old('title') }}">
      </div>

      <div class="mb-3">
        <label class="form-label">Poster URL (optional)</label>
        <input type="url" name="poster_url" class="form-control" value="{{ old('poster_url') }}">
      </div>

      <div class="mb-3">
        <label class="form-label">Genre</label>
        <input type="text" name="genre" class="form-control" value="{{ old('genre') }}">
      </div>

      <div class="mb-3">
        <label class="form-label">Release Year</label>
        <input type="number" name="release_year" class="form-control" min="1888" max="{{ date('Y') }}" value="{{ old('release_year') }}">
      </div>

      <button class="btn btn-success">Save movie</button>
    </form>
  </div>
</div>
@endsection

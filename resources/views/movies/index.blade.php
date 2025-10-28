@extends('layouts.app')
@section('title', 'Movies')

@section('content')
<div class="mb-3">
  <form method="GET" class="row g-2">
    <div class="col-md-4">
      <input type="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search by title">
    </div>
    <div class="col-md-3">
      <select name="genre" class="form-select">
        <option value="">All genres</option>
        @foreach($genres as $g)
          <option value="{{ $g }}" @selected(request('genre') == $g)>{{ $g }}</option>
        @endforeach
      </select>
    </div>
    <div class="col-md-3">
      <select name="sort" class="form-select">
        <option value="newest" @selected(request('sort') == 'newest')>Newest</option>
        <option value="oldest" @selected(request('sort') == 'oldest')>Oldest</option>
        <option value="highest" @selected(request('sort') == 'highest')>Top Rated</option>
        <option value="lowest" @selected(request('sort') == 'lowest')>Lowest Rated</option>
      </select>
    </div>
    <div class="col-md-2">
      <button class="btn btn-primary w-100">Apply</button>
    </div>
  </form>
</div>

<div class="row">
  @foreach($movies as $movie)
    <div class="col-md-4 mb-4">
      <div class="card h-100 shadow border-0 position-relative overflow-hidden rounded-4">

        {{-- ✅ Rating badge (top-right) --}}
        @php $avg = $movie->averageRating(); @endphp
        <div class="position-absolute top-0 end-0 m-2">
          <span class="badge bg-success rounded-pill px-3 py-2">
            {{ $avg ? round($avg * 20) . '%' : '0%' }}
          </span>
        </div>

        {{-- ✅ Movie poster --}}
        @if($movie->poster_url)
          <img src="{{ $movie->poster_url }}" class="card-img-top" alt="{{ $movie->title }}" style="height: 350px; object-fit: cover;">
        @endif

        <div class="card-body text-center">
          <h5 class="fw-bold">{{ $movie->title }}</h5>
          <p class="text-muted small mb-2">{{ $movie->release_year ?? '—' }} • {{ $movie->genre ?? '—' }}</p>

          {{-- ✅ Star rating --}}
          <div class="mb-2">
            @for($i = 1; $i <= 5; $i++)
              @if($avg && $i <= floor($avg))
                <span class="text-warning fs-5">★</span>
              @else
                <span class="text-secondary fs-5">★</span>
              @endif
            @endfor
            <small class="text-muted ms-1">{{ $avg ? number_format($avg, 1) : 'No ratings' }}</small>
          </div>

          {{-- ✅ Buttons --}}
          <div class="d-flex justify-content-center gap-2 mt-3">
            <a href="{{ route('movies.show', $movie) }}" class="btn btn-outline-primary btn-sm px-3">View</a>
            <a href="{{ route('movies.edit', $movie) }}" class="btn btn-outline-warning btn-sm px-3">Edit</a>

            {{-- ✅ Delete button --}}
            <form action="{{ route('movies.destroy', $movie) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this movie?')" style="display:inline;">
              @csrf
              @method('DELETE')
              <button type="submit" class="btn btn-outline-danger btn-sm px-3">Delete</button>
            </form>
          </div>

          <small class="text-muted d-block mt-2">{{ $movie->reviews()->count() }} reviews</small>
        </div>
      </div>
    </div>
  @endforeach
</div>

<div class="d-flex justify-content-center mt-4">
  {{ $movies->links() }}
</div>
@endsection

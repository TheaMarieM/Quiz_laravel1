@extends('layouts.app')
@section('title', $movie->title)

@section('content')
<div class="row">
  <div class="col-md-8">
    <div class="card mb-3">
      @if($movie->poster_url)
        <img src="{{ $movie->poster_url }}" class="poster-thumb card-img-top" alt="{{ $movie->title }}">
      @endif
      <div class="card-body">
        <h3>{{ $movie->title }}</h3>
        <p class="text-muted">{{ $movie->genre ?? '—' }} • {{ $movie->release_year ?? '—' }}</p>

        <div class="mb-2">
          @php $avg = $movie->averageRating(); @endphp
          @for($i=1;$i<=5;$i++)
            <span class="{{ ($avg !== null && $i <= round($avg)) ? 'star' : 'star-empty' }}">★</span>
          @endfor
          <small class="text-muted ms-2">{{ $avg !== null ? $avg : 'No ratings' }}</small>
        </div>

        <div class="mb-3">
          <a href="{{ route('movies.edit', $movie) }}" class="btn btn-warning btn-sm">Edit</a>

          <form action="{{ route('movies.destroy', $movie) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete movie?');">
            @csrf @method('DELETE')
            <button class="btn btn-danger btn-sm">Delete</button>
          </form>
        </div>
      </div>
    </div>

    <h5>Reviews ({{ $movie->reviews->count() }})</h5>

    @foreach($movie->reviews as $review)
      <div class="border rounded p-3 mb-2">
        <div class="d-flex justify-content-between">
          <div>
            @for($i=1;$i<=5;$i++)
              <span class="{{ $i <= $review->rating ? 'star' : 'star-empty' }}">★</span>
            @endfor
            <small class="text-muted ms-2">{{ $review->created_at->diffForHumans() }}</small>
          </div>

          <div>
            <a href="{{ route('movies.reviews.edit', [$movie,$review]) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
            <form action="{{ route('movies.reviews.destroy', [$movie,$review]) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete review?');">
              @csrf @method('DELETE')
              <button class="btn btn-sm btn-outline-danger">Delete</button>
            </form>
          </div>
        </div>

        <p class="mt-2 mb-0">{{ $review->content }}</p>
      </div>
    @endforeach

  </div>

  <div class="col-md-4">
    <div class="card p-3">
      <h5 class="card-title">Add Review</h5>

      @if($errors->any())
        <div class="alert alert-danger">
          <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
      @endif

      <form action="{{ route('movies.reviews.store', $movie) }}" method="POST" id="reviewForm">
        @csrf
        <div class="mb-3">
          <label class="form-label">Rating</label>
          <select name="rating" class="form-select" required>
            <option value="">Choose rating</option>
            @for($i=1;$i<=5;$i++) <option value="{{ $i }}">{{ $i }}</option> @endfor
          </select>
        </div>

        <div class="mb-3">
          <label class="form-label">Review</label>
          <textarea name="content" rows="5" maxlength="1000" required class="form-control"></textarea>
          <div class="form-text"><span id="charCount">0</span>/1000</div>
        </div>

        <button class="btn btn-primary">Submit review</button>
      </form>
    </div>
  </div>
</div>

@push('scripts')
<script>
  // live character counter
  const ta = document.querySelector('textarea[name="content"]');
  const c = document.getElementById('charCount');
  if (ta && c) {
    ta.addEventListener('input', () => c.textContent = ta.value.length);
  }
</script>
@endpush
@endsection

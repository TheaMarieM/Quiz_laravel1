@extends('layouts.app')
@section('title','Edit Review')

@section('content')
<div class="card">
  <div class="card-body">
    <h5>Edit review for "{{ $movie->title }}"</h5>

    @if($errors->any())
      <div class="alert alert-danger">
        <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
      </div>
    @endif

    <form action="{{ route('movies.reviews.update', [$movie,$review]) }}" method="POST">
      @csrf @method('PUT')

      <div class="mb-3">
        <label class="form-label">Rating</label>
        <select name="rating" class="form-select" required>
          @for($i=1;$i<=5;$i++)
            <option value="{{ $i }}" @selected($i == old('rating', $review->rating))>{{ $i }}</option>
          @endfor
        </select>
      </div>

      <div class="mb-3">
        <label class="form-label">Review</label>
        <textarea name="content" class="form-control" rows="5" maxlength="1000" required>{{ old('content', $review->content) }}</textarea>
        <div class="form-text"><span id="charCount">0</span>/1000</div>
      </div>

      <button class="btn btn-primary">Update</button>
      <a href="{{ route('movies.show', $movie) }}" class="btn btn-secondary">Cancel</a>
    </form>
  </div>
</div>

@push('scripts')
<script>
  const ta = document.querySelector('textarea[name="content"]');
  const c = document.getElementById('charCount');
  if (ta && c) {
    function updateCount(){ c.textContent = ta.value.length; }
    updateCount();
    ta.addEventListener('input', updateCount);
  }
</script>
@endpush
@endsection

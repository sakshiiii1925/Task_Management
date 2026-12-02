
@extends('layouts.app')

@section('title', 'Edit Comment')

@section('content')

<div class="container mt-4">

    <h2 class="page-title mb-4">Edit Comment</h2>

    <div class="task-card">

        <form action="{{ route('comments.update', $comment->id) }}"
              method="POST">

            @csrf
            @method('PUT')

            <div class="mb-3">

                <label class="form-label">
                    <strong>Comment</strong>
                </label>

                <textarea name="comment"
                          class="form-control"
                          rows="5"
                          maxlength="2000"
                          required>{{ old('comment', $comment->comment) }}</textarea>

                @error('comment')
                    <div class="text-danger mt-1">
                        {{ $message }}
                    </div>
                @enderror

            </div>

            <button type="submit" class="btn btn-orange">
                <i class="bi bi-save me-1"></i>
                Update Comment
            </button>

            <a href="{{ url()->previous() }}"
               class="btn btn-outline-secondary">
                Cancel
            </a>

        </form>

    </div>

</div>

@endsection

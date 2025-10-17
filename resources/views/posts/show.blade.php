@extends('layouts.app')

@section('content')
<div class="container text-white d-flex justify-content-between align-items-start mt-3">
    <div style="flex: 1; padding-right: 20px;">
        <!-- Title + Icon Buttons -->
        <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap text-white py-3">
            <!-- Back icon (left) -->
            <div class="d-flex align-items-center gap-3 flex-shrink-0">
                <a href="{{ route('posts.index') }}" class="text-light" data-bs-toggle="tooltip" title="Back to Posts">
                    <i class="bi bi-arrow-left-circle" style="font-size: 1.6rem;"></i>
                </a>
            </div>

            <!-- Title (center) -->
            <div class="flex-grow-1 text-center px-3">
                <h2 class="mb-0" style="font-family: 'Merienda'; font-size: 2rem; letter-spacing: 1px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                    <strong>{{ $post->title }}</strong>
                </h2>
            </div>

            <!-- Edit / Delete icons (right) -->
            <div class="d-flex align-items-center gap-3 flex-shrink-0">
                <a href="{{ route('posts.edit', $post->id) }}" class="text-warning" data-bs-toggle="tooltip" title="Edit Post">
                    <i class="bi bi-pencil-square" style="font-size: 1.5rem;"></i>
                </a>
                <form action="{{ route('posts.destroy', $post->id) }}" method="POST" class="m-0 p-0 d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn p-0 text-danger border-0 bg-transparent" data-bs-toggle="tooltip" title="Delete Post"
                        onclick="return confirm('Are you sure you want to delete this post?');">
                        <i class="bi bi-trash" style="font-size: 1.5rem;"></i>
                    </button>
                </form>
            </div>
        </div>

        <!-- Post description -->
        <div class="mt-5">
            <p>{!! nl2br(e($post->description)) !!}</p>
        </div>

    </div>

    <!-- Image section -->
    <div class="d-flex flex-column align-items-center justify-content-center text-center" style="min-height: 80vh;">
        <img src="{{ asset('images/'.$post->image) }}" 
            alt="{{ $post->title }}" 
            class="rounded shadow mb-3"
            style="max-width: 500px; height: auto; border: 2px solid white;">
        
        <p class="mt-3 text-light" style="max-width: 700px;"><strong>{!! nl2br(e($post->image_description)) !!}</strong></p>
    </div>
        
</div>
@endsection

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        })
    });
</script>

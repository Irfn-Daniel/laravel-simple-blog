@extends('layouts.app')
 
@section('content')
<div class="container">
    <h1 style="font-family: 'Merienda'; color: white;"> <strong>Create Post</strong></h1>
    <section class="mt-3">
        <form method="post" action="{{ route('posts.store') }}" enctype="multipart/form-data">
            @csrf
 
            <!-- Error messages when data is invalid -->
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
 
            <div class="card p-3 card-glass mb-4">
                <label for="floatingInput">Title</label>
                <input class="form-control" type="text" name="title">
 
                <label for="floatingTextArea">Description</label>
                <textarea class="form-control" name="description" id="floatingTextarea" cols="30" rows="10"></textarea>
 
                <label for="formFile" class="form-label">Add Image</label>
                <input class="form-control" type="file" name="image">

                <label for="floatingInput">Image Description</label>
                <input class="form-control" type="text" name="image_description">
            </div>
 
            <div>
                <button class="btn btn-success"> <i class="bi bi-plus-circle" style="font-size: 1rem;"></i> Save Post</button>
                <a href="{{ route('posts.index') }}" class="btn btn-secondary">  <i class="bi bi-arrow-left-circle" style="font-size: 1rem;"></i> Back</a>
            </div>
            
        </form>
    </section>
</div>
@endsection
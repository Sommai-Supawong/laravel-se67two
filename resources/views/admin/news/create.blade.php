@extends('layouts.app')

@section('content')
    <h2>Add News</h2>

    @if($errors->any())
        <div class="alert error">
            <strong>Error:</strong>
            <ul>
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.news.store') }}" enctype="multipart/form-data">
        @csrf

        <div class="form-row">
            <label for="title">Title</label>
            <input id="title" name="title" value="{{ old('title') }}" required placeholder="News Title">
        </div>

        <div class="form-row">
            <label for="content">Content</label>
            <textarea id="content" name="content" required placeholder="News content here...">{{ old('content') }}</textarea>
        </div>

        <div class="form-row">
            <label for="image">Upload Image</label>
            <input id="image" name="image" type="file" accept="image/*">
        </div>

        <div class="form-row">
            <label for="image_url">Or Enter Image URL</label>
            <input id="image_url" name="image_url" type="url" value="{{ old('image_url') }}" placeholder="https://example.com/image.jpg">
            <small class="form-text">Enter an image URL if you prefer to use an external image instead of uploading</small>
        </div>

        <div class="form-row">
            <label for="link">External Link (Optional)</label>
            <input id="link" name="link" type="url" value="{{ old('link') }}" placeholder="https://example.com">
        </div>

        <div class="form-row">
            <label for="published_at">Published Date</label>
            <input id="published_at" name="published_at" type="datetime-local" value="{{ old('published_at', now()->toDateTimeLocalString()) }}" required>
        </div>


        <div style="margin-top:14px;display:flex;gap:10px;align-items:center">
            <button class="btn" type="submit">Save News</button>
            <a href="{{ route('admin.news.index') }}" class="btn secondary">Cancel</a>
        </div>
    </form>
@endsection

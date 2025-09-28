@extends('layouts.app')

@section('content')
    <h2>Edit News</h2>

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

    <form method="POST" action="{{ route('admin.news.update', $news) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-row">
            <label for="title">Title</label>
            <input id="title" name="title" value="{{ old('title', $news->title) }}" required placeholder="News Title">
        </div>

        <div class="form-row">
            <label for="content">Content</label>
            <textarea id="content" name="content" required placeholder="News content here...">{{ old('content', $news->content) }}</textarea>
        </div>

        <div class="form-row">
            <label for="image">Upload New Image</label>
            <input id="image" name="image" type="file" accept="image/*">
            @if ($news->image_path && $news->image_type === 'local')
                <div style="margin-top: 8px;">
                    <img src="{{ asset('storage/' . $news->image_path) }}" alt="Current Image" style="max-width: 200px; height: auto;">
                    <p style="font-size: 0.9em; color: #555;">Current image. Upload a new one to replace it.</p>
                </div>
            @elseif($news->image_path && $news->image_type === 'url')
                <div style="margin-top: 8px;">
                    <img src="{{ $news->image_path }}" alt="Current Image" style="max-width: 200px; height: auto;">
                    <p style="font-size: 0.9em; color: #555;">Current image from URL. Upload a new one to replace it.</p>
                </div>
            @endif
        </div>

        <div class="form-row">
            <label for="image_url">Or Enter New Image URL</label>
            <input id="image_url" name="image_url" type="url" value="{{ old('image_url', $news->image_type === 'url' ? $news->image_path : '') }}" placeholder="https://example.com/image.jpg">
            <small class="form-text">Enter an image URL if you prefer to use an external image instead of uploading</small>
        </div>

        @if ($news->image_path)
            <div class="form-row">
                <label>
                    <input type="checkbox" name="remove_image" value="1"> Remove current image
                </label>
            </div>
        @endif

        <div class="form-row">
            <label for="link">External Link (Optional)</label>
            <input id="link" name="link" type="url" value="{{ old('link', $news->link) }}" placeholder="https://example.com">
        </div>

        <div class="form-row">
            <label for="published_at">Published Date</label>
            <input id="published_at" name="published_at" type="datetime-local" value="{{ old('published_at', $news->published_at) }}" required>
        </div>


        <div style="margin-top:14px;display:flex;gap:10px;align-items:center">
            <button class="btn" type="submit">Update News</button>
            <a href="{{ route('admin.news.index') }}" class="btn secondary">Cancel</a>
        </div>
    </form>
@endsection

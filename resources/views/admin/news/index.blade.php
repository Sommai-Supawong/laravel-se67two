@extends('layouts.app')

@section('content')
    <div style="display:flex;justify-content:space-between;align-items:center">
        <h2>News Management</h2>
        <a class="btn" href="{{ route('admin.news.create') }}">Add News</a>
    </div>

    @if (session('success'))
        <div class="alert success">
            {{ session('success') }}
        </div>
    @endif

    <div class="responsive-table">
        <table>
        <thead>
            <tr>
                <th>Title</th>
                <th>Published At</th>
                <th>Created At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($news as $item)
                <tr>
                    <td>{{ $item->title }}</td>
                    <td>{{ $item->published_at }}</td>
                    <td>{{ $item->created_at }}</td>
                    <td>
                        <div style="display:flex;gap:8px">
                            <a class="btn secondary" href="{{ route('admin.news.edit', $item) }}">Edit</a>
                            <form action="{{ route('admin.news.destroy', $item) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this item?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn danger">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">No news found.</td>
                </tr>
            @endforelse
        </tbody>
        </table>
    </div>

    <div style="margin-top: 16px;">
        {{ $news->links() }}
    </div>
@endsection

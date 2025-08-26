@extends("layouts.app")

@section("title")
    Edit Post
@endsection()

@section("content")


    <h1>Update Post</h1>
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form method="POST" action="{{ route('posts.update', $post['id']) }}">
        {{-- You must use the directive @csrf with each form submission --}}
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text" class="form-control" name="title" value="{{ $post['title'] }}">
        </div>
        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea class="form-control" rows="3" name="description">{{ $post['description'] }}</textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Post Creator</label>
            <select class="form-control" name="post_creator">
                @foreach ($users as $user)
                    <option value="{{ $user->id }}" @selected($user->id == $post->user_id)>
                        {{ $user->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
    </form>
@endsection()
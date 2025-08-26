@extends('layouts.app')


@section("title")
    Index
@endsection();

@section("content")


    <div class="text-center">

        <button type="button" class="btn btn-success">
            <a href="{{ route('posts.create') }}" class="text-decoration-none text-white">Create Post</a>
        </button>

    </div>

    <table class="table mt-4">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">Title</th>
                <th scope="col">Posted By</th>
                <th scope="col">Created At</th>
                <th scope="col">Actions</th>
            </tr>
        </thead>
        <tbody>

            @foreach ($allPosts as $post)
                <tr>
                    <th scope="row">{{ $post['id'] }}</th>
                    <td>{{ $post['title'] }}</td>
                    <td> {{ $post->user->name }}</td>
                    <td>{{ $post['created_at']->format('d/m/Y') }}</td>
                    <td>
                        <button type="button" class="btn btn-info">
                            <a href="{{ route('posts.show', $post['id']) }}" class="text-decoration-none text-black">View
                            </a>
                        </button>
                        <button type="button" class="btn btn-primary btn-sm">
                            <a href="{{ route('posts.edit', $post['id']) }}" class="text-decoration-none text-white">Edit</a>
                        </button>

                        <form action="{{ route('posts.destroy', $post['id']) }}" method="POST" class="d-inline delete-form">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.querySelectorAll('.delete-form').forEach(form => {
            form.addEventListener('submit', function (event) {
                event.preventDefault();
                Swal.fire({
                    title: 'Are you sure?',
                    text: "This post will be deleted permanently!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    </script>

@endsection
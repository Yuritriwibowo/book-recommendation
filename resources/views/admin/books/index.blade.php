@extends('layouts.admin')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Books</h2>

    <a href="{{ route('admin.books.create') }}" class="btn btn-primary">
        Add Book
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="card shadow-sm">
    <div class="card-body">

        <table class="table table-bordered table-striped">

            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>ISBN</th>
                    <th>Title</th>
                    <th>Author</th>
                    <th>Stock</th>
                    <th>Price</th>
                    <th width="180">Action</th>
                </tr>
            </thead>

            <tbody>

                @forelse($books as $book)
                <tr>

                    <td>{{ $loop->iteration }}</td>

                    <td>{{ $book->isbn }}</td>

                    <td>{{ $book->title }}</td>

                    <td>{{ $book->author }}</td>

                    <td>{{ $book->stock }}</td>

                    <td>
                        Rp {{ number_format($book->price) }}
                    </td>

                    <td>

                        <a href="{{ route('admin.books.edit', $book->id) }}"
                            class="btn btn-warning btn-sm">
                            Edit
                        </a>

                        <form action="{{ route('admin.books.destroy', $book->id) }}"
                            method="POST"
                            class="d-inline">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('Yakin hapus book?')">

                                Delete

                            </button>

                        </form>

                    </td>

                </tr>
                @empty

                <tr>
                    <td colspan="7" class="text-center">
                        Data books kosong
                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>

        <div class="mt-3 d-flex justify-content-end">
            {{ $books->links() }}
        </div>

    </div>
</div>

@endsection
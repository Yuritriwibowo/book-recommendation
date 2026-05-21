@extends('layouts.user')

@section('content')

<h2 class="mb-4">
    Books
</h2>

<div class="row">

    @foreach($books as $book)

    <div class="col-md-3 mb-4">

        <div class="card book-card shadow-sm h-100">

            @if($book->image)

            <img src="{{ $book->image }}"
                class="card-img-top"
                style="height:250px;object-fit:cover;">

            @endif

            <div class="card-body">

                <h6>{{ $book->title }}</h6>

                <p class="text-muted">
                    {{ $book->author }}
                </p>

                <h5 class="mb-3">
                    Rp {{ number_format($book->price) }}
                </h5>

                <a href="{{ route('user.books.show', $book->id) }}"
                    class="btn btn-primary btn-sm w-100">

                    Detail Book

                </a>

            </div>

        </div>

    </div>

    @endforeach

</div>

<div class="mt-4">

    {{ $books->links() }}

</div>

@endsection
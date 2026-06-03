<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;

class UserBookController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $books = Book::withCount('ratings')
            ->withAvg('ratings', 'rating')

            ->when($search, function ($query) use ($search) {

                $query->where(function ($q) use ($search) {

                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('author', 'like', "%{$search}%");
                });
            })

            ->latest()

            ->paginate(12)

            ->withQueryString();

        return view(
            'user.books.index',
            compact('books', 'search')
        );
    }

    public function show(Book $book)
    {
        return view(
            'user.books.show',
            compact('book')
        );
    }
}

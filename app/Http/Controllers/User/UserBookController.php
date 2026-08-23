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
    $sort   = $request->sort ?? 'latest';

    $books = Book::withCount('ratings')
        ->withAvg('ratings', 'rating')

        ->when($search, function ($query) use ($search) {

            $query->where(function ($q) use ($search) {

                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('author', 'like', "%{$search}%");

            });

        });

    // ==========================
    // SORTING
    // ==========================

    switch ($sort) {

        case 'price_low':
            $books->orderBy('price', 'asc');
            break;

        case 'price_high':
            $books->orderBy('price', 'desc');
            break;

        case 'rating':
            $books->orderByDesc('ratings_avg_rating');
            break;

        case 'title':
            $books->orderBy('title', 'asc');
            break;

        case 'latest':
        default:
            $books->latest();
            break;
    }

    $books = $books
        ->paginate(12)
        ->withQueryString();

    return view(
        'user.books.index',
        compact('books', 'search', 'sort')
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

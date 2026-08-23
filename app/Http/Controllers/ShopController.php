<?php

namespace App\Http\Controllers;

use App\Models\Book;

class ShopController extends Controller
{
    public function index()
    {
        $books = Book::latest()->paginate(12);

        return view('shop.index', compact('books'));
    }

    public function show(Book $book)
    {
        // Hitung rata-rata rating
        $averageRating = $book->ratings()->avg('rating') ?? 0;

        // Hitung jumlah rating
        $totalRatings = $book->ratings()->count();

        // Buku lain dari penulis yang sama
        $relatedBooks = Book::where('id', '!=', $book->id)
            ->where('author', $book->author)
            ->take(4)
            ->get();

        // Jika kurang dari 4, tambahkan buku lain
        if ($relatedBooks->count() < 4) {

            $moreBooks = Book::where('id', '!=', $book->id)
                ->whereNotIn('id', $relatedBooks->pluck('id'))
                ->latest()
                ->take(4 - $relatedBooks->count())
                ->get();

            $relatedBooks = $relatedBooks->merge($moreBooks);
        }

        return view('shop.show', compact(
            'book',
            'averageRating',
            'totalRatings',
            'relatedBooks'
        ));
    }
}
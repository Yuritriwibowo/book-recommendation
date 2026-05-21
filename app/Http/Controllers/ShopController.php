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
        return view('shop.show', compact('book'));
    }
}

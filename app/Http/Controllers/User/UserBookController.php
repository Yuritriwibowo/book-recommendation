<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Book;

class UserBookController extends Controller
{
    public function index()
    {
        $books = Book::latest()->paginate(12);

        return view('user.books.index', compact('books'));
    }

    public function show(Book $book)
    {
        return view('user.books.show', compact('book'));
    }
}
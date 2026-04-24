<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\View\View;

class BookController extends Controller
{
    public function show(Book $book): View
    {
        $book->loadCount('activeBorrowings');

        return view('student.book_show', [
            'book' => $book,
            'defaultDueDate' => now()->addDays(7)->toDateString(),
        ]);
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
class BooksController extends Controller
{
    public function index()
    {
        $books = Book::all();
        return view('books.index', ['items' => $books]);
    }

    public function store(Request $request)
    {
        Book:: create([
            'book_name' => $request->book_nameinput,
            'book_author' => $request->book_authorinput,
            'book_stock' => $request->book_stockinput,
            'book_date' => $request->book_dateinput
        ]);
        return redirect('/books');
    }
    
    public function edit($id)
    {
        $book = Book::findorfail($id);
        return view('books.edit', ['item' => $book]);
    }
    public function update(Request $request, $id)
    {
        $book = Book::findorfail($id);
        $book->update([
            'book_name' => $request->book_nameinput,
            'book_author' => $request->book_authorinput,
            'book_stock' => $request->book_stockinput,
            'book_date' => $request->book_dateinput
        ]);
        return redirect('/books');
    }
        public function destroy($id)
        {
            $book = Book::findorfail($id);
            $book->delete();
            return redirect('/books');
        }
}

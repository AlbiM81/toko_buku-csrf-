<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookRequest;
use App\Http\Requests\UpdateBookRequest;
use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $books = Book::latest()->paginate(10);
        return view('books.index', compact('books'));
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('books.create');//
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreBookRequest $request)
    {
        // $request sudah divalidasi otomatis oleh Form Request
        $book = Book::create($request->validated());

        // Set flash message SUCCESS lalu redirect
        return redirect()
            ->route('books.index')
            ->with('success', "Buku \"{$book->title}\" berhasil ditambahkan!");
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Book $book)
    {
         
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Book $book)
    {
        return view('books.edit', compact('book'));
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateBookRequest $request, Book $book)
    {
        $book->update($request->validated());

        return redirect()
            ->route('books.index')
            ->with('success', "Buku berhasil diperbarui!");
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Book $book)
    {
        $title = $book->title;
        $book->delete();

        return redirect()
            ->route('books.index')
            ->with('warning', "Buku \"{$title}\" telah dihapus.");
        //
    }
}

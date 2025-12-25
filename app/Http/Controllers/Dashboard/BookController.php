<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $books = Book::when($search, function ($query, $search) {
            $query->where('title', 'like', "%$search%")
                ->orWhere('category', 'like', "%$search%")
                ->orWhere('author', 'like', "%$search%")
                ->orWhere('status', 'like', "%$search%");
        })
            ->orderBy('id', 'desc')
            ->paginate(10);

        return view('dashboard.books.index', compact('books', 'search'));
    }

    public function create()
    {
        return view('dashboard.books.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'status' => 'required|in:available,borrowed',
            'published_at' => 'nullable|date',
        ]);

        Book::create($validated);
        return redirect()->route('dashboard.books.index')
            ->with('success', 'Book created successfully.');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(Book $book)
    {
        return view('dashboard.books.edit', compact('book'));
    }

    public function update(Request $request, Book $book)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'status' => 'required|in:available,borrowed',
            'published_at' => 'nullable|date',
        ]);

        $book->update($validated);
        return redirect()->route('dashboard.books.index')
            ->with('success', 'Book updated successfully.');
    }

    public function destroy(Book $book)
    {
        $book->delete();
        return redirect()->route('dashboard.books.index')
            ->with('danger', 'Book Deleted !!');
    }
}

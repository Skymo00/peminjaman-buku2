<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search'));

        $books = Book::query()
            ->withCount('activeBorrowings')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('title', 'like', "%{$search}%")
                        ->orWhere('author', 'like', "%{$search}%")
                        ->orWhere('category', 'like', "%{$search}%")
                        ->orWhere('shelf_code', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.books.index', compact('books', 'search'));
    }

    public function create(): View
    {
        return view('admin.books.create', ['book' => new Book()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateBook($request);
        $coverImage = $validated['cover_image'] ?? null;
        unset($validated['cover_image']);

        $book = Book::create($validated);

        if ($coverImage) {
            $book->storeCoverImage($coverImage);
        }

        return redirect()
            ->route('admin.books.index')
            ->with('success', 'Data buku berhasil ditambahkan.');
    }

    public function edit(Book $book): View
    {
        $book->loadCount('activeBorrowings');

        return view('admin.books.edit', compact('book'));
    }

    public function update(Request $request, Book $book): RedirectResponse
    {
        $validated = $this->validateBook($request);
        $coverImage = $validated['cover_image'] ?? null;
        unset($validated['cover_image']);

        if ($validated['stock'] < $book->activeBorrowings()->count()) {
            return back()
                ->withErrors(['stock' => 'Stok tidak boleh lebih kecil dari jumlah buku yang sedang dipinjam.'])
                ->withInput();
        }

        $book->update($validated);

        if ($coverImage) {
            $book->storeCoverImage($coverImage);
        }

        return redirect()
            ->route('admin.books.index')
            ->with('success', 'Data buku berhasil diperbarui.');
    }

    public function destroy(Book $book): RedirectResponse
    {
        if ($book->activeBorrowings()->exists()) {
            return back()->with('error', 'Buku tidak bisa dihapus karena masih sedang dipinjam.');
        }

        $book->deleteCoverImage();
        $book->delete();

        return redirect()
            ->route('admin.books.index')
            ->with('success', 'Data buku berhasil dihapus.');
    }

    private function validateBook(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'publisher' => ['nullable', 'string', 'max:255'],
            'publish_year' => ['nullable', 'integer', 'min:1900', 'max:2100'],
            'category' => ['nullable', 'string', 'max:100'],
            'shelf_code' => ['nullable', 'string', 'max:50'],
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'stock' => ['required', 'integer', 'min:1', 'max:1000'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);
    }
}

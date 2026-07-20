<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use App\Services\BookService;

class BookController extends Controller
{
    protected $bookService;

    public function __construct(BookService $bookService)
    {
        $this->bookService = $bookService;
    }

    // Menampilkan Data
    public function index()
    {
        return response()->json(Book::all());
    }

    // Menambah Data
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'author' => 'required|max:255',
            'year' => 'required|integer'
        ]);

        try {

            $book = $this->bookService->store($validated);

            return response()->json([
                'message' => 'Data berhasil ditambahkan',
                'data' => $book
            ], 201);

        } catch (\Exception $e) {

            return response()->json([
                'message' => 'Terjadi kesalahan',
                'error' => $e->getMessage()
            ], 500);

        }
    }

    // Mengubah Data
    public function update(Request $request, $id)
    {
        $book = Book::find($id);

        if (!$book) {
            return response()->json([
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        $request->validate([
            'title' => 'required|max:255',
            'author' => 'required|max:255',
            'year' => 'required|integer'
        ]);

        $book->update($request->all());

        return response()->json([
            'message' => 'Data berhasil diubah',
            'data' => $book
        ]);
    }

    // Menghapus Data
    public function destroy($id)
    {
        $book = Book::find($id);

        if (!$book) {
            return response()->json([
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        $book->delete();

        return response()->json([
            'message' => 'Data berhasil dihapus'
        ]);
    }
}

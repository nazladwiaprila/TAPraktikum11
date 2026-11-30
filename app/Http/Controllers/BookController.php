<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\UpdateBookRequest;
use App\Http\Requests\StoreBookRequest;


class BookController extends Controller
{
    // GET /api/books
    public function index()
    {
        return response()->json([
            'message' => 'Data buku berhasil ditampilkan',
            'data' => Book::latest()->get()
        ], 200);
    }

    // GET /api/books/{id}
    public function show($id)
    {
        $book = Book::findOrFail($id);

        return response()->json([
            'message' => 'Detail buku berhasil ditampilkan',
            'data' => $book
        ], 200);
    }

    // POST /api/books
    public function store(StoreBookRequest $request)
{
    $data = $request->validated();

    if ($request->hasFile('cover')) {
        $data['cover'] = $request->file('cover')
            ->store('covers', 'local');
    }

    $book = Book::create($data);

    return response()->json([
        'message' => 'Buku berhasil ditambahkan',
        'data' => $book
    ], 201);
}

    // PUT/PATCH /api/books/{id}
    public function update(UpdateBookRequest $request, $id)
    {
        $book = Book::findOrFail($id);
        $data = $request->validated();

        if ($request->hasFile('cover')) {
            if ($book->cover) {
                Storage::disk('local')->delete($book->cover);
            }

            $data['cover'] = $request->file('cover')
                ->store('covers', 'local');
        }

        $book->update($data);

        return response()->json([
            'message' => 'Buku berhasil diperbarui',
            'data' => $book
        ], 200);
    }

    // DELETE /api/books/{id}
    public function destroy($id)
    {
        $book = Book::findOrFail($id);

        if ($book->cover) {
            Storage::disk('local')->delete($book->cover);
        }

        $book->delete();

        return response()->json([
            'message' => 'Buku berhasil dihapus'
        ], 200);
    }

    // GET /api/books/{id}/cover
    public function cover($id)
    {
        $book = Book::findOrFail($id);

        if (!$book->cover ||
            !Storage::disk('local')->exists($book->cover)) {
            return response()->json([
                'message' => 'Cover buku tidak ditemukan'
            ], 404);
        }

        return response()->file(
            Storage::disk('local')->path($book->cover)
        );
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    // Ambil semua buku
    public function index()
    {
        $books = Book::with('category')->get();
        return response()->json([
            'success' => true,
            'data' => $books
        ]);
    }

    // Tambah buku baru
    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'author'      => 'required|string|max:255',
            'year'        => 'required|digits:4|integer|min:1900|max:' . date('Y'),
            'publisher'   => 'nullable|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'cover'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'stock'       => 'required|integer|min:0'
        ]);

        $coverPath = null;
        if ($request->hasFile('cover')) {
            $coverPath = $request->file('cover')->store('covers', 'public');
        }

        $book = Book::create([
            'title'       => $request->title,
            'author'      => $request->author,
            'year'        => $request->year,
            'publisher'   => $request->publisher,
            'category_id' => $request->category_id,
            'cover'       => $coverPath,
            'stock'       => $request->stock
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Buku berhasil ditambahkan',
            'data'    => $book
        ], 201);
    }

    // Tampilkan buku berdasarkan id
    public function show($id)
{
    $book = Book::with('category')->find($id);
    if (!$book) {
        return response()->json([
            'success' => false,
            'message' => 'Book not found'
        ], 404);
    }

    return response()->json([
        'success' => true,
        'data' => $book
    ]);
}


    // Update buku
  public function update(Request $request, $id)
{
    // Validasi hanya field yang dikirim
    $request->validate([
        'title'       => 'sometimes|string|max:255',
        'author'      => 'sometimes|string|max:255',
        'year'        => 'sometimes|digits:4|integer|min:1900|max:' . date('Y'),
        'publisher'   => 'sometimes|nullable|string|max:255',
        'category_id' => 'sometimes|exists:categories,id',
        'cover'       => 'sometimes|nullable|image|mimes:jpg,jpeg,png|max:2048',
        'stock'       => 'sometimes|integer|min:0'
    ]);

    $book = Book::find($id);
    if (!$book) {
        return response()->json(['message' => 'Buku tidak ditemukan'], 404);
    }

    // Ambil semua data yang dikirim
    $data = $request->all();

    // Kalau ada file cover baru, upload
    if ($request->hasFile('cover')) {
        $data['cover'] = $request->file('cover')->store('covers', 'public');
    } else {
        // Kalau cover tidak dikirim, jangan ganti field cover
        unset($data['cover']);
    }

    // Update data buku
    $book->update($data);

    return response()->json([
        'success' => true,
        'message' => 'Buku berhasil diupdate',
        'data'    => $book->fresh()
    ]);
}




    // Hapus buku
    public function destroy($id)
    {
        $book = Book::find($id);
        if (!$book) {
            return response()->json(['message' => 'Buku tidak ditemukan'], 404);
        }

        $book->delete();

        return response()->json([
            'success' => true,
            'message' => 'Buku berhasil dihapus'
        ]);
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Borrowing;
use App\Models\Book;
use Illuminate\Support\Facades\Validator;

class BorrowingController extends Controller
{
    // GET /api/borrowings
    public function index(Request $request)
    {
        // Admin bisa lihat semua, user cuma lihat peminjaman sendiri
        if ($request->user()->role === 'admin') {
            $borrowings = Borrowing::with(['user', 'book'])->get();
        } else {
            $borrowings = Borrowing::with('book')
                                    ->where('user_id', $request->user()->id)
                                    ->get();
        }

        return response()->json([
            'success' => true,
            'data' => $borrowings
        ]);
    }

    // POST /api/borrowings
    public function store(Request $request)
    {
        // User cuma bisa pinjam untuk dirinya sendiri
        if ($request->user()->role === 'user') {
            $request->merge(['user_id' => $request->user()->id]);
        }

        $validator = Validator::make($request->all(), [
            'user_id'     => 'required|exists:users,id',
            'book_id'     => 'required|exists:books,id',
            'borrow_date' => 'required|date',
            'return_date' => 'nullable|date|after_or_equal:borrow_date',
            'status'      => 'required|string|in:borrowed,returned'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors()
            ], 422);
        }

        // Kurangi stok buku
        $book = Book::find($request->book_id);
        if ($book->stock <= 0) {
            return response()->json([
                'success' => false,
                'message' => 'Stok buku habis'
            ], 400);
        }
        $book->decrement('stock');

        $borrowing = Borrowing::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Peminjaman berhasil ditambahkan',
            'data'    => $borrowing
        ]);
    }

    // GET /api/borrowings/{id}
    public function show(Request $request, $id)
    {
        $borrowing = Borrowing::with(['book', 'user'])->find($id);

        if (!$borrowing) {
            return response()->json([
                'success' => false,
                'message' => 'Data peminjaman tidak ditemukan'
            ], 404);
        }

        // User cuma boleh lihat peminjaman sendiri
        if ($request->user()->role === 'user' && $borrowing->user_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak diizinkan melihat data peminjaman orang lain'
            ], 403);
        }

        return response()->json([
            'success' => true,
            'data' => $borrowing
        ]);
    }

    // PUT /api/borrowings/{id}
    public function update(Request $request, $id)
    {
        $borrowing = Borrowing::find($id);

        if (!$borrowing) {
            return response()->json([
                'success' => false,
                'message' => 'Data peminjaman tidak ditemukan'
            ], 404);
        }

        // User cuma boleh update peminjaman sendiri
        if ($request->user()->role === 'user' && $borrowing->user_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak diizinkan mengubah data peminjaman orang lain'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'borrow_date' => 'sometimes|date',
            'return_date' => 'sometimes|nullable|date|after_or_equal:borrow_date',
            'status'      => 'sometimes|string|in:borrowed,returned'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $borrowing->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Data peminjaman berhasil diupdate',
            'data'    => $borrowing
        ]);
    }

    // DELETE /api/borrowings/{id}
    public function destroy(Request $request, $id)
    {
        $borrowing = Borrowing::find($id);

        if (!$borrowing) {
            return response()->json([
                'success' => false,
                'message' => 'Data peminjaman tidak ditemukan'
            ], 404);
        }

        // User cuma boleh hapus peminjaman sendiri
        if ($request->user()->role === 'user' && $borrowing->user_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak diizinkan menghapus data peminjaman orang lain'
            ], 403);
        }

        $borrowing->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data peminjaman berhasil dihapus'
        ]);
    }
}

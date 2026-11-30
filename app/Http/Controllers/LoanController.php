<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateLoanRequest;
use App\Models\Loan;
use Illuminate\Http\Request;
use App\Http\Requests\StoreLoanRequest;

class LoanController extends Controller
{
    // GET /api/loans
    public function index(Request $request)
    {
        $loans = Loan::with('book')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return response()->json([
            'message' => 'Data peminjaman berhasil ditampilkan',
            'data' => $loans
        ], 200);
    }

    // GET /api/loans/{id}
    public function show(Request $request, $id)
    {
        $loan = Loan::with('book')->findOrFail($id);

        abort_unless(
            $loan->user_id === $request->user()->id,
            403,
            'Anda tidak memiliki akses ke peminjaman ini.'
        );

        return response()->json([
            'message' => 'Detail peminjaman berhasil ditampilkan',
            'data' => $loan
        ], 200);
    }

    // POST /api/loans
    public function store(StoreLoanRequest $request)
    {
        $loan = Loan::create([
            'book_id' => $request->book_id,
            'user_id' => $request->user()->id,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_kembali' => $request->tanggal_kembali,
            'status' => $request->status ?? 'Dipinjam',
        ]);

        return response()->json([
            'message' => 'Peminjaman berhasil ditambahkan',
            'data' => $loan
        ], 201);
    }

    // PUT/PATCH /api/loans/{id}
    
public function update(UpdateLoanRequest $request, $id)
{
    $loan = Loan::findOrFail($id);

    // Memastikan peminjaman milik pengguna yang login
    if ($loan->user_id !== $request->user()->id) {
        return response()->json([
            'message' => 'Anda tidak memiliki akses untuk mengubah peminjaman ini.'
        ], 403);
    }

    $loan->update($request->validated());

    return response()->json([
        'message' => 'Peminjaman berhasil diperbarui',
        'data' => $loan
    ], 200);
}


    // DELETE /api/loans/{id}
    public function destroy(Request $request, $id)
    {
        $loan = Loan::findOrFail($id);

        abort_unless(
            $loan->user_id === $request->user()->id,
            403,
            'Anda tidak memiliki akses untuk menghapus peminjaman ini.'
        );

        $loan->delete();

        return response()->json([
            'message' => 'Peminjaman berhasil dihapus'
        ], 200);
    }
}

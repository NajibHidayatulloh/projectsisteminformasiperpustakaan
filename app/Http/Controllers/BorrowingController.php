<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\Borrowing;
use App\Models\BorrowingDetail;
use App\Models\Member;
use App\Models\Book;
use Illuminate\Validation\ValidationException;

class BorrowingController extends Controller
{
    public function index()
    {
        $borrowings = Borrowing::with(['member', 'user'])
            ->latest()->orderByDesc('id')->paginate(5);

        return view('borrowings.index', compact('borrowings'));
    }

    public function create()
    {
        $members = Member::all();
        $books = Book::all();

        return view('borrowings.create', compact('members', 'books'));
    }

    public function store(Request $request)
    {
        // Satu transaksi bisa memuat banyak judul buku (array books).
        $validated = $request->validate([
            'member_id'          => 'required|exists:members,id',
            'books'              => 'required|array|min:1',
            'books.*.book_id'    => 'required|exists:books,id|distinct',
            'books.*.quantity'   => 'required|integer|min:1',
        ], [
            'books.required'             => 'Pilih minimal satu buku.',
            'books.*.book_id.required'   => 'Setiap baris buku harus dipilih.',
            'books.*.book_id.distinct'   => 'Judul buku yang sama tidak boleh dipilih dua kali dalam satu transaksi.',
            'books.*.quantity.required'  => 'Jumlah buku harus diisi.',
            'books.*.quantity.min'       => 'Jumlah buku minimal 1.',
        ]);

        // Tanggal pinjam otomatis hari ini, jatuh tempo 7 hari setelahnya.
        $borrowDate = Carbon::today();
        $dueDate = $borrowDate->copy()->addDays(7);

        DB::transaction(function () use ($validated, $borrowDate, $dueDate) {

            $items = $validated['books'];

            // Mengunci semua buku yang dipinjam selama transaksi berlangsung.
            // Diurutkan berdasarkan id supaya tidak terjadi deadlock.
            $bookIds = collect($items)->pluck('book_id')->sort()->values();

            $books = Book::whereIn('id', $bookIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            // Memastikan stok semua buku mencukupi sebelum ada data yang disimpan.
            foreach ($items as $item) {
                $book = $books[$item['book_id']];

                if ($book->stock < $item['quantity']) {
                    throw ValidationException::withMessages([
                        'books' => 'Stok buku "' . $book->title . '" tidak mencukupi. Sisa stok tersedia: ' . $book->stock,
                    ]);
                }
            }

            $borrowing = Borrowing::create([
                'member_id'   => $validated['member_id'],
                'user_id'     => Auth::id(),
                'borrow_date' => $borrowDate->toDateString(),
                'due_date'    => $dueDate->toDateString(),
                'status'      => 'borrowed',
            ]);

            // Satu baris borrowing_details untuk setiap judul buku.
            foreach ($items as $item) {
                $book = $books[$item['book_id']];

                BorrowingDetail::create([
                    'borrowing_id' => $borrowing->id,
                    'book_id'      => $book->id,
                    'quantity'     => $item['quantity'],
                ]);

                $book->decrement('stock', $item['quantity']);
            }

        }, 3);

        return redirect()
            ->route('borrowings.index')
            ->with('success', 'Transaksi peminjaman berhasil disimpan dan stok buku telah diperbarui.');
    }

    public function returnBook($id)
    {
        DB::transaction(function () use ($id) {

            // Mengunci transaksi peminjaman agar tidak diproses bersamaan.
            $borrowing = Borrowing::whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            // Mencegah transaksi dikembalikan lebih dari satu kali.
            if ($borrowing->status !== 'borrowed') {
                throw ValidationException::withMessages([
                    'return' => 'Buku pada transaksi ini sudah dikembalikan.',
                ]);
            }

            // Mengambil semua detail buku dalam transaksi.
            $details = BorrowingDetail::where(
                'borrowing_id',
                $borrowing->id
            )->get();

            foreach ($details as $detail) {

                // Mengunci data buku sebelum stok ditambahkan.
                $book = Book::whereKey($detail->book_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                // Mengembalikan stok sesuai jumlah yang dipinjam.
                $book->increment('stock', $detail->quantity);
            }

            // Memperbarui status dan tanggal pengembalian.
            $borrowing->update([
                'status' => 'returned',
                'return_date' => Carbon::today()->toDateString(),
            ]);

        }, 3);

        return redirect()
            ->route('borrowings.index')
            ->with('success', 'Buku berhasil dikembalikan dan stok telah diperbarui.');
    }

    public function show(Borrowing $borrowing)
    {
        $borrowing->load([
            'user',
            'member',
            'details.book'
        ]);

        return view('borrowings.show', compact('borrowing'));
    }
}
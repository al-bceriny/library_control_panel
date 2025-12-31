<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\BorrowRequest;
use Illuminate\Http\Request;

class BorrowRequestController extends Controller
{
    // Admin
    public function index()
    {
        $requests = BorrowRequest::query()
            ->with(['user', 'book'])
            ->latest()
            ->paginate(10);

        return view('dashboard.borrow-requests.index', compact('requests'));
    }

    // User: create request
    public function store(Request $request, Book $book)
    {
        // شرط 1: الكتاب متاح
        if ($book->status !== 'available') {
            return back()->with('error', 'This book is not available right now.');
        }

        // شرط 2: لا يوجد pending سابق لنفس الكتاب
        $exists = BorrowRequest::query()
            ->where('user_id', $request->user()->id)
            ->where('book_id', $book->id)
            ->where('status', 'pending')
            ->exists();

        if ($exists) {
            return back()->with('error', 'You already have a pending request for this book.');
        }

        BorrowRequest::create([
            'user_id' => $request->user()->id,
            'book_id' => $book->id,
            'status' => 'pending',
            'note' => $request->input('note'),
        ]);

        return back()->with('success', 'Borrow request submitted.');
    }

    // Admin actions
    public function approve(Request $request, BorrowRequest $borrowRequest)
    {
        // approve فقط لو pending
        if ($borrowRequest->status !== 'pending') {
            abort(422);
        }

        // إذا الكتاب صار borrowed خلال الوقت، نوقف
        if ($borrowRequest->book->status !== 'available') {
            abort(422);
        }

        $borrowRequest->update([
            'status' => 'approved',
            'fee' => (int)($request->input('fee', 0)),
            'start_date' => now()->toDateString(),
            'due_date' => now()->addDays(20)->toDateString(),
        ]);

        // تحديث حالة الكتاب
        $borrowRequest->book->update(['status' => 'borrowed']);

        return back()->with('success', 'Request approved.');
    }

    public function reject(BorrowRequest $borrowRequest)
    {
        if ($borrowRequest->status !== 'pending') {
            abort(422);
        }

        $borrowRequest->update(['status' => 'rejected']);

        return back()->with('success', 'Request rejected.');
    }

    public function markReturned(BorrowRequest $borrowRequest)
    {
        if ($borrowRequest->status !== 'approved') {
            abort(422);
        }

        $borrowRequest->update(['status' => 'returned']);

        $borrowRequest->book->update(['status' => 'available']);

        return back()->with('success', 'Book marked as returned.');
    }

    // User: view own requests
    public function myRequests(Request $request)
    {
        $requests = BorrowRequest::query()
            ->with('book')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(10);

        return view('dashboard.borrow-requests.my', compact('requests'));
    }
}

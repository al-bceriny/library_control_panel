<x-dashboard-layout>
    <x-slot name="title">My Borrow Requests</x-slot>

    <div class="mb-3">
        <div class="fw-bold fs-4">My Requests</div>
        <div class="text-muted">Track your borrow requests</div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                    <tr>
                        <th>#</th>
                        <th>Book</th>
                        <th>Status</th>
                        <th>Fee</th>
                        <th>Dates</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($requests as $item)
                        <tr>
                            <td>{{ $item->id }}</td>
                            <td class="fw-semibold">{{ $item->book->title }}</td>
                            <td>{{ ucfirst($item->status) }}</td>
                            <td>{{ $item->fee }} USD</td>
                            <td class="text-muted small">
                                {{ $item->start_date ?? '-' }} → {{ $item->due_date ?? '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">No requests yet.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $requests->links() }}
            </div>
        </div>
    </div>
</x-dashboard-layout>

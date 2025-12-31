{{-- صفحة أدمن لإدارة طلبات الاستعارة --}}
<x-dashboard-layout>
    <x-slot name='title'>Borrow Requests</x-slot>
    <div class="d-flex justidy-content-between align-items-center mb-3">
        <div>
            <div class="fw-bold fs-4">Borrow Request</div>
            <div class="text-muted">Approve, rehect, and manage returns</div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>User</th>
                            <th>Book</th>
                            <th>Status</th>
                            <th>Fee</th>
                            <th>Dates</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- الفرق بين foreach & forelse وجود امكانية ل empty --}}
                        @forelse ($requests  as $item)
                            <tr>
                                <td>{{ $item->id }}</td>
                                <td>{{ $item->user->name }}</td>
                                <td class="fw-semibold">{{ $item->book->title }}</td>
                                <td>{{ ucfirst($item->status) }}</td>
                                <td>{{ $item->fee }} USD</td>
                                <td class="text-muted small">{{ $item->start_date ?? '-' }} → {{ $item->due_date ?? '-' }}
                                </td>
                                <td class="text-end">
                                    @if ($item->status === 'pending')
                                        <form action="{{ route('dashboard.borrow-requests.approve', $item) }}"
                                            class="d-inline" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <input type="number" name="fee" class="form-control d-inline-block"
                                                style="width:110px"placeholder="Fee" min="0">
                                            <button class="btn btn-sm btn-success">Approve</button>
                                        </form>
                                        <form method="POST"
                                            action="{{ route('dashboard.borrow-requests.reject', $item) }}"
                                            class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <button class="btn btn-sm btn-outline-danger">Reject</button>
                                        </form>
                                    @elseif($item->status === 'approved')
                                        <form method="POST"
                                            action="{{ route('dashboard.borrow-requests.return', $item) }}"
                                            class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <button class="btn btn-sm btn-outline-secondary">Mark Returned</button>
                                        </form>
                                    @else
                                        <span class="text-muted">✅</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                No borrow requests found.
                            </td>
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

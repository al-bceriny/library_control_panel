<x-dashboard-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="h4 m-0">Books</h2>
            @if (request()->user()?->isAdmin())
                <a href="{{ route('dashboard.books.create') }}" class="btn btn-primary">
                    + Add Book
                </a>
            @endif
        </div>
    </x-slot>

    <div class="py-4">
        <div class="container">

            <div class="card shadow-sm">
                <div class="card-body">

                    <div class="table-responsive">
                        <table class="table table-striped align-middle">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Title</th>
                                    <th>Author</th>
                                    <th>Category</th>
                                    <th>Rental Price</th>
                                    <th>Status</th>
                                    <th>Published</th>
                                    {{-- Actions just for admin --}}
                                    @if (request()->user()?->isAdmin())
                                        <th class="text-end">Actions</th>
                                    @endif
                                    {{-- Borrow button for users --}}
                                    @if (!request()->user()->isAdmin())
                                        <th class="text-end">Borrow</th>
                                    @endif

                                </tr>
                            </thead>

                            {{-- T body --}}
                            <tbody>
                                @forelse($books as $book)
                                    <tr>
                                        <td>{{ $book->id }}</td>
                                        <td class="fw-semibold">{{ $book->title }}</td>
                                        <td>{{ $book->author }}</td>
                                        <td>{{ $book->category ?? '-' }}</td>
                                        <td>{{ $book->price }} USD</td>
                                        <td>
                                            <span
                                                class="badge {{ $book->status === 'available' ? 'bg-success' : 'bg-warning text-dark' }}">
                                                {{ ucfirst($book->status) }} {{-- ucfirst بتعمل الحرف الأول كبير --}}
                                            </span>
                                        </td>
                                        <td>{{ $book->published_at ?? '-' }}</td>
                                        {{-- Actions edit + delete --}}
                                        @if (request()->user()?->isAdmin())
                                            <td class="text-end">
                                                <a href="{{ route('dashboard.books.edit', $book) }}"
                                                    class="btn btn-sm btn-outline-secondary">
                                                    Edit
                                                </a>
                                                <form class="d-inline"
                                                    action="{{ route('dashboard.books.destroy', $book) }}"
                                                    method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-sm btn-outline-danger"
                                                        onclick="return confirm('Delete this book?')">
                                                        Delete
                                                    </button>
                                                </form>
                                            </td>
                                        @endif
                                        {{-- Borrow button for users --}}
                                        @if (!request()->user()->isAdmin())
                                            <td class="text-end">
                                                @if ($book->status === 'available')
                                                    <form method="POST"
                                                        action="{{ route('dashboard.borrow-requests.store', $book) }}"
                                                        class="d-inline">
                                                        @csrf
                                                        <button class="btn btn-sm btn-primary">Request</button>
                                                    </form>
                                                @else
                                                    <span class="text-muted">Not available</span>
                                                @endif
                                            </td>
                                        @endif
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center text-muted py-4">
                                            <p>Welcome, friends of <strong>Mr Adnan</strong> !</p>
                                            <p>There are no books yet, So you can add a new book using the button in the
                                                sidebar ..</p>
                                            <p>or contact us on Telegram at: <b>"<a href="http://t.me/al_bceriny"
                                                        target="_blank">al_bceriny</a>"</b> for any question 😉</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    {{-- Laravel Pagination is baaaad i will use bootstrap pagination --}}
                    <div class="d-flex justify-content-center mt-3">{{ $books->links() }}</div>
                </div>
            </div>
        </div>
    </div>
</x-dashboard-layout>

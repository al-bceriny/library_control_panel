<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Document</title> {{--  need edit layout --}}
    <style>
        body {
            background: #f6f7fb;
        }

        .sidebar {
            width: 260px;
            min-height: 100vh;
            background: #111827;
            color: #fff;
            position: sticky;
            top: 0;
        }

        .sidebar a {
            color: rgba(255, 255, 255, .8);
            text-decoration: none;
        }

        .sidebar a:hover {
            color: #fff;
        }

        .sidebar .active {
            background: rgba(255, 255, 255, .08);
        }

        .content-area {
            min-height: 100vh;
        }

        .topbar {
            background: #fff;
            border-bottom: 1px solid #eee;
        }

        .card {
            border: 0;
            border-radius: 14px;
        }

        .btn,
        .form-control,
        .form-select {
            border-radius: 10px;
        }

        .table thead th {
            font-size: .85rem;
            color: #6b7280;
        }
    </style>
</head>

<body>

    <div class="d-flex">
        {{-- Sidebar --}}
        <aside class="sidebar p-3 flex-shrink-0">
            <div class="mb-4">
                <div class="fw-bold fs-5">{{ config('app.name', 'Library') }}</div>
                <div class="text-white-50" style="font-size: 12px;">Admin Dashboard</div>
            </div>

            <div class="d-grid gap-2">
                <a class="p-2 rounded {{ request()->is('dashboard/books*') }}"
                    href="{{ route('dashboard.books.index') }}">
                    📚 Books List
                </a>

                @if (request()->user()->isAdmin())
                    <a class="p-2 rounded {{ request()->is('dashboard/books/create*') }}"
                        href="{{ route('dashboard.books.create') }}">
                        ➕ Add a new Book
                    </a>
                @endif

                {{-- Borrow Request Link For Admin (ADNAN) --}}
                @if (request()->user()->isAdmin())
                    <a class="p-2 rounded {{ request()->is('dashboard/borrow-requests*') ? 'active' : '' }}"
                        href="{{ route('dashboard.borrow-requests.index') }}">
                        👨‍💻 Borrow Requests
                    </a>
                @endif

                @if (!request()->user()->isAdmin())
                    <a class="p-2 rounded {{ request()->is('dashboard/my-borrow-requests*') ? 'active' : '' }}"
                        href="{{ route('dashboard.borrow-requests.my') }}">
                        📚 My Borrow Requests
                    </a>

                @endif

            </div>
            <hr class="border-secondary my-4">

            <p class="mt-4">
                {{-- Edit Button --}}
                <button class="btn btn-outline-light w-100">
                    <x-dropdown-link :href="route('profile.edit')">
                        {{ __('Edit Profile') }}
                    </x-dropdown-link>
                </button>
                {{-- User Info Card --}}
            <div class="card text-white bg-secondary mb-3" style="max-width: 18rem;">
                <div class="card-header">Welcome: {{ auth()->user()->name }}</div>
                <div class="card-body">
                    <p class="bold">Your Signed In Data Is : </p>
                    <p class="card-text">Name: {{ auth()->user()->name }}</p>
                    <p class="card-text">Email: {{ auth()->user()->email }}</p>
                    <p class="card-text">Phone: {{ auth()->user()->phone }}</p>
                </div>
            </div>
            </p>
            <hr class="border-secondary my-8">

            {{-- Log Out Button --}}
            <button class="btn btn-outline-light w-100">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-dropdown-link :href="route('logout')"
                        onclick="event.preventDefault();
                                                this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-dropdown-link>
                </form>
            </button>
        </aside>

        <main class="flex-grow-1 content-area">
            {{-- Navbar أبو الليرة --}}
            <div class="topbar px-4 py-3 d-flex align-items-center justify-content-between">
                <div class="fw-semibold">{{ $title ?? 'Dashboard' }}</div>

                <!-- الاسم + البحث -->
                <div class="d-flex align-items-center gap-3">

                    <form action="{{ route('dashboard.books.index') }}" method="GET" class="d-flex">
                        <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search"
                            value="{{ request('search') }}" name="search">
                        <button class="btn btn-outline-success" type="submit">Search</button>
                    </form>
                </div>
            </div>

            {{-- Alerts --}}
            <div class="px-4 pt-4">
                @foreach (['success', 'warning', 'danger', 'error', 'info'] as $msg)
                    @if (session($msg))
                        <div class="alert alert-{{ $msg }} alert-dismissible fade show" role="alert">
                            {{ session($msg) }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                @endforeach
            </div>

            {{-- Content --}}
            <div class="px-4 pb-4">
                {{ $slot }}
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>

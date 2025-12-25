<x-dashboard-layout>
    <x-slot name="title">Add a Book</x-slot>

    <div class="mb-4">
        <div class="fw-bold fs-4">Add New Book</div>
        <div class="text-muted">Fill the form below</div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <form method="POST" action="{{route('dashboard.books.store')}}">
                @csrf
                <div class="row g-3">

                    {{-- 1. Title --}}
                    <div class="col-md-6"> {{-- Half width --}}
                        <label class="form-label">Title</label>
                        <input type="text" name="title" placeholder="Please Write The Title Of Book" value="{{old('title')}}"
                        {{-- Required Message --}}
                        class="form-control @error('title') is-invalid @enderror">
                        @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- 2. Author --}}
                    <div class="col-md-6">
                        <label class="form-label">Author</label>
                        <input type="text" name="author" placeholder="Please Write The Author Name" value="{{old('author')}}"
                        {{-- Required Message --}}
                        class="form-control @error('author') is-invalid @enderror">
                        @error('author')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- 1. Category --}}
                    <div class="col-md-4"> {{-- 1/3 width  --}}
                        <label class="form-label">Category</label>
                        <x-category-select /> {{-- Using the Category Select Component 😁 --}}
                    </div>

                    {{-- 2. Price --}}
                    <div class="col-md-4">
                        <label class="form-label">Price</label>
                        <input type="number" name="price"
                            placeholder="Write The Price With USD $"
                            value="{{ old('price') }}"
                            class="form-control @error('price') is-invalid @enderror">
                        @error('price')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- 3. Status --}}
                    <div class="col-md-4">
                        <label class="form-label">Status</label>
                        <select name="status"
                                class="form-select @error('status') is-invalid @enderror">
                            <option value="available" @selected(old('status') === 'available')>Available</option>
                            <option value="borrowed" @selected(old('status') === 'borrowed')>Borrowed</option>
                        </select>
                        @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- 1. Published Date --}}
                    <div class="col-md-4">
                        <label class="form-label">Published Date</label>
                        <input type="date" name="published_at"
                            value="{{ old('published_at') }}"
                            class="form-control">
                    </div>
                </div>
                
                {{-- ************************** --}}
                <div class="mt-4 d-flex gap-2">
                    <button class="btn btn-primary">Add Book</button>
                    <a href="{{ route('dashboard.books.index') }}" class="btn btn-danger" onclick="return confirmCancel();">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>

<script>function confirmCancel() {return confirm("لا تتركنا يمعود ! 😢");}</script>
</x-dashboard-layout>

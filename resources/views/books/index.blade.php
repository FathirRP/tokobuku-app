@extends('layouts.user')

@section('title', 'Browse Books')

@section('content')
<!-- Success Message -->
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="page-title mb-0">
        <i class="fas fa-book me-2"></i>Browse Books
    </h1>
    <a href="{{ route('cart.index') }}" class="btn btn-amber">
        <i class="fas fa-shopping-cart me-2"></i>Cart
        @if(session('cart'))
            <span class="badge bg-white text-amber ms-1">{{ count(session('cart')) }}</span>
        @endif
    </a>
</div>

<div class="row">
    <!-- Filters Sidebar -->
    <div class="col-lg-3 mb-4">
        <div class="card sticky-top" style="top: 20px;">
            <div class="card-header bg-white">
                <h5 class="mb-0">
                    <i class="fas fa-filter me-2"></i>Filters
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('books.index') }}" method="GET" id="filterForm">
                    <!-- Search -->
                    <div class="mb-4">
                        <label class="form-label fw-bold">Search</label>
                        <input type="text" 
                               name="search" 
                               class="form-control" 
                               placeholder="Title or author..."
                               value="{{ request('search') }}">
                    </div>

                    <!-- Category Filter -->
                    <div class="mb-4">
                        <label class="form-label fw-bold">Category</label>
                        <select name="category" class="form-select">
                            <option value="">All Categories</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }} ({{ $category->books_count }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Sort By -->
                    <div class="mb-4">
                        <label class="form-label fw-bold">Sort By</label>
                        <select name="sort" class="form-select">
                            <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Latest</option>
                            <option value="name" {{ request('sort') == 'name' ? 'selected' : '' }}>Name (A-Z)</option>
                            <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                            <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-amber w-100 mb-2">
                        <i class="fas fa-search me-2"></i>Apply Filters
                    </button>
                    <a href="{{ route('books.index') }}" class="btn btn-outline-secondary w-100">
                        <i class="fas fa-undo me-2"></i>Reset
                    </a>
                </form>
            </div>
        </div>
    </div>

    <!-- Books Grid -->
    <div class="col-lg-9">
        <!-- Results Info -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <span class="text-muted">
                Showing {{ $books->firstItem() ?? 0 }} - {{ $books->lastItem() ?? 0 }} of {{ $books->total() }} books
            </span>
        </div>

        @if($books->count() > 0)
            <div class="row g-4">
                @foreach($books as $book)
                <div class="col-md-4">
                    <div class="card h-100 book-card">
                        <a href="{{ route('books.show', $book->slug) }}" class="text-decoration-none">
                            @if($book->image)
                                <img src="{{ Storage::url($book->image) }}" 
                                     class="card-img-top" 
                                     alt="{{ $book->title }}"
                                     style="height: 300px; object-fit: cover;">
                            @else
                                <div class="card-img-top bg-light d-flex align-items-center justify-content-center" 
                                     style="height: 300px;">
                                    <i class="fas fa-book fa-4x text-muted"></i>
                                </div>
                            @endif
                        </a>
                        <div class="card-body d-flex flex-column">
                            <span class="badge bg-secondary mb-2 align-self-start">
                                {{ $book->category->name }}
                            </span>
                            <h5 class="card-title">
                                <a href="{{ route('books.show', $book->slug) }}" class="text-decoration-none text-dark">
                                    {{ $book->title }}
                                </a>
                            </h5>
                            @if($book->author)
                                <p class="text-muted small mb-2">
                                    <i class="fas fa-user me-1"></i>{{ $book->author }}
                                </p>
                            @endif
                            <p class="card-text text-muted small flex-grow-1">
                                {{ Str::limit($book->description, 100) }}
                            </p>
                            <div class="mt-auto">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h5 class="text-primary mb-0">
                                        Rp {{ number_format($book->price, 0, ',', '.') }}
                                    </h5>
                                    <small class="text-muted">
                                        <i class="fas fa-box me-1"></i>Stock: {{ $book->stock }}
                                    </small>
                                </div>
                                <form action="{{ route('cart.add', $book) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-amber w-100" {{ $book->stock < 1 ? 'disabled' : '' }}>
                                        <i class="fas fa-cart-plus me-2"></i>
                                        {{ $book->stock > 0 ? 'Add to Cart' : 'Out of Stock' }}
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-4">
                {{ $books->withQueryString()->links() }}
            </div>
        @else
            <!-- No Results -->
            <div class="card">
                <div class="card-body text-center py-5">
                    <i class="fas fa-book-open fa-4x text-muted mb-3"></i>
                    <h4 class="text-muted mb-3">No Books Found</h4>
                    <p class="text-muted mb-4">Try adjusting your filters or search terms</p>
                    <a href="{{ route('books.index') }}" class="btn btn-amber">
                        <i class="fas fa-undo me-2"></i>Reset Filters
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>

@push('styles')
<style>
    .book-card {
        transition: transform 0.3s, box-shadow 0.3s;
        border: none;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    }
    
    .book-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    }
    
    .text-amber {
        color: var(--amber-600);
    }
</style>
@endpush

@push('scripts')
<script>
    // Auto-submit form on select change
    document.querySelectorAll('#filterForm select').forEach(select => {
        select.addEventListener('change', function() {
            document.getElementById('filterForm').submit();
        });
    });
</script>
@endpush
@endsection

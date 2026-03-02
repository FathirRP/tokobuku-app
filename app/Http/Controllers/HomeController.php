<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Display home page with list of books
     */
    public function index(Request $request)
    {
        $categories = Category::withCount('books')->orderBy('name')->get();
        
        // Build query for books
        $query = Book::with('category')->where('stock', '>', 0);
        
        // Search functionality
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                  ->orWhere('author', 'like', '%' . $search . '%')
                  ->orWhere('description', 'like', '%' . $search . '%');
            });
        }
        
        // Filter by category
        $selectedCategory = null;
        if ($request->has('category') && $request->category != '') {
            $query->where('category_id', $request->category);
            $selectedCategory = Category::find($request->category);
        }
        
        $featuredBooks = $query->latest()->take(12)->get();

        return view('home', compact('featuredBooks', 'categories', 'selectedCategory'));
    }

    /**
     * Display books catalog/browse page
     */
    public function browse(Request $request)
    {
        $query = Book::with('category')->where('stock', '>', 0);

        // Search functionality
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                  ->orWhere('author', 'like', '%' . $search . '%')
                  ->orWhere('description', 'like', '%' . $search . '%');
            });
        }

        // Filter by category
        if ($request->has('category') && $request->category != '') {
            $query->where('category_id', $request->category);
        }

        // Sort by
        $sortBy = $request->get('sort', 'latest');
        switch($sortBy) {
            case 'price_low':
                $query->orderBy('price', 'asc');
                break;
            case 'price_high':
                $query->orderBy('price', 'desc');
                break;
            case 'name':
                $query->orderBy('title', 'asc');
                break;
            default:
                $query->orderBy('created_at', 'desc');
        }

        $books = $query->paginate(12);
        $categories = Category::withCount('books')->orderBy('name')->get();

        return view('books.index', compact('books', 'categories'));
    }

    /**
     * Display book detail page (Public - Landing Page)
     */
    public function show(Book $book)
    {
        $book->load('category');

        return view('book-detail-public', compact('book'));
    }

    /**
     * Display book detail page (Authenticated User with Sidebar)
     */
    public function showUser(Book $book)
    {
        $book->load('category');

        return view('book-detail-user', compact('book'));
    }
}

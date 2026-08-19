<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\User;
use App\Models\Category;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // General Stats for Main Dashboard kjhbkjshdkjh
        $stats = [
            'total_books' => Book::where('publish_status', 'PUBLISHED')->count(),
            'categories' => Category::count(),
            'new_books' => Book::where('publish_status', 'PUBLISHED')->latest()->take(5)->get(),
        ];

        return view('dashboard', compact('stats'));
    }
}

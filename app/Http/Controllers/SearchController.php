<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Venue;

class SearchController extends Controller
{
    public function search(Request $request)
    {
        $query = Venue::query();
        
        // Filter berdasarkan lokasi jika ada
        if ($request->filled('location')) {
            $query->where('address', 'like', '%' . $request->location . '%')
                  ->orWhere('city', 'like', '%' . $request->location . '%');
        }
        
        // Sorting
        switch ($request->sort) {
            case 'popularity':
                $query->orderBy('popularity', 'desc');
                break;
            case 'rating':
                $query->orderBy('rating', 'desc');
                break;
            case 'price_low':
                $query->orderBy('price_per_hour', 'asc');
                break;
            case 'price_high':
                $query->orderBy('price_per_hour', 'desc');
                break;
            default:
                $query->orderBy('popularity', 'desc');
        }
        
        $venues = $query->paginate(12);
        $totalVenues = Venue::count();
        
        return view('dashboard', compact('venues', 'totalVenues'));
    }
}
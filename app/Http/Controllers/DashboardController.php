<?php

namespace App\Http\Controllers;

use App\Models\Venue;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Ambil semua venue dengan pagination
        $venues = Venue::orderBy('popularity', 'desc')
                      ->paginate(8); // 8 venue per halaman
        
        $totalVenues = Venue::count();
        
        return view('dashboard', compact('venues', 'totalVenues'));
    }

    public function search(Request $request)
    {
        $query = Venue::query();
        
        // Filter berdasarkan lokasi
        if ($request->has('location') && !empty($request->location)) {
            $location = $request->location;
            $query->where(function($q) use ($location) {
                $q->where('city', 'like', "%{$location}%")
                  ->orWhere('address', 'like', "%{$location}%");
            });
        }
        
        // Sorting
        if ($request->has('sort')) {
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
        } else {
            $query->orderBy('popularity', 'desc');
        }
        
        $venues = $query->paginate(8);
        $totalVenues = $venues->total();
        
        return view('dashboard', compact('venues', 'totalVenues'));
    }
}
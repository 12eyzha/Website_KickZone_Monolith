<?php

namespace App\Http\Controllers;

use App\Models\SparringTeam;
use Illuminate\Http\Request;

class SparringController extends Controller
{
    public function index()
    {
        $teams = SparringTeam::where('is_active', true)
            ->orderBy('level', 'desc')
            ->orderBy('match_date', 'asc')
            ->paginate(6);

        return view('sparring-club', compact('teams'));
    }

    public function search(Request $request)
    {
        $query = SparringTeam::where('is_active', true);

        if (!empty($request->location)) {
            $query->where('location', 'like', '%' . $request->location . '%');
        }

        if (!empty($request->level)) {
            $query->where('level', '>=', $request->level);
        }

        if (!empty($request->date)) {
            $query->where('match_date', '>=', $request->date);
        }

        $teams = $query
            ->orderBy('level', 'desc')
            ->orderBy('match_date', 'asc')
            ->paginate(6);

        return view('sparring-club', compact('teams'));
    }

    public function join($id)
    {
        $team = SparringTeam::findOrFail($id);

        if ($team->member_count >= $team->max_members) {
            return back()->with('error', 'Maaf, tim ini sudah penuh.');
        }

        $team->increment('member_count');

        return back()->with('success', 'Berhasil bergabung dengan tim ' . $team->team_name . '!');
    }
}

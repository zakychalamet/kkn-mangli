<?php

namespace App\Http\Controllers;

use App\Models\Member;

class TeamController extends Controller
{
    public function index()
    {
        $coordinator = Member::where('position', 'Koordinator KKN')->first();
        $wakil = Member::where('position', 'Wakil Koordinator')->first();
        $members = Member::whereNotIn('position', ['Koordinator KKN', 'Wakil Koordinator'])->get();

        return view('pages.team', compact('coordinator', 'wakil', 'members'));
    }
}

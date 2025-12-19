<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\Program;
use App\Models\Gallery;
use App\Models\Message;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalMembers = Member::count();
        $totalPrograms = Program::count();
        $totalGalleries = Gallery::count();
        $totalMessages = Message::count();
        $unreadMessages = Message::where('is_read', false)->count();

        return view('admin.dashboard', compact('totalMembers', 'totalPrograms', 'totalGalleries', 'totalMessages', 'unreadMessages'));
    }
}

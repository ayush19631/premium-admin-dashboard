<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function index()
    {
        $user = [
            'name' => 'Ayush Kumar',
            'email' => 'ayush@example.com',
            'role' => 'Administrator',
            'phone' => '+91 98765 43210',
            'location' => 'New Delhi, India',
            'bio' => 'Full-stack developer passionate about building scalable web applications.',
            'joined' => 'January 2024',
            'last_login' => '2 hours ago',
        ];

        return view('profile.index', compact('user'));
    }
}

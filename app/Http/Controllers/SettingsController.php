<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function index()
    {
        $settings = [
            'notifications' => [
                'email' => true,
                'push' => true,
                'sms' => false,
            ],
            'privacy' => [
                'profile_visible' => true,
                'show_email' => false,
                'show_phone' => false,
            ],
            'preferences' => [
                'language' => 'English',
                'timezone' => 'Asia/Kolkata',
                'date_format' => 'DD/MM/YYYY',
            ],
        ];

        return view('settings.index', compact('settings'));
    }
}

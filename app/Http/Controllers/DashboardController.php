<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            [
                'title' => 'Total Revenue',
                'value' => '$45,231',
                'change' => '+20.1%',
                'trend' => 'up',
                'icon' => 'currency-dollar',
            ],
            [
                'title' => 'Active Users',
                'value' => '2,350',
                'change' => '+15.3%',
                'trend' => 'up',
                'icon' => 'users',
            ],
            [
                'title' => 'Active Services',
                'value' => '12',
                'change' => '+2',
                'trend' => 'up',
                'icon' => 'cube',
            ],
            [
                'title' => 'Pending Tasks',
                'value' => '7',
                'change' => '-3',
                'trend' => 'down',
                'icon' => 'clipboard-list',
            ],
        ];

        $recentActivity = [
            ['action' => 'New user registration', 'user' => 'John Doe', 'time' => '2 minutes ago'],
            ['action' => 'Service plan upgraded', 'user' => 'Jane Smith', 'time' => '15 minutes ago'],
            ['action' => 'Payment received', 'user' => 'Mike Johnson', 'time' => '1 hour ago'],
            ['action' => 'Support ticket resolved', 'user' => 'Sarah Wilson', 'time' => '2 hours ago'],
            ['action' => 'New service activated', 'user' => 'Tom Brown', 'time' => '3 hours ago'],
        ];

        return view('dashboard.index', compact('stats', 'recentActivity'));
    }
}

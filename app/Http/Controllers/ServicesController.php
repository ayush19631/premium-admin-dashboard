<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ServicesController extends Controller
{
    public function index()
    {
        $services = [
            [
                'id' => 1,
                'name' => 'Web Hosting',
                'description' => 'High-performance cloud hosting with 99.9% uptime',
                'status' => 'active',
                'price' => '$29.99/mo',
                'users' => 145,
            ],
            [
                'id' => 2,
                'name' => 'SSL Certificate',
                'description' => 'Enterprise-grade SSL encryption for your domains',
                'status' => 'active',
                'price' => '$9.99/mo',
                'users' => 230,
            ],
            [
                'id' => 3,
                'name' => 'Email Service',
                'description' => 'Professional email hosting with custom domains',
                'status' => 'active',
                'price' => '$4.99/mo',
                'users' => 89,
            ],
            [
                'id' => 4,
                'name' => 'CDN Service',
                'description' => 'Global content delivery network for fast loading',
                'status' => 'inactive',
                'price' => '$19.99/mo',
                'users' => 0,
            ],
            [
                'id' => 5,
                'name' => 'Database Hosting',
                'description' => 'Managed database service with automatic backups',
                'status' => 'active',
                'price' => '$14.99/mo',
                'users' => 67,
            ],
            [
                'id' => 6,
                'name' => 'API Gateway',
                'description' => 'Secure API management and rate limiting',
                'status' => 'maintenance',
                'price' => '$24.99/mo',
                'users' => 34,
            ],
        ];

        return view('services.index', compact('services'));
    }
}

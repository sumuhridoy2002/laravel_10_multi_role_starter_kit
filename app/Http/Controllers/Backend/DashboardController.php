<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        $data = [
            # Orders
            'total_pending'               => 185,
            'today_pending'               => 42,
            'total_confirmed'             => 8450,
            'today_confirmed'             => 35,
            'total_on_courier'            => 120,
            'today_on_courier'            => 55,
            'total_delivered'             => 7820,
            'today_delivered'             => 48,
            'total_canceled'              => 315,
            'today_canceled'              => 5,

            # Earnings
            'total_earns'                 => 850000, 
            'today_earns'                 => 85500,

            # Inventory & Taxonomy
            'total_products'              => 1250,
            'low_stock'                   => 28, 
            'total_categories'            => 15,
            'total_sub_categories'        => 45,
            'total_child_categories'      => 120,
            'total_grandchild_categories' => 350,
            'total_brands'                => 85,

            # Users & Engagement
            'total_staffs'                => 8,
            'total_customers'             => 12450,
            'banned_customers'            => 42,
            'total_reviews'               => 2100,
            'active_coupons'              => 12,
            'total_subscribers'           => 3500,
            'total_blogs'                 => 145
        ];

        return view('dashboard', compact('data'));
    }
}
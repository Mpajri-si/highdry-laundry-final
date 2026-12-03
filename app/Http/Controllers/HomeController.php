<?php

namespace App\Http\Controllers;

use App\Models\Promo;
use App\Models\Service;

class HomeController extends Controller
{
    public function index()
    {
        $promos = Promo::where('is_active', true)
            ->whereDate('start_date', '<=', today())
            ->whereDate('end_date', '>=', today())
            ->latest()->take(3)->get();

        $popular = Service::active()
            ->withCount('orderItems')
            ->orderByDesc('order_items_count')
            ->take(3)->get();

        return view('public.home', compact('promos', 'popular'));
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Promo;
use App\Models\Service;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $promos = Promo::where('is_active', true)->get();

        $popularServices = Service::active()
            ->withCount('orderItems')
            ->orderByDesc('order_items_count')
            ->take(3)
            ->get();

        return view('public.home', compact('promos', 'popularServices'));
    }
}

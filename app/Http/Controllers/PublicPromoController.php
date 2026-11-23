<?php

namespace App\Http\Controllers;

use App\Models\Promo;

class PublicPromoController extends Controller
{
    public function index()
    {
        $promos = Promo::where('is_active', true)
            ->whereDate('end_date', '>=', today())
            ->orderBy('end_date')
            ->paginate(6);

        return view('public.promos', compact('promos'));
    }
}

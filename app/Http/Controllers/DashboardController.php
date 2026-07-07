<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total' => Item::count(),
            'active' => Item::where('is_active', true)->count(),
            'low_stock' => Item::whereColumn('quantity', '<=', 'reorder_level')->count(),
            'total_value' => Item::selectRaw('SUM(price * quantity) as value')->value('value') ?? 0,
        ];

        $recentItems = Item::latest()->take(5)->get();

        $topCategories = Item::selectRaw('category, COUNT(*) as total')
            ->whereNotNull('category')
            ->groupBy('category')
            ->orderByDesc('total')
            ->take(5)
            ->get();

        return view('dashboard', compact('stats', 'recentItems', 'topCategories'));
    }
}

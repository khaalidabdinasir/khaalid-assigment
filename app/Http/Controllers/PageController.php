<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\View\View;

class PageController extends Controller
{
    public function categories(): View
    {
        $categories = Item::selectRaw('category, COUNT(*) as total, SUM(quantity) as stock, SUM(price * quantity) as value')
            ->whereNotNull('category')
            ->groupBy('category')
            ->orderBy('category')
            ->get();

        return view('pages.categories', compact('categories'));
    }

    public function reports(): View
    {
        $byCategory = Item::selectRaw('category, COUNT(*) as total, SUM(price * quantity) as value')
            ->whereNotNull('category')
            ->groupBy('category')
            ->orderByDesc('value')
            ->get();

        $lowStock = Item::whereColumn('quantity', '<=', 'reorder_level')->orderBy('quantity')->take(8)->get();

        $stats = [
            'total_items' => Item::count(),
            'total_value' => Item::selectRaw('SUM(price * quantity) as value')->value('value') ?? 0,
            'avg_price' => Item::avg('price') ?? 0,
        ];

        return view('pages.reports', compact('byCategory', 'lowStock', 'stats'));
    }

    public function settings(): View
    {
        return view('pages.settings');
    }
}

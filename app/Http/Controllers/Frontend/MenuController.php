<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        // Start building the query
        $query = Menu::query()->with('categories');

        // Filter by single category (changed from multiple to single)
        if ($request->has('category') && !empty($request->category)) {
            $categoryId = $request->category;
            $query->whereHas('categories', function($q) use ($categoryId) {
                $q->where('categories.id', $categoryId);
            });
        }

        // Apply search filter
        if ($request->has('q') && !empty($request->q)) {
            $search = $request->q;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('description', 'like', '%' . $search . '%');
            });
        }

        // Apply price sorting
        if ($request->has('sort_price') && in_array($request->sort_price, ['asc', 'desc'])) {
            $query->orderBy('price', $request->sort_price);
        } else {
            // Default sorting if none selected
            $query->latest();
        }

        // Get paginated results - 12 items per page (increased from 6)
        $menus = $query->paginate(12)->withQueryString();
        
        // Get all categories for the filter sidebar
        $categories = Category::orderBy('name')->get();

        // Get count of all menus for the info alert
        $totalMenus = Menu::count();

        return view('menus.index', compact('menus', 'categories', 'totalMenus'));
    }

    public function show(Menu $menu)
    {
        // Load categories relationship
        $menu->load('categories');

        // Get related products (products from the same categories, excluding the current one)
        $relatedMenus = Menu::whereHas('categories', function($query) use ($menu) {
            $query->whereIn('categories.id', $menu->categories->pluck('id'));
        })
        ->where('id', '!=', $menu->id)
        ->inRandomOrder()
        ->limit(8) // Changed from paginate to limit for better performance
        ->get();

        // If not enough related products, get random products
        if ($relatedMenus->count() < 8) {
            $additionalCount = 8 - $relatedMenus->count();
            
            $additionalMenus = Menu::where('id', '!=', $menu->id)
                ->whereNotIn('id', $relatedMenus->pluck('id'))
                ->inRandomOrder()
                ->limit($additionalCount)
                ->get();
            
            $relatedMenus = $relatedMenus->merge($additionalMenus);
        }

        return view('menus.show', compact('menu', 'relatedMenus'));
    }
}   
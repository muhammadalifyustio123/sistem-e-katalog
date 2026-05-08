<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\MenuStoreRequest;
use App\Models\Category;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MenuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $menus = Menu::with('categories')->get();
        return view('admin.menus.index', compact('menus'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.menus.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'spec_keys' => 'sometimes|array',
            'spec_values' => 'sometimes|array',
        ]);

        // Handle image upload
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('menu_images', 'public');
        }

        // Combine spec keys and values
        $specifications = [];
        if (!empty($request->spec_keys) && !empty($request->spec_values)) {
            $specifications = array_combine($request->spec_keys, $request->spec_values);
        }

        // Create menu (without category_id field)
        $menu = Menu::create([
            'name' => $validated['name'],
            'description' => $validated['description'],
            'price' => $validated['price'],
            'stock' => $validated['stock'],
            'image' => $imagePath,
            'specifications' => $specifications,
        ]);

        // Attach category to pivot table
        $menu->categories()->attach($validated['category_id']);

        return redirect()->route('admin.menus.index')
            ->with('success', 'Produk berhasil ditambahkan');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Menu $menu)
{
    $categories = Category::orderBy('name')->get();
    
    // Load categories relationship
    $menu->load('categories');
    
    // Get the first (primary) category ID if exists
    $selectedCategoryId = $menu->categories->first()->id ?? null;
    
    // Handle specifications data structure
    $specKeys = [];
    $specValues = [];
    
    $specifications = is_array($menu->specifications) 
        ? $menu->specifications 
        : (json_decode($menu->specifications, true) ?: []);
    
    // Check if this is old data structure (where keys and values are the same)
    if (!empty($specifications)) {
        $firstKey = array_key_first($specifications);
        $firstValue = $specifications[$firstKey] ?? null;
        
        // Detect if this is old structure (keys and values are identical)
        $isOldStructure = ($firstKey === $firstValue);
        
        if ($isOldStructure) {
            // Old structure: convert to proper key-value pairs
            $tempSpecs = [];
            foreach ($specifications as $key => $value) {
                $tempSpecs[$key] = $value; // Keep as is for now, will be fixed on update
            }
            $specifications = $tempSpecs;
        }
        
        // Prepare for form (always separate keys and values)
        $specKeys = array_keys($specifications);
        $specValues = array_values($specifications);
    }
    
    return view('admin.menus.edit', compact('menu', 'categories', 'specKeys', 'specValues', 'selectedCategoryId'));
}

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Menu $menu)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'description' => 'nullable|string',
        'price' => 'required|numeric|min:0',
        'stock' => 'required|integer|min:0',
        'category_id' => 'required|exists:categories,id',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        'spec_keys' => 'sometimes|array',
        'spec_values' => 'sometimes|array',
    ]);

    // Handle image upload
    if ($request->hasFile('image')) {
        // Delete old image if exists
        if ($menu->image) {
            Storage::disk('public')->delete($menu->image);
        }
        $validated['image'] = $request->file('image')->store('menu_images', 'public');
    }

    // Handle specifications - FIXED VERSION
    $specifications = [];
    if (!empty($request->spec_keys) && !empty($request->spec_values)) {
        // Ensure both arrays have the same length
        $keys = $request->spec_keys;
        $values = $request->spec_values;
        
        $minLength = min(count($keys), count($values));
        
        for ($i = 0; $i < $minLength; $i++) {
            // Only add if both key and value are not empty
            if (!empty(trim($keys[$i])) && !empty(trim($values[$i]))) {
                $specifications[trim($keys[$i])] = trim($values[$i]);
            }
        }
    }
    
    $validated['specifications'] = $specifications;

    // Remove category_id from validated data (not a field in menus table)
    $categoryId = $validated['category_id'];
    unset($validated['category_id']);

    // Update menu
    $menu->update($validated);
    
    // Sync categories (replace with single category)
    $menu->categories()->sync([$categoryId]);

    return redirect()->route('admin.menus.index')
        ->with('success', 'Produk berhasil diperbarui');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Menu $menu)
    {
        // Delete image if exists
        if ($menu->image) {
            Storage::disk('public')->delete($menu->image);
        }
        
        // Detach all categories from pivot table
        $menu->categories()->detach();
        
        // Delete menu
        $menu->delete();
        
        return redirect()->route('admin.menus.index')
            ->with('danger', 'Produk berhasil dihapus');
    }
}
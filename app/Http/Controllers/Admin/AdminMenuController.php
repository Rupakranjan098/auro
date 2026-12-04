<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\MenuItem;
use App\Models\AdminAuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class AdminMenuController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('menuItems')->orderBy('sort_order')->get();
        $menuItems = MenuItem::with('category')->latest()->paginate(25);

        return view('admin.menu.index', compact('categories', 'menuItems'));
    }

    public function storeCategory(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'description' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer',
        ]);

        $category = Category::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'description' => $validated['description'] ?? null,
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => true,
        ]);

        AdminAuditLog::record('created_category', 'menu', ['name' => $category->name]);

        return redirect()->back()->with('success', 'Category created successfully.');
    }

    public function updateCategory(Request $request, int $id)
    {
        $category = Category::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'description' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer',
        ]);

        $category->update([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'description' => $validated['description'] ?? null,
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        AdminAuditLog::record('updated_category', 'menu', ['name' => $category->name]);

        return redirect()->back()->with('success', "Category {$category->name} updated.");
    }

    public function deleteCategory(int $id)
    {
        $category = Category::findOrFail($id);
        $name = $category->name;
        $category->delete();

        AdminAuditLog::record('deleted_category', 'menu', ['name' => $name]);

        return redirect()->back()->with('success', "Category {$name} deleted.");
    }

    public function storeItem(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:150',
            'description' => 'nullable|string|max:1000',
            'price' => 'required|numeric|min:0',
            'discounted_price' => 'nullable|numeric|min:0|lt:price',
            'dietary_type' => 'required|in:veg,non-veg,vegan,egg',
            'is_spicy' => 'nullable|boolean',
            'is_chef_special' => 'nullable|boolean',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('menu', 'public');
        }

        $item = MenuItem::create([
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']) . '-' . rand(100, 999),
            'description' => $validated['description'] ?? null,
            'price' => $validated['price'],
            'discounted_price' => $validated['discounted_price'] ?? null,
            'dietary_type' => $validated['dietary_type'],
            'is_spicy' => $request->boolean('is_spicy'),
            'is_chef_special' => $request->boolean('is_chef_special'),
            'is_available' => true,
            'image' => $imagePath,
        ]);

        AdminAuditLog::record('created_menu_item', 'menu', ['name' => $item->name, 'price' => $item->price]);

        return redirect()->back()->with('success', "{$item->name} added to menu.");
    }

    public function updateItem(Request $request, int $id)
    {
        $item = MenuItem::findOrFail($id);

        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:150',
            'description' => 'nullable|string|max:1000',
            'price' => 'required|numeric|min:0',
            'discounted_price' => 'nullable|numeric|min:0|lt:price',
            'dietary_type' => 'required|in:veg,non-veg,vegan,egg',
            'is_spicy' => 'nullable|boolean',
            'is_chef_special' => 'nullable|boolean',
            'is_available' => 'nullable|boolean',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $imagePath = $item->image;
        if ($request->hasFile('image')) {
            if ($item->image && Storage::disk('public')->exists($item->image)) {
                Storage::disk('public')->delete($item->image);
            }
            $imagePath = $request->file('image')->store('menu', 'public');
        }

        $item->update([
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'price' => $validated['price'],
            'discounted_price' => $validated['discounted_price'] ?? null,
            'dietary_type' => $validated['dietary_type'],
            'is_spicy' => $request->boolean('is_spicy'),
            'is_chef_special' => $request->boolean('is_chef_special'),
            'is_available' => $request->has('is_available') ? $request->boolean('is_available') : $item->is_available,
            'image' => $imagePath,
        ]);

        AdminAuditLog::record('updated_menu_item', 'menu', ['name' => $item->name, 'price' => $item->price]);

        return redirect()->back()->with('success', "{$item->name} updated successfully.");
    }

    public function toggleItemAvailability(int $id)
    {
        $item = MenuItem::findOrFail($id);
        $item->is_available = !$item->is_available;
        $item->save();

        AdminAuditLog::record('toggled_menu_item_availability', 'menu', ['name' => $item->name, 'available' => $item->is_available]);

        return response()->json(['success' => true, 'is_available' => $item->is_available]);
    }

    public function deleteItem(int $id)
    {
        $item = MenuItem::findOrFail($id);
        $name = $item->name;
        $item->delete();

        AdminAuditLog::record('deleted_menu_item', 'menu', ['name' => $name]);

        return redirect()->back()->with('success', "{$name} deleted.");
    }
}

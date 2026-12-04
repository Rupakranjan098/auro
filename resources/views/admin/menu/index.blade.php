@extends('admin.layouts.admin')

@section('title', 'Food Menu & Dish Management | AURA Admin')

@section('admin-content')
<div class="space-y-8">

    <!-- Header Actions -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-emerald-900/80">
        <div>
            <h1 class="font-serif text-2xl sm:text-3xl font-bold text-white flex items-center gap-3">
                <i class="fa-solid fa-utensils text-gold-400"></i> Food Menu &amp; Dish Management
            </h1>
            <p class="text-xs text-gray-400 mt-1">Manage culinary categories, pricing, dietary tags, and live stock availability.</p>
        </div>
        <div class="flex items-center gap-2.5 flex-wrap">
            <button onclick="document.getElementById('add-dish-modal').classList.remove('hidden')" class="px-4 py-2.5 rounded-xl btn-gold text-xs font-bold uppercase tracking-wider flex items-center gap-1.5 shadow-md">
                <i class="fa-solid fa-plus"></i> Add New Dish
            </button>
            <button onclick="document.getElementById('add-category-modal').classList.remove('hidden')" class="px-4 py-2.5 rounded-xl bg-emerald-900 border border-gold-500/40 text-gold-300 hover:bg-emerald-800 text-xs font-bold uppercase tracking-wider flex items-center gap-1.5 transition">
                <i class="fa-solid fa-folder-plus"></i> Add Category
            </button>
        </div>
    </div>

    <!-- Categories Strip -->
    <div class="flex items-center gap-3 overflow-x-auto pb-2">
        @foreach($categories as $cat)
        <div class="admin-card px-4 py-2 rounded-xl border border-gold-500/20 text-xs flex items-center gap-2.5 whitespace-nowrap shadow-sm group">
            <span class="font-bold text-white">{{ $cat->name }}</span>
            <span class="px-2 py-0.5 rounded-full bg-emerald-950 text-gold-400 text-[10px] font-bold">{{ $cat->menu_items_count }} items</span>
            <div class="flex items-center gap-1 opacity-60 group-hover:opacity-100 transition">
                <button onclick="openEditCategoryModal({{ json_encode($cat) }})" class="text-gray-400 hover:text-gold-400 text-[11px]" title="Edit Category">
                    <i class="fa-solid fa-pen"></i>
                </button>
                <form action="{{ route('admin.menu.category.delete', $cat->id) }}" method="POST" onsubmit="return confirm('Delete category {{ $cat->name }}? Dishes inside will be affected.');" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-gray-400 hover:text-red-400 text-[11px]" title="Delete Category">
                        <i class="fa-regular fa-trash-can"></i>
                    </button>
                </form>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Dishes Table -->
    <div class="admin-card rounded-2xl border border-gold-500/20 overflow-hidden shadow-2xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-emerald-950 text-gold-300 uppercase tracking-wider font-semibold border-b border-emerald-900/80">
                    <tr>
                        <th class="p-4">Dish</th>
                        <th class="p-4">Category</th>
                        <th class="p-4">Dietary Type</th>
                        <th class="p-4">Price</th>
                        <th class="p-4 text-center">Availability</th>
                        <th class="p-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-emerald-900/60 text-gray-300">
                    @forelse($menuItems as $item)
                    <tr class="hover:bg-emerald-900/30 transition">
                        <td class="p-4">
                            <div class="flex items-center gap-3">
                                @if($item->image)
                                <img src="{{ asset($item->image) }}" alt="{{ $item->name }}" class="w-10 h-10 rounded-lg object-cover flex-shrink-0 border border-gold-500/20">
                                @else
                                <div class="w-10 h-10 rounded-lg bg-emerald-950 flex items-center justify-center text-gold-400/40 text-xs flex-shrink-0">
                                    <i class="fa-solid fa-utensils"></i>
                                </div>
                                @endif
                                <div>
                                    <span class="text-white font-bold text-sm block">{{ $item->name }}</span>
                                    <span class="text-[11px] text-gray-400 line-clamp-1 max-w-xs">{{ $item->description }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="p-4 text-gray-300">{{ $item->category?->name }}</td>
                        <td class="p-4">
                            @if($item->dietary_type === 'veg' || $item->dietary_type === 'vegan')
                            <span class="badge-veg px-2.5 py-1 rounded-full bg-green-900/50 text-green-300 border border-green-500/40 text-[10px] font-black uppercase inline-flex items-center gap-1">
                                <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span> Veg
                            </span>
                            @else
                            <span class="badge-nonveg px-2.5 py-1 rounded-full bg-red-900/50 text-red-300 border border-red-500/40 text-[10px] font-black uppercase inline-flex items-center gap-1">
                                <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span> Non-Veg
                            </span>
                            @endif
                            @if($item->is_chef_special)
                            <span class="ml-1 text-gold-400 text-[10px]"><i class="fa-solid fa-crown" title="Chef Special"></i></span>
                            @endif
                            @if($item->is_spicy)
                            <span class="ml-1 text-red-400 text-[10px]"><i class="fa-solid fa-pepper-hot" title="Spicy"></i></span>
                            @endif
                        </td>
                        <td class="p-4 font-serif text-sm font-black admin-price text-gold-400">
                            ₹{{ number_format($item->effective_price, 2) }}
                            @if($item->discounted_price)
                            <span class="text-[10px] text-gray-500 line-through block">₹{{ number_format($item->price, 2) }}</span>
                            @endif
                        </td>
                        <td class="p-4 text-center">
                            <button onclick="toggleAvailability({{ $item->id }}, this)" class="px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider transition {{ $item->is_available ? 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/40' : 'bg-gray-800 text-gray-500 border border-gray-700' }}">
                                {{ $item->is_available ? 'In Stock' : 'Out of Stock' }}
                            </button>
                        </td>
                        <td class="p-4 text-right">
                            <div class="flex items-center justify-end gap-1.5">
                                <button onclick="openEditDishModal({{ json_encode($item) }})" class="p-1.5 text-gray-400 hover:text-gold-400 transition" title="Edit Dish">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </button>
                                <form action="{{ route('admin.menu.item.delete', $item->id) }}" method="POST" onsubmit="return confirm('Delete {{ $item->name }}?');" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1.5 text-gray-500 hover:text-red-400 transition" title="Delete Dish">
                                        <i class="fa-regular fa-trash-can"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="p-8 text-center text-gray-400">No dishes created yet.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-emerald-900/80">
            {{ $menuItems->links() }}
        </div>
    </div>

</div>

<!-- Modal: Add New Dish -->
<div id="add-dish-modal" class="fixed inset-0 z-50 hidden bg-black/80 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="admin-card max-w-lg w-full rounded-2xl p-6 border border-gold-500/40 shadow-2xl space-y-4 max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between pb-2 border-b border-emerald-900/80">
            <h3 class="font-serif text-lg font-bold text-white">Create Culinary Dish</h3>
            <button onclick="document.getElementById('add-dish-modal').classList.add('hidden')" class="text-gray-400 hover:text-white">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form action="{{ route('admin.menu.item.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4 text-xs">
            @csrf
            <div>
                <label class="block font-bold text-gray-300 mb-1">Category</label>
                <select name="category_id" required class="w-full bg-emerald-950 border border-gold-500/30 rounded-xl px-3 py-2 text-white">
                    @foreach($categories as $c)
                    <option value="{{ $c->id }}">{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block font-bold text-gray-300 mb-1">Dish Name</label>
                <input type="text" name="name" required placeholder="e.g. Royal Zafrani Murgh" class="w-full bg-emerald-950 border border-gold-500/30 rounded-xl px-3 py-2 text-white">
            </div>
            <div>
                <label class="block font-bold text-gray-300 mb-1">Description &amp; Ingredients</label>
                <textarea name="description" rows="2" placeholder="Rich awadhi gravy, saffron milk..." class="w-full bg-emerald-950 border border-gold-500/30 rounded-xl px-3 py-2 text-white"></textarea>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-bold text-gray-300 mb-1">Price (₹)</label>
                    <input type="number" step="0.01" name="price" required placeholder="450" class="w-full bg-emerald-950 border border-gold-500/30 rounded-xl px-3 py-2 text-white">
                </div>
                <div>
                    <label class="block font-bold text-gray-300 mb-1">Discount Price (Optional)</label>
                    <input type="number" step="0.01" name="discounted_price" placeholder="399" class="w-full bg-emerald-950 border border-gold-500/30 rounded-xl px-3 py-2 text-white">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-bold text-gray-300 mb-1">Dietary Tag</label>
                    <select name="dietary_type" class="w-full bg-emerald-950 border border-gold-500/30 rounded-xl px-3 py-2 text-white">
                        <option value="veg">Vegetarian 🟢</option>
                        <option value="non-veg">Non-Vegetarian 🔴</option>
                        <option value="vegan">Pure Vegan</option>
                        <option value="egg">Egg</option>
                    </select>
                </div>
                <div>
                    <label class="block font-bold text-gray-300 mb-1">Dish Photography</label>
                    <input type="file" name="image" accept="image/*" class="w-full bg-emerald-950 border border-gold-500/30 rounded-xl px-2 py-1 text-gray-400">
                </div>
            </div>
            <div class="flex items-center gap-6 pt-1">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_chef_special" value="1" class="rounded accent-gold-500">
                    <span class="text-white font-medium">Chef's Special Crown</span>
                </label>
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_spicy" value="1" class="rounded accent-gold-500">
                    <span class="text-white font-medium">Spicy Tag</span>
                </label>
            </div>
            <button type="submit" class="w-full py-3 rounded-xl btn-gold font-bold uppercase tracking-wider text-xs shadow-lg">
                Add Dish to Menu
            </button>
        </form>
    </div>
</div>

<!-- Modal: Edit Dish -->
<div id="edit-dish-modal" class="fixed inset-0 z-50 hidden bg-black/80 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="admin-card max-w-lg w-full rounded-2xl p-6 border border-gold-500/40 shadow-2xl space-y-4 max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between pb-2 border-b border-emerald-900/80">
            <h3 class="font-serif text-lg font-bold text-white">Edit Culinary Dish</h3>
            <button onclick="document.getElementById('edit-dish-modal').classList.add('hidden')" class="text-gray-400 hover:text-white">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form id="edit-dish-form" method="POST" enctype="multipart/form-data" class="space-y-4 text-xs">
            @csrf
            @method('PUT')
            <div>
                <label class="block font-bold text-gray-300 mb-1">Category</label>
                <select name="category_id" id="edit-dish-category" required class="w-full bg-emerald-950 border border-gold-500/30 rounded-xl px-3 py-2 text-white">
                    @foreach($categories as $c)
                    <option value="{{ $c->id }}">{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block font-bold text-gray-300 mb-1">Dish Name</label>
                <input type="text" name="name" id="edit-dish-name" required class="w-full bg-emerald-950 border border-gold-500/30 rounded-xl px-3 py-2 text-white">
            </div>
            <div>
                <label class="block font-bold text-gray-300 mb-1">Description &amp; Ingredients</label>
                <textarea name="description" id="edit-dish-desc" rows="2" class="w-full bg-emerald-950 border border-gold-500/30 rounded-xl px-3 py-2 text-white"></textarea>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-bold text-gray-300 mb-1">Price (₹)</label>
                    <input type="number" step="0.01" name="price" id="edit-dish-price" required class="w-full bg-emerald-950 border border-gold-500/30 rounded-xl px-3 py-2 text-white">
                </div>
                <div>
                    <label class="block font-bold text-gray-300 mb-1">Discount Price (Optional)</label>
                    <input type="number" step="0.01" name="discounted_price" id="edit-dish-discount" class="w-full bg-emerald-950 border border-gold-500/30 rounded-xl px-3 py-2 text-white">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-bold text-gray-300 mb-1">Dietary Tag</label>
                    <select name="dietary_type" id="edit-dish-dietary" class="w-full bg-emerald-950 border border-gold-500/30 rounded-xl px-3 py-2 text-white">
                        <option value="veg">Vegetarian 🟢</option>
                        <option value="non-veg">Non-Vegetarian 🔴</option>
                        <option value="vegan">Pure Vegan</option>
                        <option value="egg">Egg</option>
                    </select>
                </div>
                <div>
                    <label class="block font-bold text-gray-300 mb-1">Update Photography (Optional)</label>
                    <input type="file" name="image" accept="image/*" class="w-full bg-emerald-950 border border-gold-500/30 rounded-xl px-2 py-1 text-gray-400">
                </div>
            </div>
            <div class="flex items-center gap-6 pt-1">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_chef_special" id="edit-dish-special" value="1" class="rounded accent-gold-500">
                    <span class="text-white font-medium">Chef's Special Crown</span>
                </label>
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_spicy" id="edit-dish-spicy" value="1" class="rounded accent-gold-500">
                    <span class="text-white font-medium">Spicy Tag</span>
                </label>
            </div>
            <button type="submit" class="w-full py-3 rounded-xl btn-gold font-bold uppercase tracking-wider text-xs shadow-lg">
                Update Dish
            </button>
        </form>
    </div>
</div>

<!-- Modal: Add Category -->
<div id="add-category-modal" class="fixed inset-0 z-50 hidden bg-black/80 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="admin-card max-w-sm w-full rounded-2xl p-6 border border-gold-500/40 shadow-2xl space-y-4">
        <div class="flex items-center justify-between pb-2 border-b border-emerald-900/80">
            <h3 class="font-serif text-lg font-bold text-white">Create Category</h3>
            <button onclick="document.getElementById('add-category-modal').classList.add('hidden')" class="text-gray-400 hover:text-white">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <form action="{{ route('admin.menu.category.store') }}" method="POST" class="space-y-4 text-xs">
            @csrf
            <div>
                <label class="block font-bold text-gray-300 mb-1">Category Name</label>
                <input type="text" name="name" required placeholder="e.g. Sizzling Starters" class="w-full bg-emerald-950 border border-gold-500/30 rounded-xl px-3 py-2 text-white">
            </div>
            <div>
                <label class="block font-bold text-gray-300 mb-1">Description (Optional)</label>
                <input type="text" name="description" placeholder="Brief note" class="w-full bg-emerald-950 border border-gold-500/30 rounded-xl px-3 py-2 text-white">
            </div>
            <button type="submit" class="w-full py-3 rounded-xl btn-gold font-bold uppercase tracking-wider text-xs">
                Save Category
            </button>
        </form>
    </div>
</div>

<!-- Modal: Edit Category -->
<div id="edit-category-modal" class="fixed inset-0 z-50 hidden bg-black/80 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="admin-card max-w-sm w-full rounded-2xl p-6 border border-gold-500/40 shadow-2xl space-y-4">
        <div class="flex items-center justify-between pb-2 border-b border-emerald-900/80">
            <h3 class="font-serif text-lg font-bold text-white">Edit Category</h3>
            <button onclick="document.getElementById('edit-category-modal').classList.add('hidden')" class="text-gray-400 hover:text-white">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <form id="edit-category-form" method="POST" class="space-y-4 text-xs">
            @csrf
            @method('PUT')
            <div>
                <label class="block font-bold text-gray-300 mb-1">Category Name</label>
                <input type="text" name="name" id="edit-category-name" required class="w-full bg-emerald-950 border border-gold-500/30 rounded-xl px-3 py-2 text-white">
            </div>
            <div>
                <label class="block font-bold text-gray-300 mb-1">Description (Optional)</label>
                <input type="text" name="description" id="edit-category-desc" class="w-full bg-emerald-950 border border-gold-500/30 rounded-xl px-3 py-2 text-white">
            </div>
            <button type="submit" class="w-full py-3 rounded-xl btn-gold font-bold uppercase tracking-wider text-xs">
                Save Changes
            </button>
        </form>
    </div>
</div>

<script>
async function toggleAvailability(id, btn) {
    try {
        const response = await fetch(`/admin/menu/item/${id}/toggle`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            }
        });
        const data = await response.json();
        if (data.success) {
            if (data.is_available) {
                btn.className = "px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider transition bg-emerald-500/20 text-emerald-300 border border-emerald-500/40";
                btn.textContent = "In Stock";
            } else {
                btn.className = "px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider transition bg-gray-800 text-gray-500 border border-gray-700";
                btn.textContent = "Out of Stock";
            }
        }
    } catch (e) {
        alert('Toggle failed.');
    }
}

function openEditDishModal(item) {
    const form = document.getElementById('edit-dish-form');
    form.action = `/admin/menu/item/${item.id}`;
    document.getElementById('edit-dish-name').value = item.name;
    document.getElementById('edit-dish-category').value = item.category_id;
    document.getElementById('edit-dish-desc').value = item.description || '';
    document.getElementById('edit-dish-price').value = item.price;
    document.getElementById('edit-dish-discount').value = item.discounted_price || '';
    document.getElementById('edit-dish-dietary').value = item.dietary_type;
    document.getElementById('edit-dish-special').checked = Boolean(item.is_chef_special);
    document.getElementById('edit-dish-spicy').checked = Boolean(item.is_spicy);
    document.getElementById('edit-dish-modal').classList.remove('hidden');
}

function openEditCategoryModal(cat) {
    const form = document.getElementById('edit-category-form');
    form.action = `/admin/menu/category/${cat.id}`;
    document.getElementById('edit-category-name').value = cat.name;
    document.getElementById('edit-category-desc').value = cat.description || '';
    document.getElementById('edit-category-modal').classList.remove('hidden');
}
</script>
@endsection

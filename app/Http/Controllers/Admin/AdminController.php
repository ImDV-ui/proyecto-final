<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\CustomOrder;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalRevenue = Order::where('payment_status', 'paid')->sum('total') +
            CustomOrder::where('payment_status', 'pagado')->sum('total_price');

        $totalOrders = Order::count();
        $totalCustomOrders = CustomOrder::count();
        $pendingCustomOrders = CustomOrder::where('status', 'solicitud_recibida')->count();
        $lowStockProducts = Product::where('stock', '<=', 5)->count();
        $totalUsers = User::count();

        $recentOrders = Order::latest()->take(5)->get();
        $recentCustomOrders = CustomOrder::with('user')->latest()->take(5)->get();
        $lowStockList = Product::where('stock', '<=', 5)->orderBy('stock', 'asc')->take(5)->get();

        return view('admin.dashboard', compact(
            'totalRevenue',
            'totalOrders',
            'totalCustomOrders',
            'pendingCustomOrders',
            'lowStockProducts',
            'totalUsers',
            'recentOrders',
            'recentCustomOrders',
            'lowStockList'
        ));
    }

    // --- PRODUCTOS ---

    public function products(Request $request)
    {
        $query = Product::with('category');

        if ($request->filled('q')) {
            $query->where('name', 'like', "%{$request->q}%");
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('material')) {
            $query->where('material', $request->material);
        }

        $products = $query->latest()->paginate(15)->withQueryString();
        $categories = Category::all();

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function createProduct()
    {
        $categories = Category::all();
        $materials = ['PLA', 'PETG', 'Resina', 'TPU', 'ABS'];

        return view('admin.products.create', compact('categories', 'materials'));
    }

    public function storeProduct(Request $request)
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'material' => ['required', 'string'],
            'colors_input' => ['nullable', 'string'], // Separados por coma
            'dimensions' => ['nullable', 'string', 'max:100'],
            'weight_grams' => ['nullable', 'integer', 'min:0'],
            'infill_percentage' => ['required', 'integer', 'between:10,100'],
            'layer_height' => ['required', 'string', 'max:50'],
            'image' => ['nullable', 'image', 'max:5120'],
            'image_url' => ['nullable', 'url', 'max:500'],
            'is_featured' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $imageUrl = $validated['image_url'] ?? null;
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products', 'public');
            $imageUrl = '/storage/'.$path;
        }

        if (! $imageUrl) {
            $imageUrl = 'https://images.unsplash.com/photo-1581092160607-ee22621dd758?auto=format&fit=crop&w=800&q=80';
        }

        $colors = [];
        if (! empty($validated['colors_input'])) {
            $colors = array_values(array_filter(array_map('trim', explode(',', $validated['colors_input']))));
        }
        if (empty($colors)) {
            $colors = ['Negro', 'Blanco', 'Gris'];
        }

        $slug = Str::slug($validated['name']);
        if (Product::where('slug', $slug)->exists()) {
            $slug .= '-'.Str::random(4);
        }

        Product::create([
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'slug' => $slug,
            'description' => $validated['description'],
            'price' => $validated['price'],
            'stock' => $validated['stock'],
            'material' => $validated['material'],
            'colors' => $colors,
            'dimensions' => $validated['dimensions'] ?? '100 x 100 x 100 mm',
            'weight_grams' => $validated['weight_grams'] ?? 100,
            'infill_percentage' => $validated['infill_percentage'],
            'layer_height' => $validated['layer_height'],
            'image_url' => $imageUrl,
            'gallery' => [$imageUrl],
            'is_featured' => $request->boolean('is_featured'),
            'is_active' => $request->has('is_active') ? $request->boolean('is_active') : true,
        ]);

        return redirect()->route('admin.products.index')->with('success', 'Producto creado exitosamente.');
    }

    public function editProduct(int $id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::all();
        $materials = ['PLA', 'PETG', 'Resina', 'TPU', 'ABS'];

        return view('admin.products.edit', compact('product', 'categories', 'materials'));
    }

    public function updateProduct(Request $request, int $id)
    {
        $product = Product::findOrFail($id);

        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'material' => ['required', 'string'],
            'colors_input' => ['nullable', 'string'],
            'dimensions' => ['nullable', 'string', 'max:100'],
            'weight_grams' => ['nullable', 'integer', 'min:0'],
            'infill_percentage' => ['required', 'integer', 'between:10,100'],
            'layer_height' => ['required', 'string', 'max:50'],
            'image' => ['nullable', 'image', 'max:5120'],
            'image_url' => ['nullable', 'url', 'max:500'],
            'is_featured' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $imageUrl = $product->image_url;
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products', 'public');
            $imageUrl = '/storage/'.$path;
        } elseif (! empty($validated['image_url'])) {
            $imageUrl = $validated['image_url'];
        }

        $colors = $product->colors ?? ['Negro'];
        if (! empty($validated['colors_input'])) {
            $colors = array_values(array_filter(array_map('trim', explode(',', $validated['colors_input']))));
        }

        $product->update([
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'description' => $validated['description'],
            'price' => $validated['price'],
            'stock' => $validated['stock'],
            'material' => $validated['material'],
            'colors' => $colors,
            'dimensions' => $validated['dimensions'],
            'weight_grams' => $validated['weight_grams'],
            'infill_percentage' => $validated['infill_percentage'],
            'layer_height' => $validated['layer_height'],
            'image_url' => $imageUrl,
            'is_featured' => $request->boolean('is_featured'),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.products.index')->with('success', 'Producto actualizado con éxito.');
    }

    public function updateStock(Request $request, int $id)
    {
        $request->validate([
            'stock' => ['required', 'integer', 'min:0'],
        ]);

        $product = Product::findOrFail($id);
        $product->stock = $request->stock;
        $product->save();

        return back()->with('success', "Stock de '{$product->name}' actualizado a {$product->stock} unidades.");
    }

    public function deleteProduct(int $id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Producto eliminado.');
    }

    // --- CATEGORÍAS ---

    public function categories()
    {
        $categories = Category::withCount('products')->get();

        return view('admin.categories.index', compact('categories'));
    }

    public function storeCategory(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:categories,name'],
            'description' => ['nullable', 'string', 'max:500'],
            'icon' => ['nullable', 'string', 'max:50'],
        ]);

        Category::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'description' => $validated['description'] ?? null,
            'icon' => $validated['icon'] ?? 'sparkles',
        ]);

        return back()->with('success', 'Categoría añadida exitosamente.');
    }

    public function updateCategory(Request $request, int $id)
    {
        $category = Category::findOrFail($id);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('categories')->ignore($category->id)],
            'description' => ['nullable', 'string', 'max:500'],
            'icon' => ['nullable', 'string', 'max:50'],
        ]);

        $category->update([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'description' => $validated['description'] ?? null,
            'icon' => $validated['icon'] ?? $category->icon,
        ]);

        return back()->with('success', 'Categoría actualizada.');
    }

    public function deleteCategory(int $id)
    {
        $category = Category::findOrFail($id);
        $category->delete();

        return back()->with('success', 'Categoría eliminada.');
    }

    // --- ENCARGOS A MEDIDA ---

    public function customOrders(Request $request)
    {
        $query = CustomOrder::with('user');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $customOrders = $query->latest()->paginate(15)->withQueryString();

        return view('admin.custom_orders.index', compact('customOrders'));
    }

    public function showCustomOrder(int $id)
    {
        $customOrder = CustomOrder::with('user')->findOrFail($id);

        return view('admin.custom_orders.show', compact('customOrder'));
    }

    public function updateCustomOrder(Request $request, int $id)
    {
        $customOrder = CustomOrder::findOrFail($id);

        $validated = $request->validate([
            'estimated_price' => ['nullable', 'numeric', 'min:0'],
            'shipping_cost' => ['nullable', 'numeric', 'min:0'],
            'status' => ['required', 'in:solicitud_recibida,presupuestado,aceptado_pagado,en_impresion,enviado,entregado,cancelado'],
            'admin_notes' => ['nullable', 'string'],
            'tracking_number' => ['nullable', 'string', 'max:100'],
        ]);

        $estimated = $validated['estimated_price'] !== null ? (float) $validated['estimated_price'] : $customOrder->estimated_price;
        $shipping = $validated['shipping_cost'] !== null ? (float) $validated['shipping_cost'] : 4.95;
        $total = $estimated !== null ? $estimated + $shipping : null;

        $customOrder->update([
            'estimated_price' => $estimated,
            'shipping_cost' => $shipping,
            'total_price' => $total,
            'status' => $validated['status'],
            'admin_notes' => $validated['admin_notes'] ?? null,
            'tracking_number' => $validated['tracking_number'] ?? $customOrder->tracking_number,
        ]);

        return back()->with('success', 'Encargo actualizado con éxito. El cliente verá las modificaciones reflejadas de inmediato.');
    }

    // --- PEDIDOS DE TIENDA ---

    public function orders(Request $request)
    {
        $query = Order::with('user', 'items');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $orders = $query->latest()->paginate(15)->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    public function showOrder(int $id)
    {
        $order = Order::with(['user', 'items.product'])->findOrFail($id);

        return view('admin.orders.show', compact('order'));
    }

    public function updateOrderStatus(Request $request, int $id)
    {
        $order = Order::findOrFail($id);

        $validated = $request->validate([
            'status' => ['required', 'in:pendiente,en_preparacion,en_impresion,enviado,entregado,cancelado'],
            'tracking_number' => ['nullable', 'string', 'max:100'],
            'payment_status' => ['required', 'in:paid,pending,failed'],
        ]);

        $order->update($validated);

        return back()->with('success', "Estado del pedido {$order->order_number} actualizado a '{$order->status_label}'.");
    }

    // --- USUARIOS ---

    public function users(Request $request)
    {
        $query = User::withCount(['orders', 'customOrders']);

        if ($request->filled('q')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->q}%")
                    ->orWhere('email', 'like', "%{$request->q}%");
            });
        }

        $users = $query->latest()->paginate(20)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function toggleAdmin(int $id)
    {
        $user = User::findOrFail($id);

        // Prevenir auto-degradación del usuario activo para no quedarse bloqueado
        if ($user->id === auth()->id()) {
            return back()->with('error', 'No puedes retirarte los permisos de administrador a ti mismo.');
        }

        $user->is_admin = ! $user->is_admin;
        $user->save();

        $roleText = $user->is_admin ? 'Administrador' : 'Cliente';

        return back()->with('success', "Rol de {$user->name} cambiado a {$roleText}.");
    }

    public function deleteUser(int $id)
    {
        $user = User::findOrFail($id);

        if ($user->id === auth()->id()) {
            return back()->with('error', 'No puedes eliminar tu propia cuenta desde este panel.');
        }

        $user->delete();

        return back()->with('success', 'Usuario eliminado correctamente.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category')->active();

        // Recherche
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        // Filtrer par catégorie
        if ($request->filled('category')) {
            $query->byCategory($request->category);
        }

        // Filtrer par prix maximum
        if ($request->filled('max_price')) {
            $query->priceRange($request->max_price);
        }

        // Tri
        switch ($request->get('sort', 'latest')) {
            case 'price_asc':
                $query->orderBy('price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;
            case 'name_asc':
                $query->orderBy('name', 'asc');
                break;
            case 'name_desc':
                $query->orderBy('name', 'desc');
                break;
            case 'stock':
                $query->orderBy('stock', 'desc');
                break;
            default:
                $query->latest();
        }

        $products = $query->paginate(12)->withQueryString();
        $categories = Category::active()->get();

        return view('products.index', compact('products', 'categories'));
    }

    public function show(Product $product)
    {
        // Charger la relation category
        $product->load('category');

        // Produits similaires de la même catégorie
        $relatedProducts = Product::where('category_id', $product->category_id)
                                ->where('id', '!=', $product->id)
                                ->active()
                                ->take(4)
                                ->get();

        return view('products.show', compact('product', 'relatedProducts'));
    }

    public function create()
    {
        $categories = Category::active()->orderBy('name')->get();

        // AJOUTER la variable statuses
        $statuses = [
            'nouveau' => 'Nouveau',
            'tendance' => 'Tendance',
            'promo' => 'Promotion',
            'exclusif' => 'Exclusif',
            'sport' => 'Sport',
            'tech' => 'Tech'
        ];

        return view('products.create', compact('categories', 'statuses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'status' => 'required|in:nouveau,tendance,promo,exclusif,sport,tech',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'is_active' => 'nullable|boolean'
        ]);

        $data = $request->all();
        $data['slug'] = Str::slug($request->name);
        $data['is_active'] = $request->boolean('is_active');

        // Gestion de l'image
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . Str::slug($request->name) . '.' . $image->extension();
            $image->move(public_path('storage/products'), $imageName);
            $data['image'] = $imageName;
        }

        $product = Product::create($data);

        return redirect()
            ->route('products.show', $product->slug)
            ->with('success', 'Produit créé avec succès !');
    }

    public function edit(Product $product)
    {
        $categories = Category::active()->orderBy('name')->get();

        // AJOUTER la variable statuses
        $statuses = [
            'nouveau' => 'Nouveau',
            'tendance' => 'Tendance',
            'promo' => 'Promotion',
            'exclusif' => 'Exclusif',
            'sport' => 'Sport',
            'tech' => 'Tech'
        ];

        return view('products.edit', compact('product', 'categories', 'statuses'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'status' => 'required|in:nouveau,tendance,promo,exclusif,sport,tech',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'is_active' => 'nullable|boolean'
        ]);

        $data = $request->all();
        $data['is_active'] = $request->boolean('is_active');

        // Mettre à jour le slug si le nom change
        if ($product->name !== $request->name) {
            $data['slug'] = Str::slug($request->name);
        }

        // Gestion de l'image
        if ($request->hasFile('image')) {
            // Supprimer l'ancienne image
            if ($product->image && file_exists(public_path('storage/products/' . $product->image))) {
                unlink(public_path('storage/products/' . $product->image));
            }

            $image = $request->file('image');
            $imageName = time() . '_' . Str::slug($request->name) . '.' . $image->extension();
            $image->move(public_path('storage/products'), $imageName);
            $data['image'] = $imageName;
        }

        $product->update($data);

        return redirect()
            ->route('products.show', $product->slug)
            ->with('success', 'Produit mis à jour avec succès !');
    }

    public function destroy(Product $product)
    {
        // Supprimer l'image
        if ($product->image && file_exists(public_path('storage/products/' . $product->image))) {
            unlink(public_path('storage/products/' . $product->image));
        }

        $product->delete();

        return redirect()
            ->route('products.index')
            ->with('success', 'Produit supprimé avec succès !');
    }
}

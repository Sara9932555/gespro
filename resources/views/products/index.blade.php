@extends('layouts.app')

@section('title', 'Tous nos produits - GestPro')

@push('styles')
<style>
    .products-page {
        padding: 40px 0;
        min-height: calc(100vh - 140px);
    }

    .products-container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 0 30px;
    }

    .page-header {
        background: white;
        padding: 30px;
        border-radius: 15px;
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
        margin-bottom: 30px;
        border: 1px solid rgba(0, 0, 0, 0.05);
    }

    .page-title {
        font-size: 2.5rem;
        font-weight: 800;
        color: #1a202c;
        margin-bottom: 10px;
        background: linear-gradient(135deg, #667eea, #764ba2);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .page-subtitle {
        color: #64748b;
        font-size: 1.1rem;
    }

    .filters-section {
        background: white;
        padding: 25px;
        border-radius: 15px;
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
        margin-bottom: 30px;
        border: 1px solid rgba(0, 0, 0, 0.05);
    }

    .filters-form {
        display: grid;
        grid-template-columns: 2fr 1fr 1fr 1fr auto auto;
        gap: 20px;
        align-items: end;
    }

    .filter-group {
        display: flex;
        flex-direction: column;
    }

    .filter-label {
        font-weight: 600;
        color: #374151;
        margin-bottom: 8px;
        font-size: 0.9rem;
    }

    .filter-input, .filter-select {
        padding: 12px 16px;
        border: 2px solid #e5e7eb;
        border-radius: 10px;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        background: white;
    }

    .filter-input:focus, .filter-select:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }

    .results-info {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
        padding: 20px 25px;
        background: white;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
    }

    .results-count {
        font-size: 1.1rem;
        color: #374151;
    }

    .results-count strong {
        color: #667eea;
        font-weight: 700;
    }

    .view-toggle {
        display: flex;
        gap: 8px;
    }

    .view-btn {
        padding: 8px 12px;
        background: #f8fafc;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        color: #64748b;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .view-btn.active, .view-btn:hover {
        background: #667eea;
        color: white;
        border-color: #667eea;
    }

    .products-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 25px;
        margin-bottom: 40px;
    }

    .products-list {
        display: none;
        flex-direction: column;
        gap: 20px;
        margin-bottom: 40px;
    }

    .products-list.active {
        display: flex;
    }

    .products-grid.list-view {
        display: none;
    }

    .product-card {
        background: white;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
        border: 1px solid rgba(0, 0, 0, 0.05);
        position: relative;
    }

    .product-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 50px rgba(0, 0, 0, 0.12);
    }

    .product-image {
        height: 200px;
        background-size: cover;
        background-position: center;
        position: relative;
        overflow: hidden;
    }

    .product-badge {
        position: absolute;
        top: 12px;
        right: 12px;
        padding: 6px 12px;
        border-radius: 15px;
        font-size: 0.75rem;
        font-weight: 600;
        color: white;
    }

    .product-badge.nouveau { background: linear-gradient(135deg, #48bb78, #38a169); }
    .product-badge.tendance { background: linear-gradient(135deg, #ed8936, #dd6b20); }
    .product-badge.promo { background: linear-gradient(135deg, #f56565, #e53e3e); }
    .product-badge.exclusif { background: linear-gradient(135deg, #4299e1, #3182ce); }
    .product-badge.sport { background: linear-gradient(135deg, #9f7aea, #805ad5); }
    .product-badge.tech { background: linear-gradient(135deg, #38b2ac, #319795); }

    .product-actions {
        position: absolute;
        top: 12px;
        left: 12px;
        display: flex;
        flex-direction: column;
        gap: 8px;
        opacity: 0;
        transform: translateX(-20px);
        transition: all 0.3s ease;
    }

    .product-card:hover .product-actions {
        opacity: 1;
        transform: translateX(0);
    }

    .action-btn {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.9);
        border: none;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
        color: #64748b;
        text-decoration: none;
    }

    .action-btn:hover {
        background: white;
        color: #667eea;
        transform: scale(1.1);
        text-decoration: none;
    }

    .product-content {
        padding: 20px;
    }

    .product-category {
        font-size: 0.85rem;
        color: #667eea;
        font-weight: 600;
        margin-bottom: 8px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .product-title {
        font-size: 1.25rem;
        font-weight: 700;
        color: #1a202c;
        margin-bottom: 10px;
        line-height: 1.3;
    }

    .product-description {
        color: #64748b;
        font-size: 0.9rem;
        margin-bottom: 15px;
        line-height: 1.5;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .product-meta {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
        padding-top: 15px;
        border-top: 1px solid #f3f4f6;
    }

    .product-price {
        font-size: 1.5rem;
        font-weight: 800;
        color: #667eea;
    }

    .product-stock {
        font-size: 0.85rem;
        padding: 4px 8px;
        border-radius: 12px;
        font-weight: 600;
    }

    .product-stock.success {
        background: #d4edda;
        color: #155724;
    }

    .product-stock.warning {
        background: #fff3cd;
        color: #856404;
    }

    .product-stock.danger {
        background: #f8d7da;
        color: #721c24;
    }

    .product-buttons {
        display: flex;
        gap: 10px;
    }

    .product-btn {
        flex: 1;
        padding: 12px;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.9rem;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        text-align: center;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
    }

    .product-btn-primary {
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
    }

    .product-btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(102, 126, 234, 0.3);
        color: white;
        text-decoration: none;
    }

    .product-btn-secondary {
        background: white;
        color: #667eea;
        border: 2px solid #667eea;
    }

    .product-btn-secondary:hover {
        background: #667eea;
        color: white;
        text-decoration: none;
    }

    /* Vue liste */
    .product-card-list {
        background: white;
        border-radius: 15px;
        padding: 20px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        display: flex;
        gap: 20px;
        align-items: center;
        transition: all 0.3s ease;
    }

    .product-card-list:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
    }

    .product-image-list {
        width: 120px;
        height: 120px;
        border-radius: 12px;
        background-size: cover;
        background-position: center;
        flex-shrink: 0;
        position: relative;
    }

    .product-info-list {
        flex: 1;
        display: grid;
        grid-template-columns: 2fr 1fr 1fr 1fr auto;
        gap: 20px;
        align-items: center;
    }

    .empty-state {
        text-align: center;
        padding: 60px 20px;
        background: white;
        border-radius: 15px;
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
    }

    .empty-icon {
        width: 80px;
        height: 80px;
        margin: 0 auto 20px;
        background: linear-gradient(135deg, #667eea, #764ba2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 2rem;
    }

    .empty-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: #1a202c;
        margin-bottom: 10px;
    }

    .empty-description {
        color: #64748b;
        margin-bottom: 25px;
    }

    /* Actions flottantes */
    .floating-actions {
        position: fixed;
        bottom: 30px;
        right: 30px;
        z-index: 999;
    }

    .fab {
        width: 56px;
        height: 56px;
        border-radius: 50%;
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        border: none;
        box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        text-decoration: none;
    }

    .fab:hover {
        transform: scale(1.1) translateY(-2px);
        box-shadow: 0 12px 35px rgba(102, 126, 234, 0.5);
        color: white;
        text-decoration: none;
    }

    /* Responsive */
    @media (max-width: 1200px) {
        .filters-form {
            grid-template-columns: 1fr 1fr 1fr;
            gap: 15px;
        }

        .filter-group:nth-child(4),
        .filter-group:nth-child(5),
        .filter-group:nth-child(6) {
            grid-column: span 1;
        }
    }

    @media (max-width: 768px) {
        .filters-form {
            grid-template-columns: 1fr;
        }

        .results-info {
            flex-direction: column;
            gap: 15px;
            text-align: center;
        }

        .product-info-list {
            grid-template-columns: 1fr;
            gap: 10px;
        }

        .floating-actions {
            bottom: 20px;
            right: 20px;
        }
    }
</style>
@endpush

<div class="products-page">
    <div class="products-container">
        <!-- En-tête -->
        <div class="page-header">
            <h1 class="page-title">
                <i class="fas fa-box"></i>
                Catalogue Produits
            </h1>
            <p class="page-subtitle">Découvrez notre gamme complète de produits</p>
        </div>

        <!-- Filtres -->
        <div class="filters-section">
            <form class="filters-form" method="GET">
                <div class="filter-group">
                    <label class="filter-label">Rechercher</label>
                    <input type="text" name="search" class="filter-input"
                           placeholder="Nom, description..."
                           value="{{ request('search') }}">
                </div>

                <div class="filter-group">
                    <label class="filter-label">Catégorie</label>
                    <select name="category" class="filter-select">
                        <option value="">Toutes les catégories</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->slug }}"
                                    {{ request('category') == $category->slug ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-group">
                    <label class="filter-label">Prix maximum</label>
                    <input type="number" name="max_price" class="filter-input"
                           placeholder="€" value="{{ request('max_price') }}">
                </div>

                <div class="filter-group">
                    <label class="filter-label">Tri</label>
                    <select name="sort" class="filter-select">
                        <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Plus récents</option>
                        <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Prix croissant</option>
                        <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Prix décroissant</option>
                        <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>Nom A-Z</option>
                        <option value="name_desc" {{ request('sort') == 'name_desc' ? 'selected' : '' }}>Nom Z-A</option>
                        <option value="stock" {{ request('sort') == 'stock' ? 'selected' : '' }}>Stock</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-search"></i>
                    Filtrer
                </button>

                <a href="{{ route('products.index') }}" class="btn btn-secondary">
                    <i class="fas fa-undo"></i>
                    Reset
                </a>
            </form>
        </div>

        <!-- Informations sur les résultats -->
        <div class="results-info">
            <div class="results-count">
                <strong>{{ $products->total() }}</strong> produit(s) trouvé(s)
                @if(request()->hasAny(['search', 'category', 'max_price']))
                    <span style="color: #64748b;">
                        @if(request('search'))
                            pour "{{ request('search') }}"
                        @endif
                        @if(request('category'))
                            dans {{ $categories->where('slug', request('category'))->first()?->name }}
                        @endif
                        @if(request('max_price'))
                            jusqu'à {{ request('max_price') }}€
                        @endif
                    </span>
                @endif
            </div>

            <div class="view-toggle">
                <button class="view-btn active" onclick="switchView('grid')" id="grid-btn">
                    <i class="fas fa-th"></i>
                </button>
                <button class="view-btn" onclick="switchView('list')" id="list-btn">
                    <i class="fas fa-list"></i>
                </button>
            </div>
        </div>

        <!-- Grille des produits -->
        @if($products->count() > 0)
            <div class="products-grid" id="products-grid">
                @foreach($products as $product)
                    <div class="product-card">
                        <div class="product-image" style="background-image: url('{{ $product->image_url }}')">
                            <span class="product-badge {{ $product->status_badge['class'] }}">
                                {{ $product->status_badge['text'] }}
                            </span>

                            <div class="product-actions">
                                <a href="{{ route('products.show', $product) }}" class="action-btn" title="Voir">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('products.edit', $product) }}" class="action-btn" title="Modifier">
                                    <i class="fas fa-edit"></i>
                                </a>
                            </div>
                        </div>

                        <div class="product-content">
                            <div class="product-category">{{ $product->category->name }}</div>
                            <h3 class="product-title">{{ $product->name }}</h3>
                            <p class="product-description">{{ Str::limit($product->description, 100) }}</p>

                            <div class="product-meta">
                                <div class="product-price">{{ $product->formatted_price }}</div>
                                <div class="product-stock {{ $product->stock_status['class'] }}">
                                    {{ $product->stock }} en stock
                                </div>
                            </div>

                            <div class="product-buttons">
                                <a href="{{ route('products.show', $product) }}" class="product-btn product-btn-primary">
                                    <i class="fas fa-eye"></i>
                                    Voir détails
                                </a>
                                <a href="{{ route('products.edit', $product) }}" class="product-btn product-btn-secondary">
                                    <i class="fas fa-edit"></i>
                                    Modifier
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Vue liste -->
            <div class="products-list" id="products-list">
                @foreach($products as $product)
                    <div class="product-card-list">
                        <div class="product-image-list" style="background-image: url('{{ $product->image_url }}')">
                            <span class="product-badge {{ $product->status_badge['class'] }}"
                                  style="position: absolute; top: 8px; right: 8px; font-size: 0.7rem;">
                                {{ $product->status_badge['text'] }}
                            </span>
                        </div>

                        <div class="product-info-list">
                            <div>
                                <div class="product-category">{{ $product->category->name }}</div>
                                <h3 class="product-title">{{ $product->name }}</h3>
                                <p class="product-description">{{ Str::limit($product->description, 150) }}</p>
                            </div>

                            <div class="product-price">{{ $product->formatted_price }}</div>

                            <div class="product-stock {{ $product->stock_status['class'] }}">
                                {{ $product->stock }} en stock
                            </div>

                            <div style="color: #64748b; font-size: 0.9rem;">
                                Créé le {{ $product->created_at->format('d/m/Y') }}
                            </div>

                            <div style="display: flex; gap: 8px;">
                                <a href="{{ route('products.show', $product) }}" class="action-btn" title="Voir">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('products.edit', $product) }}" class="action-btn" title="Modifier">
                                    <i class="fas fa-edit"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center">
                {{ $products->links() }}
            </div>
        @else
            <!-- État vide -->
            <div class="empty-state">
                <div class="empty-icon">
                    <i class="fas fa-search"></i>
                </div>
                <h3 class="empty-title">Aucun produit trouvé</h3>
                <p class="empty-description">
                    @if(request()->hasAny(['search', 'category', 'max_price']))
                        Essayez de modifier vos critères de recherche ou
                        <a href="{{ route('products.index') }}">réinitialisez les filtres</a>.
                    @else
                        Il n'y a pas encore de produits dans votre catalogue.
                    @endif
                </p>
                <a href="{{ route('products.create') }}" class="btn btn-primary btn-lg">
                    <i class="fas fa-plus"></i>
                    Ajouter un produit
                </a>
            </div>
        @endif
    </div>
</div>

<!-- Actions flottantes -->
<div class="floating-actions">
    <a href="{{ route('products.create') }}" class="fab" title="Ajouter un produit">
        <i class="fas fa-plus"></i>
    </a>
</div>

@push('scripts')
<script>
    function switchView(view) {
        const gridView = document.getElementById('products-grid');
        const listView = document.getElementById('products-list');
        const gridBtn = document.getElementById('grid-btn');
        const listBtn = document.getElementById('list-btn');

        if (view === 'grid') {
            gridView.style.display = 'grid';
            listView.style.display = 'none';
            gridBtn.classList.add('active');
            listBtn.classList.remove('active');
            localStorage.setItem('productsView', 'grid');
        } else {
            gridView.style.display = 'none';
            listView.style.display = 'flex';
            listView.classList.add('active');
            gridBtn.classList.remove('active');
            listBtn.classList.add('active');
            localStorage.setItem('productsView', 'list');
        }
    }

    // Restaurer la vue préférée
    document.addEventListener('DOMContentLoaded', function() {
        const savedView = localStorage.getItem('productsView');
        if (savedView === 'list') {
            switchView('list');
        }
    });

    // Auto-submit form on select change
    document.querySelectorAll('.filter-select').forEach(select => {
        select.addEventListener('change', function() {
            this.form.submit();
        });
    });
</script>
@endpush

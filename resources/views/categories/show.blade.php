@extends('layouts.app')

@section('title', $category->name . ' - Catégories - GestPro')

@push('styles')
<style>
    .category-page {
        padding: 40px 0;
        min-height: calc(100vh - 140px);
    }

    .category-container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 0 30px;
    }

    .breadcrumb {
        background: white;
        padding: 20px 25px;
        border-radius: 12px;
        margin-bottom: 25px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
    }

    .breadcrumb-list {
        display: flex;
        align-items: center;
        gap: 10px;
        list-style: none;
        margin: 0;
        padding: 0;
    }

    .breadcrumb-item {
        color: #64748b;
        font-size: 0.9rem;
    }

    .breadcrumb-item a {
        color: #667eea;
        text-decoration: none;
        transition: color 0.3s ease;
    }

    .breadcrumb-item a:hover {
        color: #764ba2;
        text-decoration: underline;
    }

    .breadcrumb-separator {
        color: #cbd5e0;
    }

    .category-header {
        background: white;
        border-radius: 20px;
        padding: 40px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
        margin-bottom: 30px;
        border: 1px solid rgba(0, 0, 0, 0.05);
        position: relative;
        overflow: hidden;
    }

    .category-header::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #38b2ac, #319795, #4299e1, #38b2ac);
        background-size: 300% 100%;
        animation: shimmer 3s infinite;
    }

    @keyframes shimmer {
        0% { background-position: -300% 0; }
        100% { background-position: 300% 0; }
    }

    .category-content {
        display: flex;
        align-items: center;
        gap: 30px;
    }

    .category-icon-large {
        width: 80px;
        height: 80px;
        border-radius: 20px;
        background: linear-gradient(135deg, #38b2ac, #319795);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 2.5rem;
        flex-shrink: 0;
        box-shadow: 0 8px 25px rgba(56, 178, 172, 0.3);
    }

    .category-info {
        flex: 1;
    }

    .category-title {
        font-size: 2.5rem;
        font-weight: 800;
        color: #1a202c;
        margin-bottom: 10px;
        background: linear-gradient(135deg, #38b2ac, #319795);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .category-meta {
        display: flex;
        align-items: center;
        gap: 20px;
        margin-bottom: 15px;
        flex-wrap: wrap;
    }

    .meta-badge {
        padding: 8px 16px;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .meta-slug {
        background: rgba(56, 178, 172, 0.1);
        color: #38b2ac;
        font-family: 'Courier New', monospace;
    }

    .meta-status-active {
        background: #d4edda;
        color: #155724;
    }

    .meta-status-inactive {
        background: #f8d7da;
        color: #721c24;
    }

    .meta-count {
        background: rgba(102, 126, 234, 0.1);
        color: #667eea;
    }

    .category-description {
        color: #64748b;
        font-size: 1.1rem;
        line-height: 1.7;
        margin-bottom: 25px;
    }

    .category-actions {
        display: flex;
        gap: 15px;
        align-items: center;
    }

    .action-btn {
        padding: 12px 20px;
        border: none;
        border-radius: 10px;
        font-weight: 600;
        font-size: 0.95rem;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .action-btn-primary {
        background: linear-gradient(135deg, #38b2ac, #319795);
        color: white;
        box-shadow: 0 4px 15px rgba(56, 178, 172, 0.3);
    }

    .action-btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(56, 178, 172, 0.4);
        color: white;
        text-decoration: none;
    }

    .action-btn-secondary {
        background: white;
        color: #38b2ac;
        border: 2px solid #38b2ac;
    }

    .action-btn-secondary:hover {
        background: #38b2ac;
        color: white;
        text-decoration: none;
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
        grid-template-columns: 2fr 1fr 1fr auto auto;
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
        border-color: #38b2ac;
        box-shadow: 0 0 0 3px rgba(56, 178, 172, 0.1);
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
        color: #38b2ac;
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
        background: #38b2ac;
        color: white;
        border-color: #38b2ac;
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

    .product-content {
        padding: 20px;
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
        font-size: 1.4rem;
        font-weight: 800;
        color: #38b2ac;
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

    .product-btn {
        width: 100%;
        padding: 12px;
        background: linear-gradient(135deg, #38b2ac, #319795);
        color: white;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        text-align: center;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
    }

    .product-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(56, 178, 172, 0.3);
        color: white;
        text-decoration: none;
    }

    .empty-state {
        text-align: center;
        padding: 80px 20px;
        background: white;
        border-radius: 15px;
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
    }

    .empty-icon {
        width: 80px;
        height: 80px;
        margin: 0 auto 25px;
        background: linear-gradient(135deg, #38b2ac, #319795);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 2.5rem;
    }

    .empty-title {
        font-size: 1.8rem;
        font-weight: 700;
        color: #1a202c;
        margin-bottom: 15px;
    }

    .empty-description {
        color: #64748b;
        font-size: 1.1rem;
        margin-bottom: 30px;
        max-width: 600px;
        margin-left: auto;
        margin-right: auto;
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
        grid-template-columns: 2fr 1fr 1fr auto;
        gap: 20px;
        align-items: center;
    }

    /* Responsive */
    @media (max-width: 1200px) {
        .filters-form {
            grid-template-columns: 1fr 1fr 1fr;
            gap: 15px;
        }

        .filter-group:nth-child(4),
        .filter-group:nth-child(5) {
            grid-column: span 1;
        }
    }

    @media (max-width: 768px) {
        .category-content {
            flex-direction: column;
            text-align: center;
            gap: 20px;
        }

        .category-meta {
            justify-content: center;
        }

        .category-actions {
            flex-direction: column;
            width: 100%;
        }

        .action-btn {
            width: 100%;
            justify-content: center;
        }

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
    }

    @media (max-width: 480px) {
        .category-container {
            padding: 0 20px;
        }

        .category-header {
            padding: 25px;
        }

        .category-title {
            font-size: 2rem;
        }
    }
</style>
@endpush

<div class="category-page">
    <div class="category-container">
        <!-- Breadcrumb -->
        <div class="breadcrumb">
            <ul class="breadcrumb-list">
                <li class="breadcrumb-item">
                    <a href="{{ route('home') }}">
                        <i class="fas fa-home"></i> Accueil
                    </a>
                </li>
                <li class="breadcrumb-separator">
                    <i class="fas fa-chevron-right"></i>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ route('categories.index') }}">Catégories</a>
                </li>
                <li class="breadcrumb-separator">
                    <i class="fas fa-chevron-right"></i>
                </li>
                <li class="breadcrumb-item">{{ $category->name }}</li>
            </ul>
        </div>

        <!-- En-tête de la catégorie -->
        <div class="category-header">
            <div class="category-content">
                <div class="category-icon-large">
                    @if($category->icon)
                        <i class="{{ $category->icon }}"></i>
                    @else
                        <i class="fas fa-folder"></i>
                    @endif
                </div>

                <div class="category-info">
                    <h1 class="category-title">{{ $category->name }}</h1>

                    <div class="category-meta">
                        <div class="meta-badge meta-slug">
                            <i class="fas fa-link"></i>
                            {{ $category->slug }}
                        </div>
                        <div class="meta-badge {{ $category->is_active ? 'meta-status-active' : 'meta-status-inactive' }}">
                            <i class="fas fa-{{ $category->is_active ? 'check-circle' : 'times-circle' }}"></i>
                            {{ $category->is_active ? 'Active' : 'Inactive' }}
                        </div>
                        <div class="meta-badge meta-count">
                            <i class="fas fa-box"></i>
                            {{ $products->total() }} produit(s)
                        </div>
                    </div>

                    @if($category->description)
                        <p class="category-description">{{ $category->description }}</p>
                    @endif

                    <div class="category-actions">
                        <a href="{{ route('categories.edit', $category) }}" class="action-btn action-btn-primary">
                            <i class="fas fa-edit"></i>
                            Modifier la catégorie
                        </a>
                        <a href="{{ route('categories.index') }}" class="action-btn action-btn-secondary">
                            <i class="fas fa-arrow-left"></i>
                            Retour aux catégories
                        </a>
                        <a href="{{ route('products.create') }}" class="action-btn action-btn-primary">
                            <i class="fas fa-plus"></i>
                            Ajouter un produit
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filtres -->
        <div class="filters-section">
            <form class="filters-form" method="GET">
                <div class="filter-group">
                    <label class="filter-label">Rechercher dans cette catégorie</label>
                    <input type="text" name="search" class="filter-input"
                           placeholder="Nom, description..."
                           value="{{ request('search') }}">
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
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-search"></i>
                    Filtrer
                </button>

                <a href="{{ route('categories.show', $category) }}" class="btn btn-secondary">
                    <i class="fas fa-undo"></i>
                    Reset
                </a>
            </form>
        </div>

        <!-- Informations sur les résultats -->
        <div class="results-info">
            <div class="results-count">
                <strong>{{ $products->total() }}</strong> produit(s) dans cette catégorie
                @if(request()->hasAny(['search', 'max_price']))
                    <span style="color: #64748b;">
                        @if(request('search'))
                            pour "{{ request('search') }}"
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
                        </div>

                        <div class="product-content">
                            <h3 class="product-title">{{ $product->name }}</h3>
                            @if($product->description)
                                <p class="product-description">{{ Str::limit($product->description, 100) }}</p>
                            @endif

                            <div class="product-meta">
                                <div class="product-price">{{ $product->formatted_price }}</div>
                                <div class="product-stock {{ $product->stock_status['class'] }}">
                                    {{ $product->stock }} en stock
                                </div>
                            </div>

                            <a href="{{ route('products.show', $product) }}" class="product-btn">
                                <i class="fas fa-eye"></i>
                                Voir les détails
                            </a>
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
                                <h3 class="product-title">{{ $product->name }}</h3>
                                @if($product->description)
                                    <p class="product-description">{{ Str::limit($product->description, 150) }}</p>
                                @endif
                            </div>

                            <div class="product-price">{{ $product->formatted_price }}</div>

                            <div class="product-stock {{ $product->stock_status['class'] }}">
                                {{ $product->stock }} en stock
                            </div>

                            <a href="{{ route('products.show', $product) }}" class="action-btn action-btn-primary">
                                <i class="fas fa-eye"></i>
                            </a>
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
                    <i class="fas fa-box-open"></i>
                </div>
                <h3 class="empty-title">Aucun produit dans cette catégorie</h3>
                <p class="empty-description">
                    @if(request()->hasAny(['search', 'max_price']))
                        Aucun produit ne correspond à vos critères de recherche.
                        <a href="{{ route('categories.show', $category) }}">Réinitialisez les filtres</a> pour voir tous les produits.
                    @else
                        Cette catégorie ne contient pas encore de produits.
                        Commencez par ajouter votre premier produit dans cette catégorie.
                    @endif
                </p>
                <a href="{{ route('products.create') }}" class="btn-add">
                    <i class="fas fa-plus"></i>
                    Ajouter un produit
                </a>
            </div>
        @endif
    </div>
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

    // Animation des cartes au scroll
    document.addEventListener('DOMContentLoaded', function() {
        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, {
            threshold: 0.1
        });

        document.querySelectorAll('.product-card').forEach((card, index) => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            card.style.transition = `all 0.6s ease ${index * 0.1}s`;
            observer.observe(card);
        });
    });
</script>
@endpush

@extends('layouts.app')

@section('title', 'GestPro - Votre plateforme de gestion de produits')

@push('head-styles')
<style>
    /* Barre de recherche flottante */
    .floating-search {
        position: relative;
        margin: 20px auto 60px;
        z-index: 999;
        width: 90%;
        max-width: 800px;
    }

    .search-container {
        background: rgba(255, 255, 255, 0.98);
        backdrop-filter: blur(25px);
        padding: 25px 30px;
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
        border: 1px solid rgba(0, 0, 0, 0.05);
        position: relative;
        overflow: hidden;
    }

    .search-container::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #667eea, #764ba2, #4f46e5, #667eea);
        background-size: 300% 100%;
        animation: shimmer 3s infinite;
    }

    @keyframes shimmer {
        0% { background-position: -300% 0; }
        100% { background-position: 300% 0; }
    }

    .search-form {
        display: grid;
        grid-template-columns: 2fr 1fr 1fr auto;
        gap: 15px;
        align-items: end;
    }

    .search-group {
        display: flex;
        flex-direction: column;
    }

    .search-label {
        font-weight: 600;
        color: #374151;
        margin-bottom: 8px;
        font-size: 0.9rem;
    }

    .search-input, .search-select {
        padding: 14px 18px;
        border: 2px solid #e5e7eb;
        border-radius: 12px;
        font-size: 1rem;
        transition: all 0.3s ease;
        background: white;
        font-weight: 500;
    }

    .search-input:focus, .search-select:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        transform: translateY(-1px);
    }

    .search-btn {
        padding: 14px 28px;
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        border: none;
        border-radius: 12px;
        font-weight: 600;
        font-size: 1rem;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 8px;
        box-shadow: 0 4px 20px rgba(102, 126, 234, 0.3);
    }

    .search-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 25px rgba(102, 126, 234, 0.4);
    }

    /* Hero Section */
    .hero-section {
        min-height: 60vh;
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        text-align: center;
    }

    .hero-content {
        max-width: 900px;
        padding: 40px 20px;
    }

    .hero-title {
        font-size: 3.5rem;
        font-weight: 800;
        margin-bottom: 20px;
        text-shadow: 2px 2px 10px rgba(0, 0, 0, 0.3);
    }

    .hero-subtitle {
        font-size: 1.3rem;
        margin-bottom: 40px;
        opacity: 0.9;
    }

    .hero-btn {
        display: inline-flex;
        align-items: center;
        gap: 12px;
        padding: 18px 36px;
        background: rgba(255, 255, 255, 0.2);
        color: white;
        text-decoration: none;
        border-radius: 15px;
        font-weight: 600;
        font-size: 1.1rem;
        transition: all 0.3s ease;
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.3);
    }

    .hero-btn:hover {
        background: rgba(255, 255, 255, 0.3);
        transform: translateY(-3px);
        color: white;
        text-decoration: none;
    }

    /* Section Features */
    .features-section {
        background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
        padding: 80px 0;
    }

    .features-container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 0 30px;
    }

    .section-title {
        text-align: center;
        font-size: 2.5rem;
        font-weight: 800;
        color: #1a202c;
        margin-bottom: 50px;
        position: relative;
    }

    .section-title::after {
        content: '';
        position: absolute;
        bottom: -15px;
        left: 50%;
        transform: translateX(-50%);
        width: 80px;
        height: 4px;
        background: linear-gradient(90deg, #667eea, #764ba2);
        border-radius: 2px;
    }

    .features-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 30px;
        margin-bottom: 60px;
    }

    .feature-card {
        background: white;
        padding: 30px 25px;
        border-radius: 15px;
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
        border: 1px solid rgba(0, 0, 0, 0.05);
        text-align: center;
        position: relative;
        overflow: hidden;
    }

    .feature-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(90deg, #667eea, #764ba2);
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .feature-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 50px rgba(0, 0, 0, 0.12);
    }

    .feature-card:hover::before {
        opacity: 1;
    }

    .feature-icon {
        width: 70px;
        height: 70px;
        margin: 0 auto 20px;
        background: linear-gradient(135deg, #667eea, #764ba2);
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.8rem;
        box-shadow: 0 6px 20px rgba(102, 126, 234, 0.3);
    }

    .feature-title {
        font-size: 1.3rem;
        font-weight: 700;
        color: #1a202c;
        margin-bottom: 15px;
    }

    .feature-description {
        color: #64748b;
        font-size: 1rem;
        line-height: 1.6;
    }

    /* Section Produits */
    .products-section {
        background: white;
        padding: 80px 0;
    }

    .products-container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 0 30px;
    }

    .products-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 25px;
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
        height: 180px;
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
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        border-radius: 15px;
        font-size: 0.75rem;
        font-weight: 600;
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
        font-size: 1.2rem;
        font-weight: 700;
        color: #1a202c;
        margin-bottom: 8px;
    }

    .product-category {
        font-size: 0.9rem;
        color: #667eea;
        margin-bottom: 10px;
    }

    .product-price {
        font-size: 1.4rem;
        font-weight: 800;
        color: #667eea;
        margin-bottom: 15px;
    }

    .product-btn {
        width: 100%;
        padding: 12px;
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .product-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(102, 126, 234, 0.3);
    }

    /* Section Statistiques */
    .stats-section {
        background: linear-gradient(135deg, #667eea, #764ba2);
        padding: 60px 0;
        color: white;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 30px;
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 30px;
    }

    .stat-box {
        text-align: center;
        padding: 25px 20px;
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        border-radius: 12px;
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .stat-number {
        font-size: 2.5rem;
        font-weight: 800;
        margin-bottom: 8px;
    }

    .stat-label {
        font-size: 1rem;
        opacity: 0.9;
    }

    /* Responsive */
    @media (max-width: 900px) {
        .search-form {
            grid-template-columns: 1fr;
            gap: 15px;
        }

        .hero-title {
            font-size: 2.5rem;
        }

        .section-title {
            font-size: 2rem;
        }
    }

    @media (max-width: 600px) {
        .hero-title {
            font-size: 2rem;
        }

        .search-container {
            padding: 20px;
            margin: 20px 15px;
        }
    }
</style>
@endpush

<!-- Barre de recherche -->
<div class="floating-search">
    <div class="search-container">
        <form class="search-form" method="get" action="{{ route('products.index') }}">
            <div class="search-group">
                <label class="search-label">Que recherchez-vous ?</label>
                <input type="text" name="search" class="search-input"
                       placeholder="Ex: iPhone, Ordinateur portable..."
                       value="{{ request('search') }}">
            </div>
            <div class="search-group">
                <label class="search-label">Catégorie</label>
                <select name="category" class="search-select">
                    <option value="">Toutes</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->slug }}"
                                {{ request('category') == $category->slug ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="search-group">
                <label class="search-label">Prix max</label>
                <input type="number" name="max_price" class="search-input"
                       placeholder="€" value="{{ request('max_price') }}">
            </div>
            <button type="submit" class="search-btn">
                <i class="fas fa-search"></i>
                Rechercher
            </button>
        </form>
    </div>
</div>

<!-- Hero Section -->
<section class="hero-section">
    <div class="hero-content">
        <h1 class="hero-title">Gérez vos produits avec GestPro</h1>
        <p class="hero-subtitle">La plateforme moderne et intuitive pour optimiser votre gestion de stock et booster votre productivité</p>
        <div class="hero-cta">
            <a href="{{ route('products.index') }}" class="hero-btn">
                <i class="fas fa-rocket"></i>
                Découvrir nos produits
            </a>
        </div>
    </div>
</section>

<!-- Section Features -->
<section class="features-section" id="about">
    <div class="features-container">
        <h2 class="section-title">Pourquoi choisir GestPro ?</h2>

        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <h3 class="feature-title">Analytics Avancés</h3>
                <p class="feature-description">
                    Suivez vos performances en temps réel avec des tableaux de bord intuitifs et des rapports détaillés.
                </p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h3 class="feature-title">Sécurité Maximale</h3>
                <p class="feature-description">
                    Vos données sont protégées par un chiffrement de niveau bancaire et des sauvegardes automatiques.
                </p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-users"></i>
                </div>
                <h3 class="feature-title">Collaboration Équipe</h3>
                <p class="feature-description">
                    Travaillez en équipe avec des permissions granulaires et un système de notifications intelligent.
                </p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-mobile-alt"></i>
                </div>
                <h3 class="feature-title">Application Mobile</h3>
                <p class="feature-description">
                    Gérez vos produits où que vous soyez avec notre application mobile native.
                </p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-cog"></i>
                </div>
                <h3 class="feature-title">Automatisation</h3>
                <p class="feature-description">
                    Automatisez vos tâches répétitives et concentrez-vous sur ce qui compte vraiment.
                </p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-headset"></i>
                </div>
                <h3 class="feature-title">Support 24/7</h3>
                <p class="feature-description">
                    Notre équipe d'experts est disponible 24h/24 et 7j/7 pour vous accompagner.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Section Produits -->
@if($featuredProducts && count($featuredProducts) > 0)
<section class="products-section">
    <div class="products-container">
        <h2 class="section-title">Produits Populaires</h2>

        <div class="products-grid">
            @foreach($featuredProducts as $product)
                @if($product)
                <div class="product-card">
                    <div class="product-image" style="background-image: url('{{ $product->image_url }}')">
                        <span class="product-badge {{ $product->status_badge['class'] }}">
                            {{ $product->status_badge['text'] }}
                        </span>
                    </div>
                    <div class="product-content">
                        <div class="product-category">{{ $product->category->name }}</div>
                        <h3 class="product-title">{{ $product->name }}</h3>
                        <div class="product-price">{{ $product->formatted_price }}</div>
                        <a href="{{ route('products.show', $product) }}" class="product-btn">
                            <i class="fas fa-eye"></i>
                            Voir les détails
                        </a>
                    </div>
                </div>
                @endif
            @endforeach
        </div>

        <div class="text-center" style="margin-top: 40px;">
            <a href="{{ route('products.index') }}" class="btn btn-primary btn-lg">
                <i class="fas fa-arrow-right"></i>
                Voir tous les produits
            </a>
        </div>
    </div>
</section>
@endif

<!-- Section Statistiques -->
<section class="stats-section">
    <div class="stats-grid">
        <div class="stat-box">
            <div class="stat-number">{{ number_format($stats['total_products']) }}+</div>
            <div class="stat-label">Produits gérés</div>
        </div>
        <div class="stat-box">
            <div class="stat-number">{{ $stats['total_categories'] }}+</div>
            <div class="stat-label">Catégories</div>
        </div>
        <div class="stat-box">
            <div class="stat-number">{{ $stats['satisfaction'] }}%</div>
            <div class="stat-label">Satisfaction</div>
        </div>
        <div class="stat-box">
            <div class="stat-number">{{ $stats['support_hours'] }}h</div>
            <div class="stat-label">Support 24/7</div>
        </div>
    </div>
</section>

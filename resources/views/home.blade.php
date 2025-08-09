@extends('layouts.app')

@section('title', 'GestPro - Votre plateforme de gestion')

@push('styles')
<style>
    /* Reset et base */
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        overflow-x: hidden;
        background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
        line-height: 1.6;
        color: #1a202c;
    }

    /* Header avec navigation */
    .header {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        background: rgba(255, 255, 255, 0.98);
        backdrop-filter: blur(20px);
        border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        z-index: 1000;
        box-shadow: 0 4px 30px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
    }

    .nav-container {
        max-width: 1400px;
        margin: 0 auto;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 30px;
        height: 70px;
    }

    .logo {
        font-size: 1.8rem;
        font-weight: 800;
        background: linear-gradient(135deg, #667eea, #764ba2);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 12px;
        transition: transform 0.3s ease;
    }

    .logo:hover {
        transform: scale(1.05);
    }

    .logo i {
        background: linear-gradient(135deg, #667eea, #764ba2);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        font-size: 2rem;
        filter: drop-shadow(0 2px 4px rgba(102, 126, 234, 0.3));
    }

    .nav-tabs {
        display: flex;
        gap: 0;
        align-items: center;
    }

    .nav-tab {
        padding: 20px 28px;
        text-decoration: none;
        color: #64748b;
        font-weight: 500;
        position: relative;
        transition: all 0.3s ease;
        border-bottom: 3px solid transparent;
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 0.95rem;
    }

    .nav-tab:hover, .nav-tab.active {
        color: #667eea;
        border-bottom-color: #667eea;
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.08), rgba(118, 75, 162, 0.08));
        transform: translateY(-1px);
    }

    .nav-tab i {
        font-size: 1rem;
        transition: transform 0.3s ease;
    }

    .nav-tab:hover i {
        transform: scale(1.1);
    }

    .user-menu {
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .user-avatar {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        background: linear-gradient(135deg, #667eea, #764ba2);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        font-size: 0.9rem;
        text-transform: uppercase;
    }

    .user-avatar:hover {
        transform: scale(1.1) translateY(-2px);
        box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
    }

    /* Barre de recherche flottante */
    .floating-search {
        position: fixed;
        top: 80px;
        left: 50%;
        transform: translateX(-50%);
        z-index: 999;
        width: 90%;
        max-width: 800px;
        transition: all 0.3s ease;
    }

    .floating-search.scrolled {
        top: 85px;
        transform: translateX(-50%) scale(0.9);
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
        position: relative;
        overflow: hidden;
    }

    .search-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 25px rgba(102, 126, 234, 0.4);
    }

    /* Hero Section avec carrousel */
    .hero-section {
        min-height: 100vh;
        position: relative;
        overflow: hidden;
        margin-top: 0;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .hero-carousel {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        overflow: hidden;
    }

    .hero-slide {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        opacity: 0;
        transition: opacity 1.5s ease-in-out;
        background-size: cover;
        background-position: center;
    }

    .hero-slide.active {
        opacity: 1;
    }

    .hero-slide::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.4), rgba(118, 75, 162, 0.4));
    }

    .hero-content {
        position: relative;
        z-index: 2;
        text-align: center;
        max-width: 900px;
        margin: 0 auto;
        padding: 200px 20px 100px;
    }

    .hero-title {
        font-size: 4rem;
        font-weight: 800;
        color: white;
        margin-bottom: 20px;
        text-shadow: 3px 3px 15px rgba(0, 0, 0, 0.3);
        letter-spacing: -1px;
        line-height: 1.1;
        opacity: 0;
        transform: translateY(50px);
        animation: fadeInUp 1s ease forwards;
    }

    .hero-subtitle {
        font-size: 1.4rem;
        color: white;
        margin-bottom: 40px;
        text-shadow: 2px 2px 10px rgba(0, 0, 0, 0.3);
        max-width: 700px;
        margin-left: auto;
        margin-right: auto;
        opacity: 0;
        transform: translateY(50px);
        animation: fadeInUp 1s ease 0.3s forwards;
    }

    @keyframes fadeInUp {
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .hero-cta {
        margin-top: 40px;
        opacity: 0;
        transform: translateY(50px);
        animation: fadeInUp 1s ease 0.6s forwards;
    }

    .hero-btn {
        display: inline-flex;
        align-items: center;
        gap: 12px;
        padding: 18px 36px;
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        text-decoration: none;
        border-radius: 15px;
        font-weight: 600;
        font-size: 1.1rem;
        transition: all 0.3s ease;
        box-shadow: 0 8px 30px rgba(102, 126, 234, 0.4);
        position: relative;
        overflow: hidden;
    }

    .hero-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 40px rgba(102, 126, 234, 0.5);
        color: white;
        text-decoration: none;
    }

    /* Indicateurs du carrousel */
    .hero-indicators {
        position: absolute;
        bottom: 30px;
        left: 50%;
        transform: translateX(-50%);
        display: flex;
        gap: 12px;
        z-index: 3;
    }

    .indicator-dot {
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.5);
        cursor: pointer;
        transition: all 0.3s ease;
        border: 2px solid rgba(255, 255, 255, 0.3);
    }

    .indicator-dot.active {
        background: white;
        transform: scale(1.3);
        box-shadow: 0 0 15px rgba(255, 255, 255, 0.5);
    }

    /* Section Statistiques */
    .stats-section {
        background: linear-gradient(135deg, #667eea, #764ba2);
        padding: 80px 0;
        color: white;
        margin-top: -100px;
        position: relative;
        z-index: 4;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 40px;
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 30px;
    }

    .stat-box {
        text-align: center;
        padding: 30px 20px;
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        border-radius: 15px;
        border: 1px solid rgba(255, 255, 255, 0.2);
        transition: all 0.3s ease;
    }

    .stat-box:hover {
        transform: translateY(-8px);
        background: rgba(255, 255, 255, 0.15);
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.2);
    }

    .stat-number {
        font-size: 3rem;
        font-weight: 800;
        margin-bottom: 10px;
    }

    .stat-label {
        font-size: 1.1rem;
        opacity: 0.9;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    /* Section Features */
    .features-section {
        background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
        padding: 100px 0;
        position: relative;
    }

    .features-container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 0 30px;
    }

    .section-title {
        text-align: center;
        font-size: 3rem;
        font-weight: 800;
        color: #1a202c;
        margin-bottom: 60px;
        position: relative;
    }

    .section-title::after {
        content: '';
        position: absolute;
        bottom: -15px;
        left: 50%;
        transform: translateX(-50%);
        width: 100px;
        height: 4px;
        background: linear-gradient(90deg, #667eea, #764ba2);
        border-radius: 2px;
    }

    .features-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
        gap: 40px;
        margin-bottom: 80px;
    }

    .feature-card {
        background: white;
        padding: 40px 30px;
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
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
        transform: translateY(-10px);
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.12);
    }

    .feature-card:hover::before {
        opacity: 1;
    }

    .feature-icon {
        width: 80px;
        height: 80px;
        margin: 0 auto 20px;
        background: linear-gradient(135deg, #667eea, #764ba2);
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 2rem;
        box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
        transition: transform 0.3s ease;
    }

    .feature-card:hover .feature-icon {
        transform: scale(1.1) rotate(5deg);
    }

    .feature-title {
        font-size: 1.4rem;
        font-weight: 700;
        color: #1a202c;
        margin-bottom: 15px;
    }

    .feature-description {
        color: #64748b;
        font-size: 1.1rem;
        line-height: 1.6;
    }

    /* Section Produits */
    .products-section {
        background: white;
        padding: 100px 0;
    }

    .products-container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 0 30px;
    }

    .products-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 30px;
        margin-bottom: 50px;
    }

    .product-card {
        background: white;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
        border: 1px solid rgba(0, 0, 0, 0.05);
        position: relative;
    }

    .product-card:hover {
        transform: translateY(-10px) scale(1.02);
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.12);
    }

    .product-image {
        height: 250px;
        background-size: cover;
        background-position: center;
        position: relative;
        overflow: hidden;
    }

    .product-badge {
        position: absolute;
        top: 15px;
        right: 15px;
        padding: 6px 15px;
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .product-content {
        padding: 25px;
    }

    .product-category {
        font-size: 0.9rem;
        color: #667eea;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 8px;
    }

    .product-title {
        font-size: 1.3rem;
        font-weight: 700;
        color: #1a202c;
        margin-bottom: 10px;
        line-height: 1.3;
    }

    .product-description {
        color: #64748b;
        font-size: 0.95rem;
        line-height: 1.5;
        margin-bottom: 20px;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .product-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-top: 15px;
        border-top: 1px solid rgba(0, 0, 0, 0.05);
    }

    .product-price {
        font-size: 1.5rem;
        font-weight: 800;
        background: linear-gradient(135deg, #667eea, #764ba2);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .product-btn {
        padding: 10px 20px;
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        border: none;
        border-radius: 10px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 0.9rem;
    }

    .product-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(102, 126, 234, 0.3);
        color: white;
        text-decoration: none;
    }

    /* Section CTA */
    .cta-section {
        background: linear-gradient(135deg, #1a202c 0%, #2d3748 100%);
        color: white;
        padding: 100px 0;
        text-align: center;
        position: relative;
        overflow: hidden;
    }

    .cta-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('https://images.unsplash.com/photo-1522202176988-66273c2fd55f?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80') center/cover;
        opacity: 0.1;
        z-index: 1;
    }

    .cta-container {
        max-width: 800px;
        margin: 0 auto;
        padding: 0 30px;
        position: relative;
        z-index: 2;
    }

    .cta-title {
        font-size: 3rem;
        font-weight: 800;
        margin-bottom: 20px;
        line-height: 1.2;
    }

    .cta-subtitle {
        font-size: 1.3rem;
        margin-bottom: 40px;
        opacity: 0.9;
        line-height: 1.6;
    }

    .cta-actions {
        display: flex;
        gap: 20px;
        justify-content: center;
        flex-wrap: wrap;
    }

    .cta-btn-primary {
        padding: 18px 36px;
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        border: none;
        border-radius: 12px;
        font-weight: 600;
        font-size: 1.1rem;
        text-decoration: none;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        box-shadow: 0 8px 30px rgba(102, 126, 234, 0.3);
    }

    .cta-btn-primary:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 40px rgba(102, 126, 234, 0.4);
        color: white;
        text-decoration: none;
    }

    .cta-btn-secondary {
        padding: 18px 36px;
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        color: white;
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 12px;
        font-weight: 600;
        font-size: 1.1rem;
        text-decoration: none;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 10px;
    }

    .cta-btn-secondary:hover {
        background: rgba(255, 255, 255, 0.2);
        transform: translateY(-3px);
        text-decoration: none;
        color: white;
    }

    /* Footer */
    .footer {
        background: #1a202c;
        color: white;
        padding: 60px 0 30px;
        text-align: center;
    }

    .footer-content {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 30px;
    }

    .footer-links {
        display: flex;
        justify-content: center;
        gap: 40px;
        margin-bottom: 30px;
        flex-wrap: wrap;
    }

    .footer-link {
        color: rgba(255, 255, 255, 0.8);
        text-decoration: none;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .footer-link:hover {
        color: #667eea;
        transform: translateY(-2px);
    }

    .footer-bottom {
        border-top: 1px solid rgba(255, 255, 255, 0.1);
        padding-top: 30px;
        color: rgba(255, 255, 255, 0.6);
    }

    /* Responsive */
    @media (max-width: 900px) {
        .search-form {
            grid-template-columns: 1fr;
            gap: 15px;
        }

        .nav-container {
            flex-direction: column;
            height: auto;
            padding: 15px 20px;
        }

        .nav-tabs {
            margin-top: 15px;
            flex-wrap: wrap;
            justify-content: center;
        }

        .floating-search {
            top: 120px;
        }

        .hero-content {
            padding-top: 250px;
        }
    }

    @media (max-width: 600px) {
        .hero-title {
            font-size: 2.5rem;
        }

        .section-title {
            font-size: 2rem;
        }

        .search-container {
            padding: 20px;
            margin: 0 15px;
        }

        .floating-search.scrolled {
            transform: translateX(-50%) scale(0.85);
        }

        .cta-actions {
            flex-direction: column;
            align-items: center;
        }

        .cta-btn-primary,
        .cta-btn-secondary {
            width: 100%;
            max-width: 280px;
            justify-content: center;
        }
    }
</style>
@endpush

<div class="home-page">
    <!-- Header avec onglets -->
    <header class="header">
        <div class="nav-container">
            <a href="{{ route('home') }}" class="logo">
                <i class="fas fa-cube"></i>
                GestPro
            </a>

            <nav class="nav-tabs">
                <a href="{{ route('home') }}" class="nav-tab active">
                    <i class="fas fa-home"></i>
                    Accueil
                </a>
                <a href="{{ route('products.index') }}" class="nav-tab">
                    <i class="fas fa-box"></i>
                    Produits
                </a>
                <a href="{{ route('categories.index') }}" class="nav-tab">
                    <i class="fas fa-tags"></i>
                    Catégories
                </a>
                <a href="#contact" class="nav-tab">
                    <i class="fas fa-envelope"></i>
                    Contact
                </a>
                <a href="#about" class="nav-tab">
                    <i class="fas fa-info-circle"></i>
                    À propos
                </a>
            </nav>

            <div class="user-menu">
                <div class="user-avatar">
                    OP
                </div>
            </div>
        </div>
    </header>

    <!-- Barre de recherche flottante -->
    <div class="floating-search" id="floatingSearch">
        <div class="search-container">
            <form class="search-form" method="get" action="{{ route('products.index') }}">
                <div class="search-group">
                    <label class="search-label">Que recherchez-vous ?</label>
                    <input type="text" name="search" class="search-input"
                           placeholder="Ex: iPhone, MacBook Pro, Chaussures..."
                           value="{{ request('search') }}">
                </div>
                <div class="search-group">
                    <label class="search-label">Catégorie</label>
                    <select name="category" class="search-select">
                        <option value="">Toutes les catégories</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->slug }}" {{ request('category') == $category->slug ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="search-group">
                    <label class="search-label">Prix max (€)</label>
                    <input type="number" name="max_price" class="search-input"
                           placeholder="1000"
                           value="{{ request('max_price') }}">
                </div>
                <button type="submit" class="search-btn">
                    <i class="fas fa-search"></i>
                    Rechercher
                </button>
            </form>
        </div>
    </div>

    <!-- Hero Section avec carrousel -->
    <section class="hero-section">
        <div class="hero-carousel" id="heroCarousel">
            <div class="hero-slide active" style="background-image: url('https://images.unsplash.com/photo-1559136555-9303baea8ebd?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80')"></div>
            <div class="hero-slide" style="background-image: url('https://images.unsplash.com/photo-1560472354-b33ff0c44a43?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80')"></div>
            <div class="hero-slide" style="background-image: url('https://images.unsplash.com/photo-1441986300917-64674bd600d8?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80')"></div>
            <div class="hero-slide" style="background-image: url('https://images.unsplash.com/photo-1586953208448-b95a79798f07?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80')"></div>
            <div class="hero-slide" style="background-image: url('https://images.unsplash.com/photo-1522202176988-66273c2fd55f?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80')"></div>
        </div>

        <div class="hero-content">
            <h1 class="hero-title" id="heroTitle">Gérez vos produits avec excellence</h1>
            <p class="hero-subtitle" id="heroSubtitle">La plateforme moderne et intuitive pour optimiser votre gestion de stock et booster votre productivité</p>
            <div class="hero-cta">
                <a href="{{ route('products.index') }}" class="hero-btn">
                    <i class="fas fa-rocket"></i>
                    Découvrir la plateforme
                </a>
            </div>
        </div>

        <div class="hero-indicators">
            <div class="indicator-dot active" onclick="goToSlide(0)"></div>
            <div class="indicator-dot" onclick="goToSlide(1)"></div>
            <div class="indicator-dot" onclick="goToSlide(2)"></div>
            <div class="indicator-dot" onclick="goToSlide(3)"></div>
            <div class="indicator-dot" onclick="goToSlide(4)"></div>
        </div>
    </section>

    <!-- Section Statistiques -->
    <section class="stats-section">
        <div class="stats-grid">
            <div class="stat-box">
                <div class="stat-number" data-target="{{ $stats['total_products'] }}">0</div>
                <div class="stat-label">Produits gérés</div>
            </div>
            <div class="stat-box">
                <div class="stat-number" data-target="{{ $stats['total_categories'] }}">0</div>
                <div class="stat-label">Catégories actives</div>
            </div>
            <div class="stat-box">
                <div class="stat-number" data-target="99">0</div>
                <div class="stat-label">% Satisfaction</div>
            </div>
            <div class="stat-box">
                <div class="stat-number" data-target="24">0</div>
                <div class="stat-label">Support 24/7</div>
            </div>
        </div>
    </section>
    <!-- Section Produits -->
    @if($recentProducts->count() > 0)
    <section class="products-section">
        <div class="products-container">
            <h2 class="section-title">Catalogue Premium</h2>

            <div class="products-grid">
                @foreach($recentProducts->take(6) as $index => $product)
                    @php
                        $premiumImages = [
                            'https://images.unsplash.com/photo-1523275335684-37898b6baf30?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
                            'https://images.unsplash.com/photo-1542291026-7eec264c27ff?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
                            'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
                            'https://images.unsplash.com/photo-1572635196237-14b3f281503f?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
                            'https://images.unsplash.com/photo-1560393464-5c69a73c5770?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
                            'https://images.unsplash.com/photo-1491553895911-0055eca6402d?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80'
                        ];

                        $imageUrl = $premiumImages[$index % count($premiumImages)];
                    @endphp
                    <div class="product-card">
                        <div class="product-image" style="background-image: url('{{ $imageUrl }}')">
                            <span class="product-badge">{{ $product->status_badge['text'] }}</span>
                        </div>
                        <div class="product-content">
                            <div class="product-category">{{ $product->category->name }}</div>
                            <h3 class="product-title">{{ $product->name }}</h3>
                            @if($product->description)
                                <p class="product-description">{{ Str::limit($product->description, 120) }}</p>
                            @endif
                            <div class="product-footer">
                                <div class="product-price">{{ $product->formatted_price }}</div>
                                <a href="{{ route('products.show', $product->slug) }}" class="product-btn">
                                    <i class="fas fa-eye"></i>
                                    Voir
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div style="text-align: center; margin-top: 50px;">
                <a href="{{ route('products.index') }}" class="hero-btn">
                    <i class="fas fa-th-large"></i>
                    Voir tous les produits
                </a>
            </div>
        </div>
    </section>
    @endif

    <!-- Section CTA -->
    <section class="cta-section" id="contact">
        <div class="cta-container">
            <h2 class="cta-title">
                Prêt à transformer votre gestion ?
            </h2>
            <p class="cta-subtitle">
                Rejoignez plus de 2500 entreprises qui font confiance à GestPro
                pour optimiser leur gestion d'inventaire et booster leur croissance.
            </p>
            <div class="cta-actions">
                <a href="{{ route('products.create') }}" class="cta-btn-primary">
                    <i class="fas fa-rocket"></i>
                    Commencer Gratuitement
                </a>
                <a href="{{ route('categories.index') }}" class="cta-btn-secondary">
                    <i class="fas fa-play"></i>
                    Voir la Démo
                </a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-links">
                <a href="{{ route('home') }}" class="footer-link">Accueil</a>
                <a href="{{ route('products.index') }}" class="footer-link">Produits</a>
                <a href="{{ route('categories.index') }}" class="footer-link">Catégories</a>
                <a href="#about" class="footer-link">À propos</a>
                <a href="#contact" class="footer-link">Contact</a>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 GestPro. Tous droits réservés.</p>
                <p>📧 contact@gestpro.com | 📞 +33 1 23 45 67 89</p>
            </div>
        </div>
    </footer>
</div>

@push('scripts')
<script>
    // Carrousel hero avec changement de texte
    let currentSlide = 0;
    const slides = document.querySelectorAll('.hero-slide');
    const indicators = document.querySelectorAll('.indicator-dot');
    const heroTitle = document.getElementById('heroTitle');
    const heroSubtitle = document.getElementById('heroSubtitle');

    const slideContent = [
        {
            title: "Gérez vos produits avec excellence",
            subtitle: "La plateforme moderne et intuitive pour optimiser votre gestion de stock et booster votre productivité"
        },
        {
            title: "Innovation technologique à votre service",
            subtitle: "Découvrez les dernières avancées en gestion d'inventaire avec notre plateforme intelligente"
        },
        {
            title: "Automatisation et efficacité",
            subtitle: "Automatisez vos processus et gagnez du temps avec nos outils de gestion avancés"
        },
        {
            title: "Design et ergonomie premium",
            subtitle: "Une interface élégante et intuitive conçue pour maximiser votre productivité"
        },
        {
            title: "Collaboration d'équipe optimisée",
            subtitle: "Travaillez en équipe de manière fluide avec nos outils collaboratifs intégrés"
        }
    ];

    function goToSlide(index) {
        // Retirer la classe active de tous les éléments
        slides[currentSlide].classList.remove('active');
        indicators[currentSlide].classList.remove('active');

        // Ajouter la classe active aux nouveaux éléments
        currentSlide = index;
        slides[currentSlide].classList.add('active');
        indicators[currentSlide].classList.add('active');

        // Changer le texte avec animation
        heroTitle.style.opacity = '0';
        heroSubtitle.style.opacity = '0';

        setTimeout(() => {
            heroTitle.textContent = slideContent[currentSlide].title;
            heroSubtitle.textContent = slideContent[currentSlide].subtitle;
            heroTitle.style.opacity = '1';
            heroSubtitle.style.opacity = '1';
        }, 300);
    }

    function nextSlide() {
        const next = (currentSlide + 1) % slides.length;
        goToSlide(next);
    }

    // Auto-play du carrousel
    setInterval(nextSlide, 5000);

    // Barre de recherche flottante
    window.addEventListener('scroll', () => {
        const floatingSearch = document.getElementById('floatingSearch');
        if (window.scrollY > 200) {
            floatingSearch.classList.add('scrolled');
        } else {
            floatingSearch.classList.remove('scrolled');
        }
    });

    // Animation des statistiques
    function animateStats() {
        const statNumbers = document.querySelectorAll('.stat-number');

        statNumbers.forEach(stat => {
            const target = parseInt(stat.getAttribute('data-target'));
            const increment = target / 100;
            let current = 0;

            const timer = setInterval(() => {
                current += increment;
                if (current >= target) {
                    stat.textContent = target + (target === 99 ? '%' : target === 24 ? 'h' : '');
                    clearInterval(timer);
                } else {
                    stat.textContent = Math.floor(current) + (target === 99 ? '%' : target === 24 ? 'h' : '');
                }
            }, 50);
        });
    }

    // Observer pour les animations au scroll
    const observerOptions = {
        threshold: 0.3,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                if (entry.target.classList.contains('stats-section')) {
                    setTimeout(animateStats, 500);
                    observer.unobserve(entry.target);
                }
            }
        });
    }, observerOptions);

    document.querySelectorAll('.stats-section').forEach(element => {
        observer.observe(element);
    });

    // Smooth scroll pour la navigation
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // Animation des cartes produits au survol
    document.querySelectorAll('.product-card').forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-10px) scale(1.02)';
        });

        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) scale(1)';
        });
    });

    // Animation des cartes features
    document.querySelectorAll('.feature-card').forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.querySelector('.feature-icon').style.transform = 'scale(1.1) rotate(5deg)';
        });

        card.addEventListener('mouseleave', function() {
            this.querySelector('.feature-icon').style.transform = 'scale(1) rotate(0deg)';
        });
    });

    // Préchargement des images pour une meilleure performance
    function preloadImages() {
        const images = [
            'https://images.unsplash.com/photo-1559136555-9303baea8ebd?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80',
            'https://images.unsplash.com/photo-1560472354-b33ff0c44a43?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80',
            'https://images.unsplash.com/photo-1441986300917-64674bd600d8?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80'
        ];

        images.forEach(src => {
            const img = new Image();
            img.src = src;
        });
    }

    // Démarrer le préchargement après le chargement de la page
    window.addEventListener('load', preloadImages);
</script>
@endpush

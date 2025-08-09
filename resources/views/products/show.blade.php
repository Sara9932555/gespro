@extends('layouts.app')

@section('title', $product->name . ' - GestPro')

@push('styles')
<style>
    .product-page {
        padding: 40px 0;
        min-height: calc(100vh - 140px);
    }

    .product-container {
        max-width: 1200px;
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

    .product-main {
        background: white;
        border-radius: 20px;
        padding: 40px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
        margin-bottom: 40px;
        border: 1px solid rgba(0, 0, 0, 0.05);
    }

    .product-content {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 50px;
        align-items: start;
    }

    .product-gallery {
        position: relative;
    }

    .product-image-main {
        width: 100%;
        height: 400px;
        background-size: cover;
        background-position: center;
        border-radius: 15px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
    }

    .product-badge {
        position: absolute;
        top: 20px;
        right: 20px;
        padding: 8px 16px;
        border-radius: 20px;
        font-size: 0.9rem;
        font-weight: 600;
        color: white;
        backdrop-filter: blur(10px);
    }

    .product-badge.nouveau { background: linear-gradient(135deg, #48bb78, #38a169); }
    .product-badge.tendance { background: linear-gradient(135deg, #ed8936, #dd6b20); }
    .product-badge.promo { background: linear-gradient(135deg, #f56565, #e53e3e); }
    .product-badge.exclusif { background: linear-gradient(135deg, #4299e1, #3182ce); }
    .product-badge.sport { background: linear-gradient(135deg, #9f7aea, #805ad5); }
    .product-badge.tech { background: linear-gradient(135deg, #38b2ac, #319795); }

    .product-info {
        display: flex;
        flex-direction: column;
    }

    .product-category {
        font-size: 0.9rem;
        color: #667eea;
        font-weight: 600;
        margin-bottom: 15px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .product-title {
        font-size: 2.5rem;
        font-weight: 800;
        color: #1a202c;
        margin-bottom: 15px;
        line-height: 1.2;
    }

    .product-price {
        font-size: 2.5rem;
        font-weight: 800;
        background: linear-gradient(135deg, #667eea, #764ba2);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 25px;
    }

    .product-meta {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
        margin-bottom: 30px;
        padding: 25px;
        background: #f8fafc;
        border-radius: 12px;
    }

    .meta-item {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .meta-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        background: linear-gradient(135deg, #667eea, #764ba2);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1rem;
    }

    .meta-content {
        flex: 1;
    }

    .meta-label {
        font-size: 0.8rem;
        color: #64748b;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .meta-value {
        font-size: 1.1rem;
        color: #1a202c;
        font-weight: 600;
    }

    .stock-status {
        padding: 8px 16px;
        border-radius: 20px;
        font-size: 0.9rem;
        font-weight: 600;
        display: inline-block;
    }

    .stock-status.success {
        background: #d4edda;
        color: #155724;
    }

    .stock-status.warning {
        background: #fff3cd;
        color: #856404;
    }

    .stock-status.danger {
        background: #f8d7da;
        color: #721c24;
    }

    .product-description {
        margin-bottom: 30px;
    }

    .description-title {
        font-size: 1.3rem;
        font-weight: 700;
        color: #1a202c;
        margin-bottom: 15px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .description-text {
        color: #64748b;
        font-size: 1.1rem;
        line-height: 1.7;
        white-space: pre-line;
    }

    .product-actions {
        display: flex;
        gap: 15px;
        margin-top: auto;
    }

    .action-btn {
        flex: 1;
        padding: 16px 24px;
        border: none;
        border-radius: 12px;
        font-weight: 600;
        font-size: 1rem;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        text-align: center;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
    }

    .action-btn-primary {
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        box-shadow: 0 6px 20px rgba(102, 126, 234, 0.3);
    }

    .action-btn-primary:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
        color: white;
        text-decoration: none;
    }

    .action-btn-secondary {
        background: white;
        color: #667eea;
        border: 2px solid #667eea;
    }

    .action-btn-secondary:hover {
        background: #667eea;
        color: white;
        text-decoration: none;
    }

    .action-btn-danger {
        background: linear-gradient(135deg, #f56565, #e53e3e);
        color: white;
    }

    .action-btn-danger:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(245, 101, 101, 0.4);
        color: white;
        text-decoration: none;
    }

    .related-products {
        background: white;
        border-radius: 20px;
        padding: 40px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
        border: 1px solid rgba(0, 0, 0, 0.05);
    }

    .related-title {
        font-size: 1.8rem;
        font-weight: 700;
        color: #1a202c;
        margin-bottom: 30px;
        text-align: center;
    }

    .related-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 25px;
    }

    .related-card {
        background: #f8fafc;
        border-radius: 12px;
        overflow: hidden;
        transition: all 0.3s ease;
        border: 1px solid #e2e8f0;
    }

    .related-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
    }

    .related-image {
        height: 150px;
        background-size: cover;
        background-position: center;
    }

    .related-content {
        padding: 20px;
    }

    .related-name {
        font-size: 1.1rem;
        font-weight: 600;
        color: #1a202c;
        margin-bottom: 8px;
    }

    .related-price {
        font-size: 1.2rem;
        font-weight: 700;
        color: #667eea;
        margin-bottom: 12px;
    }

    .related-btn {
        width: 100%;
        padding: 10px;
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        text-align: center;
        display: block;
    }

    .related-btn:hover {
        transform: translateY(-2px);
        color: white;
        text-decoration: none;
    }

    /* Responsive */
    @media (max-width: 900px) {
        .product-content {
            grid-template-columns: 1fr;
            gap: 30px;
        }

        .product-title {
            font-size: 2rem;
        }

        .product-price {
            font-size: 2rem;
        }

        .product-meta {
            grid-template-columns: 1fr;
            gap: 15px;
        }

        .product-actions {
            flex-direction: column;
        }

        .related-grid {
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        }
    }

    @media (max-width: 600px) {
        .product-container {
            padding: 0 20px;
        }

        .product-main, .related-products {
            padding: 25px;
        }

        .product-title {
            font-size: 1.8rem;
        }
    }
</style>
@endpush

<div class="product-page">
    <div class="product-container">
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
                    <a href="{{ route('products.index') }}">Produits</a>
                </li>
                <li class="breadcrumb-separator">
                    <i class="fas fa-chevron-right"></i>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ route('categories.show', $product->category->slug) }}">{{ $product->category->name }}</a>
                </li>
                <li class="breadcrumb-separator">
                    <i class="fas fa-chevron-right"></i>
                </li>
                <li class="breadcrumb-item">{{ $product->name }}</li>
            </ul>
        </div>

        <!-- Contenu principal du produit -->
        <div class="product-main">
            <div class="product-content">
                <!-- Galerie d'images -->
                <div class="product-gallery">
                    <div class="product-image-main" style="background-image: url('{{ $product->image_url }}')">
                        <span class="product-badge {{ $product->status_badge['class'] }}">
                            {{ $product->status_badge['text'] }}
                        </span>
                    </div>
                </div>

                <!-- Informations du produit -->
                <div class="product-info">
                    <div class="product-category">{{ $product->category->name }}</div>
                    <h1 class="product-title">{{ $product->name }}</h1>
                    <div class="product-price">{{ $product->formatted_price }}</div>

                    <!-- Métadonnées -->
                    <div class="product-meta">
                        <div class="meta-item">
                            <div class="meta-icon">
                                <i class="fas fa-boxes"></i>
                            </div>
                            <div class="meta-content">
                                <div class="meta-label">Stock disponible</div>
                                <div class="meta-value">
                                    {{ $product->stock }} unité(s)
                                    <span class="stock-status {{ $product->stock_status['class'] }}">
                                        {{ $product->stock_status['text'] }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="meta-item">
                            <div class="meta-icon">
                                <i class="fas fa-tag"></i>
                            </div>
                            <div class="meta-content">
                                <div class="meta-label">Référence</div>
                                <div class="meta-value">#{{ str_pad($product->id, 6, '0', STR_PAD_LEFT) }}</div>
                            </div>
                        </div>

                        <div class="meta-item">
                            <div class="meta-icon">
                                <i class="fas fa-calendar-alt"></i>
                            </div>
                            <div class="meta-content">
                                <div class="meta-label">Ajouté le</div>
                                <div class="meta-value">{{ $product->created_at->format('d/m/Y') }}</div>
                            </div>
                        </div>

                        <div class="meta-item">
                            <div class="meta-icon">
                                <i class="fas fa-edit"></i>
                            </div>
                            <div class="meta-content">
                                <div class="meta-label">Modifié le</div>
                                <div class="meta-value">{{ $product->updated_at->format('d/m/Y') }}</div>
                            </div>
                        </div>
                    </div>

                    <!-- Description -->
                    @if($product->description)
                    <div class="product-description">
                        <h3 class="description-title">
                            <i class="fas fa-info-circle"></i>
                            Description
                        </h3>
                        <p class="description-text">{{ $product->description }}</p>
                    </div>
                    @endif

                    <!-- Actions -->
                    <div class="product-actions">
                        <a href="{{ route('products.edit', $product->slug) }}" class="action-btn action-btn-primary">
                            <i class="fas fa-edit"></i>
                            Modifier le produit
                        </a>
                        <a href="{{ route('products.index') }}" class="action-btn action-btn-secondary">
                            <i class="fas fa-arrow-left"></i>
                            Retour à la liste
                        </a>
                        <form method="POST" action="{{ route('products.destroy', $product->slug) }}"
                              style="flex: 1;"
                              onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce produit ?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="action-btn action-btn-danger" style="width: 100%;">
                                <i class="fas fa-trash"></i>
                                Supprimer
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Produits similaires -->
        @if(isset($relatedProducts) && $relatedProducts->count() > 0)
        <div class="related-products">
            <h2 class="related-title">
                <i class="fas fa-heart"></i>
                Vous pourriez aussi aimer
            </h2>

            <div class="related-grid">
                @foreach($relatedProducts as $relatedProduct)
                    <div class="related-card">
                        <div class="related-image" style="background-image: url('{{ $relatedProduct->image_url }}')"></div>
                        <div class="related-content">
                            <h4 class="related-name">{{ $relatedProduct->name }}</h4>
                            <div class="related-price">{{ $relatedProduct->formatted_price }}</div>
                            <a href="{{ route('products.show', $relatedProduct->slug) }}" class="related-btn">
                                <i class="fas fa-eye"></i>
                                Voir les détails
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
    // Animation au scroll pour les cartes produits similaires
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

        document.querySelectorAll('.related-card').forEach((card, index) => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            card.style.transition = `all 0.6s ease ${index * 0.1}s`;
            observer.observe(card);
        });
    });
</script>
@endpush

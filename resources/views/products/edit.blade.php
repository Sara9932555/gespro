@extends('layouts.app')

@section('title', 'Modifier ' . $product->name . ' - GestPro')

@push('styles')
<style>
    .edit-page {
        padding: 40px 0;
        min-height: calc(100vh - 140px);
        background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
    }

    .edit-container {
        max-width: 900px;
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
        text-align: center;
        position: relative;
        overflow: hidden;
    }

    .page-header::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #ed8936, #dd6b20, #f56565, #ed8936);
        background-size: 300% 100%;
        animation: shimmer 3s infinite;
    }

    @keyframes shimmer {
        0% { background-position: -300% 0; }
        100% { background-position: 300% 0; }
    }

    .page-title {
        font-size: 2.5rem;
        font-weight: 800;
        color: #1a202c;
        margin-bottom: 10px;
        background: linear-gradient(135deg, #ed8936, #dd6b20);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .page-subtitle {
        color: #64748b;
        font-size: 1.1rem;
    }

    .product-info-bar {
        display: flex;
        justify-content: center;
        gap: 20px;
        margin-top: 20px;
        flex-wrap: wrap;
    }

    .info-badge {
        padding: 8px 16px;
        background: rgba(237, 137, 54, 0.1);
        color: #dd6b20;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 6px;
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

    .form-container {
        background: white;
        border-radius: 20px;
        padding: 40px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
        border: 1px solid rgba(0, 0, 0, 0.05);
        position: relative;
    }

    .current-image {
        background: #f8fafc;
        padding: 20px;
        border-radius: 12px;
        margin-bottom: 20px;
        text-align: center;
        border: 2px dashed #e5e7eb;
    }

    .current-image-title {
        font-weight: 600;
        color: #374151;
        margin-bottom: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    .current-image img {
        max-width: 200px;
        max-height: 200px;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    .no-image {
        padding: 40px;
        color: #9ca3af;
        font-style: italic;
    }

    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 30px;
        margin-bottom: 30px;
    }

    .form-group-full {
        grid-column: 1 / -1;
    }

    .form-group {
        margin-bottom: 25px;
    }

    .form-label {
        display: block;
        font-weight: 700;
        color: #374151;
        margin-bottom: 10px;
        font-size: 1rem;
        position: relative;
    }

    .form-label.required::after {
        content: ' *';
        color: #f56565;
        font-weight: 800;
    }

    .form-control {
        width: 100%;
        padding: 15px 20px;
        border: 2px solid #e5e7eb;
        border-radius: 12px;
        font-size: 1rem;
        transition: all 0.3s ease;
        background: white;
        font-family: inherit;
    }

    .form-control:focus {
        outline: none;
        border-color: #ed8936;
        box-shadow: 0 0 0 4px rgba(237, 137, 54, 0.1);
        transform: translateY(-1px);
    }

    .form-control.is-invalid {
        border-color: #f56565;
        box-shadow: 0 0 0 4px rgba(245, 101, 101, 0.1);
    }

    .form-select {
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e");
        background-position: right 16px center;
        background-repeat: no-repeat;
        background-size: 16px 12px;
        padding-right: 50px;
        cursor: pointer;
    }

    .form-textarea {
        min-height: 120px;
        resize: vertical;
        font-family: inherit;
    }

    .form-file {
        position: relative;
        overflow: hidden;
        cursor: pointer;
        background: #f8fafc;
        border: 2px dashed #cbd5e0;
        border-radius: 12px;
        padding: 40px 20px;
        text-align: center;
        transition: all 0.3s ease;
    }

    .form-file:hover {
        border-color: #ed8936;
        background: rgba(237, 137, 54, 0.05);
    }

    .form-file input[type="file"] {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        opacity: 0;
        cursor: pointer;
    }

    .file-upload-icon {
        width: 50px;
        height: 50px;
        margin: 0 auto 15px;
        background: linear-gradient(135deg, #ed8936, #dd6b20);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.5rem;
    }

    .file-upload-text {
        color: #64748b;
        font-size: 1rem;
        margin-bottom: 8px;
    }

    .file-upload-hint {
        color: #9ca3af;
        font-size: 0.85rem;
    }

    .image-preview {
        margin-top: 15px;
        text-align: center;
    }

    .preview-image {
        max-width: 200px;
        max-height: 200px;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    .checkbox-group {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 20px;
        background: #f8fafc;
        border-radius: 12px;
        border: 2px solid #e5e7eb;
        transition: all 0.3s ease;
    }

    .checkbox-group:hover {
        border-color: #ed8936;
        background: rgba(237, 137, 54, 0.05);
    }

    .checkbox-input {
        width: 20px;
        height: 20px;
        accent-color: #ed8936;
        cursor: pointer;
    }

    .checkbox-label {
        font-weight: 600;
        color: #374151;
        cursor: pointer;
        margin: 0;
    }

    .invalid-feedback {
        color: #f56565;
        font-size: 0.875rem;
        margin-top: 8px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .form-actions {
        display: flex;
        gap: 15px;
        justify-content: center;
        padding-top: 30px;
        border-top: 2px solid #f3f4f6;
        margin-top: 30px;
    }

    .btn-submit {
        padding: 16px 32px;
        background: linear-gradient(135deg, #ed8936, #dd6b20);
        color: white;
        border: none;
        border-radius: 12px;
        font-weight: 600;
        font-size: 1.1rem;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 6px 20px rgba(237, 137, 54, 0.3);
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .btn-submit:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 30px rgba(237, 137, 54, 0.4);
    }

    .btn-submit:disabled {
        opacity: 0.6;
        cursor: not-allowed;
        transform: none;
    }

    .btn-secondary {
        padding: 16px 32px;
        background: white;
        color: #64748b;
        border: 2px solid #e5e7eb;
        border-radius: 12px;
        font-weight: 600;
        font-size: 1.1rem;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .btn-secondary:hover {
        border-color: #cbd5e0;
        background: #f8fafc;
        color: #374151;
        text-decoration: none;
    }

    .status-options {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 12px;
    }

    .status-option {
        position: relative;
    }

    .status-radio {
        position: absolute;
        opacity: 0;
        cursor: pointer;
    }

    .status-card {
        padding: 15px;
        border: 2px solid #e5e7eb;
        border-radius: 12px;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s ease;
        background: white;
    }

    .status-radio:checked + .status-card {
        border-color: #ed8936;
        background: rgba(237, 137, 54, 0.05);
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(237, 137, 54, 0.2);
    }

    .status-icon {
        width: 30px;
        height: 30px;
        margin: 0 auto 8px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 0.9rem;
    }

    .status-nouveau .status-icon { background: linear-gradient(135deg, #48bb78, #38a169); }
    .status-tendance .status-icon { background: linear-gradient(135deg, #ed8936, #dd6b20); }
    .status-promo .status-icon { background: linear-gradient(135deg, #f56565, #e53e3e); }
    .status-exclusif .status-icon { background: linear-gradient(135deg, #4299e1, #3182ce); }
    .status-sport .status-icon { background: linear-gradient(135deg, #9f7aea, #805ad5); }
    .status-tech .status-icon { background: linear-gradient(135deg, #38b2ac, #319795); }

    .status-name {
        font-weight: 600;
        color: #374151;
        font-size: 0.9rem;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .form-grid {
            grid-template-columns: 1fr;
            gap: 20px;
        }

        .form-actions {
            flex-direction: column;
        }

        .btn-submit, .btn-secondary {
            width: 100%;
            justify-content: center;
        }

        .status-options {
            grid-template-columns: repeat(2, 1fr);
        }

        .product-info-bar {
            flex-direction: column;
            align-items: center;
        }
    }

    @media (max-width: 480px) {
        .edit-container {
            padding: 0 20px;
        }

        .form-container {
            padding: 25px;
        }

        .page-title {
            font-size: 2rem;
        }
    }
</style>
@endpush

<div class="edit-page">
    <div class="edit-container">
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
                    <a href="{{ route('products.show', $product->slug) }}">{{ $product->name }}</a>
                </li>
                <li class="breadcrumb-separator">
                    <i class="fas fa-chevron-right"></i>
                </li>
                <li class="breadcrumb-item">Modifier</li>
            </ul>
        </div>

        <!-- En-tête -->
        <div class="page-header">
            <h1 class="page-title">
                <i class="fas fa-edit"></i>
                Modifier le produit
            </h1>
            <p class="page-subtitle">Mettez à jour les informations de votre produit</p>

            <div class="product-info-bar">
                <div class="info-badge">
                    <i class="fas fa-tag"></i>
                    Ref: #{{ str_pad($product->id, 6, '0', STR_PAD_LEFT) }}
                </div>
                <div class="info-badge">
                    <i class="fas fa-calendar"></i>
                    Créé le {{ $product->created_at->format('d/m/Y') }}
                </div>
                <div class="info-badge">
                    <i class="fas fa-clock"></i>
                    Modifié le {{ $product->updated_at->format('d/m/Y') }}
                </div>
            </div>
        </div>

        <!-- Formulaire -->
        <div class="form-container">
            <form method="POST" action="{{ route('products.update', $product->slug) }}" enctype="multipart/form-data" id="productForm">
                @csrf
                @method('PUT')

                <div class="form-grid">
                    <!-- Nom du produit -->
                    <div class="form-group">
                        <label for="name" class="form-label required">Nom du produit</label>
                        <input type="text"
                               id="name"
                               name="name"
                               class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name', $product->name) }}"
                               placeholder="Ex: iPhone 15 Pro Max"
                               required>
                        @error('name')
                            <div class="invalid-feedback">
                                <i class="fas fa-exclamation-circle"></i>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <!-- Catégorie -->
                    <div class="form-group">
                        <label for="category_id" class="form-label required">Catégorie</label>
                        <select id="category_id"
                                name="category_id"
                                class="form-control form-select @error('category_id') is-invalid @enderror"
                                required>
                            <option value="">Sélectionnez une catégorie</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}"
                                        {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div class="invalid-feedback">
                                <i class="fas fa-exclamation-circle"></i>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <!-- Prix -->
                    <div class="form-group">
                        <label for="price" class="form-label required">Prix (€)</label>
                        <input type="number"
                               id="price"
                               name="price"
                               class="form-control @error('price') is-invalid @enderror"
                               value="{{ old('price', $product->price) }}"
                               step="0.01"
                               min="0"
                               placeholder="Ex: 999.99"
                               required>
                        @error('price')
                            <div class="invalid-feedback">
                                <i class="fas fa-exclamation-circle"></i>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <!-- Stock -->
                    <div class="form-group">
                        <label for="stock" class="form-label required">Stock</label>
                        <input type="number"
                               id="stock"
                               name="stock"
                               class="form-control @error('stock') is-invalid @enderror"
                               value="{{ old('stock', $product->stock) }}"
                               min="0"
                               placeholder="Ex: 50"
                               required>
                        @error('stock')
                            <div class="invalid-feedback">
                                <i class="fas fa-exclamation-circle"></i>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                </div>

                <!-- Description -->
                <div class="form-group form-group-full">
                    <label for="description" class="form-label">Description</label>
                    <textarea id="description"
                              name="description"
                              class="form-control form-textarea @error('description') is-invalid @enderror"
                              placeholder="Décrivez les caractéristiques, avantages et spécifications de votre produit..."
                              rows="5">{{ old('description', $product->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">
                            <i class="fas fa-exclamation-circle"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Statut -->
                <div class="form-group form-group-full">
                    <label class="form-label required">Statut du produit</label>
                    <div class="status-options">
                        @php
                            $statuses = [
                                'nouveau' => 'Nouveau',
                                'tendance' => 'Tendance',
                                'promo' => 'Promotion',
                                'exclusif' => 'Exclusif',
                                'sport' => 'Sport',
                                'tech' => 'Tech'
                            ];
                        @endphp
                        @foreach($statuses as $value => $label)
                            <div class="status-option status-{{ $value }}">
                                <input type="radio"
                                       id="status_{{ $value }}"
                                       name="status"
                                       value="{{ $value }}"
                                       class="status-radio"
                                       {{ old('status', $product->status) == $value ? 'checked' : '' }}>
                                <label for="status_{{ $value }}" class="status-card">
                                    <div class="status-icon">
                                        @switch($value)
                                            @case('nouveau')
                                                <i class="fas fa-star"></i>
                                                @break
                                            @case('tendance')
                                                <i class="fas fa-fire"></i>
                                                @break
                                            @case('promo')
                                                <i class="fas fa-percentage"></i>
                                                @break
                                            @case('exclusif')
                                                <i class="fas fa-gem"></i>
                                                @break
                                            @case('sport')
                                                <i class="fas fa-running"></i>
                                                @break
                                            @case('tech')
                                                <i class="fas fa-microchip"></i>
                                                @break
                                        @endswitch
                                    </div>
                                    <div class="status-name">{{ $label }}</div>
                                </label>
                            </div>
                        @endforeach
                    </div>
                    @error('status')
                        <div class="invalid-feedback">
                            <i class="fas fa-exclamation-circle"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Image actuelle -->
                <div class="form-group form-group-full">
                    <label class="form-label">Image actuelle</label>
                    <div class="current-image">
                        <div class="current-image-title">
                            <i class="fas fa-image"></i>
                            Image du produit
                        </div>
                        @if($product->image)
                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}">
                        @else
                            <div class="no-image">
                                <i class="fas fa-image" style="font-size: 2rem; margin-bottom: 10px;"></i>
                                <div>Aucune image</div>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Nouvelle image -->
                <div class="form-group form-group-full">
                    <label for="image" class="form-label">Changer l'image</label>
                    <div class="form-file">
                        <input type="file"
                               id="image"
                               name="image"
                               accept="image/*"
                               class="@error('image') is-invalid @enderror"
                               onchange="previewImage(this)">
                        <div class="file-upload-icon">
                            <i class="fas fa-cloud-upload-alt"></i>
                        </div>
                        <div class="file-upload-text">
                            Cliquez pour sélectionner une nouvelle image
                        </div>
                        <div class="file-upload-hint">
                            Formats acceptés: JPG, PNG, GIF, WEBP (max. 2MB)<br>
                            Laissez vide pour conserver l'image actuelle
                        </div>
                    </div>
                    <div id="imagePreview" class="image-preview" style="display: none;">
                        <img id="previewImg" class="preview-image" alt="Aperçu">
                    </div>
                    @error('image')
                        <div class="invalid-feedback">
                            <i class="fas fa-exclamation-circle"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Statut actif -->
                <div class="form-group form-group-full">
                    <div class="checkbox-group">
                        <input type="checkbox"
                               id="is_active"
                               name="is_active"
                               value="1"
                               class="checkbox-input"
                               {{ old('is_active', $product->is_active) ? 'checked' : '' }}>
                        <label for="is_active" class="checkbox-label">
                            <i class="fas fa-toggle-on" style="color: #48bb78; margin-right: 8px;"></i>
                            Produit actif (visible dans le catalogue)
                        </label>
                    </div>
                </div>

                <!-- Actions -->
                <div class="form-actions">
                    <button type="submit" class="btn-submit">
                        <i class="fas fa-save"></i>
                        <span>Mettre à jour</span>
                        <div class="spinner" style="display: none;">
                            <i class="fas fa-spinner fa-spin"></i>
                        </div>
                    </button>
                    <a href="{{ route('products.show', $product->slug) }}" class="btn-secondary">
                        <i class="fas fa-eye"></i>
                        Voir le produit
                    </a>
                    <a href="{{ route('products.index') }}" class="btn-secondary">
                        <i class="fas fa-arrow-left"></i>
                        Retour à la liste
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Prévisualisation de l'image
    function previewImage(input) {
        const preview = document.getElementById('imagePreview');
        const previewImg = document.getElementById('previewImg');

        if (input.files && input.files[0]) {
            const reader = new FileReader();

            reader.onload = function(e) {
                previewImg.src = e.target.result;
                preview.style.display = 'block';
            };

            reader.readAsDataURL(input.files[0]);
        } else {
            preview.style.display = 'none';
        }
    }

    // Animation du formulaire
    document.addEventListener('DOMContentLoaded', function() {
        // Animation des champs au focus
        document.querySelectorAll('.form-control').forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.style.transform = 'translateY(-2px)';
            });

            input.addEventListener('blur', function() {
                this.parentElement.style.transform = 'translateY(0)';
            });
        });

        // Animation des cartes de statut
        document.querySelectorAll('.status-card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                if (!this.previousElementSibling.checked) {
                    this.style.transform = 'translateY(-2px)';
                }
            });

            card.addEventListener('mouseleave', function() {
                if (!this.previousElementSibling.checked) {
                    this.style.transform = 'translateY(0)';
                }
            });
        });
    });

    // Validation en temps réel
    document.getElementById('productForm').addEventListener('submit', function(e) {
        const submitBtn = this.querySelector('.btn-submit');
        const spinner = submitBtn.querySelector('.spinner');
        const text = submitBtn.querySelector('span');

        // Désactiver le bouton et afficher le spinner
        submitBtn.disabled = true;
        spinner.style.display = 'inline-block';
        text.textContent = 'Mise à jour...';

        // Réactiver après 3 secondes en cas d'erreur
        setTimeout(() => {
            submitBtn.disabled = false;
            spinner.style.display = 'none';
            text.textContent = 'Mettre à jour';
        }, 3000);
    });

    // Auto-resize textarea
    document.getElementById('description').addEventListener('input', function() {
        this.style.height = 'auto';
        this.style.height = (this.scrollHeight) + 'px';
    });

    // Formatage automatique du prix
    document.getElementById('price').addEventListener('input', function() {
        let value = this.value;
        if (value && !isNaN(value)) {
            // Limiter à 2 décimales
            if (value.includes('.')) {
                const parts = value.split('.');
                if (parts[1] && parts[1].length > 2) {
                    this.value = parseFloat(value).toFixed(2);
                }
            }
        }
    });
</script>
@endpush

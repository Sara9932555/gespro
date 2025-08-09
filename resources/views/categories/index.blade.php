@extends('layouts.app')

@section('title', 'Catégories - GestPro')

@push('styles')
<style>
    .categories-page {
        padding: 40px 0;
        min-height: calc(100vh - 140px);
    }

    .categories-container {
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
        background: linear-gradient(90deg, #38b2ac, #319795, #4299e1, #38b2ac);
        background-size: 300% 100%;
        animation: shimmer 3s infinite;
    }

    @keyframes shimmer {
        0% { background-position: -300% 0; }
        100% { background-position: 300% 0; }
    }

    .header-content {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 20px;
    }

    .header-info {
        flex: 1;
    }

    .page-title {
        font-size: 2.5rem;
        font-weight: 800;
        color: #1a202c;
        margin-bottom: 10px;
        background: linear-gradient(135deg, #38b2ac, #319795);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .page-subtitle {
        color: #64748b;
        font-size: 1.1rem;
    }

    .header-actions {
        display: flex;
        gap: 15px;
        align-items: center;
    }

    .btn-add {
        padding: 14px 24px;
        background: linear-gradient(135deg, #38b2ac, #319795);
        color: white;
        border: none;
        border-radius: 12px;
        font-weight: 600;
        font-size: 1rem;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 10px;
        box-shadow: 0 6px 20px rgba(56, 178, 172, 0.3);
    }

    .btn-add:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 30px rgba(56, 178, 172, 0.4);
        color: white;
        text-decoration: none;
    }

    .stats-bar {
        background: white;
        padding: 20px 25px;
        border-radius: 12px;
        margin-bottom: 30px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 20px;
    }

    .stat-item {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .stat-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        background: linear-gradient(135deg, #38b2ac, #319795);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1rem;
    }

    .stat-info {
        display: flex;
        flex-direction: column;
    }

    .stat-number {
        font-size: 1.5rem;
        font-weight: 800;
        color: #1a202c;
    }

    .stat-label {
        font-size: 0.9rem;
        color: #64748b;
        font-weight: 500;
    }

    .categories-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 25px;
        margin-bottom: 40px;
    }

    .category-card {
        background: white;
        border-radius: 15px;
        padding: 25px;
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
        border: 1px solid rgba(0, 0, 0, 0.05);
        position: relative;
        overflow: hidden;
    }

    .category-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #38b2ac, #319795);
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .category-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 50px rgba(0, 0, 0, 0.12);
    }

    .category-card:hover::before {
        opacity: 1;
    }

    .category-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 20px;
    }

    .category-icon-wrapper {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .category-icon {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        background: linear-gradient(135deg, #38b2ac, #319795);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.5rem;
        flex-shrink: 0;
    }

    .category-info {
        flex: 1;
    }

    .category-name {
        font-size: 1.3rem;
        font-weight: 700;
        color: #1a202c;
        margin-bottom: 5px;
    }

    .category-slug {
        font-size: 0.85rem;
        color: #64748b;
        font-family: 'Courier New', monospace;
        background: #f8fafc;
        padding: 2px 8px;
        border-radius: 6px;
        display: inline-block;
    }

    .category-actions {
        display: flex;
        gap: 8px;
    }

    .action-btn {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        border: none;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.85rem;
        text-decoration: none;
    }

    .action-btn-view {
        background: rgba(56, 178, 172, 0.1);
        color: #38b2ac;
    }

    .action-btn-edit {
        background: rgba(237, 137, 54, 0.1);
        color: #ed8936;
    }

    .action-btn-delete {
        background: rgba(245, 101, 101, 0.1);
        color: #f56565;
    }

    .action-btn:hover {
        transform: scale(1.1);
        text-decoration: none;
    }

    .action-btn-view:hover {
        background: #38b2ac;
        color: white;
    }

    .action-btn-edit:hover {
        background: #ed8936;
        color: white;
    }

    .action-btn-delete:hover {
        background: #f56565;
        color: white;
    }

    .category-description {
        color: #64748b;
        font-size: 0.95rem;
        line-height: 1.6;
        margin-bottom: 20px;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .category-stats {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-top: 20px;
        border-top: 1px solid #f3f4f6;
    }

    .products-count {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #38b2ac;
        font-weight: 600;
    }

    .category-status {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
    }

    .status-active {
        background: #d4edda;
        color: #155724;
    }

    .status-inactive {
        background: #f8d7da;
        color: #721c24;
    }

    .category-buttons {
        display: flex;
        gap: 10px;
        margin-top: 15px;
    }

    .category-btn {
        flex: 1;
        padding: 10px;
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

    .category-btn-primary {
        background: linear-gradient(135deg, #38b2ac, #319795);
        color: white;
    }

    .category-btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(56, 178, 172, 0.3);
        color: white;
        text-decoration: none;
    }

    .category-btn-secondary {
        background: white;
        color: #38b2ac;
        border: 2px solid #38b2ac;
    }

    .category-btn-secondary:hover {
        background: #38b2ac;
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

    /* Modal pour création rapide */
    .modal-overlay {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.5);
        z-index: 9999;
        display: none;
        align-items: center;
        justify-content: center;
        backdrop-filter: blur(5px);
    }

    .modal-overlay.active {
        display: flex;
    }

    .modal-content {
        background: white;
        border-radius: 20px;
        padding: 30px;
        max-width: 500px;
        width: 90%;
        max-height: 80vh;
        overflow-y: auto;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        transform: scale(0.8);
        transition: all 0.3s ease;
    }

    .modal-overlay.active .modal-content {
        transform: scale(1);
    }

    .modal-header {
        text-align: center;
        margin-bottom: 25px;
        padding-bottom: 20px;
        border-bottom: 2px solid #f3f4f6;
    }

    .modal-title {
        font-size: 1.8rem;
        font-weight: 700;
        color: #1a202c;
        margin-bottom: 10px;
    }

    .modal-close {
        position: absolute;
        top: 20px;
        right: 25px;
        background: none;
        border: none;
        font-size: 1.5rem;
        color: #64748b;
        cursor: pointer;
        transition: color 0.3s ease;
    }

    .modal-close:hover {
        color: #f56565;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .header-content {
            flex-direction: column;
            text-align: center;
        }

        .stats-bar {
            flex-direction: column;
            gap: 15px;
        }

        .categories-grid {
            grid-template-columns: 1fr;
        }

        .category-card {
            padding: 20px;
        }

        .category-header {
            flex-direction: column;
            gap: 15px;
            text-align: center;
        }

        .category-buttons {
            flex-direction: column;
        }
    }

    @media (max-width: 480px) {
        .categories-container {
            padding: 0 20px;
        }

        .page-title {
            font-size: 2rem;
        }
    }
</style>
@endpush

<div class="categories-page">
    <div class="categories-container">
        <!-- En-tête -->
        <div class="page-header">
            <div class="header-content">
                <div class="header-info">
                    <h1 class="page-title">
                        <i class="fas fa-tags"></i>
                        Gestion des Catégories
                    </h1>
                    <p class="page-subtitle">Organisez vos produits par catégories pour une meilleure navigation</p>
                </div>
                <div class="header-actions">
                    <button onclick="openCreateModal()" class="btn-add">
                        <i class="fas fa-plus"></i>
                        Nouvelle catégorie
                    </button>
                </div>
            </div>
        </div>

        <!-- Statistiques -->
        <div class="stats-bar">
            <div class="stat-item">
                <div class="stat-icon">
                    <i class="fas fa-tags"></i>
                </div>
                <div class="stat-info">
                    <div class="stat-number">{{ $categories->count() }}</div>
                    <div class="stat-label">Catégories totales</div>
                </div>
            </div>

            <div class="stat-item">
                <div class="stat-icon">
                    <i class="fas fa-eye"></i>
                </div>
                <div class="stat-info">
                    <div class="stat-number">{{ $categories->where('is_active', true)->count() }}</div>
                    <div class="stat-label">Catégories actives</div>
                </div>
            </div>

            <div class="stat-item">
                <div class="stat-icon">
                    <i class="fas fa-box"></i>
                </div>
                <div class="stat-info">
                    <div class="stat-number">{{ $categories->sum('products_count') }}</div>
                    <div class="stat-label">Produits associés</div>
                </div>
            </div>

            <div class="stat-item">
                <div class="stat-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <div class="stat-info">
                    <div class="stat-number">{{ $categories->count() > 0 ? round($categories->sum('products_count') / $categories->count(), 1) : 0 }}</div>
                    <div class="stat-label">Moyenne produits/catégorie</div>
                </div>
            </div>
        </div>

        <!-- Grille des catégories -->
        @if($categories->count() > 0)
            <div class="categories-grid">
                @foreach($categories as $category)
                    <div class="category-card">
                        <div class="category-header">
                            <div class="category-icon-wrapper">
                                <div class="category-icon">
                                    @if($category->icon)
                                        <i class="{{ $category->icon }}"></i>
                                    @else
                                        <i class="fas fa-folder"></i>
                                    @endif
                                </div>
                                <div class="category-info">
                                    <h3 class="category-name">{{ $category->name }}</h3>
                                    <div class="category-slug">{{ $category->slug }}</div>
                                </div>
                            </div>

                            <div class="category-actions">
                                <a href="{{ route('categories.show', $category) }}"
                                   class="action-btn action-btn-view"
                                   title="Voir les produits">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <button onclick="openEditModal({{ $category->id }}, '{{ $category->name }}', '{{ $category->description }}', '{{ $category->icon }}', {{ $category->is_active ? 'true' : 'false' }})"
                                        class="action-btn action-btn-edit"
                                        title="Modifier">
                                    <i class="fas fa-edit"></i>
                                </button>
                                @if($category->products_count == 0)
                                    <form method="POST"
                                          action="{{ route('categories.destroy', $category) }}"
                                          style="display: inline;"
                                          onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette catégorie ?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="action-btn action-btn-delete"
                                                title="Supprimer">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>

                        @if($category->description)
                            <p class="category-description">{{ $category->description }}</p>
                        @endif

                        <div class="category-stats">
                            <div class="products-count">
                                <i class="fas fa-box"></i>
                                <span>{{ $category->products_count }} produit(s)</span>
                            </div>

                            <div class="category-status {{ $category->is_active ? 'status-active' : 'status-inactive' }}">
                                <i class="fas fa-{{ $category->is_active ? 'check-circle' : 'times-circle' }}"></i>
                                {{ $category->is_active ? 'Active' : 'Inactive' }}
                            </div>
                        </div>

                        <div class="category-buttons">
                            <a href="{{ route('categories.show', $category) }}" class="category-btn category-btn-primary">
                                <i class="fas fa-eye"></i>
                                Voir produits ({{ $category->products_count }})
                            </a>
                            <button onclick="openEditModal({{ $category->id }}, '{{ addslashes($category->name) }}', '{{ addslashes($category->description) }}', '{{ $category->icon }}', {{ $category->is_active ? 'true' : 'false' }})"
                                    class="category-btn category-btn-secondary">
                                <i class="fas fa-edit"></i>
                                Modifier
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <!-- État vide -->
            <div class="empty-state">
                <div class="empty-icon">
                    <i class="fas fa-tags"></i>
                </div>
                <h3 class="empty-title">Aucune catégorie trouvée</h3>
                <p class="empty-description">
                    Commencez par créer votre première catégorie pour organiser vos produits.
                    Les catégories vous permettent de structurer votre catalogue et d'améliorer l'expérience utilisateur.
                </p>
                <button onclick="openCreateModal()" class="btn-add">
                    <i class="fas fa-plus"></i>
                    Créer ma première catégorie
                </button>
            </div>
        @endif
    </div>
</div>

<!-- Modal de création/modification -->
<div class="modal-overlay" id="categoryModal">
    <div class="modal-content">
        <button class="modal-close" onclick="closeModal()">&times;</button>
        <div class="modal-header">
            <h2 class="modal-title" id="modalTitle">Nouvelle catégorie</h2>
        </div>

        <form id="categoryForm" method="POST">
            @csrf
            <div id="methodField"></div>

            <div class="form-group">
                <label for="modal_name" class="form-label required">Nom de la catégorie</label>
                <input type="text"
                       id="modal_name"
                       name="name"
                       class="form-control"
                       placeholder="Ex: Électronique, Mode, Sport..."
                       required>
            </div>

            <div class="form-group">
                <label for="modal_description" class="form-label">Description</label>
                <textarea id="modal_description"
                          name="description"
                          class="form-control form-textarea"
                          placeholder="Décrivez cette catégorie..."
                          rows="3"></textarea>
            </div>

            <div class="form-group">
                <label for="modal_icon" class="form-label">Icône (FontAwesome)</label>
                <input type="text"
                       id="modal_icon"
                       name="icon"
                       class="form-control"
                       placeholder="Ex: fas fa-laptop, fas fa-tshirt, fas fa-running...">
                <small style="color: #64748b; font-size: 0.85rem; margin-top: 5px; display: block;">
                    Consultez <a href="https://fontawesome.com/icons" target="_blank">FontAwesome</a> pour les icônes disponibles
                </small>
            </div>

            <div class="form-group">
                <div class="checkbox-group">
                    <input type="checkbox"
                           id="modal_is_active"
                           name="is_active"
                           value="1"
                           class="checkbox-input"
                           checked>
                    <label for="modal_is_active" class="checkbox-label">
                        <i class="fas fa-toggle-on" style="color: #48bb78; margin-right: 8px;"></i>
                        Catégorie active
                    </label>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-submit">
                    <i class="fas fa-save"></i>
                    <span id="submitText">Créer la catégorie</span>
                </button>
                <button type="button" onclick="closeModal()" class="btn-cancel">
                    <i class="fas fa-times"></i>
                    Annuler
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    let isEditing = false;
    let editingId = null;

    function openCreateModal() {
        isEditing = false;
        document.getElementById('modalTitle').textContent = 'Nouvelle catégorie';
        document.getElementById('submitText').textContent = 'Créer la catégorie';
        document.getElementById('categoryForm').action = '{{ route("categories.store") }}';
        document.getElementById('methodField').innerHTML = '';

        // Reset form
        document.getElementById('modal_name').value = '';
        document.getElementById('modal_description').value = '';
        document.getElementById('modal_icon').value = '';
        document.getElementById('modal_is_active').checked = true;

        document.getElementById('categoryModal').classList.add('active');
    }

    function openEditModal(id, name, description, icon, isActive) {
        isEditing = true;
        editingId = id;
        document.getElementById('modalTitle').textContent = 'Modifier la catégorie';
        document.getElementById('submitText').textContent = 'Mettre à jour';
        document.getElementById('categoryForm').action = `/categories/${id}`;
        document.getElementById('methodField').innerHTML = '@method("PUT")';

        // Fill form
        document.getElementById('modal_name').value = name;
        document.getElementById('modal_description').value = description || '';
        document.getElementById('modal_icon').value = icon || '';
        document.getElementById('modal_is_active').checked = isActive;

        document.getElementById('categoryModal').classList.add('active');
    }

    function closeModal() {
        document.getElementById('categoryModal').classList.remove('active');
    }

    // Fermer modal en cliquant sur l'overlay
    document.getElementById('categoryModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeModal();
        }
    });

    // Escape key pour fermer
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeModal();
        }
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

        document.querySelectorAll('.category-card').forEach((card, index) => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            card.style.transition = `all 0.6s ease ${index * 0.1}s`;
            observer.observe(card);
        });
    });
</script>
@endpush

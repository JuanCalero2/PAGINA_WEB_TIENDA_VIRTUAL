document.addEventListener('DOMContentLoaded', function () {
    const sizeButtons = document.querySelectorAll('.filter-btn[data-filter]');
    const categoryButtons = document.querySelectorAll('.category-btn');
    const genderButtons = document.querySelectorAll('.gender-btn');
    const priceButtons = document.querySelectorAll('.price-btn');
    const budgetApply = document.getElementById('apply-budget');
    const minBudget = document.getElementById('min-budget');
    const maxBudget = document.getElementById('max-budget');
    const resetFilters = document.getElementById('reset-filters');
    const cards = Array.from(document.querySelectorAll('.product-card'));
    const quickViewOverlay = document.getElementById('quick-view-overlay');
    const quickViewClose = document.getElementById('quick-view-close');
    const quickViewDetailLink = document.getElementById('quick-view-detail-link');
    const quickViewImage = document.getElementById('quick-view-image');
    const quickViewTitle = document.getElementById('quick-view-title');
    const quickViewPrice = document.getElementById('quick-view-price');
    const quickViewSizes = document.getElementById('quick-view-sizes');
    const quickViewAdd = document.getElementById('quick-view-add');
    const quickViewWhats = document.getElementById('quick-view-whats');
    const toastMessage = document.getElementById('toast-message');
    const productCount = document.getElementById('product-count');
    const noResults = document.getElementById('no-results');

    let activeSize = 'ALL';
    let activeCategory = 'all';
    let activeGender = 'all';
    let activePrice = 'all';
    let budgetMin = null;
    let budgetMax = null;
    let currentPreviewCard = null;

    function applyFilters() {
        let visibleCount = 0;

        cards.forEach(card => {
            const cardSizes = (card.dataset.size || '').split(/\s*,\s*/).map(size => size.trim().toUpperCase()).filter(Boolean);
            const cardCategory = (card.dataset.category || '').trim();
            const cardGender = (card.dataset.gender || '').trim();
            const cardPrice = parseFloat(card.dataset.price || '0');

            const normalizedSize = activeSize.toUpperCase();
            const sizeMatch = normalizedSize === 'ALL' || cardSizes.includes(normalizedSize);
            const categoryMatch = activeCategory === 'all' || cardCategory === activeCategory;
            const genderMatch = activeGender === 'all' || cardGender === activeGender;

            let priceMatch = true;
            if (activePrice !== 'all') {
                const [min, max] = activePrice.split('-').map(Number);
                priceMatch = cardPrice >= min && cardPrice <= max;
            }
            if (budgetMin !== null) {
                priceMatch = priceMatch && cardPrice >= budgetMin;
            }
            if (budgetMax !== null) {
                priceMatch = priceMatch && cardPrice <= budgetMax;
            }

            const isVisible = sizeMatch && categoryMatch && genderMatch && priceMatch;
            card.style.display = isVisible ? 'grid' : 'none';
            if (isVisible) visibleCount += 1;
        });

        productCount.textContent = `Mostrando ${visibleCount} de ${cards.length} productos`;
        noResults.style.display = visibleCount === 0 ? 'block' : 'none';
    }

    function clearActive(buttons) {
        buttons.forEach(btn => btn.classList.remove('active'));
    }

    function resetFiltersState() {
        activeSize = 'ALL';
        activeCategory = 'all';
        activeGender = 'all';
        activePrice = 'all';
        budgetMin = null;
        budgetMax = null;

        clearActive(sizeButtons);
        clearActive(categoryButtons);
        clearActive(genderButtons);
        clearActive(priceButtons);

        document.querySelector('.filter-btn[data-filter="all"]')?.classList.add('active');
        document.querySelector('.category-btn[data-category="all"]')?.classList.add('active');
        document.querySelector('.gender-btn[data-gender="all"]')?.classList.add('active');
        document.querySelector('.price-btn[data-price="all"]')?.classList.add('active');

        if (minBudget) minBudget.value = '';
        if (maxBudget) maxBudget.value = '';

        applyFilters();
    }

    function showToast(message) {
        toastMessage.textContent = message;
        toastMessage.classList.add('show');
        window.setTimeout(() => toastMessage.classList.remove('show'), 2400);
    }

    function openQuickView(card) {
        currentPreviewCard = card;
        const name = card.dataset.name || card.querySelector('h3')?.textContent || 'Producto';
        const priceText = card.querySelector('.product-card-footer strong')?.textContent || '$0,00';
        const description = card.dataset.description || '';
        const sizes = card.dataset.size || '';
        const category = card.dataset.category || '';
        const id = card.dataset.id || '';
        quickViewImage.src = card.dataset.image || card.querySelector('img')?.src || '';
        quickViewImage.alt = name;
        quickViewTitle.textContent = name;
        quickViewPrice.textContent = priceText;
        document.getElementById('quick-view-description').textContent = description;
        quickViewSizes.textContent = sizes ? `Tallas: ${sizes}` : '';
        document.getElementById('quick-view-category').textContent = category;
        if (quickViewDetailLink && id) {
            quickViewDetailLink.href = `product_detail.php?id=${encodeURIComponent(id)}`;
        }
        if (quickViewWhats) {
            quickViewWhats.href = `product_detail.php?id=${encodeURIComponent(id)}`;
            quickViewWhats.removeAttribute('target');
        }
        quickViewOverlay.classList.add('active');
        quickViewOverlay.setAttribute('aria-hidden', 'false');
    }

    function closeQuickView() {
        quickViewOverlay.classList.remove('active');
        quickViewOverlay.setAttribute('aria-hidden', 'true');
    }

    sizeButtons.forEach(button => {
        button.addEventListener('click', () => {
            activeSize = (button.dataset.filter || '').trim().toUpperCase();
            clearActive(sizeButtons);
            button.classList.add('active');
            applyFilters();
        });
    });

    categoryButtons.forEach(button => {
        button.addEventListener('click', () => {
            activeCategory = button.dataset.category;
            clearActive(categoryButtons);
            button.classList.add('active');
            applyFilters();
        });
    });

    genderButtons.forEach(button => {
        button.addEventListener('click', () => {
            activeGender = button.dataset.gender;
            clearActive(genderButtons);
            button.classList.add('active');
            applyFilters();
        });
    });

    priceButtons.forEach(button => {
        button.addEventListener('click', () => {
            activePrice = button.dataset.price;
            budgetMin = null;
            budgetMax = null;
            if (minBudget) minBudget.value = '';
            if (maxBudget) maxBudget.value = '';
            clearActive(priceButtons);
            button.classList.add('active');
            applyFilters();
        });
    });

    if (budgetApply) {
        budgetApply.addEventListener('click', () => {
            activePrice = 'all';
            clearActive(priceButtons);
            document.querySelector('.price-btn[data-price="all"]')?.classList.add('active');
            budgetMin = minBudget.value ? parseFloat(minBudget.value) : null;
            budgetMax = maxBudget.value ? parseFloat(maxBudget.value) : null;
            applyFilters();
        });
    }

    if (resetFilters) {
        resetFilters.addEventListener('click', resetFiltersState);
    }

    // redirect to product detail when clicking the product card or image
    document.querySelectorAll('.product-card').forEach(card => {
        const navigateToDetail = () => {
            if (card.dataset.id !== undefined && card.dataset.id !== '') {
                window.location.href = `product_detail.php?id=${encodeURIComponent(card.dataset.id)}`;
            }
        };
        const clickTarget = card.querySelector('.product-card-image');
        if (clickTarget) {
            clickTarget.addEventListener('click', event => {
                event.stopPropagation();
                navigateToDetail();
            });
            clickTarget.addEventListener('keydown', event => {
                if (event.key === 'Enter' || event.key === ' ') {
                    event.preventDefault();
                    event.stopPropagation();
                    navigateToDetail();
                }
            });
        }
        card.addEventListener('click', event => {
            if (event.target.closest('.product-card-image')) {
                return;
            }
            navigateToDetail();
        });
    });

    quickViewClose?.addEventListener('click', closeQuickView);
    quickViewOverlay?.addEventListener('click', event => {
        if (event.target === quickViewOverlay) {
            closeQuickView();
        }
    });
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape' && quickViewOverlay?.classList.contains('active')) {
            closeQuickView();
        }
    });

    function updateCartButtonState(button, isLoading) {
        button.disabled = isLoading;
        button.textContent = isLoading ? 'Agregando...' : 'Agregar';
    }

    // 'Añadir' from quick view via AJAX
    quickViewAdd?.addEventListener('click', async () => {
        if (!currentPreviewCard) return;
        const productId = currentPreviewCard.dataset.id;
        if (!productId) return;
        quickViewAdd.disabled = true;
        quickViewAdd.textContent = 'Agregando...';
        const formData = new FormData();
        formData.append('action', 'add');
        formData.append('id', productId);
        try {
            const response = await fetch('cart_action.php', {
                method: 'POST',
                body: formData,
            });
            if (response.ok) {
                showToast('Producto agregado a la cesta');
                closeQuickView();
            } else {
                showToast('No se pudo agregar el producto');
            }
        } catch (error) {
            showToast('Error de red al agregar al carrito');
        } finally {
            quickViewAdd.disabled = false;
            quickViewAdd.textContent = 'Añadir a la cesta';
        }
    });

    // no per-card forms on list view; add via quick view only

    applyFilters();
});

document.addEventListener('DOMContentLoaded', () => {
    const cards = [...document.querySelectorAll('[data-menu-card]')];
    const sections = [...document.querySelectorAll('[data-section]')];
    const searchInput = document.querySelector('[data-search]');
    const resultCount = document.querySelector('[data-result-count]');
    const emptyState = document.querySelector('[data-empty-state]');
    const clearButtons = [
        document.querySelector('[data-clear-filters]'),
        document.querySelector('[data-empty-clear]'),
    ].filter(Boolean);
    const selectFilters = [...document.querySelectorAll('[data-filter]')];
    const toggleFilters = [...document.querySelectorAll('[data-toggle-filter]')];
    const quickClear = document.querySelector('[data-clear-filters]');
    const header = document.querySelector('[data-header]');
    const categoryLinks = [...document.querySelectorAll('[data-category-link]')];
    const toast = document.querySelector('[data-toast]');

    const filterState = {
        category: 'all',
        price: 'all',
        temperature: 'all',
        vegetarian: false,
        best: false,
        new: false,
        search: '',
    };

    const matchesPrice = (price, range) => {
        if (range === 'under-5') return price < 5;
        if (range === '5-8') return price >= 5 && price <= 8;
        if (range === 'over-8') return price > 8;
        return true;
    };

    const hasActiveFilters = () => (
        filterState.search !== ''
        || filterState.category !== 'all'
        || filterState.price !== 'all'
        || filterState.temperature !== 'all'
        || filterState.vegetarian
        || filterState.best
        || filterState.new
    );

    const applyFilters = () => {
        let visibleCount = 0;

        cards.forEach((card) => {
            const temperature = card.dataset.temperature.split(',');
            const searchableText = `${card.dataset.name} ${card.dataset.description}`;
            const isVisible = (
                (filterState.category === 'all' || card.dataset.category === filterState.category)
                && matchesPrice(Number(card.dataset.price), filterState.price)
                && (filterState.temperature === 'all' || temperature.includes(filterState.temperature))
                && (!filterState.vegetarian || card.dataset.vegetarian === 'true')
                && (!filterState.best || card.dataset.best === 'true')
                && (!filterState.new || card.dataset.new === 'true')
                && searchableText.includes(filterState.search)
            );

            card.hidden = !isVisible;
            if (isVisible) visibleCount += 1;
        });

        sections.forEach((section) => {
            section.hidden = !section.querySelector('[data-menu-card]:not([hidden])');
        });

        resultCount.textContent = visibleCount;
        emptyState.hidden = visibleCount !== 0;
        quickClear.hidden = !hasActiveFilters();
    };

    const clearFilters = () => {
        filterState.category = 'all';
        filterState.price = 'all';
        filterState.temperature = 'all';
        filterState.vegetarian = false;
        filterState.best = false;
        filterState.new = false;
        filterState.search = '';

        searchInput.value = '';
        selectFilters.forEach((select) => {
            select.value = 'all';
        });
        toggleFilters.forEach((button) => {
            button.setAttribute('aria-pressed', 'false');
        });
        applyFilters();
    };

    searchInput.addEventListener('input', (event) => {
        filterState.search = event.target.value.trim().toLowerCase();
        applyFilters();
    });

    selectFilters.forEach((select) => {
        select.addEventListener('change', (event) => {
            filterState[event.target.dataset.filter] = event.target.value;
            applyFilters();
        });
    });

    toggleFilters.forEach((button) => {
        button.addEventListener('click', () => {
            const key = button.dataset.toggleFilter;
            filterState[key] = !filterState[key];
            button.setAttribute('aria-pressed', String(filterState[key]));
            applyFilters();
        });
    });

    clearButtons.forEach((button) => button.addEventListener('click', clearFilters));

    document.addEventListener('keydown', (event) => {
        const targetIsField = ['INPUT', 'TEXTAREA', 'SELECT'].includes(document.activeElement.tagName);
        if ((event.key === '/' && !targetIsField) || ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === 'k')) {
            event.preventDefault();
            searchInput.focus();
        }

        if (event.key === 'Escape' && document.body.classList.contains('cart-is-open')) {
            closeCart();
        }
    });

    const updateHeader = () => {
        header.classList.toggle('is-scrolled', window.scrollY > 36);
    };

    updateHeader();
    window.addEventListener('scroll', updateHeader, { passive: true });

    categoryLinks.forEach((link) => {
        link.addEventListener('click', (event) => {
            event.preventDefault();
            if (filterState.category !== 'all') {
                filterState.category = 'all';
                const categorySelect = document.querySelector('[data-filter="category"]');
                categorySelect.value = 'all';
                applyFilters();
            }

            const target = document.getElementById(link.dataset.categoryLink);
            requestAnimationFrame(() => {
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            });
        });
    });

    const sectionObserver = new IntersectionObserver((entries) => {
        const visibleEntry = entries
            .filter((entry) => entry.isIntersecting)
            .sort((a, b) => b.intersectionRatio - a.intersectionRatio)[0];

        if (!visibleEntry) return;
        categoryLinks.forEach((link) => {
            const isActive = link.dataset.categoryLink === visibleEntry.target.dataset.section;
            link.classList.toggle('is-active', isActive);
            if (isActive) {
                link.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
            }
        });
    }, {
        rootMargin: '-170px 0px -58% 0px',
        threshold: [0, 0.12, 0.3],
    });

    sections.forEach((section) => sectionObserver.observe(section));

    const showToast = (message) => {
        toast.textContent = message;
        toast.classList.add('is-visible');
        window.clearTimeout(showToast.timeout);
        showToast.timeout = window.setTimeout(() => {
            toast.classList.remove('is-visible');
        }, 2200);
    };

    let favorites = new Set();
    try {
        favorites = new Set(JSON.parse(localStorage.getItem('morrow-favorites') || '[]'));
    } catch {
        favorites = new Set();
    }

    document.querySelectorAll('[data-favorite]').forEach((button) => {
        const card = button.closest('[data-menu-card]');
        const itemName = card.querySelector('h3').textContent.trim();
        const isFavorite = favorites.has(itemName);
        button.setAttribute('aria-pressed', String(isFavorite));
        button.setAttribute('aria-label', `${isFavorite ? 'Remove' : 'Add'} ${itemName} ${isFavorite ? 'from' : 'to'} favorites`);

        button.addEventListener('click', () => {
            const willFavorite = button.getAttribute('aria-pressed') !== 'true';
            button.setAttribute('aria-pressed', String(willFavorite));
            button.setAttribute('aria-label', `${willFavorite ? 'Remove' : 'Add'} ${itemName} ${willFavorite ? 'from' : 'to'} favorites`);

            if (willFavorite) {
                favorites.add(itemName);
                showToast(`${itemName} saved to favorites`);
            } else {
                favorites.delete(itemName);
                showToast(`${itemName} removed from favorites`);
            }

            try {
                localStorage.setItem('morrow-favorites', JSON.stringify([...favorites]));
            } catch {}
        });
    });

    document.querySelectorAll('[data-size-options]').forEach((group) => {
        group.addEventListener('click', (event) => {
            const button = event.target.closest('[data-size]');
            if (!button) return;
            group.querySelectorAll('[data-size]').forEach((option) => option.classList.remove('is-selected'));
            button.classList.add('is-selected');
        });
    });

    const cartDrawer = document.querySelector('[data-cart-drawer]');
    const cartBackdrop = document.querySelector('[data-cart-backdrop]');
    const cartItems = document.querySelector('[data-cart-items]');
    const cartCountElements = [...document.querySelectorAll('[data-cart-count]')];
    const cartTotal = document.querySelector('[data-cart-total]');
    const drawerTotal = document.querySelector('[data-drawer-total]');
    const floatingCart = document.querySelector('.floating-cart');
    const cartOpenButtons = [...document.querySelectorAll('[data-cart-open]')];
    let lastFocusedElement = null;
    let cart = [];

    try {
        cart = JSON.parse(localStorage.getItem('morrow-cart') || '[]');
    } catch {
        cart = [];
    }

    const escapeHtml = (value) => String(value)
        .replaceAll('&', '&amp;')
        .replaceAll('<', '&lt;')
        .replaceAll('>', '&gt;')
        .replaceAll('"', '&quot;')
        .replaceAll("'", '&#039;');

    const persistCart = () => {
        try {
            localStorage.setItem('morrow-cart', JSON.stringify(cart));
        } catch {}
    };

    const renderCart = () => {
        const itemCount = cart.reduce((sum, item) => sum + item.quantity, 0);
        const total = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
        const formattedTotal = `$${total.toFixed(2)}`;

        cartCountElements.forEach((element) => {
            element.textContent = itemCount;
        });
        cartTotal.textContent = formattedTotal;
        drawerTotal.textContent = formattedTotal;
        floatingCart.classList.toggle('is-visible', itemCount > 0);
        floatingCart.setAttribute('aria-label', `Open cart with ${itemCount} ${itemCount === 1 ? 'item' : 'items'}`);

        if (!cart.length) {
            cartItems.innerHTML = `
                <div class="cart-empty">
                    <span aria-hidden="true">☕</span>
                    <h3>Your table is waiting</h3>
                    <p>Add a drink or something delicious to get started.</p>
                </div>
            `;
            return;
        }

        cartItems.innerHTML = cart.map((item) => `
            <div class="cart-line">
                <img src="${escapeHtml(item.image)}" alt="">
                <div>
                    <h3>${escapeHtml(item.name)}</h3>
                    <p>${escapeHtml(item.size)}</p>
                    <div class="cart-line-controls">
                        <button type="button" data-cart-action="decrease" data-cart-key="${escapeHtml(item.key)}" aria-label="Remove one ${escapeHtml(item.name)}">−</button>
                        <span>${item.quantity}</span>
                        <button type="button" data-cart-action="increase" data-cart-key="${escapeHtml(item.key)}" aria-label="Add one more ${escapeHtml(item.name)}">+</button>
                    </div>
                </div>
                <strong>$${(item.price * item.quantity).toFixed(2)}</strong>
            </div>
        `).join('');
    };

    document.querySelectorAll('[data-add-to-cart]').forEach((button) => {
        button.addEventListener('click', () => {
            const card = button.closest('[data-menu-card]');
            const selectedSize = card.querySelector('[data-size].is-selected').dataset.size;
            const name = button.dataset.itemName;
            const price = Number(button.dataset.itemPrice);
            const image = button.dataset.itemImage;
            const key = `${name}::${selectedSize}`;
            const existingItem = cart.find((item) => item.key === key);

            if (existingItem) {
                existingItem.quantity += 1;
            } else {
                cart.push({ key, name, price, image, size: selectedSize, quantity: 1 });
            }

            persistCart();
            renderCart();
            button.classList.add('is-added');
            const label = button.querySelector('span');
            const previousLabel = label.textContent;
            label.textContent = 'Added';
            showToast(`${name} added to your cart`);

            window.setTimeout(() => {
                button.classList.remove('is-added');
                label.textContent = previousLabel;
            }, 950);
        });
    });

    cartItems.addEventListener('click', (event) => {
        const button = event.target.closest('[data-cart-action]');
        if (!button) return;

        const item = cart.find((cartItem) => cartItem.key === button.dataset.cartKey);
        if (!item) return;

        if (button.dataset.cartAction === 'increase') {
            item.quantity += 1;
        } else {
            item.quantity -= 1;
            if (item.quantity <= 0) {
                cart = cart.filter((cartItem) => cartItem.key !== item.key);
            }
        }

        persistCart();
        renderCart();
    });

    function openCart() {
        lastFocusedElement = document.activeElement;
        cartBackdrop.hidden = false;
        cartDrawer.setAttribute('aria-hidden', 'false');
        document.body.classList.add('cart-is-open');
        requestAnimationFrame(() => {
            cartBackdrop.classList.add('is-visible');
            cartDrawer.classList.add('is-open');
            document.querySelector('[data-cart-close]').focus();
        });
    }

    function closeCart() {
        cartBackdrop.classList.remove('is-visible');
        cartDrawer.classList.remove('is-open');
        cartDrawer.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('cart-is-open');
        window.setTimeout(() => {
            cartBackdrop.hidden = true;
        }, 230);
        lastFocusedElement?.focus();
    }

    cartOpenButtons.forEach((button) => button.addEventListener('click', openCart));
    document.querySelector('[data-cart-close]').addEventListener('click', closeCart);
    document.querySelector('[data-continue-order]').addEventListener('click', closeCart);
    cartBackdrop.addEventListener('click', closeCart);

    renderCart();
    applyFilters();
});

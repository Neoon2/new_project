@php
    $categories = [
        'coffee' => [
            'label' => 'Coffee',
            'icon' => '☕',
            'eyebrow' => 'From the espresso bar',
            'description' => 'Thoughtfully sourced beans, dialed in every morning.',
            'items' => [
                ['name' => 'Espresso', 'description' => 'A concentrated double shot with notes of cocoa and toasted almond.', 'price' => 3.50, 'image' => 'espresso.jpg', 'temperature' => 'hot', 'sizes' => ['Single', 'Double'], 'best' => true, 'new' => false, 'vegetarian' => true],
                ['name' => 'Americano', 'description' => 'Our signature espresso opened with hot water for a smooth, clean finish.', 'price' => 4.00, 'image' => 'espresso.jpg', 'temperature' => 'hot,cold', 'sizes' => ['Small', 'Medium', 'Large'], 'best' => false, 'new' => false, 'vegetarian' => true],
                ['name' => 'Cappuccino', 'description' => 'Equal parts espresso, steamed milk, and cloud-soft microfoam.', 'price' => 4.75, 'image' => 'latte.jpg', 'temperature' => 'hot', 'sizes' => ['Small', 'Medium', 'Large'], 'best' => true, 'new' => false, 'vegetarian' => true],
                ['name' => 'Café Latte', 'description' => 'Velvety steamed milk poured over a rich double espresso.', 'price' => 5.00, 'image' => 'latte.jpg', 'temperature' => 'hot,cold', 'sizes' => ['Small', 'Medium', 'Large'], 'best' => false, 'new' => false, 'vegetarian' => true],
                ['name' => 'Flat White', 'description' => 'Ristretto espresso and a thin layer of silky milk for a bolder cup.', 'price' => 5.00, 'image' => 'latte.jpg', 'temperature' => 'hot', 'sizes' => ['Small', 'Medium'], 'best' => false, 'new' => false, 'vegetarian' => true],
                ['name' => 'Mocha', 'description' => 'Dark chocolate, espresso, and steamed milk finished with cocoa.', 'price' => 5.75, 'image' => 'mocha.jpg', 'temperature' => 'hot,cold', 'sizes' => ['Small', 'Medium', 'Large'], 'best' => false, 'new' => false, 'vegetarian' => true],
                ['name' => 'Caramel Macchiato', 'description' => 'Vanilla-kissed milk, espresso, and a ribbon of sea-salt caramel.', 'price' => 6.00, 'image' => 'mocha.jpg', 'temperature' => 'hot,cold', 'sizes' => ['Small', 'Medium', 'Large'], 'best' => true, 'new' => false, 'vegetarian' => true],
                ['name' => 'Spanish Latte', 'description' => 'Creamy, lightly sweet espresso with condensed and fresh milk.', 'price' => 6.25, 'image' => 'latte.jpg', 'temperature' => 'hot,cold', 'sizes' => ['Small', 'Medium', 'Large'], 'best' => true, 'new' => false, 'vegetarian' => true],
                ['name' => 'Cold Brew', 'description' => 'Slow-steeped for 18 hours, naturally sweet with a chocolate finish.', 'price' => 5.50, 'image' => 'cold-brew.jpg', 'temperature' => 'cold', 'sizes' => ['Small', 'Medium', 'Large'], 'best' => false, 'new' => false, 'vegetarian' => true],
                ['name' => 'Iced Americano', 'description' => 'Double espresso, chilled filtered water, and crystal-clear ice.', 'price' => 4.50, 'image' => 'cold-brew.jpg', 'temperature' => 'cold', 'sizes' => ['Small', 'Medium', 'Large'], 'best' => false, 'new' => false, 'vegetarian' => true],
                ['name' => 'Iced Latte', 'description' => 'Espresso and cold milk poured over ice for an everyday classic.', 'price' => 5.25, 'image' => 'cold-brew.jpg', 'temperature' => 'cold', 'sizes' => ['Small', 'Medium', 'Large'], 'best' => false, 'new' => false, 'vegetarian' => true],
                ['name' => 'Iced Mocha', 'description' => 'Chilled espresso and dark chocolate with milk and a cocoa cloud.', 'price' => 6.00, 'image' => 'mocha.jpg', 'temperature' => 'cold', 'sizes' => ['Small', 'Medium', 'Large'], 'best' => false, 'new' => false, 'vegetarian' => true],
                ['name' => 'Honey Oat Cortado', 'description' => 'Short, balanced espresso with oat milk and wildflower honey.', 'price' => 5.75, 'image' => 'espresso.jpg', 'temperature' => 'hot', 'sizes' => ['Small', 'Medium'], 'best' => false, 'new' => true, 'vegetarian' => true],
            ],
        ],
        'non-coffee' => [
            'label' => 'Non-Coffee',
            'icon' => '🧋',
            'eyebrow' => 'Easy-going sips',
            'description' => 'Comforting favorites and bright refreshers, with no espresso required.',
            'items' => [
                ['name' => 'Matcha Latte', 'description' => 'Ceremonial-grade matcha whisked smooth with your choice of milk.', 'price' => 5.75, 'image' => 'matcha.jpg', 'temperature' => 'hot,cold', 'sizes' => ['Small', 'Medium', 'Large'], 'best' => true, 'new' => false, 'vegetarian' => true],
                ['name' => 'Chocolate', 'description' => 'Deep single-origin cocoa with steamed milk and a pinch of sea salt.', 'price' => 5.25, 'image' => 'mocha.jpg', 'temperature' => 'hot,cold', 'sizes' => ['Small', 'Medium', 'Large'], 'best' => false, 'new' => false, 'vegetarian' => true],
                ['name' => 'Strawberry Milk', 'description' => 'House strawberry preserve folded into cold, creamy milk.', 'price' => 5.25, 'image' => 'lemonade.jpg', 'temperature' => 'cold', 'sizes' => ['Small', 'Medium', 'Large'], 'best' => false, 'new' => true, 'vegetarian' => true],
                ['name' => 'Milk Tea', 'description' => 'Slow-brewed black tea with brown sugar and fresh milk.', 'price' => 5.50, 'image' => 'cold-brew.jpg', 'temperature' => 'cold', 'sizes' => ['Small', 'Medium', 'Large'], 'best' => false, 'new' => false, 'vegetarian' => true],
                ['name' => 'Chai Latte', 'description' => 'Black tea simmered with cardamom, ginger, cinnamon, and milk.', 'price' => 5.50, 'image' => 'matcha.jpg', 'temperature' => 'hot,cold', 'sizes' => ['Small', 'Medium', 'Large'], 'best' => false, 'new' => false, 'vegetarian' => true],
                ['name' => 'Fruit Tea', 'description' => 'Jasmine tea brightened with seasonal citrus and ripe berries.', 'price' => 5.00, 'image' => 'lemonade.jpg', 'temperature' => 'cold', 'sizes' => ['Small', 'Medium', 'Large'], 'best' => false, 'new' => false, 'vegetarian' => true],
                ['name' => 'Fresh Lemonade', 'description' => 'Hand-squeezed lemon, raw cane sugar, mint, and sparkling water.', 'price' => 4.75, 'image' => 'lemonade.jpg', 'temperature' => 'cold', 'sizes' => ['Small', 'Medium', 'Large'], 'best' => false, 'new' => false, 'vegetarian' => true],
            ],
        ],
        'pastries' => [
            'label' => 'Pastries',
            'icon' => '🥐',
            'eyebrow' => 'Baked this morning',
            'description' => 'Buttery layers, golden edges, and just enough sweetness.',
            'items' => [
                ['name' => 'Croissant', 'description' => 'Classic French-style pastry with crisp layers and a tender center.', 'price' => 4.25, 'image' => 'croissant.jpg', 'temperature' => 'none', 'sizes' => ['Single', 'Box of 4'], 'best' => true, 'new' => false, 'vegetarian' => true],
                ['name' => 'Chocolate Croissant', 'description' => 'Laminated butter pastry wrapped around two batons of dark chocolate.', 'price' => 4.75, 'image' => 'croissant.jpg', 'temperature' => 'none', 'sizes' => ['Single', 'Box of 4'], 'best' => false, 'new' => false, 'vegetarian' => true],
                ['name' => 'Cinnamon Roll', 'description' => 'Soft brioche spiraled with cinnamon sugar and vanilla glaze.', 'price' => 5.00, 'image' => 'pastry.jpg', 'temperature' => 'none', 'sizes' => ['Single', 'Box of 4'], 'best' => true, 'new' => false, 'vegetarian' => true],
                ['name' => 'Blueberry Muffin', 'description' => 'Bursting with blueberries, lemon zest, and a crisp streusel crown.', 'price' => 4.50, 'image' => 'muffin.jpg', 'temperature' => 'none', 'sizes' => ['Single', 'Box of 4'], 'best' => false, 'new' => false, 'vegetarian' => true],
                ['name' => 'Banana Bread', 'description' => 'Moist brown-butter loaf with ripe banana and toasted walnut.', 'price' => 4.25, 'image' => 'muffin.jpg', 'temperature' => 'none', 'sizes' => ['Slice', 'Whole loaf'], 'best' => false, 'new' => false, 'vegetarian' => true],
                ['name' => 'Danish Pastry', 'description' => 'Flaky pastry filled with vanilla cream and seasonal fruit.', 'price' => 4.75, 'image' => 'pastry.jpg', 'temperature' => 'none', 'sizes' => ['Single', 'Box of 4'], 'best' => false, 'new' => true, 'vegetarian' => true],
            ],
        ],
        'desserts' => [
            'label' => 'Cakes & Desserts',
            'icon' => '🍰',
            'eyebrow' => 'Save room',
            'description' => 'House-made treats for lingering conversations and little celebrations.',
            'items' => [
                ['name' => 'Cheesecake', 'description' => 'Silky baked cheesecake on a toasted biscuit crust with berry compote.', 'price' => 7.25, 'image' => 'cheesecake.jpg', 'temperature' => 'none', 'sizes' => ['Slice', 'Whole cake'], 'best' => true, 'new' => false, 'vegetarian' => true],
                ['name' => 'Chocolate Cake', 'description' => 'Dark cocoa layers, espresso ganache, and a soft chocolate crumb.', 'price' => 7.50, 'image' => 'cake.jpg', 'temperature' => 'none', 'sizes' => ['Slice', 'Whole cake'], 'best' => false, 'new' => false, 'vegetarian' => true],
                ['name' => 'Tiramisu', 'description' => 'Espresso-soaked sponge, mascarpone cream, and bittersweet cocoa.', 'price' => 7.25, 'image' => 'tiramisu.jpg', 'temperature' => 'none', 'sizes' => ['Single', 'Sharing'], 'best' => true, 'new' => false, 'vegetarian' => true],
                ['name' => 'Carrot Cake', 'description' => 'Spiced carrot and walnut cake with tangy cream cheese frosting.', 'price' => 6.75, 'image' => 'cake.jpg', 'temperature' => 'none', 'sizes' => ['Slice', 'Whole cake'], 'best' => false, 'new' => false, 'vegetarian' => true],
                ['name' => 'Brownies', 'description' => 'Fudgy dark chocolate squares with a delicate sea-salt finish.', 'price' => 4.50, 'image' => 'cookies.jpg', 'temperature' => 'none', 'sizes' => ['Single', 'Box of 6'], 'best' => false, 'new' => false, 'vegetarian' => true],
                ['name' => 'Cookies', 'description' => 'Crisp-edged, soft-centered cookies with hand-chopped chocolate.', 'price' => 3.75, 'image' => 'cookies.jpg', 'temperature' => 'none', 'sizes' => ['Single', 'Box of 6'], 'best' => false, 'new' => false, 'vegetarian' => true],
                ['name' => 'Waffles', 'description' => 'Golden Belgian waffles with cultured butter, berries, and maple.', 'price' => 8.50, 'image' => 'waffles.jpg', 'temperature' => 'none', 'sizes' => ['Classic', 'Loaded'], 'best' => false, 'new' => true, 'vegetarian' => true],
            ],
        ],
        'food' => [
            'label' => 'Breakfast & Food',
            'icon' => '🍳',
            'eyebrow' => 'All-day kitchen',
            'description' => 'Satisfying plates made fresh, whether you are early or taking it slow.',
            'items' => [
                ['name' => 'Breakfast Sandwich', 'description' => 'Folded egg, aged cheddar, greens, and herb aioli on a brioche bun.', 'price' => 8.75, 'image' => 'sandwich.jpg', 'temperature' => 'none', 'sizes' => ['Regular', 'With potatoes'], 'best' => true, 'new' => false, 'vegetarian' => false],
                ['name' => 'Avocado Toast', 'description' => 'Sourdough, smashed avocado, feta, herbs, seeds, and a jammy egg.', 'price' => 9.50, 'image' => 'avocado-toast.jpg', 'temperature' => 'none', 'sizes' => ['Regular', 'With salad'], 'best' => true, 'new' => false, 'vegetarian' => true],
                ['name' => 'Pancakes', 'description' => 'Fluffy buttermilk stack with maple butter and seasonal berries.', 'price' => 9.25, 'image' => 'pancakes.jpg', 'temperature' => 'none', 'sizes' => ['Short stack', 'Full stack'], 'best' => false, 'new' => false, 'vegetarian' => true],
                ['name' => 'French Toast', 'description' => 'Brioche, cinnamon custard, mascarpone, berries, and maple syrup.', 'price' => 9.75, 'image' => 'pancakes.jpg', 'temperature' => 'none', 'sizes' => ['Regular', 'Sharing'], 'best' => false, 'new' => false, 'vegetarian' => true],
                ['name' => 'Club Sandwich', 'description' => 'Roasted turkey, bacon, egg, tomato, lettuce, and café sauce.', 'price' => 11.50, 'image' => 'sandwich.jpg', 'temperature' => 'none', 'sizes' => ['Half', 'Whole'], 'best' => false, 'new' => false, 'vegetarian' => false],
                ['name' => 'Chicken Sandwich', 'description' => 'Herb-roasted chicken, pickled onion, greens, and Dijon cream.', 'price' => 10.75, 'image' => 'sandwich.jpg', 'temperature' => 'none', 'sizes' => ['Half', 'Whole'], 'best' => false, 'new' => true, 'vegetarian' => false],
                ['name' => 'Pasta', 'description' => 'Rigatoni tossed in roasted tomato cream with parmesan and basil.', 'price' => 12.50, 'image' => 'pasta.jpg', 'temperature' => 'none', 'sizes' => ['Regular', 'Sharing'], 'best' => false, 'new' => false, 'vegetarian' => true],
                ['name' => 'Salads', 'description' => 'Market greens, roasted vegetables, grains, feta, and citrus dressing.', 'price' => 10.25, 'image' => 'salad.jpg', 'temperature' => 'none', 'sizes' => ['Side', 'Main'], 'best' => false, 'new' => false, 'vegetarian' => true],
            ],
        ],
        'snacks' => [
            'label' => 'Snacks',
            'icon' => '🥪',
            'eyebrow' => 'For the table',
            'description' => 'Crisp, savory favorites made for sharing—or keeping to yourself.',
            'items' => [
                ['name' => 'French Fries', 'description' => 'Twice-cooked potatoes with sea salt and roasted garlic aioli.', 'price' => 5.50, 'image' => 'fries.jpg', 'temperature' => 'none', 'sizes' => ['Solo', 'Share'], 'best' => true, 'new' => false, 'vegetarian' => true],
                ['name' => 'Potato Wedges', 'description' => 'Crisp seasoned wedges with herb sour cream and smoky ketchup.', 'price' => 6.00, 'image' => 'fries.jpg', 'temperature' => 'none', 'sizes' => ['Solo', 'Share'], 'best' => false, 'new' => false, 'vegetarian' => true],
                ['name' => 'Chicken Wings', 'description' => 'Crispy wings with your choice of honey gochujang or garlic butter.', 'price' => 9.50, 'image' => 'wings.jpg', 'temperature' => 'none', 'sizes' => ['6 pieces', '12 pieces'], 'best' => false, 'new' => false, 'vegetarian' => false],
                ['name' => 'Nachos', 'description' => 'Corn chips, black beans, cheddar, pico, crema, and pickled jalapeño.', 'price' => 8.75, 'image' => 'nachos.jpg', 'temperature' => 'none', 'sizes' => ['Solo', 'Share'], 'best' => false, 'new' => false, 'vegetarian' => true],
                ['name' => 'Mozzarella Sticks', 'description' => 'Golden crumbed mozzarella with warm basil tomato sauce.', 'price' => 7.50, 'image' => 'fries.jpg', 'temperature' => 'none', 'sizes' => ['5 pieces', '10 pieces'], 'best' => false, 'new' => true, 'vegetarian' => true],
            ],
        ],
        'specials' => [
            'label' => 'Specials',
            'icon' => '✨',
            'eyebrow' => 'Only at Morrow',
            'description' => 'The drinks and dishes our regulars keep coming back for.',
            'items' => [
                ['name' => 'Best Seller', 'description' => 'Our brown-butter caramel latte, finished with vanilla cold foam.', 'price' => 6.75, 'image' => 'latte.jpg', 'temperature' => 'hot,cold', 'sizes' => ['Small', 'Medium', 'Large'], 'best' => true, 'new' => false, 'vegetarian' => true],
                ['name' => 'Seasonal Drinks', 'description' => 'A rotating café creation inspired by the best of the season.', 'price' => 6.50, 'image' => 'lemonade.jpg', 'temperature' => 'hot,cold', 'sizes' => ['Small', 'Medium', 'Large'], 'best' => false, 'new' => true, 'vegetarian' => true],
                ['name' => 'Signature Coffee', 'description' => 'Orange blossom espresso, raw sugar, tonic, and a bright citrus finish.', 'price' => 6.75, 'image' => 'espresso.jpg', 'temperature' => 'cold', 'sizes' => ['Small', 'Medium', 'Large'], 'best' => true, 'new' => false, 'vegetarian' => true],
                ['name' => 'Limited Edition Drinks', 'description' => 'Small-batch flavors, available until the final pour.', 'price' => 7.00, 'image' => 'matcha.jpg', 'temperature' => 'hot,cold', 'sizes' => ['Small', 'Medium', 'Large'], 'best' => false, 'new' => true, 'vegetarian' => true],
                ['name' => "Chef's Special", 'description' => 'A changing brunch plate built around what looks best at market.', 'price' => 13.50, 'image' => 'avocado-toast.jpg', 'temperature' => 'none', 'sizes' => ['Regular', 'Sharing'], 'best' => false, 'new' => true, 'vegetarian' => false],
            ],
        ],
    ];

    $menuCount = collect($categories)->sum(fn ($category) => count($category['items']));
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Explore Morrow Coffee's complete menu of coffee, pastries, breakfast, desserts, and café favorites.">
    <title>Explore Our Menu — Morrow Coffee</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600&family=Manrope:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/menu.css') }}">
    <script src="{{ asset('js/menu.js') }}" defer></script>
</head>
<body id="top">
    <a class="skip-link" href="#menu-content">Skip to menu</a>

    <header class="site-header" data-header>
        <a class="brand" href="{{ route('homepage') }}" aria-label="Morrow Coffee home">
            <span class="brand-mark" aria-hidden="true">
                <svg viewBox="0 0 44 44" role="img">
                    <path d="M13 17h17v9.5A8.5 8.5 0 0 1 21.5 35h0A8.5 8.5 0 0 1 13 26.5V17Z"/>
                    <path d="M30 20h2.5a4 4 0 1 1 0 8H30M17 12c0-2 2-2.5 2-4.5M24 12c0-2 2-2.5 2-4.5"/>
                </svg>
            </span>
            <span>
                <strong>Morrow</strong>
                <small>Coffee & Kitchen</small>
            </span>
        </a>

        <nav class="primary-nav" aria-label="Primary navigation">
            <a href="#our-story">Our story</a>
            <a class="is-current" href="#menu-content">Menu</a>
            <a href="#visit">Visit</a>
        </nav>

        <button class="header-cart" type="button" data-cart-open aria-label="Open cart">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 4h2l2.1 10.3a2 2 0 0 0 2 1.7h7.7a2 2 0 0 0 2-1.6L20 8H7M9 21h.01M17 21h.01"/></svg>
            <span>Cart</span>
            <span class="cart-count" data-cart-count>0</span>
        </button>
    </header>

    <main>
        <section class="hero" id="our-story">
            <div class="hero-grain" aria-hidden="true"></div>
            <div class="hero-copy">
                <p class="hero-kicker"><span></span> Made for slow mornings</p>
                <h1>Explore<br>Our <em>Menu</em></h1>
                <p class="hero-subtitle">From freshly brewed coffee to delicious bites, discover something you'll love.</p>
                <div class="hero-actions">
                    <a class="button button-light" href="#menu-content">
                        Order now
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                    </a>
                    <span class="hero-note">Roasted weekly<br>Served daily</span>
                </div>
            </div>

            <div class="hero-visual" aria-label="A handcrafted latte on a café table">
                <div class="hero-orbit">
                    <span>Freshly roasted · Thoughtfully made · </span>
                </div>
                <figure class="hero-image">
                    <img src="{{ asset('images/menu/latte.jpg') }}" alt="Artfully poured latte in a ceramic cup">
                </figure>
                <div class="roast-card">
                    <span class="roast-card-number">01</span>
                    <div>
                        <small>House roast</small>
                        <strong>Golden Hour</strong>
                        <p>Chocolate · Almond · Honey</p>
                    </div>
                </div>
            </div>

            <p class="hero-vertical-note">Independent coffee house · Est. 2018</p>
        </section>

        <nav class="category-nav" aria-label="Menu categories" data-category-nav>
            <div class="category-nav-inner">
                @foreach ($categories as $categoryId => $category)
                    <a class="category-link {{ $loop->first ? 'is-active' : '' }}" href="#{{ $categoryId }}" data-category-link="{{ $categoryId }}">
                        <span aria-hidden="true">{{ $category['icon'] }}</span>
                        {{ $category['label'] }}
                    </a>
                @endforeach
            </div>
        </nav>

        <section class="menu-shell" id="menu-content">
            <div class="menu-intro">
                <div>
                    <p class="section-kicker">The full offering</p>
                    <h2>Find your new usual.</h2>
                </div>
                <p>Every cup and plate is made to order with carefully sourced ingredients. Ask your barista about dairy-free swaps.</p>
            </div>

            <div class="filter-panel" aria-label="Menu filters">
                <label class="search-field">
                    <span class="sr-only">Search menu</span>
                    <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg>
                    <input type="search" placeholder="Search menu..." data-search>
                    <kbd>/</kbd>
                </label>

                <div class="select-filters">
                    <label class="select-wrap">
                        <span class="sr-only">Filter by category</span>
                        <select data-filter="category">
                            <option value="all">All categories</option>
                            @foreach ($categories as $categoryId => $category)
                                <option value="{{ $categoryId }}">{{ $category['label'] }}</option>
                            @endforeach
                        </select>
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m8 10 4 4 4-4"/></svg>
                    </label>

                    <label class="select-wrap">
                        <span class="sr-only">Filter by price</span>
                        <select data-filter="price">
                            <option value="all">Any price</option>
                            <option value="under-5">Under $5</option>
                            <option value="5-8">$5 – $8</option>
                            <option value="over-8">Over $8</option>
                        </select>
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m8 10 4 4 4-4"/></svg>
                    </label>

                    <label class="select-wrap">
                        <span class="sr-only">Filter by temperature</span>
                        <select data-filter="temperature">
                            <option value="all">Hot or cold</option>
                            <option value="hot">Hot</option>
                            <option value="cold">Cold</option>
                        </select>
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m8 10 4 4 4-4"/></svg>
                    </label>
                </div>

                <div class="toggle-filters" aria-label="Quick filters">
                    <button class="filter-toggle" type="button" data-toggle-filter="vegetarian" aria-pressed="false">
                        <span class="leaf-dot"></span> Vegetarian
                    </button>
                    <button class="filter-toggle" type="button" data-toggle-filter="best" aria-pressed="false">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m12 3 2.7 5.5 6.1.9-4.4 4.3 1 6.1-5.4-2.9-5.4 2.9 1-6.1-4.4-4.3 6.1-.9L12 3Z"/></svg>
                        Best sellers
                    </button>
                    <button class="filter-toggle" type="button" data-toggle-filter="new" aria-pressed="false">New items</button>
                    <button class="clear-filters" type="button" data-clear-filters hidden>Clear filters</button>
                </div>
            </div>

            <div class="results-bar">
                <p><strong data-result-count>{{ $menuCount }}</strong> handcrafted favorites</p>
                <span>Prices shown before tax</span>
            </div>

            <div data-menu-sections>
                @foreach ($categories as $categoryId => $category)
                    <section class="menu-section" id="{{ $categoryId }}" data-section="{{ $categoryId }}">
                        <div class="section-heading">
                            <div>
                                <p>{{ $category['eyebrow'] }}</p>
                                <h2><span aria-hidden="true">{{ $category['icon'] }}</span> {{ $category['label'] }}</h2>
                            </div>
                            <p>{{ $category['description'] }}</p>
                            <span class="section-index">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        </div>

                        <div class="menu-grid">
                            @foreach ($category['items'] as $item)
                                <article
                                    class="menu-card"
                                    data-menu-card
                                    data-name="{{ strtolower($item['name']) }}"
                                    data-description="{{ strtolower($item['description']) }}"
                                    data-category="{{ $categoryId }}"
                                    data-price="{{ $item['price'] }}"
                                    data-temperature="{{ $item['temperature'] }}"
                                    data-vegetarian="{{ $item['vegetarian'] ? 'true' : 'false' }}"
                                    data-best="{{ $item['best'] ? 'true' : 'false' }}"
                                    data-new="{{ $item['new'] ? 'true' : 'false' }}"
                                >
                                    <div class="card-image-wrap">
                                        <img
                                            src="{{ asset('images/menu/' . $item['image']) }}"
                                            alt="{{ $item['name'] }}"
                                            loading="{{ $loop->parent->first && $loop->index < 4 ? 'eager' : 'lazy' }}"
                                            decoding="async"
                                        >
                                        <div class="card-badges">
                                            @if ($item['best'])
                                                <span class="badge badge-best">Best seller</span>
                                            @endif
                                            @if ($item['new'])
                                                <span class="badge badge-new">New</span>
                                            @endif
                                        </div>
                                        <button class="favorite-button" type="button" aria-label="Add {{ $item['name'] }} to favorites" aria-pressed="false" data-favorite>
                                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8l1.1 1.1L12 21l7.8-7.5 1.1-1.1a5.5 5.5 0 0 0-.1-7.8Z"/></svg>
                                        </button>
                                        @if ($item['temperature'] !== 'none')
                                            <span class="temperature-badge">
                                                @if ($item['temperature'] === 'hot,cold')
                                                    Hot / Iced
                                                @elseif ($item['temperature'] === 'hot')
                                                    Hot
                                                @else
                                                    Iced
                                                @endif
                                            </span>
                                        @endif
                                    </div>

                                    <div class="card-body">
                                        <div class="card-title-row">
                                            <h3>{{ $item['name'] }}</h3>
                                            <p class="price">${{ number_format($item['price'], 2) }}</p>
                                        </div>
                                        <p class="card-description">{{ $item['description'] }}</p>

                                        <div class="card-options">
                                            <span>{{ str_contains($item['sizes'][0], 'Single') || str_contains($item['sizes'][0], 'Slice') ? 'Serving' : 'Size' }}</span>
                                            <div class="size-options" data-size-options>
                                                @foreach ($item['sizes'] as $size)
                                                    <button class="{{ $loop->first ? 'is-selected' : '' }}" type="button" data-size="{{ $size }}">{{ $size }}</button>
                                                @endforeach
                                            </div>
                                        </div>

                                        <button
                                            class="add-button"
                                            type="button"
                                            data-add-to-cart
                                            data-item-name="{{ $item['name'] }}"
                                            data-item-price="{{ $item['price'] }}"
                                            data-item-image="{{ asset('images/menu/' . $item['image']) }}"
                                        >
                                            <span>Add to cart</span>
                                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                                        </button>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </section>
                @endforeach
            </div>

            <div class="empty-state" data-empty-state hidden>
                <span aria-hidden="true">☕</span>
                <h2>No menu items found</h2>
                <p>Try another search or clear a filter to see more café favorites.</p>
                <button class="button button-dark" type="button" data-empty-clear>Clear all filters</button>
            </div>
        </section>

        <section class="closing-banner" id="visit">
            <div class="closing-image">
                <img src="{{ asset('images/menu/croissant.jpg') }}" alt="Fresh croissants cooling in the bakery">
            </div>
            <div class="closing-copy">
                <p class="section-kicker">Stay awhile</p>
                <h2>Good coffee tastes better together.</h2>
                <p>Pull up a chair, meet a friend, or find a quiet corner. We will keep your cup full.</p>
                <div class="visit-details">
                    <div>
                        <small>Hours</small>
                        <strong>Daily · 7am—8pm</strong>
                    </div>
                    <div>
                        <small>Kitchen</small>
                        <strong>Until 7pm</strong>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <a class="brand footer-brand" href="#top" aria-label="Back to top">
            <span class="brand-mark" aria-hidden="true">
                <svg viewBox="0 0 44 44"><path d="M13 17h17v9.5A8.5 8.5 0 0 1 21.5 35h0A8.5 8.5 0 0 1 13 26.5V17Z"/><path d="M30 20h2.5a4 4 0 1 1 0 8H30M17 12c0-2 2-2.5 2-4.5M24 12c0-2 2-2.5 2-4.5"/></svg>
            </span>
            <span><strong>Morrow</strong><small>Coffee & Kitchen</small></span>
        </a>
        <p>Made for slow mornings and good company.</p>
        <p>© {{ date('Y') }} Morrow Coffee</p>
    </footer>

    <button class="floating-cart" type="button" data-cart-open aria-label="Open cart with 0 items">
        <span class="floating-cart-icon">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 4h2l2.1 10.3a2 2 0 0 0 2 1.7h7.7a2 2 0 0 0 2-1.6L20 8H7M9 21h.01M17 21h.01"/></svg>
            <span data-cart-count>0</span>
        </span>
        <span>
            <small>Your order</small>
            <strong data-cart-total>$0.00</strong>
        </span>
    </button>

    <div class="cart-backdrop" data-cart-backdrop hidden></div>
    <aside class="cart-drawer" data-cart-drawer aria-labelledby="cart-title" aria-hidden="true">
        <div class="cart-drawer-header">
            <div>
                <p class="section-kicker">Made to order</p>
                <h2 id="cart-title">Your cart</h2>
            </div>
            <button type="button" data-cart-close aria-label="Close cart">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18"/></svg>
            </button>
        </div>
        <div class="cart-items" data-cart-items>
            <div class="cart-empty">
                <span aria-hidden="true">☕</span>
                <h3>Your table is waiting</h3>
                <p>Add a drink or something delicious to get started.</p>
            </div>
        </div>
        <div class="cart-footer">
            <div><span>Subtotal</span><strong data-drawer-total>$0.00</strong></div>
            <p>Taxes calculated at checkout.</p>
            <button class="button button-dark" type="button" data-continue-order>Continue browsing</button>
        </div>
    </aside>

    <div class="toast" role="status" aria-live="polite" data-toast></div>
</body>
</html>

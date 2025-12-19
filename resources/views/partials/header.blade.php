<!-- Header Navigation -->
<header class="header">
    <div class="container">
        <nav class="navbar">
            <!-- Logo -->
            <div class="logo">
                <a href="{{ route('home') }}">
                    <i class="fas fa-tshirt"></i>
                    <span>Laundry Shop</span>
                </a>
            </div>
            
            <!-- Search Bar -->
            <div class="search-container">
                <input type="text" id="searchInput" class="search-input" placeholder="Search products or categories...">
                <div id="searchResults" class="search-results"></div>
            </div>
            
            <!-- Navigation Menu -->
            <ul class="nav-menu" id="navMenu">
                <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a></li>
                <li><a href="{{ route('categories.index') }}" class="{{ request()->routeIs('categories.*') ? 'active' : '' }}">Categories</a></li>
                <li><a href="{{ route('products.index') }}" class="{{ request()->routeIs('products.*') ? 'active' : '' }}">Products</a></li>
                <li><a href="{{ route('contact.index') }}" class="{{ request()->routeIs('contact.*') ? 'active' : '' }}">Contact</a></li>
                @auth
                    @if(auth()->user()->is_admin)
                        <li class="admin-menu-item">
                            <a href="{{ route('admin.dashboard') }}" class="admin-link {{ request()->routeIs('admin.*') ? 'active' : '' }}">
                                <i class="fas fa-cog"></i> Admin Panel
                            </a>
                        </li>
                    @endif
                    <li>
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn-link" style="background:none;border:none;color:inherit;cursor:pointer;padding:0.5rem 0;">
                                <i class="fas fa-sign-out-alt"></i> Logout
                            </button>
                        </form>
                    </li>
                @else
                    <li><a href="{{ route('login') }}"><i class="fas fa-sign-in-alt"></i> Login</a></li>
                @endauth
                <li class="cart-menu-item">
                    <a href="{{ route('cart.index') }}" class="cart-link {{ request()->routeIs('cart.*') ? 'active' : '' }}">
                        <i class="fas fa-shopping-cart"></i>
                        <span class="cart-count" id="cartCount">
                            @php
                                $cart = session()->get('cart', []);
                                $cartCount = array_sum($cart);
                            @endphp
                            @if($cartCount > 0)
                                ({{ $cartCount }})
                            @endif
                        </span>
                    </a>
                </li>
            </ul>
            
            <!-- Mobile Menu Toggle -->
            <button class="mobile-menu-toggle" id="mobileMenuToggle">
                <i class="fas fa-bars"></i>
            </button>
        </nav>
    </div>
</header>

<script>
    // Mobile menu toggle functionality
    document.addEventListener('DOMContentLoaded', function() {
        const toggle = document.getElementById('mobileMenuToggle');
        const menu = document.getElementById('navMenu');
        
        if (toggle && menu) {
            toggle.addEventListener('click', function() {
                menu.classList.toggle('active');
                const icon = toggle.querySelector('i');
                if (menu.classList.contains('active')) {
                    icon.classList.remove('fa-bars');
                    icon.classList.add('fa-times');
                } else {
                    icon.classList.remove('fa-times');
                    icon.classList.add('fa-bars');
                }
            });
        }

        // AJAX Search functionality
        const searchInput = document.getElementById('searchInput');
        const searchResults = document.getElementById('searchResults');
        let searchTimeout;

        if (searchInput && searchResults) {
            searchInput.addEventListener('input', function() {
                const query = this.value.trim();
                
                clearTimeout(searchTimeout);
                
                if (query.length < 2) {
                    searchResults.innerHTML = '';
                    searchResults.style.display = 'none';
                    return;
                }

                searchTimeout = setTimeout(function() {
                    fetch('{{ route("search") }}?q=' + encodeURIComponent(query), {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.products && data.products.length > 0) {
                            let html = '<ul class="search-results-list">';
                            data.products.forEach(function(product) {
                                html += '<li class="search-result-item">';
                                html += '<a href="' + product.url + '">';
                                if (product.image) {
                                    html += '<img src="' + product.image + '" alt="' + product.name + '" class="search-result-image">';
                                }
                                html += '<div class="search-result-info">';
                                html += '<strong>' + product.name + '</strong>';
                                html += '<span class="search-result-category">' + product.category + '</span>';
                                html += '<span class="search-result-price">$' + product.price + '</span>';
                                html += '</div>';
                                html += '</a>';
                                html += '</li>';
                            });
                            html += '</ul>';
                            searchResults.innerHTML = html;
                            searchResults.style.display = 'block';
                        } else {
                            searchResults.innerHTML = '<div class="search-no-results">No products found</div>';
                            searchResults.style.display = 'block';
                        }
                    })
                    .catch(error => {
                        console.error('Search error:', error);
                        searchResults.style.display = 'none';
                    });
                }, 300);
            });

            // Hide search results when clicking outside
            document.addEventListener('click', function(e) {
                if (!searchInput.contains(e.target) && !searchResults.contains(e.target)) {
                    searchResults.style.display = 'none';
                }
            });
        }
    });
</script>


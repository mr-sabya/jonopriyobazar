<header class="header_wrap" x-data="{ menu: false }"
    x-effect="document.body.style.overflow = menu ? 'hidden' : ''"
    x-on:keydown.escape.window="menu = false"
    x-on:livewire:navigated.window="menu = false">

    <!-- Main Top Header -->
    <div class="middle-header bg-main-green" id="myHeader">
        <div class="custom-container">
            <div class="hdr-row">

                <!-- Hamburger (mobile / tablet) -->
                <button class="hdr-burger d-lg-none" type="button" @click="menu = true" aria-label="Open menu">
                    <i class="fas fa-bars"></i>
                </button>

                <a class="hdr-brand" href="{{ route('home')}}" wire:navigate>
                    <img src="{{ $setting->logo_url }}" alt="{{ $setting->website_name }}" class="logo_img" />
                </a>

                <!-- Delivery info (large desktop only) -->
                <div class="delivery-location d-none d-xl-block">
                    <div class="location-btn hdr-delivery">
                        <i class="fas fa-truck"></i>
                        <div>
                            <small class="d-block">Home Delivery</small>
                            <span>৳10 inside the city</span>
                        </div>
                    </div>
                </div>

                <!-- Search -->
                <div class="hdr-search">
                    <livewire:frontend.theme.search />
                </div>

                <!-- Account -->
                <div class="hdr-actions">
                    @guest
                    <a href="{{ route('login')}}" wire:navigate class="btn btn-outline-light btn-sm hdr-account">
                        <i class="lnr lnr-user"></i>
                        <span class="d-none d-md-inline ml-2">Sign in / Sign up</span>
                    </a>
                    @else
                    @php
                        $unread = Auth::user()->unreadNotifications->count();
                        $wishCount = Auth::user()->wishlist->count();
                    @endphp
                    <a href="{{ route('user.notification.index') }}" wire:navigate class="hdr-icon" title="Notifications" aria-label="Notifications">
                        <i class="far fa-bell"></i>
                        @if($unread > 0)<span class="hdr-badge">{{ $unread > 99 ? '99+' : $unread }}</span>@endif
                    </a>
                    <a href="{{ route('wishlist.index') }}" wire:navigate class="hdr-icon" title="Wishlist" aria-label="Wishlist">
                        <i class="far fa-heart"></i>
                        @if($wishCount > 0)<span class="hdr-badge">{{ $wishCount > 99 ? '99+' : $wishCount }}</span>@endif
                    </a>
                    <a href="{{ route('user.wallet.index') }}" wire:navigate class="hdr-icon d-none d-md-flex" title="My Wallet" aria-label="My Wallet">
                        <i class="fas fa-wallet"></i>
                    </a>
                    <div class="dropdown">
                        <button class="btn btn-outline-light btn-sm dropdown-toggle hdr-account" type="button" data-toggle="dropdown">
                            <i class="lnr lnr-user"></i> <span class="d-none d-md-inline ml-2">{{ Auth::user()->name }}</span>
                        </button>
                        <div class="dropdown-menu dropdown-menu-right">
                            <a class="dropdown-item" href="{{ route('user.dashboard')}}" wire:navigate>Dashboard</a>
                            <a class="dropdown-item" href="{{ route('user.profile')}}" wire:navigate>Profile</a>
                            <a class="dropdown-item" href="{{ route('user.notification.index')}}" wire:navigate>Notifications({{ Auth::user()->unreadNotifications->count() }})</a>
                            <a class="dropdown-item" href="{{ route('wishlist.index')}}" wire:navigate>Wishlist ({{ Auth::user()->wishlist->count()}})</a>
                            <div class="dropdown-divider"></div>
                            <livewire:frontend.auth.logout />
                        </div>
                    </div>
                    @endguest
                </div>

            </div>
        </div>
    </div>

    <!-- Desktop navigation -->
    <div class="bottom_header bg-white border-bottom d-none d-lg-block">
        <div class="custom-container">
            <nav class="navbar navbar-expand-lg p-0">
                <ul class="navbar-nav">
                    <li><a class="nav-link nav_item {{ Route::is('home') ? 'active' : '' }}" href="{{ route('home')}}" wire:navigate>Home</a></li>
                    <li><a class="nav-link nav_item {{ Route::is('category.*') ? 'active' : '' }}" href="{{ route('category.index') }}" wire:navigate>Category</a></li>
                    <li><a class="nav-link nav_item {{ Route::is('product.index') ? 'active' : '' }}" href="{{ route('product.index') }}" wire:navigate>Shop</a></li>
                    <li><a class="nav-link nav_item {{ Route::is('custom.order') ? 'active' : '' }}" href="{{ route('custom.order') }}" wire:navigate>Custom Order</a></li>
                    <li><a class="nav-link nav_item {{ Route::is('electricity.index') ? 'active' : '' }}" href="{{ route('electricity.index') }}" wire:navigate>Electricity Bill Payment</a></li>
                    <li><a class="nav-link nav_item {{ Route::is('medicine.index') ? 'active' : '' }}" href="{{ route('medicine.index')}}" wire:navigate>Medicine</a></li>
                </ul>
                <div class="ml-auto">
                    <a href="{{ route('user.wallet.index') }}" class="wallet-link" wire:navigate><i class="fas fa-wallet mr-1"></i> My Wallet</a>
                </div>
            </nav>
        </div>
    </div>

    <!-- Mobile drawer -->
    <div class="m-overlay" :class="{ 'open': menu }" @click="menu = false"></div>
    <aside class="m-drawer" :class="{ 'open': menu }" aria-label="Mobile menu">
        <div class="m-drawer-head">
            <img src="{{ $setting->logo_url }}" alt="{{ $setting->website_name }}">
            <button type="button" @click="menu = false" aria-label="Close menu"><i class="fas fa-times"></i></button>
        </div>
        <div class="m-drawer-user">
            @guest
            <a href="{{ route('login') }}" wire:navigate class="btn btn-fill-out btn-block">Sign in / Sign up</a>
            @else
            <i class="lnr lnr-user"></i> <strong>{{ Auth::user()->name }}</strong>
            @endguest
        </div>
        <nav class="m-drawer-links" @click="menu = false">
            <a href="{{ route('home') }}" wire:navigate class="{{ Route::is('home') ? 'active' : '' }}"><i class="fas fa-home"></i> Home</a>
            <a href="{{ route('category.index') }}" wire:navigate><i class="fas fa-th-large"></i> Category</a>
            <a href="{{ route('product.index') }}" wire:navigate><i class="fas fa-store"></i> Shop</a>
            <a href="{{ route('custom.order') }}" wire:navigate><i class="fas fa-clipboard-list"></i> Custom Order</a>
            <a href="{{ route('electricity.index') }}" wire:navigate><i class="fas fa-bolt"></i> Electricity Bill</a>
            <a href="{{ route('medicine.index') }}" wire:navigate><i class="fas fa-pills"></i> Medicine</a>
            <a href="{{ route('user.wallet.index') }}" wire:navigate class="highlight"><i class="fas fa-wallet"></i> My Wallet</a>
            @auth
            <a href="{{ route('user.dashboard') }}" wire:navigate><i class="fas fa-user-circle"></i> Dashboard</a>
            <a href="{{ route('wishlist.index') }}" wire:navigate><i class="fas fa-heart"></i> Wishlist</a>
            <a href="{{ route('user.notification.index') }}" wire:navigate><i class="fas fa-bell"></i> Notifications</a>
            @endauth
        </nav>
    </aside>

    <!-- Mobile bottom navigation -->
    <nav class="m-bottom-nav d-lg-none" aria-label="Main navigation">
        <a href="{{ route('home') }}" wire:navigate class="{{ Route::is('home') ? 'active' : '' }}"><i class="fas fa-home"></i><span>Home</span></a>
        <a href="{{ route('category.index') }}" wire:navigate class="{{ Route::is('category.*') ? 'active' : '' }}"><i class="fas fa-th-large"></i><span>Category</span></a>
        <a href="{{ route('product.index') }}" wire:navigate class="{{ Route::is('product.index') ? 'active' : '' }}"><i class="fas fa-store"></i><span>Shop</span></a>
        <a href="{{ route('user.wallet.index') }}" wire:navigate class="{{ Route::is('user.wallet.*') ? 'active' : '' }}"><i class="fas fa-wallet"></i><span>Wallet</span></a>
        <button type="button" @click="menu = true"><i class="fas fa-bars"></i><span>Menu</span></button>
    </nav>
</header>

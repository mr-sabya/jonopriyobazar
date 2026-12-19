@extends('front.layouts.app')

@section('title', 'Home')

@section('content')

<!-- END MAIN CONTENT -->
<div class="main_content">

    <!-- hero -->
    <livewire:frontend.home.banner />

    <!-- trust strip -->
    <section class="trust-strip">
        <div class="custom-container">
            <div class="row">
                <div class="col-6 col-lg-3"><div class="trust-item"><i class="fas fa-truck"></i><div><strong>৳10 Delivery</strong><small>Anywhere in the city</small></div></div></div>
                <div class="col-6 col-lg-3"><div class="trust-item"><i class="fas fa-undo-alt"></i><div><strong>10 Day Returns</strong><small>Guaranteed</small></div></div></div>
                <div class="col-6 col-lg-3"><div class="trust-item"><i class="fas fa-wallet"></i><div><strong>Credit Wallet</strong><small>Buy now, pay later</small></div></div></div>
                <div class="col-6 col-lg-3"><div class="trust-item"><i class="fas fa-gift"></i><div><strong>Refer &amp; Earn</strong><small>Points on every order</small></div></div></div>
            </div>
        </div>
    </section>

    <!-- START SECTION SHOP -->
    <livewire:frontend.home.categories />
    <!-- END SECTION SHOP -->



    @if(count($flash_products)>0)
    <!-- START SECTION SHOP -->
    <div class="section pt-0 pb-0 flash-section">
        <div class="custom-container">
            <div class="row">
                <div class="col-md-12">
                    <div class="heading_tab_header">
                        <div class="heading_s2">
                            <h4><i class="fas fa-bolt text-warning mr-1"></i> Flash Sale</h4>
                        </div>
                        <a href="{{ route('category.sub', 'flash-sale')}}">Show All</a>
                    </div>
                </div>
            </div>
            <div class="row">

                @foreach($flash_products as $flash)
                <div class="col-lg-2 col-md-4 col-6">
                    <div class="item">
                        <livewire:frontend.components.product productId="{{ $flash->id }}" />
                    </div>
                </div>

                @endforeach

            </div>
        </div>
    </div>
    <!-- END SECTION SHOP -->
    @endif

    <!-- START SECTION SHOP -->
    <div class="section small_pt small_pb">
        <div class="custom-container">
            <div class="row">
                <div class="col-xl-3 d-none d-xl-block">
                    <div class="sale-banner">
                        <a class="hover_effect1" href="{{ route('product.index') }}">
                            <img src="{{ url('frontend/images/side-ban.png') }}" alt="shop_banner_img10">
                        </a>
                    </div>
                </div>
                <div class="col-xl-9">
                    <div class="row">
                        <div class="col-12">
                            <div class="heading_tab_header">
                                <div class="heading_s2">
                                    <h4>Trending products</h4>
                                </div>
                                <div class="view_all">
                                    <a href="{{ route('product.index')}}" class="text_default"><i class="linearicons-power"></i> <span>View All</span></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <div class="product_slider carousel_slider owl-carousel owl-theme dot_style1" data-loop="true" data-margin="12" data-responsive='{"0":{"items": "2"}, "768":{"items": "3"}, "991":{"items": "4"}}'>
                                @foreach($products as $product)
                                <div class="item">
                                     <livewire:frontend.components.product productId="{{ $product->id }}" />

                                </div>

                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- END SECTION SHOP -->

    <!-- wallet promo -->
    <section class="section small_pt small_pb">
        <div class="custom-container">
            <div class="promo-band">
                <div class="promo-text">
                    <span class="promo-tag">Credit Wallet</span>
                    <h3>এলাকার দোকানের মতই, এখন অনলাইনে বাকীতে কিনুন</h3>
                    <p>ওয়ালেট প্যাকেজ নিন, প্রয়োজনমত পণ্য কিনুন এবং সুবিধামত পরিশোধ করুন।</p>
                    <a href="{{ route('user.wallet.index') }}" class="btn btn-fill-out" wire:navigate>Explore Wallet</a>
                </div>
                <i class="fas fa-wallet promo-icon"></i>
            </div>
        </div>
    </section>

    @if(count($new_products)>0)
    <!-- new arrivals -->
    <div class="section pt-0 pb-0">
        <div class="custom-container">
            <div class="heading_tab_header">
                <div class="heading_s2"><h4>New Arrivals</h4></div>
                <a href="{{ route('product.index') }}">Show All</a>
            </div>
            <div class="row">
                @foreach($new_products as $new)
                <div class="col-lg-2 col-md-4 col-6">
                    <livewire:frontend.components.product productId="{{ $new->id }}" :key="'new-'.$new->id" />
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    <!-- how it works -->
    <section class="section small_pt small_pb">
        <div class="custom-container">
            <div class="heading_tab_header"><div class="heading_s2"><h4>How it works</h4></div></div>
            <div class="row">
                <div class="col-md-4 mb-3"><div class="step-card"><span>1</span><h5>Choose products</h5><p>Browse categories or write your own custom list.</p></div></div>
                <div class="col-md-4 mb-3"><div class="step-card"><span>2</span><h5>Place your order</h5><p>Confirm your order in a few taps, no hassle.</p></div></div>
                <div class="col-md-4 mb-3"><div class="step-card"><span>3</span><h5>Get it delivered</h5><p>Fast home delivery for just ৳10 inside the city.</p></div></div>
            </div>
        </div>
    </section>

</div>
<!-- END MAIN CONTENT -->

@endsection
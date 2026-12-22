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
            <div class="trust-bar">
                <div class="trust-item"><span class="trust-ico"><i class="fas fa-truck"></i></span><div><strong>৳10 Delivery</strong><small>Anywhere in the city</small></div></div>
                <div class="trust-item"><span class="trust-ico"><i class="fas fa-undo-alt"></i></span><div><strong>10 Day Returns</strong><small>Guaranteed</small></div></div>
                <div class="trust-item"><span class="trust-ico"><i class="fas fa-wallet"></i></span><div><strong>Credit Wallet</strong><small>Buy now, pay later</small></div></div>
                <div class="trust-item"><span class="trust-ico"><i class="fas fa-gift"></i></span><div><strong>Refer &amp; Earn</strong><small>Points on every order</small></div></div>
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
                            <img src="{{ url('assets/frontend/images/side-ban.png') }}" alt="shop_banner_img10">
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

    <!-- promo banners -->
    <section class="section small_pt small_pb">
        <div class="custom-container">
            <div class="row promo-row">
                <div class="col-lg-6 mb-3">
                    <div class="promo-band">
                        <div class="promo-text">
                            <span class="promo-tag">Credit Wallet</span>
                            <h3>এলাকার দোকানের মতই, এখন অনলাইনে বাকীতে কিনুন</h3>
                            <p>ওয়ালেট প্যাকেজ নিন, প্রয়োজনমত পণ্য কিনুন এবং সুবিধামত পরিশোধ করুন।</p>
                            <a href="{{ route('user.wallet.index') }}" class="promo-btn" wire:navigate>Explore Wallet <i class="fas fa-arrow-right"></i></a>
                        </div>
                        <div class="promo-art" aria-hidden="true">
                    <svg viewBox="0 0 360 260" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="180" cy="130" r="112" fill="#fff" opacity=".12"/>
                        <circle cx="300" cy="210" r="50" fill="#fff" opacity=".1"/>
                        <ellipse cx="180" cy="240" rx="110" ry="9" fill="#000" opacity=".16"/>

                        <!-- floating coins -->
                        <g class="pa-coin c1"><circle cx="62" cy="96" r="14" fill="#ffd54f" stroke="#f9a825" stroke-width="3"/><text x="62" y="102" font-size="16" font-weight="700" text-anchor="middle" fill="#e65100">৳</text></g>
                        <g class="pa-coin c2"><circle cx="318" cy="100" r="12" fill="#ffd54f" stroke="#f9a825" stroke-width="3"/><text x="318" y="105" font-size="14" font-weight="700" text-anchor="middle" fill="#e65100">৳</text></g>
                        <g class="pa-coin c3"><circle cx="92" cy="176" r="10" fill="#ffd54f" stroke="#f9a825" stroke-width="3"/></g>

                        <!-- order placed bubble -->
                        <g class="pa-bubble">
                            <rect x="208" y="14" width="136" height="38" rx="19" fill="#fff"/>
                            <circle cx="230" cy="33" r="11" fill="#43a047"/>
                            <path d="M224.5 33l4 4 7-8" stroke="#fff" stroke-width="2.6" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
                            <text x="248" y="38" font-size="13" font-weight="600" fill="#2e7d32">অর্ডার সম্পন্ন</text>
                        </g>

                        <!-- shopper -->
                        <g class="pa-person">
                            <rect x="158" y="172" width="16" height="56" rx="7" fill="#37474f"/>
                            <rect x="186" y="172" width="16" height="56" rx="7" fill="#37474f"/>
                            <ellipse cx="164" cy="230" rx="15" ry="6.5" fill="#fff"/>
                            <ellipse cx="196" cy="230" rx="15" ry="6.5" fill="#fff"/>
                            <path d="M152 112q-24 20-16 52" stroke="#ffcc9c" stroke-width="13" stroke-linecap="round" fill="none"/>
                            <rect x="148" y="100" width="64" height="78" rx="22" fill="#ffc107"/>
                            <rect x="148" y="150" width="64" height="12" fill="#f9a825" opacity=".5"/>
                            <circle cx="180" cy="72" r="24" fill="#ffcc9c"/>
                            <path d="M155 72a25 25 0 0 1 50 0c-8-11-38-12-50 0z" fill="#3e2723"/>
                            <circle cx="172" cy="76" r="2.5" fill="#3e2723"/><circle cx="188" cy="76" r="2.5" fill="#3e2723"/>
                            <path d="M172 85q8 7 16 0" stroke="#c0392b" stroke-width="2.6" fill="none" stroke-linecap="round"/>
                            <path d="M208 112q28 16 32 40" stroke="#ffcc9c" stroke-width="13" stroke-linecap="round" fill="none"/>
                            <circle cx="240" cy="152" r="7.5" fill="#ffcc9c"/>
                            <!-- bags -->
                            <g transform="translate(240 152)">
                                <g class="pa-bag b2">
                                    <path d="M8 6q10-18 20 0" stroke="#5d4037" stroke-width="3" fill="none" stroke-linecap="round"/>
                                    <path d="M18 8c-4-10 2-16 10-14-2 8-4 12-10 14z" fill="#2e7d32"/>
                                    <rect x="2" y="10" width="42" height="48" rx="7" fill="#66bb6a"/>
                                    <rect x="2" y="10" width="42" height="12" rx="6" fill="#43a047"/>
                                </g>
                                <g class="pa-bag b1">
                                    <path d="M-24 6q10-18 20 0" stroke="#5d4037" stroke-width="3" fill="none" stroke-linecap="round"/>
                                    <circle cx="-14" cy="8" r="9" fill="#ff9800"/>
                                    <rect x="-30" y="10" width="40" height="44" rx="7" fill="#ef5350"/>
                                    <rect x="-30" y="10" width="40" height="12" rx="6" fill="#e53935"/>
                                </g>
                            </g>
                        </g>
                    </svg>
                </div>
                    </div>
                </div>
                <div class="col-lg-6 mb-3">
                    <div class="promo-band promo-orange">
                        <div class="promo-text">
                            <span class="promo-tag">Refer &amp; Earn</span>
                            <h3>বন্ধুকে রেফার করুন, পুরস্কার জিতুন</h3>
                            <p>আপনার রেফার কোডে বন্ধু কিনলেই আপনি পান রেফার বোনাস, আর প্রতি অর্ডারে পয়েন্ট।</p>
                            <a href="{{ route('refer') }}" class="promo-btn promo-btn-orange" wire:navigate>How it works <i class="fas fa-arrow-right"></i></a>
                        </div>
                        <div class="promo-art" aria-hidden="true">
                        <svg viewBox="0 0 360 260" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="180" cy="130" r="112" fill="#fff" opacity=".14"/>
                            <circle cx="310" cy="215" r="46" fill="#fff" opacity=".1"/>
                            <ellipse cx="180" cy="236" rx="100" ry="9" fill="#000" opacity=".15"/>

                            <!-- friends -->
                            <path d="M70 168q60-70 120-34" stroke="#fff" stroke-width="2.5" stroke-dasharray="3 7" stroke-linecap="round" fill="none" opacity=".7"/>
                            <path d="M290 168q-60-70-120-34" stroke="#fff" stroke-width="2.5" stroke-dasharray="3 7" stroke-linecap="round" fill="none" opacity=".7"/>
                            <g class="pa-friend f1"><circle cx="64" cy="190" r="17" fill="#ffcc9c"/><path d="M47 188a17 17 0 0 1 34 0c-6-8-28-8-34 0z" fill="#3e2723"/><path d="M40 238q0-30 24-30t24 30z" fill="#1e88e5"/></g>
                            <g class="pa-friend f2"><circle cx="296" cy="190" r="17" fill="#ffcc9c"/><path d="M279 190a17 17 0 0 1 34 0c0-6-8-14-17-14s-17 8-17 14z" fill="#5d4037"/><path d="M272 238q0-30 24-30t24 30z" fill="#8e24aa"/></g>

                            <!-- coins -->
                            <g class="pa-coin c1"><circle cx="130" cy="60" r="13" fill="#ffd54f" stroke="#f9a825" stroke-width="3"/><text x="130" y="66" font-size="15" font-weight="700" text-anchor="middle" fill="#e65100">৳</text></g>
                            <g class="pa-coin c2"><circle cx="232" cy="48" r="11" fill="#ffd54f" stroke="#f9a825" stroke-width="3"/><text x="232" y="53" font-size="13" font-weight="700" text-anchor="middle" fill="#e65100">৳</text></g>
                            <g class="pa-coin c3"><circle cx="186" cy="30" r="9" fill="#ffd54f" stroke="#f9a825" stroke-width="3"/></g>

                            <!-- sparkles -->
                            <path class="pa-spark s1" d="M92 96l4 10 10 4-10 4-4 10-4-10-10-4 10-4z" fill="#fff"/>
                            <path class="pa-spark s2" d="M276 84l3 8 8 3-8 3-3 8-3-8-8-3 8-3z" fill="#fff"/>
                            <path class="pa-spark s3" d="M250 130l2.5 6 6 2.5-6 2.5-2.5 6-2.5-6-6-2.5 6-2.5z" fill="#fff"/>

                            <!-- gift box -->
                            <g class="pa-gift">
                                <rect x="130" y="130" width="100" height="94" rx="9" fill="#2e7d32"/>
                                <rect x="130" y="130" width="100" height="16" fill="#1b5e20" opacity=".35"/>
                                <rect x="172" y="130" width="16" height="94" fill="#ffd54f"/>
                                <g class="pa-lid">
                                    <rect x="120" y="102" width="120" height="32" rx="9" fill="#43a047"/>
                                    <rect x="172" y="102" width="16" height="32" fill="#ffca28"/>
                                    <ellipse cx="158" cy="94" rx="20" ry="11" fill="#ffd54f" stroke="#f9a825" stroke-width="2.5" transform="rotate(-20 158 94)"/>
                                    <ellipse cx="202" cy="94" rx="20" ry="11" fill="#ffd54f" stroke="#f9a825" stroke-width="2.5" transform="rotate(20 202 94)"/>
                                    <circle cx="180" cy="98" r="8" fill="#ffca28" stroke="#f9a825" stroke-width="2.5"/>
                                </g>
                            </g>
                        </svg>
                    </div>
                    </div>
                </div>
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
    <section class="section small_pt small_pb how-works">
        <div class="custom-container">
            <div class="how-head">
                <span class="how-eyebrow">Simple &amp; Fast</span>
                <h3>How It Works</h3>
                <p>তিনটি সহজ ধাপে আপনার প্রয়োজনীয় পণ্য পৌঁছে যাবে দোরগোড়ায়</p>
            </div>
            <div class="row">
                <div class="col-md-4 step-col">
                    <div class="step-card">
                        <span class="step-bgnum">1</span>
                        <div class="step-icon"><i class="fas fa-shopping-basket"></i></div>
                        <small class="step-label">Step 1</small>
                        <h5>Choose products</h5>
                        <p>Browse categories or write your own custom list.</p>
                    </div>
                </div>
                <div class="col-md-4 step-col">
                    <div class="step-card">
                        <span class="step-bgnum">2</span>
                        <div class="step-icon icon-gold"><i class="fas fa-hand-pointer"></i></div>
                        <small class="step-label">Step 2</small>
                        <h5>Place your order</h5>
                        <p>Confirm your order in a few taps, no hassle.</p>
                    </div>
                </div>
                <div class="col-md-4 step-col">
                    <div class="step-card">
                        <span class="step-bgnum">3</span>
                        <div class="step-icon icon-blue"><i class="fas fa-truck"></i></div>
                        <small class="step-label">Step 3</small>
                        <h5>Get it delivered</h5>
                        <p>Fast home delivery for just ৳10 inside the city.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

</div>
<!-- END MAIN CONTENT -->

@endsection
<div>
<section class="hero-section" wire:ignore>
    <div class="custom-container">
        <div class="row">
            <!-- Slider -->
            <div class="col-lg-8 mb-3 mb-lg-0">
                <div class="hero-slider">
                    @if($banners->count())
                    <div id="heroCarousel" class="carousel slide carousel-fade" data-ride="carousel" data-interval="5000">
                        <div class="carousel-inner">
                            @foreach($banners as $banner)
                            <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
                                <img src="{{ url('upload/images', $banner->image) }}" alt="Banner {{ $loop->iteration }}" @if(!$loop->first) loading="lazy" @endif>
                            </div>
                            @endforeach
                        </div>
                        @if($banners->count() > 1)
                        <ol class="carousel-indicators">
                            @foreach($banners as $banner)
                            <li data-target="#heroCarousel" data-slide-to="{{ $loop->index }}" class="{{ $loop->first ? 'active' : '' }}"></li>
                            @endforeach
                        </ol>
                        <a class="carousel-control-prev hero-arrow" href="#heroCarousel" role="button" data-slide="prev" aria-label="Previous"><i class="fas fa-chevron-left"></i></a>
                        <a class="carousel-control-next hero-arrow" href="#heroCarousel" role="button" data-slide="next" aria-label="Next"><i class="fas fa-chevron-right"></i></a>
                        @endif
                    </div>
                    @else
                    <div class="hero-fallback">
                        <h2>{{ $setting->website_name }}</h2>
                        <p>{{ $setting->tagline }}</p>
                        <a href="{{ route('product.index') }}" class="btn btn-fill-out">Start Shopping</a>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Side promo banners -->
            <div class="col-lg-4">
                <div class="hero-side">
                    <a href="{{ route('product.index') }}" class="promo-tile tile-green" wire:navigate>
                        <span class="tile-text">
                            <small>Fresh &amp; Daily</small>
                            <strong>Groceries at your door</strong>
                            <em>৳10 delivery in city <i class="fas fa-arrow-right"></i></em>
                        </span>
                        <img src="{{ asset('assets/frontend/images/promo-grocery.svg') }}" alt="" loading="lazy">
                    </a>
                    <a href="{{ route('user.wallet.index') }}" class="promo-tile tile-gold" wire:navigate>
                        <span class="tile-text">
                            <small>Credit Wallet</small>
                            <strong>বাকীতে কিনুন, সহজে পরিশোধ করুন</strong>
                            <em>Explore wallet <i class="fas fa-arrow-right"></i></em>
                        </span>
                        <img src="{{ asset('assets/frontend/images/promo-wallet.svg') }}" alt="" loading="lazy">
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

</div>

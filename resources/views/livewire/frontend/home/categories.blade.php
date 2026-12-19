<div class="section small_pt pb-0 home-cats">
    <div class="custom-container">
        <div class="heading_tab_header">
            <div class="heading_s2"><h4>Shop by Category</h4></div>
            <a href="{{ route('category.index') }}" wire:navigate>See All <i class="fas fa-arrow-right ml-1"></i></a>
        </div>

        <div class="row hc-row">
            @foreach($categories as $category)
            @php
                $targetUrl = ($category->sub->count() > 0)
                    ? route('category.sub', $category->slug)
                    : url('/shop?category=' . $category->slug);
            @endphp
            <div class="col-xl-2 col-lg-3 col-md-4 col-6">
                <a href="{{ $targetUrl }}" class="hc-card" wire:navigate>
                    <span class="hc-icon">
                        @if($category->icon)
                        <img src="{{ url('upload/images', $category->icon) }}" alt="{{ $category->name }}" loading="lazy"
                            onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
                        <i class="fas fa-shopping-basket hc-fallback" style="display:none"></i>
                        @else
                        <i class="fas fa-shopping-basket hc-fallback"></i>
                        @endif
                    </span>
                    <span class="hc-name">{{ $category->name }}</span>
                    <i class="fas fa-chevron-right hc-go"></i>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</div>

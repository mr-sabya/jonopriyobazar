
document.addEventListener('livewire:navigated', (event) => {
	$('#menu_button').click(function (event) {
		$('#navCatContent').toggleClass('sub-menu');
	});



	$('.sub-dropdown a').on('click', function () {
		if ($(this).next().hasClass('show-sub')) {
			$(this).parents('.sub-dropdown').first().find('.show-sub').removeClass("show-sub");
		} else {
			$(this).next().addClass("show-sub");
		}
	});

	//cart menu
	$('.stickyCart').on('click', function () {
		$('#cart').addClass('shopping_cart_on');
		$('.side-cart-container').addClass('active');
		$('.overlay').addClass('is-visible');

	});

	$('.cart_close_btn').on('click', function () {
		$('#cart').removeClass('shopping_cart_on');
		$('.overlay').removeClass('is-visible');
	});

	$('.overlay').on('click', function () {
		$('#cart').removeClass('shopping_cart_on');
		$('.overlay').removeClass('is-visible');
	});
	

});


/* ==========================================================
   Fly-to-cart animation
   Remembers which product's "add to bag" was clicked, then when
   Livewire confirms success (cartUpdated) flies its image to the cart.
   ========================================================== */
(function () {
	if (window.__flyToCartReady) return;
	window.__flyToCartReady = true;

	var pending = null;

	document.addEventListener('click', function (e) {
		var btn = e.target.closest('[wire\\:click="addToCart"]');
		if (!btn) return;

		var holder = btn.closest('.product-card') || btn.closest('.modal-content') || btn.closest('.product-wrapper');
		var img = holder ? holder.querySelector('img') : null;
		var rect = (img || btn).getBoundingClientRect();

		pending = {
			src: img ? (img.currentSrc || img.src) : null,
			rect: { left: rect.left, top: rect.top, width: rect.width, height: rect.height },
			time: Date.now()
		};
	}, true);

	function bumpCart() {
		var cart = document.getElementById('get_cart');
		if (!cart) return;
		cart.classList.remove('cart-bump');
		void cart.offsetWidth;
		cart.classList.add('cart-bump');
	}

	window.addEventListener('cartUpdated', function () {
		if (!pending || Date.now() - pending.time > 6000) { pending = null; return; }
		var data = pending;
		pending = null;

		var target = document.querySelector('#get_cart .cart-icon') || document.getElementById('get_cart');
		if (!target || !data.src) { bumpCart(); return; }
		if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) { bumpCart(); return; }

		var size = Math.min(Math.max(data.rect.width, 60), 110);
		var t = target.getBoundingClientRect();
		var x0 = data.rect.left + data.rect.width / 2 - size / 2;
		var y0 = data.rect.top + data.rect.height / 2 - size / 2;
		var x1 = t.left + t.width / 2 - size / 2;
		var y1 = t.top + t.height / 2 - size / 2;
		var lift = Math.max(90, Math.abs(y1 - y0) * 0.25);

		var fly = document.createElement('img');
		fly.src = data.src;
		fly.className = 'fly-to-cart';
		fly.style.width = size + 'px';
		fly.style.height = size + 'px';
		document.body.appendChild(fly);

		// quadratic bezier arc: start -> control (raised) -> end
		var cx = (x0 + x1) / 2, cy = Math.min(y0, y1) - lift;
		var frames = [], steps = 16;
		for (var i = 0; i <= steps; i++) {
			var p = i / steps, q = 1 - p;
			var x = q * q * x0 + 2 * q * p * cx + p * p * x1;
			var y = q * q * y0 + 2 * q * p * cy + p * p * y1;
			frames.push({
				transform: 'translate(' + x + 'px,' + y + 'px) scale(' + (1 - 0.8 * p) + ') rotate(' + (p * 300) + 'deg)',
				opacity: p > 0.9 ? 0.5 : 1,
				offset: p
			});
		}

		var anim = fly.animate(frames, { duration: 850, easing: 'cubic-bezier(.45,.05,.55,.95)', fill: 'forwards' });
		anim.onfinish = function () { fly.remove(); bumpCart(); };
		anim.oncancel = function () { fly.remove(); };
	});
})();

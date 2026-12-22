<footer class="site-footer">
    <div class="footer-main">
        <div class="custom-container">
            <div class="row">
                <!-- Brand -->
                <div class="col-lg-4 col-md-12 mb-4">
                    <a href="{{ route('home') }}" class="footer-logo" wire:navigate>
                        <img src="{{ $setting->footer_logo_url }}" alt="{{ $setting->website_name }}" />
                    </a>
                    <p class="footer-about">জনপ্রিয়বাজার একটি অনলাইন প্রতিষ্ঠান। আমাদের সেবা এখন শুধু খুলনা শহরে পাওয়া যাবে। গ্রাহকরা এলাকার দোকানের মতই অনলাইনে ও জনপ্রিয়বাজার থেকে বাকীতে পণ্য ক্রয়ের সুবিধা ভোগ করতে পারবে। আমরাই প্রথম অনলাইনে বাকীতে পণ্য ক্রয় করার সুবিধা দিচ্ছি।</p>
                    <div class="footer-social">
                        <a href="https://www.facebook.com/jonopriyobazar.com.khulna" target="_blank" rel="noopener" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                        <a href="https://www.youtube.com/channel/UCU3gcuwLF7jfkptvghi66Og" target="_blank" rel="noopener" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>

                <!-- Links -->
                <div class="col-lg-2 col-md-4 col-6 mb-4">
                    <h6 class="footer-title">Useful Links</h6>
                    <ul class="footer-links">
                        <li><a href="{{ route('about') }}">About Us</a></li>
                        <li><a href="{{ route('faq') }}">FAQ</a></li>
                        <li><a href="{{ route('terms') }}">Terms of Use</a></li>
                        <li><a href="{{ route('refer')}}">Refer Policy</a></li>
                        <li><a href="{{ route('privacy')}}">Privacy Policy</a></li>
                        <li><a href="tel:+8801322882568">Contact</a></li>
                    </ul>
                </div>

                <!-- Services -->
                <div class="col-lg-3 col-md-4 col-6 mb-4">
                    <h6 class="footer-title">Our Services</h6>
                    <ul class="footer-links">
                        <li><a href="{{ route('product.index') }}">Shop Groceries</a></li>
                        <li><a href="{{ route('custom.order') }}">Custom Order</a></li>
                        <li><a href="{{ route('medicine.index') }}">Medicine</a></li>
                        <li><a href="{{ route('electricity.index') }}">Electricity Bill Payment</a></li>
                        <li><a href="{{ route('user.wallet.index') }}">Credit Wallet</a></li>
                    </ul>
                </div>

                <!-- Contact -->
                <div class="col-lg-3 col-md-4 mb-4">
                    <h6 class="footer-title">Get In Touch</h6>
                    <ul class="footer-contact">
                        <li><i class="fas fa-map-marker-alt"></i><span>160/11, Sonadanga Residential Area, 1st Phase, Khulna-9100</span></li>
                        <li><i class="fas fa-phone-alt"></i><a href="tel:+8801322882568">+88 01322 882568</a></li>
                        <li><i class="fas fa-envelope"></i><a href="mailto:jonopriyobazar@gmail.com">jonopriyobazar@gmail.com</a></li>
                    </ul>
                </div>
            </div>

            <!-- Promises -->
            <div class="footer-promises">
                <div><img src="{{ url('assets/frontend/images/homdelivery.png') }}" alt=""><span>Delivery Charge 10 Taka in City</span></div>
                <div><img src="{{ url('assets/frontend/images/money_back.png') }}" alt=""><span>10 Day Returns Guarantee</span></div>
                <div><img src="{{ url('assets/frontend/images/wallet.png') }}" alt=""><span>Benefit of Credit Wallet</span></div>
            </div>
        </div>
    </div>

    <div class="footer-bottom">
        <div class="custom-container">
            <div class="footer-bottom-row">
                <div class="footer-copy">
                    <div>{!! $setting->copyright !!}</div>
                    <div>Developed By : <a href="https://www.facebook.com/sabya.info" target="_blank" rel="noopener">Sabya Roy</a></div>
                </div>
                <ul class="footer-pay">
                    <li><img src="{{ url('assets/frontend/images/visa.png') }}" alt="visa"></li>
                    <li><img src="{{ url('assets/frontend/images/master_card.png') }}" alt="master_card"></li>
                    <li><img src="{{ url('assets/frontend/images/amarican_express.png') }}" alt="amarican_express"></li>
                </ul>
            </div>
        </div>
    </div>
</footer>

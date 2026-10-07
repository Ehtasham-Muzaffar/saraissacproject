{{--
    Store Footer Partial
    Sara & Issac — Emerald Green + Gold Edition (2026)
    Layout: 4-column grid (Brand | Quick Shop | Customer Care | Newsletter + Social)
            Trust badges strip · Payment methods · Copyright bar
--}}

<footer class="text-white font-body" style="background: linear-gradient(180deg, #053d2e 0%, #022c22 100%);">

    {{-- ════════════════════════════════════════════════════════════════ --}}
    {{-- TRUST BADGES STRIP (appears at the top of the footer area)     --}}
    {{-- ════════════════════════════════════════════════════════════════ --}}
    <div style="background: #F9FAFB; border-top: 1px solid #E5E7EB; border-bottom: 4px solid #064E3B;">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 lg:gap-6">

                {{-- Badge 1: Free Shipping --}}
                <div class="trust-badge">
                    <div class="w-12 h-12 rounded-full flex items-center justify-center text-2xl mb-1"
                         style="background: #ECFDF5;">
                        🚚
                    </div>
                    <p class="text-xs font-bold text-gray-800">Free Shipping</p>
                    <p class="text-xs text-gray-500">Orders above Rs. 5,000</p>
                </div>

                {{-- Badge 2: Cash on Delivery --}}
                <div class="trust-badge">
                    <div class="w-12 h-12 rounded-full flex items-center justify-center text-2xl mb-1"
                         style="background: #FBF5D8;">
                        💵
                    </div>
                    <p class="text-xs font-bold text-gray-800">Cash on Delivery</p>
                    <p class="text-xs text-gray-500">Across all of Pakistan</p>
                </div>

                {{-- Badge 3: Easy Returns --}}
                <div class="trust-badge">
                    <div class="w-12 h-12 rounded-full flex items-center justify-center text-2xl mb-1"
                         style="background: #FFF0F0;">
                        🔄
                    </div>
                    <p class="text-xs font-bold text-gray-800">Easy Returns</p>
                    <p class="text-xs text-gray-500">7-day return policy</p>
                </div>

                {{-- Badge 4: Authentic & Handcrafted --}}
                <div class="trust-badge">
                    <div class="w-12 h-12 rounded-full flex items-center justify-center text-2xl mb-1"
                         style="background: #EFF6FF;">
                        ✅
                    </div>
                    <p class="text-xs font-bold text-gray-800">100% Authentic</p>
                    <p class="text-xs text-gray-500">Premium handcrafted quality</p>
                </div>
            </div>
        </div>
    </div>

    {{-- ════════════════════════════════════════════════════════════════ --}}
    {{-- MAIN FOOTER GRID (4 Columns)                                   --}}
    {{-- ════════════════════════════════════════════════════════════════ --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16 pb-10">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10 lg:gap-8">

            {{-- ── Column 1: Brand ─────────────────────────────────── --}}
            <div class="sm:col-span-2 lg:col-span-1">
                <div class="flex items-center gap-3 mb-5">
                    <img src="{{ \App\Models\Setting::get('site_logo', '/images/meenu-logo.jpg') }}"
                         alt="{{ \App\Models\Setting::get('site_title', 'Sara & Issac') }}"
                         class="h-14 w-auto object-contain rounded-lg"
                         style="background: rgba(255,255,255,0.1);"
                         loading="lazy"
                         onerror="this.src='/images/meenu-logo.jpg'">
                </div>
                <p class="text-white/55 text-sm leading-relaxed mb-6 max-w-xs">
                    A curated destination for premium Pakistani fashion — from exquisite handcrafted jewelry to
                    elegant designer clothing for every occasion, delivered right to your door.
                </p>

                {{-- Ratings / trust snippet --}}
                <div class="flex items-center gap-2 mb-6">
                    <div class="flex text-yellow-400 text-sm">
                        ★★★★★
                    </div>
                    <span class="text-white/50 text-xs">5.0 · 2,400+ happy customers</span>
                </div>

                {{-- Contact info --}}
                <div class="space-y-2">
                    <a href="{{ \App\Models\Setting::getWhatsAppLink('Hello! I would like to inquire about your store.') }}"
                       target="_blank" rel="noopener"
                       class="flex items-center gap-2.5 text-sm text-white/60 hover:text-green-400 transition-colors">
                        <svg class="w-4 h-4 fill-current flex-shrink-0" viewBox="0 0 24 24">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                        </svg>
                        {{ \App\Models\Setting::get('contact_phone', '+92 311 7263637') }}
                    </a>
                    <a href="mailto:{{ \App\Models\Setting::get('contact_email', 'info@designbymeenu.com') }}"
                       class="flex items-center gap-2.5 text-sm text-white/60 hover:text-gold-400 transition-colors"
                       style="--tw-text-opacity:1;">
                        <svg class="w-4 h-4 flex-shrink-0 text-white/40" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        {{ \App\Models\Setting::get('contact_email', 'info@designbymeenu.com') }}
                    </a>
                </div>
            </div>

            {{-- ── Column 2: Quick Shop ─────────────────────────────── --}}
            <div>
                <h3 class="font-display text-xs uppercase tracking-[0.25em] mb-5 font-semibold"
                    style="color: var(--c-gold);">Quick Shop</h3>
                <ul class="space-y-3">
                    <li>
                        <a href="{{ route('store.shop') }}" class="footer-link">All Products</a>
                    </li>
                    <li>
                        <a href="{{ route('store.shop', ['category' => 'clothes']) }}" class="footer-link">Clothes &amp; Apparel</a>
                    </li>
                    <li>
                        <a href="{{ route('store.shop', ['category' => 'jewelry']) }}" class="footer-link">Handcrafted Jewelry</a>
                    </li>
                    <li>
                        <a href="{{ route('store.shop') }}?sort=new" class="footer-link">New Arrivals 2026</a>
                    </li>
                    <li>
                        <a href="{{ route('store.shop') }}?sort=popular" class="footer-link">Bestsellers</a>
                    </li>
                    <li>
                        <a href="{{ route('store.cart') }}" class="footer-link">My Cart</a>
                    </li>
                    <li>
                        <a href="{{ route('store.checkout') }}" class="footer-link">Checkout</a>
                    </li>
                </ul>
            </div>

            {{-- ── Column 3: Customer Service ───────────────────────── --}}
            <div>
                <h3 class="font-display text-xs uppercase tracking-[0.25em] mb-5 font-semibold"
                    style="color: var(--c-gold);">Customer Service</h3>
                <ul class="space-y-3">
                    <li>
                        <a href="{{ route('store.contact') }}" class="footer-link">Contact Us</a>
                    </li>
                    <li>
                        <a href="{{ route('store.about') }}" class="footer-link">About Our Brand</a>
                    </li>
                    <li>
                        <a href="{{ route('store.faq') }}" class="footer-link">FAQs</a>
                    </li>
                    <li>
                        <a href="{{ route('store.returns') }}" class="footer-link">Returns &amp; Exchanges</a>
                    </li>
                    <li>
                        <a href="{{ route('store.shipping') }}" class="footer-link">Shipping Information</a>
                    </li>
                    <li>
                        <a href="{{ route('store.privacy') }}" class="footer-link">Privacy Policy</a>
                    </li>
                    <li>
                        <a href="{{ route('store.terms') }}" class="footer-link">Terms &amp; Conditions</a>
                    </li>
                </ul>
            </div>

            {{-- ── Column 4: Newsletter + Social Media ──────────────── --}}
            <div>
                <h3 class="font-display text-xs uppercase tracking-[0.25em] mb-5 font-semibold"
                    style="color: var(--c-gold);">Stay Connected</h3>

                <p class="text-white/55 text-sm leading-relaxed mb-5">
                    Get exclusive offers, new arrivals &amp; style inspiration delivered to your inbox.
                </p>

                {{-- Newsletter Form --}}
                <form id="newsletter-form"
                      class="flex flex-col gap-2"
                      @submit.prevent="
                          const btn = $el.querySelector('button[type=submit]');
                          const input = $el.querySelector('input');
                          if(input.value) {
                              btn.textContent = 'Subscribed! 🎉';
                              btn.disabled = true;
                              btn.style.background = '#25D366';
                              btn.style.color = 'white';
                              input.disabled = true;
                          }
                      ">
                    <input type="email"
                           id="newsletter-email"
                           name="email"
                           placeholder="Your email address"
                           required
                           class="newsletter-input w-full px-4 py-3 rounded-xl text-sm text-gray-900 bg-white border-2 border-transparent placeholder-gray-400 focus:outline-none transition-all">
                    <button type="submit"
                            id="newsletter-submit"
                            class="btn-gold w-full px-5 py-3 rounded-xl text-sm font-bold uppercase tracking-wide transition-all">
                        Subscribe Now
                    </button>
                </form>

                {{-- Divider --}}
                <div class="my-5 border-t border-white/10"></div>

                {{-- Social Media Icons --}}
                <p class="text-white/40 text-xs uppercase tracking-widest mb-3 font-display">Follow Us</p>
                <div class="flex items-center gap-2.5" aria-label="Social media links">

                    {{-- Instagram --}}
                    <a href="#"
                       aria-label="Instagram"
                       target="_blank" rel="noopener"
                       class="w-9 h-9 rounded-lg flex items-center justify-center transition-all hover:scale-110 hover:opacity-90"
                       style="background: linear-gradient(45deg, #f09433, #e6683c, #dc2743, #cc2366, #bc1888);">
                        <svg class="w-4 h-4 fill-white" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
                    </a>

                    {{-- Facebook --}}
                    <a href="#"
                       aria-label="Facebook"
                       target="_blank" rel="noopener"
                       class="w-9 h-9 rounded-lg flex items-center justify-center transition-all hover:scale-110"
                       style="background: #1877F2;">
                        <svg class="w-4 h-4 fill-white" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                    </a>

                    {{-- TikTok --}}
                    <a href="#"
                       aria-label="TikTok"
                       target="_blank" rel="noopener"
                       class="w-9 h-9 rounded-lg flex items-center justify-center transition-all hover:scale-110"
                       style="background: #010101;">
                        <svg class="w-4 h-4 fill-white" viewBox="0 0 24 24"><path d="M19.59 6.69a4.83 4.83 0 01-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 01-2.88 2.5 2.89 2.89 0 01-2.89-2.89 2.89 2.89 0 012.89-2.89c.28 0 .54.04.79.1V9.01a6.34 6.34 0 00-.79-.05A6.34 6.34 0 003.15 15.3a6.34 6.34 0 006.34 6.34 6.34 6.34 0 006.34-6.34V9a8.19 8.19 0 004.78 1.52V7.07a4.85 4.85 0 01-1.02-.38z"/></svg>
                    </a>

                    {{-- WhatsApp --}}
                    <a href="{{ \App\Models\Setting::getWhatsAppLink('Hello! I would like to inquire about your store.') }}"
                       aria-label="WhatsApp"
                       target="_blank" rel="noopener"
                       class="w-9 h-9 rounded-lg flex items-center justify-center transition-all hover:scale-110"
                       style="background: #25D366;">
                        <svg class="w-4 h-4 fill-white" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                    </a>

                    {{-- Pinterest --}}
                    <a href="#"
                       aria-label="Pinterest"
                       target="_blank" rel="noopener"
                       class="w-9 h-9 rounded-lg flex items-center justify-center transition-all hover:scale-110"
                       style="background: #E60023;">
                        <svg class="w-4 h-4 fill-white" viewBox="0 0 24 24"><path d="M12 0C5.373 0 0 5.373 0 12c0 5.084 3.163 9.426 7.627 11.174-.105-.949-.2-2.405.042-3.441.218-.937 1.407-5.965 1.407-5.965s-.359-.719-.359-1.782c0-1.668.967-2.914 2.171-2.914 1.023 0 1.518.769 1.518 1.69 0 1.029-.655 2.568-.994 3.995-.283 1.194.599 2.169 1.777 2.169 2.133 0 3.772-2.249 3.772-5.495 0-2.873-2.064-4.882-5.012-4.882-3.414 0-5.418 2.561-5.418 5.207 0 1.031.397 2.138.893 2.738a.36.36 0 01.083.345l-.333 1.36c-.053.22-.174.267-.402.161-1.499-.698-2.436-2.889-2.436-4.649 0-3.785 2.75-7.262 7.929-7.262 4.163 0 7.398 2.967 7.398 6.931 0 4.136-2.607 7.464-6.227 7.464-1.216 0-2.359-.632-2.75-1.378l-.748 2.853c-.271 1.043-1.002 2.35-1.492 3.146C9.57 23.812 10.763 24 12 24c6.627 0 12-5.373 12-12S18.627 0 12 0z"/></svg>
                    </a>
                </div>
            </div>

        </div>

        {{-- ════════════════════════════════════════════════════════════ --}}
        {{-- BOTTOM FOOTER: Copyright + Payment Methods                  --}}
        {{-- ════════════════════════════════════════════════════════════ --}}
        <div class="pt-10 mt-10 border-t border-white/10">
            <div class="flex flex-col lg:flex-row items-center justify-between gap-6">

                {{-- Copyright --}}
                <div class="text-center lg:text-left">
                    <p class="text-white/40 text-xs">
                        © {{ date('Y') }} Sara &amp; Issac. All rights reserved.
                        Designed with ❤️ for Pakistani elegance.
                    </p>
                    <div class="flex items-center justify-center lg:justify-start gap-3 mt-2 flex-wrap">
                        <a href="{{ route('store.privacy') }}" class="text-white/30 text-xs hover:text-white/60 transition-colors">Privacy Policy</a>
                        <span class="text-white/20 text-xs">·</span>
                        <a href="{{ route('store.terms') }}" class="text-white/30 text-xs hover:text-white/60 transition-colors">Terms of Service</a>
                        <span class="text-white/20 text-xs">·</span>
                        <a href="{{ route('store.sitemap') }}" class="text-white/30 text-xs hover:text-white/60 transition-colors">Sitemap</a>
                    </div>
                </div>

                {{-- Payment Methods --}}
                <div class="flex flex-col items-center lg:items-end gap-2">
                    <p class="text-white/30 text-xs uppercase tracking-widest font-display">Accepted Payments</p>
                    <div class="flex items-center gap-2 flex-wrap justify-center lg:justify-end">

                        {{-- Cash on Delivery badge --}}
                        <div class="flex items-center gap-1.5 bg-white/10 rounded-lg px-3 py-1.5 border border-white/10">
                            <span class="text-sm">💵</span>
                            <span class="text-white/70 text-xs font-semibold">Cash on Delivery</span>
                        </div>

                        {{-- Easypaisa badge --}}
                        <div class="flex items-center gap-1.5 bg-white/10 rounded-lg px-3 py-1.5 border border-white/10">
                            <div class="w-5 h-5 rounded flex items-center justify-center text-xs font-black"
                                 style="background: #00A651; color: white; font-size: 8px;">EP</div>
                            <span class="text-white/70 text-xs font-semibold">Easypaisa</span>
                        </div>

                        {{-- Bank Transfer badge --}}
                        <div class="flex items-center gap-1.5 bg-white/10 rounded-lg px-3 py-1.5 border border-white/10">
                            <span class="text-sm">🏦</span>
                            <span class="text-white/70 text-xs font-semibold">Bank Transfer</span>
                        </div>

                        {{-- JazzCash badge --}}
                        <div class="flex items-center gap-1.5 bg-white/10 rounded-lg px-3 py-1.5 border border-white/10">
                            <div class="w-5 h-5 rounded flex items-center justify-center text-xs font-black"
                                 style="background: #E30613; color: white; font-size: 7px;">JC</div>
                            <span class="text-white/70 text-xs font-semibold">JazzCash</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>

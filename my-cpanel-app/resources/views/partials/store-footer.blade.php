{{--
    Store Footer Partial
    Sara & Issac — 2026 Luxury Editorial Edition
    Layout: Warm Stone Architectural Service Pillars + Obsidian 4-Column Editorial Footer
--}}

<footer class="font-body">

    {{-- ══════════════════════════════════════════════════════════════════ --}}
    {{-- ARCHITECTURAL SERVICE PILLARS (Warm Stone #F3F1ED)                --}}
    {{-- ══════════════════════════════════════════════════════════════════ --}}
    <div class="bg-[#F3F1ED] border-t border-neutral-200/80">
        <div class="max-w-screen-2xl mx-auto px-4 sm:px-6 lg:px-12 py-12 lg:py-14">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-0 lg:divide-x lg:divide-neutral-300/70">

                {{-- Pillar 1: Complimentary Shipping --}}
                <div class="flex flex-col items-center text-center px-4 lg:px-8">
                    <svg class="w-6 h-6 text-[#9A7B4F] mb-3.5" fill="none" stroke="currentColor" stroke-width="1.25" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 00-10.026 0 1.106 1.106 0 00-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12"/>
                    </svg>
                    <p class="text-[11px] font-medium uppercase tracking-[0.2em] text-[#141414]">Complimentary Delivery</p>
                    <p class="text-xs text-[#6E6D6B] mt-1">Orders above Rs. {{ number_format((float)\App\Models\Setting::get('free_shipping_threshold', 5000)) }}</p>
                </div>

                {{-- Pillar 2: Cash on Delivery --}}
                <div class="flex flex-col items-center text-center px-4 lg:px-8">
                    <svg class="w-6 h-6 text-[#9A7B4F] mb-3.5" fill="none" stroke="currentColor" stroke-width="1.25" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z"/>
                    </svg>
                    <p class="text-[11px] font-medium uppercase tracking-[0.2em] text-[#141414]">Cash on Delivery</p>
                    <p class="text-xs text-[#6E6D6B] mt-1">Nationwide across Pakistan</p>
                </div>

                {{-- Pillar 3: Seamless Exchanges --}}
                <div class="flex flex-col items-center text-center px-4 lg:px-8">
                    <svg class="w-6 h-6 text-[#9A7B4F] mb-3.5" fill="none" stroke="currentColor" stroke-width="1.25" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99"/>
                    </svg>
                    <p class="text-[11px] font-medium uppercase tracking-[0.2em] text-[#141414]">Seamless Returns</p>
                    <p class="text-xs text-[#6E6D6B] mt-1">7-day atelier exchange policy</p>
                </div>

                {{-- Pillar 4: Certified Craftsmanship --}}
                <div class="flex flex-col items-center text-center px-4 lg:px-8">
                    <svg class="w-6 h-6 text-[#9A7B4F] mb-3.5" fill="none" stroke="currentColor" stroke-width="1.25" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/>
                    </svg>
                    <p class="text-[11px] font-medium uppercase tracking-[0.2em] text-[#141414]">Artisanal Craft</p>
                    <p class="text-xs text-[#6E6D6B] mt-1">Hand-finished heirloom quality</p>
                </div>

            </div>
        </div>
    </div>

    {{-- ══════════════════════════════════════════════════════════════════ --}}
    {{-- MAIN ARCHITECTURAL FOOTER (Deep Obsidian #111111)                 --}}
    {{-- ══════════════════════════════════════════════════════════════════ --}}
    <div class="bg-[#111111] text-[#FAF9F6]">
        <div class="max-w-screen-2xl mx-auto px-4 sm:px-6 lg:px-12 pt-16 lg:pt-20 pb-12">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-12 lg:gap-10">

                {{-- ── Column 1: Maison Identity (4 cols) ──────────────── --}}
                <div class="sm:col-span-2 lg:col-span-4 space-y-6">
                    <a href="{{ route('store.home') }}" class="inline-flex items-center gap-3.5 group">
                        <img src="{{ \App\Models\Setting::get('site_logo', '/images/meenu-logo.jpg') }}"
                             alt="{{ \App\Models\Setting::get('site_title', 'Sara & Issac') }}"
                             class="h-12 w-auto object-contain mix-blend-lighten"
                             loading="lazy"
                             onerror="this.src='/images/meenu-logo.jpg'">
                        <div>
                            <span class="font-heading text-2xl font-medium tracking-[0.14em] uppercase text-[#FAF9F6] block leading-none">
                                {{ \App\Models\Setting::get('site_title', 'Sara & Issac') }}
                            </span>
                            <span class="text-[9px] uppercase tracking-[0.28em] text-[#B89B5E] block mt-1.5">
                                Luxury Pret &amp; Fine Jewelry
                            </span>
                        </div>
                    </a>

                    <p class="text-[#FAF9F6]/55 text-sm leading-relaxed max-w-sm font-light">
                        A curated Pakistani fashion house uniting contemporary silhouettes with generational craftsmanship — from fine silks to hand-set heirloom jewelry.
                    </p>

                    <div class="space-y-2.5 pt-1">
                        <a href="{{ \App\Models\Setting::getWhatsAppLink('Hello! I would like to inquire about your store.') }}"
                           target="_blank" rel="noopener"
                           class="flex items-center gap-3 text-xs tracking-[0.06em] text-[#FAF9F6]/65 hover:text-[#D4BE8D] transition-colors">
                            <svg class="w-4 h-4 text-[#B89B5E] flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.25" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z"/>
                            </svg>
                            <span>{{ \App\Models\Setting::get('contact_phone', '+92 311 7263637') }}</span>
                        </a>
                        <a href="mailto:{{ \App\Models\Setting::get('contact_email', 'info@designbymeenu.com') }}"
                           class="flex items-center gap-3 text-xs tracking-[0.06em] text-[#FAF9F6]/65 hover:text-[#D4BE8D] transition-colors">
                            <svg class="w-4 h-4 text-[#B89B5E] flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.25" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/>
                            </svg>
                            <span>{{ \App\Models\Setting::get('contact_email', 'info@designbymeenu.com') }}</span>
                        </a>
                    </div>
                </div>

                {{-- ── Column 2: Collections (2 cols) ──────────────────── --}}
                <div class="lg:col-span-2">
                    <h3 class="text-[11px] font-medium uppercase tracking-[0.24em] text-[#B89B5E] mb-6">
                        Collections
                    </h3>
                    <ul class="space-y-3.5">
                        <li><a href="{{ route('store.shop') }}" class="editorial-footer-link">All Products</a></li>
                        <li><a href="{{ route('store.shop', ['category' => 'clothes']) }}" class="editorial-footer-link">Clothes &amp; Apparel</a></li>
                        <li><a href="{{ route('store.shop', ['category' => 'jewelry']) }}" class="editorial-footer-link">Handcrafted Jewelry</a></li>
                        <li><a href="{{ route('store.shop') }}?sort=new" class="editorial-footer-link">New Arrivals 2026</a></li>
                        <li><a href="{{ route('store.shop') }}?sort=popular" class="editorial-footer-link">Bestsellers</a></li>
                        <li><a href="{{ route('store.cart') }}" class="editorial-footer-link">Shopping Bag</a></li>
                        <li><a href="{{ route('store.checkout') }}" class="editorial-footer-link">Checkout</a></li>
                    </ul>
                </div>

                {{-- ── Column 3: Client Care (2 cols) ──────────────────── --}}
                <div class="lg:col-span-2">
                    <h3 class="text-[11px] font-medium uppercase tracking-[0.24em] text-[#B89B5E] mb-6">
                        Client Care
                    </h3>
                    <ul class="space-y-3.5">
                        <li><a href="{{ route('store.about') }}" class="editorial-footer-link">About Our Maison</a></li>
                        <li><a href="{{ route('store.contact') }}" class="editorial-footer-link">Contact Concierge</a></li>
                        <li><a href="{{ route('store.faq') }}" class="editorial-footer-link">FAQs</a></li>
                        <li><a href="{{ route('store.returns') }}" class="editorial-footer-link">Returns &amp; Exchanges</a></li>
                        <li><a href="{{ route('store.shipping') }}" class="editorial-footer-link">Shipping Information</a></li>
                        <li><a href="{{ route('store.privacy') }}" class="editorial-footer-link">Privacy Policy</a></li>
                        <li><a href="{{ route('store.terms') }}" class="editorial-footer-link">Terms &amp; Conditions</a></li>
                    </ul>
                </div>

                {{-- ── Column 4: The Private List & Social (4 cols) ────── --}}
                <div class="sm:col-span-2 lg:col-span-4">
                    <h3 class="text-[11px] font-medium uppercase tracking-[0.24em] text-[#B89B5E] mb-6">
                        The Private List
                    </h3>
                    <p class="text-[#FAF9F6]/55 text-sm leading-relaxed font-light mb-6 max-w-sm">
                        Receive early previews of seasonal edits, private trunk invitations, and bespoke atelier announcements.
                    </p>

                    {{-- Minimalist Bottom-Border-Only Newsletter Form --}}
                    <form id="newsletter-form"
                          class="max-w-sm"
                          @submit.prevent="
                              const btn = $el.querySelector('button[type=submit]');
                              const input = $el.querySelector('input');
                              if(input.value) {
                                  btn.textContent = 'Joined';
                                  btn.disabled = true;
                                  btn.classList.add('text-[#B89B5E]');
                                  input.disabled = true;
                              }
                          ">
                        <div class="flex items-center border-b border-white/25 focus-within:border-[#B89B5E] transition-colors pb-2.5">
                            <input type="email"
                                   id="newsletter-email"
                                   name="email"
                                   placeholder="Enter your email address"
                                   required
                                   class="flex-1 bg-transparent border-0 p-0 text-sm text-[#FAF9F6] placeholder-white/35 focus:ring-0 focus:outline-none">
                            <button type="submit"
                                    id="newsletter-submit"
                                    class="ml-3 text-[11px] font-medium uppercase tracking-[0.2em] text-[#FAF9F6] hover:text-[#B89B5E] transition-colors flex-shrink-0">
                                Subscribe
                            </button>
                        </div>
                    </form>

                    {{-- Minimalist Social Links --}}
                    <div class="mt-9">
                        <p class="text-[10px] uppercase tracking-[0.24em] text-white/35 mb-4">Follow the Maison</p>
                        <div class="flex items-center gap-3" aria-label="Social media links">
                            <a href="#" aria-label="Instagram" target="_blank" rel="noopener"
                               class="w-9 h-9 rounded-full border border-white/15 flex items-center justify-center text-white/65 hover:border-[#B89B5E] hover:text-[#B89B5E] transition-colors">
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
                            </a>
                            <a href="#" aria-label="Facebook" target="_blank" rel="noopener"
                               class="w-9 h-9 rounded-full border border-white/15 flex items-center justify-center text-white/65 hover:border-[#B89B5E] hover:text-[#B89B5E] transition-colors">
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                            </a>
                            <a href="#" aria-label="TikTok" target="_blank" rel="noopener"
                               class="w-9 h-9 rounded-full border border-white/15 flex items-center justify-center text-white/65 hover:border-[#B89B5E] hover:text-[#B89B5E] transition-colors">
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M19.59 6.69a4.83 4.83 0 01-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 01-2.88 2.5 2.89 2.89 0 01-2.89-2.89 2.89 2.89 0 012.89-2.89c.28 0 .54.04.79.1V9.01a6.34 6.34 0 00-.79-.05A6.34 6.34 0 003.15 15.3a6.34 6.34 0 006.34 6.34 6.34 6.34 0 006.34-6.34V9a8.19 8.19 0 004.78 1.52V7.07a4.85 4.85 0 01-1.02-.38z"/></svg>
                            </a>
                            <a href="{{ \App\Models\Setting::getWhatsAppLink('Hello! I would like to inquire about your store.') }}"
                               aria-label="WhatsApp" target="_blank" rel="noopener"
                               class="w-9 h-9 rounded-full border border-white/15 flex items-center justify-center text-white/65 hover:border-[#B89B5E] hover:text-[#B89B5E] transition-colors">
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                            </a>
                            <a href="#" aria-label="Pinterest" target="_blank" rel="noopener"
                               class="w-9 h-9 rounded-full border border-white/15 flex items-center justify-center text-white/65 hover:border-[#B89B5E] hover:text-[#B89B5E] transition-colors">
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12 0C5.373 0 0 5.373 0 12c0 5.084 3.163 9.426 7.627 11.174-.105-.949-.2-2.405.042-3.441.218-.937 1.407-5.965 1.407-5.965s-.359-.719-.359-1.782c0-1.668.967-2.914 2.171-2.914 1.023 0 1.518.769 1.518 1.69 0 1.029-.655 2.568-.994 3.995-.283 1.194.599 2.169 1.777 2.169 2.133 0 3.772-2.249 3.772-5.495 0-2.873-2.064-4.882-5.012-4.882-3.414 0-5.418 2.561-5.418 5.207 0 1.031.397 2.138.893 2.738a.36.36 0 01.083.345l-.333 1.36c-.053.22-.174.267-.402.161-1.499-.698-2.436-2.889-2.436-4.649 0-3.785 2.75-7.262 7.929-7.262 4.163 0 7.398 2.967 7.398 6.931 0 4.136-2.607 7.464-6.227 7.464-1.216 0-2.359-.632-2.75-1.378l-.748 2.853c-.271 1.043-1.002 2.35-1.492 3.146C9.57 23.812 10.763 24 12 24c6.627 0 12-5.373 12-12S18.627 0 12 0z"/></svg>
                            </a>
                        </div>
                    </div>
                </div>

            </div>

            {{-- ══════════════════════════════════════════════════════════ --}}
            {{-- BOTTOM LEGAL & PAYMENT BAR                                --}}
            {{-- ══════════════════════════════════════════════════════════ --}}
            <div class="pt-8 mt-14 border-t border-white/10 flex flex-col lg:flex-row items-center justify-between gap-6">
                <div class="flex flex-col sm:flex-row items-center gap-3 sm:gap-6 text-[11px] text-white/40">
                    <p>© {{ date('Y') }} {{ \App\Models\Setting::get('site_title', 'Sara & Issac') }}. All rights reserved.</p>
                    <div class="flex items-center gap-4">
                        <a href="{{ route('store.privacy') }}" class="hover:text-white/75 transition-colors">Privacy</a>
                        <span class="text-white/20">·</span>
                        <a href="{{ route('store.terms') }}" class="hover:text-white/75 transition-colors">Terms</a>
                        <span class="text-white/20">·</span>
                        <a href="{{ route('store.sitemap') }}" class="hover:text-white/75 transition-colors">Sitemap</a>
                    </div>
                </div>

                <div class="flex items-center flex-wrap justify-center gap-2 text-[10px] uppercase tracking-[0.18em] text-white/50">
                    <span class="px-3 py-1.5 border border-white/10">Cash on Delivery</span>
                    <span class="px-3 py-1.5 border border-white/10">JazzCash</span>
                    <span class="px-3 py-1.5 border border-white/10">Easypaisa</span>
                    <span class="px-3 py-1.5 border border-white/10">Bank Transfer</span>
                </div>
            </div>
        </div>
    </div>
</footer>

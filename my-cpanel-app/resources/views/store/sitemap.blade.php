<x-store-layout>
    <x-slot name="title">Coming Soon — Sara & Issac</x-slot>
    <div class="min-h-screen flex items-center justify-center py-20">
        <div class="text-center px-4">
            <div class="w-16 h-16 rounded-2xl mx-auto mb-6 flex items-center justify-center" style="background: rgba(6,78,59,0.1);">
                <svg class="w-8 h-8" style="color:#000000" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
            </div>
            <h1 class="font-heading text-3xl font-bold text-gray-900 mb-3">Page Coming Soon</h1>
            <p class="text-gray-500 text-sm mb-6">This section is being crafted with care. Check back shortly!</p>
            <a href="{{ route('store.home') }}" class="btn-gold inline-flex items-center gap-2 px-6 py-3 rounded-xl text-sm font-bold text-gray-900">← Back to Home</a>
        </div>
    </div>
</x-store-layout>

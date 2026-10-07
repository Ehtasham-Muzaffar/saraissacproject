<?php

use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    /**
     * Public registration is disabled. Redirect anyone hitting this to login.
     */
    public function mount()
    {
        return $this->redirect(route('login', absolute: false), navigate: true);
    }
}; ?>

<div class="text-center py-8">
    <p class="text-sm text-gray-500">Public registration is disabled. Redirecting to login...</p>
</div>

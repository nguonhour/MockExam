import './bootstrap';
import 'flowbite';

import Alpine from 'alpinejs';

// Add Alpine navigate support for Livewire
window.Alpine = Alpine;

// Ensure Alpine.navigate exists (fallback for compatibility)
if (!Alpine.navigate) {
    Alpine.navigate = function(url) {
        window.location.href = url;
    };
}

Alpine.start();

import { initFlowbite } from 'flowbite';
// Initial load
document.addEventListener('DOMContentLoaded', () => {
    initFlowbite();
});

// Livewire update hook
Livewire.hook('commit', ({ succeed }) => {
    succeed(() => {
        queueMicrotask(() => {
            initFlowbite();
        });
    });
});

document.addEventListener('livewire:navigated', () => {
    initFlowbite();
});
<div>
    <section class="p-6 bg-gray-100 rounded-lg shadow-md">
        <h1 class="text-2xl font-bold mb-4">Counter Component</h1>
        <div class="flex items-center space-x-4">
            <button wire:click="decrement" class="px-4 py-2 bg-red-500 text-white rounded">-</button>
            <span class="text-xl">{{ $counter }}</span>
            <button wire:click="increment"  class="px-4 py-2 bg-green-500 text-white rounded">+</button>
        </div>
    </section>
</div> 

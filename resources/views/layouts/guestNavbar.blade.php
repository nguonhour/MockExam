<div class="border-b px-4 md:px-6">
    <div class="flex h-16 items-center justify-between gap-4">
        {{-- Left side --}}
        <div class="flex items-center gap-2">
            {{-- Mobile menu trigger --}}
            <button x-data="{ open: false }" @click="open = !open" class="group size-8 md:hidden">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none"
                     viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>

            {{-- Logo --}}
            <a href="#" class="text-primary hover:text-primary/90 font-bold">
                LOGO
            </a>

            {{-- Desktop Navigation --}}
            <nav class="hidden md:flex items-center gap-6">
                <a href="#" class="text-muted-foreground hover:text-primary">Home</a>
                <div class="relative group">
                    <button class="text-muted-foreground hover:text-primary">Features</button>
                    <div class="absolute left-0 mt-2 w-48 bg-white shadow-lg rounded-lg opacity-0 group-hover:opacity-100 transition">
                        <a href="#" class="block px-4 py-2 hover:bg-gray-100">Components</a>
                        <a href="#" class="block px-4 py-2 hover:bg-gray-100">Documentation</a>
                        <a href="#" class="block px-4 py-2 hover:bg-gray-100">Templates</a>
                    </div>
                </div>
                <a href="#" class="text-muted-foreground hover:text-primary">Pricing</a>
                <div class="relative group">
                    <button class="text-muted-foreground hover:text-primary">About</button>
                    <div class="absolute left-0 mt-2 w-48 bg-white shadow-lg rounded-lg opacity-0 group-hover:opacity-100 transition">
                        <a href="#" class="flex items-center gap-2 px-4 py-2 hover:bg-gray-100">
                            <x-lucide-book-open class="w-4 h-4 text-gray-500"/> Getting Started
                        </a>
                        <a href="#" class="flex items-center gap-2 px-4 py-2 hover:bg-gray-100">
                            <x-lucide-life-buoy class="w-4 h-4 text-gray-500"/> Tutorials
                        </a>
                        <a href="#" class="flex items-center gap-2 px-4 py-2 hover:bg-gray-100">
                            <x-lucide-info class="w-4 h-4 text-gray-500"/> About Us
                        </a>
                    </div>
                </div>
            </nav>
        </div>

        {{-- Right side --}}
        <div class="flex items-center gap-2">
            <a href="#" class="px-3 py-1 text-sm text-gray-600 hover:text-primary">Sign In</a>
            <a href="#" class="px-3 py-1 bg-primary text-white rounded text-sm">Get Started</a>
        </div>
    </div>
</div>

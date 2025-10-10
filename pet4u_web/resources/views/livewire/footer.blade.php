<footer>
    <div>
        <img src="{{ asset('storage/petslogo.png') }}" alt="fondations">
    </div>
    <div class="flex-1"></div>

    <div class="container mx-auto px-4 py-8 mt-4">
        <div class="flex justify-center">
            <a href="{{ route('home') }}" wire:navigate class="flex items-center gap-3">
                <img src="{{ asset('storage/logo.png') }}" alt="Pets4U Logo" class="h-16">
            </a>
        </div>
    </div>

    <nav class="bg-white border-b border-gray-200 top-0 z-50 shadow-sm">
        <div class="container mx-auto px-4">
            <ul class="flex items-center justify-center gap-8 py-4">
                <li>
                    <a href="{{ route('home') }}" 
                    wire:navigate 
                    class="text-gray-700 font-medium hover:text-yellow-600 transition duration-200">
                        Home
                    </a>
                </li>
                <li>
                    <a href="{{ route('findyourpet') }}" 
                    wire:navigate 
                    class="text-gray-700 font-medium hover:text-yellow-600 transition duration-200">
                        Find your pet
                    </a>
                </li>
                <li>
                    <a href="{{ route('shelters') }}" 
                    wire:navigate 
                    class="text-gray-700 font-medium hover:text-yellow-600 transition duration-200">
                        Shelters
                    </a>
                </li>
                <li>
                    <a href="{{ route('subscriptions') }}" 
                    wire:navigate 
                    class="text-gray-700 font-medium hover:text-yellow-600 transition duration-200">
                        Subscriptions
                    </a>
                </li>
                <li>
                    <a href="{{ route('forum') }}" 
                    wire:navigate 
                    class="text-gray-700 font-medium hover:text-yellow-600 transition duration-200">
                        Forum
                    </a>
                </li>
                <li>
                    <a href="{{ route('contacts') }}" 
                    wire:navigate 
                    class="text-gray-700 font-medium hover:text-yellow-600 transition duration-200">
                        Contacts
                    </a>
                </li>
            </ul>
        </div>
    </nav>

    <div style="background-color: #1f2937; padding-top: 0.375rem; padding-bottom: 0.375rem;">
        <div class="container mx-auto px-4">
            <div class="flex items-center justify-center gap-8 text-sm text-white">
                <span>Copyright ©2025</span>
                <a href="#" style="color: white; transition: color 0.3s;" onmouseover="this.style.color='#fbbf24'" onmouseout="this.style.color='white'">Privacy & Policy</a>
                <a href="#" style="color: white; transition: color 0.3s;" onmouseover="this.style.color='#fbbf24'" onmouseout="this.style.color='white'">Site Terms & Disclosures</a>
            </div>
        </div>
    </div>
</footer>
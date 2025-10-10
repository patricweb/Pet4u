<nav class="bg-white border-b border-gray-200 sticky top-0 z-50 shadow-sm">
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
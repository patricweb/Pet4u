<header class="bg-white border-b border-gray-200">
    <div class="container mx-auto px-4 py-4">
        <div class="flex items-center justify-between">
         <div class="flex items-center">
                <select class="bg-transparent border-none text-gray-700 font-semibold focus:outline-none cursor-pointer">
                    <option>EN</option>
                    <option>RO</option>
                    <option>RU</option>
                </select>
            </div>
            <div class="flex-1"></div>
            
            <div class="flex justify-center">
                <a href="{{ route('home') }}" wire:navigate>
                    <img src="{{ asset('storage/logo.png') }}" alt="logo image" class="h-16 w-auto object-contain">
                </a>
            </div>

            <div class="flex items-center gap-12 flex-1 justify-end">
                    <form action="" class="relative">
                            <input class="w-52 h-10 bg-gray-100 rounded-md pl-2 pr-8 text-sm text-gray-700 focus:outline-none text-right" type="text" name="search" placeholder="Search">
                            <button class="  text-yellow-500">
                                <i class="fa-solid fa-magnifying-glass"></i>
                            </button>
                    </form>

                <a href=" " class="flex items-center gap-2 text-gray-700 hover:text-yellow-600 font-semibold transition">
                    Sign in
                    <i class="fa-solid fa-right-to-bracket text-yellow-600"></i>
                </a>
            </div>
        </div>
    </div>
</header>
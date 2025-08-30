{{-- @extends('layouts.app')

@section('content')

<!-- Search Bar Top Right with Sort Filter -->
<div class="w-full flex justify-end items-center px-8 pt-6">
    <form method="GET" action="{{ route('catalogue') }}" class="flex items-center gap-2 max-w-lg w-full">
        <div class="relative flex-1">
            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 1116.65 16.65z" />
                </svg>
            </span>
            <input type="text" 
                name="search" 
                value="{{ request('search') }}" 
                placeholder="Search for items or categories" 
                class="w-full pl-10 pr-4 py-2 border border-gray-200 rounded-full bg-transparent focus:outline-none focus:ring-2 focus:ring-blue-200 shadow-sm transition placeholder-gray-400 text-sm">
        </div>
        @if(request('sort'))
            <input type="hidden" name="sort" value="{{ request('sort') }}">
        @endif
        <button type="submit" class="hidden">Search</button>
        <select name="sort" onchange="this.form.submit()" 
            class="ml-2 px-4 py-2 border border-gray-200 rounded-full bg-white text-gray-700 text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-200 appearance-none cursor-pointer">
            <option value="">Sort: Default</option>
            <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Sort: New</option>
            <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Price: Low to High</option>
            <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
            <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>Name: A-Z</option>
            <option value="name_desc" {{ request('sort') == 'name_desc' ? 'selected' : '' }}>Name: Z-A</option>
        </select>
    </form>
</div>

<div class="min-h-screen bg-gray-100 flex">
    
    <!-- Sidebar -->
    <aside class="w-1/4 p-4 border-r bg-white shadow">

        <!-- Static Categories -->
        <h2 class="font-bold mb-2">CATEGORY</h2>
        <ul>
            <li><a href="{{ route('catalogue', ['category' => 'Pre-Built PCs']) }}" class="hover:underline">Pre-Built PCs</a></li>
            <li>
                <a href="{{ route('catalogue', ['category' => 'Components']) }}" class="hover:underline">Components</a>
                <ul class="ml-4">
                    <li><a href="{{ route('catalogue', ['category' => 'Motherboards']) }}" class="hover:underline">Motherboards</a></li>
                    <li><a href="{{ route('catalogue', ['category' => 'CPUs']) }}" class="hover:underline">CPUs</a></li>
                    <li><a href="{{ route('catalogue', ['category' => 'RAM']) }}" class="hover:underline">RAM</a></li>
                    <li><a href="{{ route('catalogue', ['category' => 'Storage']) }}" class="hover:underline">Storage</a></li>
                    <li><a href="{{ route('catalogue', ['category' => 'Power Supply']) }}" class="hover:underline">Power Supply</a></li>
                    <li><a href="{{ route('catalogue', ['category' => 'Cooling Systems']) }}" class="hover:underline">Cooling Systems</a></li>
                    <li><a href="{{ route('catalogue', ['category' => 'Cases']) }}" class="hover:underline">Cases</a></li>
                </ul>
            </li>
        </ul>

        <!-- Price Filter -->
        <h2 class="font-bold mt-4 mb-2">PRICE</h2>
        <form method="GET" action="{{ route('catalogue') }}">
            <input type="number" name="min_price" placeholder="Min ₱" value="{{ request('min_price') }}" class="border p-1 w-20">
            <input type="number" name="max_price" placeholder="Max ₱" value="{{ request('max_price') }}" class="border p-1 w-20">
            <button type="submit" class="mt-2 px-2 py-1 bg-blue-500 text-white rounded">Filter</button>
        </form>

        <!-- Brands -->
        <h2 class="font-bold mt-4 mb-2">BRAND</h2>
        <ul>
            @foreach($brands as $brand)
                <li>
                    <a href="{{ route('catalogue', ['brand' => $brand]) }}" class="hover:underline">
                        {{ $brand }}
                    </a>
                </li>
            @endforeach

           <!-- Clear filter -->
<div class="mt-6">
    <a href="{{ route('catalogue') }}" 
       class="block text-center px-2 py-1 text-sm bg-blue-500 text-white rounded hover:bg-blue-600">
        Clear All Filters
    </a>
</div>
<!-- Add Product Button -->
<div class="w-3/4 p-6">
    <a href="{{ route('products.create') }}" 
       class="inline-block mb-4 px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">
        +
    </a>
</div>

        </ul>
    </aside>
 

  <!-- Product Grid -->
<main class="w-full p-6 grid grid-cols-4 gap-6 items-start auto-rows-[350px]">
    @forelse($products as $product)
    <div class="relative border rounded-lg p-4 text-center bg-blue-50 shadow hover:shadow-lg transition h-[350px] flex flex-col justify-between group">

        <!-- Product Image -->
        <img src="{{ $product->image ? asset('storage/' . $product->image) : asset('images/placeholder.png') }}"
             class="mx-auto mb-3 h-40 object-contain">

        <!-- Product Name & Brand -->
        <div class="mb-2">
            <h3 class="font-bold text-md truncate w-full" title="{{ $product->name }}" style="max-width: 100%;">
                {{ $product->name }}
            </h3>
            <p class="text-sm text-gray-600 truncate w-full" title="{{ $product->brand }}" style="max-width: 100%;">
                {{ $product->brand }}
            </p>
        </div>
        <!-- Rating -->
        <p class="text-yellow-500 mb-1">
            @if($product->rating)
                ⭐ {{ $product->rating }} ({{ $product->reviews_count }})
            @else
                ⭐ No reviews yet
            @endif
        </p>

        <!-- Price -->
        @if($product->price)
        <p class="text-gray-800 font-semibold mb-2">₱{{ number_format($product->price, 0) }}</p>
        @endif

        <!-- Shop Button -->
        <button class="w-full py-2 bg-white border rounded-md font-semibold text-gray-700 shadow hover:bg-gray-100">
            Add to Cart
        </button>

        <!-- Specs Popup -->
        <div class="absolute hidden group-hover:block bg-white text-black border rounded p-3 shadow-lg w-60 
                    left-1/2 transform -translate-x-1/2 top-full mt-2 z-10">
            <h4 class="font-bold mb-2">Component Specs</h4>
            <p><strong>Category:</strong> {{ $product->category }}</p>
            <p><strong>Brand:</strong> {{ $product->brand }}</p>
            <p><strong>Stock:</strong> {{ $product->stock }}</p>
        </div>
    </div>
    @empty
    <p class="col-span-4 text-center text-gray-500">No products available.</p>
    @endforelse
    
</main>


<!-- Pagination -->
<div class="px-6 py-4">
    {{ $products->withQueryString()->links() }}
</div>
@endsection --}}



@extends('layouts.app')

@section('content')

<!-- Top Nav Tabs -->
<div class="w-full border-b bg-white shadow-sm">
    <div class="flex justify-center items-center gap-8 py-4 text-gray-600 font-semibold text-sm">
        <a href="{{ route('catalogue') }}" class="hover:text-blue-500">ALL</a>
        <a href="{{ route('catalogue', ['filter' => 'new']) }}" class="hover:text-blue-500">NEW IN</a>
        <a href="{{ route('catalogue', ['filter' => 'hot']) }}" class="hover:text-blue-500">HOT</a>
        <a href="{{ route('catalogue', ['filter' => 'recent']) }}" class="hover:text-blue-500">RECENT</a>
        <a href="{{ route('catalogue', ['filter' => 'popular']) }}" class="hover:text-blue-500">POPULAR</a>
    </div>
</div>

<!-- Search + Sort -->
<div class="w-full flex justify-end items-center px-8 py-4 border-b bg-white">
    <form method="GET" action="{{ route('catalogue') }}" class="flex items-center gap-2 max-w-lg w-full">
        <div class="relative flex-1">
            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" 
                     viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                          d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 1116.65 16.65z" />
                </svg>
            </span>
            <input type="text" 
                   name="search" 
                   value="{{ request('search') }}" 
                   placeholder="Search for items or categories" 
                   class="w-full pl-10 pr-4 py-2 border border-gray-200 rounded-full bg-transparent focus:outline-none focus:ring-2 focus:ring-blue-200 shadow-sm transition placeholder-gray-400 text-sm">
        </div>
        @if(request('sort'))
            <input type="hidden" name="sort" value="{{ request('sort') }}">
        @endif
        <select name="sort" onchange="this.form.submit()" 
            class="ml-2 px-4 py-2 border border-gray-200 rounded-full bg-white text-gray-700 text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-200 appearance-none cursor-pointer">
            <option value="">Sort: Default</option>
            <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Sort: New</option>
            <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Price: Low to High</option>
            <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
            <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>Name: A-Z</option>
            <option value="name_desc" {{ request('sort') == 'name_desc' ? 'selected' : '' }}>Name: Z-A</option>
        </select>
    </form>
</div>

<div class="min-h-screen bg-gray-100 flex">

    <!-- Sidebar -->
    <aside class="w-1/4 p-6 border-r bg-white shadow">
        <!-- Categories -->
        <h2 class="font-bold mb-3">CATEGORY</h2>
        <ul class="text-sm space-y-1">
            <li><a href="{{ route('catalogue', ['category' => 'Pre-Built PCs']) }}" class="hover:underline">Pre-Built PCs</a></li>
            <li>
                <a href="{{ route('catalogue', ['category' => 'Components']) }}" class="hover:underline">Components</a>
                <ul class="ml-4 space-y-1">
                    <li><a href="{{ route('catalogue', ['category' => 'Motherboards']) }}" class="hover:underline">Motherboards</a></li>
                    <li><a href="{{ route('catalogue', ['category' => 'CPUs']) }}" class="hover:underline">CPUs</a></li>
                    <li><a href="{{ route('catalogue', ['category' => 'RAM']) }}" class="hover:underline">RAM</a></li>
                    <li><a href="{{ route('catalogue', ['category' => 'Storage']) }}" class="hover:underline">Storage</a></li>
                    <li><a href="{{ route('catalogue', ['category' => 'Power Supply']) }}" class="hover:underline">Power Supply</a></li>
                    <li><a href="{{ route('catalogue', ['category' => 'Cooling Systems']) }}" class="hover:underline">Cooling Systems</a></li>
                    <li><a href="{{ route('catalogue', ['category' => 'Cases']) }}" class="hover:underline">Cases</a></li>
                </ul>
            </li>
        </ul>

        {{-- <!-- Price -->
        <h2 class="font-bold mt-6 mb-2">PRICE</h2>
        <form method="GET" action="{{ route('catalogue') }}" class="space-y-2">
            <div class="flex gap-2">
                <input type="number" name="min_price" placeholder="Min ₱" value="{{ request('min_price') }}" class="border p-1 w-20">
                <input type="number" name="max_price" placeholder="Max ₱" value="{{ request('max_price') }}" class="border p-1 w-20">
            </div>
            <button type="submit" class="px-2 py-1 bg-blue-500 text-white text-sm rounded hover:bg-blue-600">Filter</button>
        </form> --}}

<!-- Price Filter -->
<h2 class="font-bold mt-6 mb-2">PRICE</h2>
<form method="GET" action="{{ route('catalogue') }}" class="space-y-3">
    <div class="flex justify-between text-sm text-gray-600">
        <span>₱1,000</span>
        <span>₱200,000</span>
    </div>

    <!-- Manual Inputs -->
    <div class="flex gap-2">
        <input type="number" name="min_price" placeholder="Min ₱" 
               value="{{ request('min_price') }}" 
               min="1000" max="200000" step="500"
               class="border p-1 w-24 rounded">
        <input type="number" name="max_price" placeholder="Max ₱" 
               value="{{ request('max_price') ?? 200000 }}" 
               id="maxPriceInput"
               min="1000" max="200000" step="500"
               class="border p-1 w-24 rounded">
    </div>

    <!-- Single Range Slider -->
    <input type="range" name="max_price" min="1000" max="200000" step="500"
           value="{{ request('max_price') ?? 200000 }}"
           id="priceSlider"
           class="w-full h-2 bg-gray-300 rounded-lg appearance-none cursor-pointer accent-blue-500">

    <!-- Current Value Display -->
    <p class="text-sm text-gray-700">Up to: ₱<span id="priceValue">{{ request('max_price') ?? 200000 }}</span></p>

    <!-- Submit -->
    <button type="submit" 
            class="w-full px-3 py-2 bg-blue-500 text-white text-sm rounded hover:bg-blue-600">
        Apply Filter
    </button>
</form>

<!-- Slider Script -->
<script>
    const priceSlider = document.getElementById('priceSlider');
    const priceValue = document.getElementById('priceValue');
    const maxPriceInput = document.getElementById('maxPriceInput');

    // Update display + input when slider moves
    priceSlider.addEventListener('input', function() {
        priceValue.textContent = parseInt(this.value).toLocaleString();
        maxPriceInput.value = this.value;
    });

    // Update slider + display when input changes
    maxPriceInput.addEventListener('input', function() {
        let val = parseInt(this.value) || 1000;
        if (val < 1000) val = 1000;
        if (val > 200000) val = 200000;
        priceSlider.value = val;
        priceValue.textContent = val.toLocaleString();
    });
</script>


        <!-- Brands -->
        <h2 class="font-bold mt-6 mb-2">BRAND</h2>
        <ul class="text-sm space-y-1">
            @foreach($brands as $brand)
                <li>
                    <a href="{{ route('catalogue', ['brand' => $brand]) }}" class="hover:underline">
                        {{ $brand }}
                    </a>
                </li>
            @endforeach
        </ul>

        <!-- Clear filter -->
        <div class="mt-6">
            <a href="{{ route('catalogue') }}" 
               class="block text-center px-3 py-2 bg-blue-500 text-white text-sm rounded hover:bg-blue-600">
                Clear All Filters
            </a>
        </div>

        <!-- Add Product -->
        <div class="mt-6">
            <a href="{{ route('products.create') }}" 
               class="block text-center px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">
                + Add Product
            </a>
        </div>
    </aside>

    


            {{-- <!-- Specs Popup -->
            <div class="absolute hidden group-hover:block bg-white text-black border rounded p-3 shadow-lg w-60 
                        left-1/2 transform -translate-x-1/2 top-full mt-2 z-10 text-left text-sm">
                <h4 class="font-bold mb-2">Component Specs</h4>
                <p><strong>Category:</strong> {{ $product->category }}</p>
                <p><strong>Brand:</strong> {{ $product->brand }}</p>
                <p><strong>Stock:</strong> {{ $product->stock }}</p>
            </div>
        </div>
        @empty
        <p class="col-span-4 text-center text-gray-500">No products available.</p>
        @endforelse
    </main>
</div>  --}}

<!-- Product Grid -->
<main class="w-3/4 p-6 grid grid-cols-4 gap-6 items-start auto-rows-[360px]">
    @forelse($products as $product)
    <div x-data="{ openModal: false }" class="relative border rounded-lg p-4 text-center bg-blue-50 shadow hover:shadow-lg transition h-[360px] flex flex-col justify-between">

        <!-- Three-dot menu button -->
        <button @click="openModal = true"
                class="absolute top-2 right-2 p-2 rounded-full bg-white shadow hover:bg-gray-100">
            <svg xmlns="http://www.w3.org/2000/svg" 
                fill="currentColor" 
                viewBox="0 0 16 16" 
                class="w-5 h-5 text-gray-700">
                <path d="M3 9.5a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3zm5 0a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3zm5 0a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3z"/>
            </svg>
        </button>

        <!-- Product Image -->
        <img src="{{ $product->image ? asset('storage/' . $product->image) : asset('images/placeholder.png') }}"
             class="mx-auto mb-3 h-40 object-contain">

        <!-- Name + Brand -->
        <div>
            <h3 class="font-bold text-sm truncate w-full" title="{{ $product->name }}">{{ $product->name }}</h3>
            <p class="text-xs text-gray-600 truncate w-full">{{ $product->brand }}</p>
        </div>

        <!-- Rating -->
        <p class="text-yellow-500 text-sm">
            @if($product->rating)
                ⭐ {{ $product->rating }} ({{ $product->reviews_count }})
            @else
                ⭐ No reviews yet
            @endif
        </p>

        <!-- Price -->
        @if($product->price)
        <p class="text-gray-800 font-semibold">₱{{ number_format($product->price, 0) }}</p>
        @endif

        <!-- Add to Cart -->
        <button class="w-full py-2 bg-white border rounded-md font-semibold text-gray-700 shadow hover:bg-gray-100">
            Add to Cart
        </button>

        <!-- Specs Modal -->
        <template x-if="openModal">
            <div class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50">
                <div class="bg-white rounded-xl shadow-lg p-6 w-96 relative">
                    <!-- Close Button -->
                    <button @click="openModal = false"
                            class="absolute top-2 right-2 text-gray-500 hover:text-gray-700">✕</button>

                    <!-- Modal Content -->
                    <h2 class="text-lg font-bold mb-2">Component Specs</h2>
                    <hr class="mb-4">

                    <p><strong>Component:</strong> {{ $product->name }}</p>
                    <p><strong>Category:</strong> {{ $product->category }}</p>
                    <p><strong>Cores/Threads:</strong> {{ $product->cores_threads }}</p>
                    <p><strong>Base Clock:</strong> {{ $product->base_clock }}</p>
                    <p><strong>Socket:</strong> {{ $product->socket }}</p>
                    <p><strong>Price:</strong> ₱{{ number_format($product->price, 0) }}</p>
                    <p><strong>Stock:</strong> Available ({{ $product->stock }} units)</p>
                </div>
            </div>
        </template>
    </div>
    @empty
    <p class="col-span-4 text-center text-gray-500">No products available.</p>
    @endforelse
</main>

<!-- Alpine.js -->
<script src="//unpkg.com/alpinejs" defer></script>



<!-- Pagination -->
<div class="px-6 py-4">
    {{ $products->withQueryString()->links() }}
</div>
@endsection

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />

    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet" />

    <link rel="stylesheet" href="https://unpkg.com/photoswipe@5/dist/photoswipe.css">
    <link rel="stylesheet" href="{{ asset('catalog/catalog.css') }}" />

    <link rel="shortcut icon" href="{{ asset('fav.ico') }}" type="image/x-icon">
    <title>E-Catalog JGC</title>
</head>

<body>
    @include('catalog.components.navbar')

    {{-- SLIDESHOW --}}
    @if (($sliders ?? collect())->count() > 0)
        <section class="relative mx-auto w-full max-w-screen-lg overflow-hidden">
            <div class="slideshow-container w-full flex transition-transform duration-700 ease-in-out" id="slideshow">
                @foreach ($sliders as $item)
                    @if (!empty($item->full_img_path))
                        <div class="slide flex-shrink-0 w-full flex justify-center">
                            <div class="image-wrapper" style="width:100%; max-width:1150px; aspect-ratio:1150/295;">
                                <img src="{{ asset($item->full_img_path) }}" class="w-full h-full object-cover rounded-b-3xl"
                                    alt="Banner katalog" />
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        </section>
    @endif

    {{-- JUDUL --}}
    <section class="py-14">
        <div class="container mx-auto text-center space-y-2">
            <h2 class="text-xl sm:text-2xl md:text-3xl lg:text-[35px] font-semibold font-poppins">
                Hunian Modern Bernuansa Alam
            </h2>

            <p class="text-lg sm:text-xl md:text-2xl lg:text-[30px] font-medium font-poppins">
                Temukan Properti Impian Anda
            </p>

            <div class="pt-4">
                <a href="https://rumahvirtual360.com/jktgardencity_360/" target="_blank"
                    style="display:inline-flex;align-items:center;gap:8px;background:#05864D;color:#fff;padding:12px 28px;border-radius:12px;font-family:'Poppins',sans-serif;font-weight:600;font-size:14px;text-decoration:none;transition:background 0.2s;"
                    onmouseenter="this.style.background='#046b3e'" onmouseleave="this.style.background='#05864D'">
                    <svg width="20" height="20" fill="none" stroke="#fff" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                    Virtual Tour
                </a>
            </div>
        </div>
    </section>

    {{-- FILTER PENCARIAN --}}
    <section class="container mx-auto py-3 px-4">
        <style>
            .filter-grid { display:grid; grid-template-columns:repeat(5,1fr); gap:16px; }
            @media(max-width:768px) { .filter-grid { grid-template-columns:repeat(2,1fr); gap:10px; } }
            @media(max-width:480px) { .filter-grid { grid-template-columns:1fr; gap:10px; } }
        </style>
        <div class="filter filter-grid">

            {{-- CARI --}}
            <div class="search flex flex-col">
                <label class="text-black font-medium font-poppins mb-2" for="search">Cari</label>

                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                        <img src="{{ asset('catalog/img/search.png') }}" alt="Ikon pencarian"
                            class="w-[24px] h-[24px]" />
                    </span>

                    <input type="text" id="search" placeholder="Masukkan nama proyek atau cluster"
                        class="w-full border border-gray-300 rounded-md pl-10 pr-4 py-2 focus:outline-none focus:border-green-600 focus:ring-1 focus:ring-green-600" />
                </div>
            </div>

            {{-- PROYEK --}}
            <div class="proyek flex flex-col">
                <label class="text-black font-medium mb-2 font-poppins" for="proyek">Jenis Property</label>

                <div class="relative border border-black rounded-md">
                    <span class="absolute inset-y-0 left-0 flex items-center px-2 py-2 bg-cari rounded-l-md">
                        <img src="{{ asset('catalog/img/proyek.png') }}" alt="Ikon proyek" class="w-5 h-5" />
                    </span>

                    <button id="dropdownProyek"
                        class="font-poppins inline-flex justify-between w-full px-4 py-2 text-black text-sm rounded-md focus:outline-none shadow-md">
                        <span id="dropdownTextProyek" class="pl-8">Semua Jenis Property</span>

                        <svg id="dropdownIconProyek"
                            class="w-4 h-4 ml-2 mt-1 transform transition-transform duration-300"
                            xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <ul id="dropdownMenuProyek"
                        class="absolute right-0 mt-2 w-full bg-white border border-gray-300 rounded-md shadow-lg opacity-0 invisible transition-opacity duration-300 z-50">
                        <li class="px-4 py-2 text-black hover:bg-cari hover:text-white cursor-pointer"
                            data-value="Semua Jenis Property">Semua Jenis Property</li>
                        <li class="px-4 py-2 text-black hover:bg-cari hover:text-white cursor-pointer"
                            data-value="Perumahan">Perumahan</li>
                        <li class="px-4 py-2 text-black hover:bg-cari hover:text-white cursor-pointer"
                            data-value="Apartemen">Apartemen</li>
                        <li class="px-4 py-2 text-black hover:bg-cari hover:text-white cursor-pointer"
                            data-value="Komersil">Komersil</li>
                        <li class="px-4 py-2 text-black hover:bg-cari hover:text-white cursor-pointer"
                            data-value="Kavling">Kavling</li>
                    </ul>
                </div>
            </div>

            {{-- RENTANG HARGA --}}
            <div class="harga flex flex-col">
                <label class="text-black font-medium mb-2 font-poppins" for="harga">Rentang Harga</label>

                <div class="relative border border-black rounded-md">
                    <span class="absolute inset-y-0 left-0 flex items-center">
                        <span
                            class="text-white font-semibold absolute inset-y-0 left-0 flex items-center px-2 py-2 bg-cari rounded-l-md">
                            Rp
                        </span>
                    </span>

                    <button id="dropdownHarga"
                        class="font-poppins inline-flex justify-between w-full px-4 py-2 text-black text-sm rounded-md focus:outline-none shadow-md">
                        <span id="dropdownTextHarga" class="pl-8">Rentang Harga</span>

                        <svg id="dropdownIconHarga"
                            class="w-4 h-4 ml-2 mt-1 transform transition-transform duration-300"
                            xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <ul id="dropdownMenuHarga"
                        class="absolute right-0 mt-2 w-full bg-white border border-gray-300 rounded-md shadow-lg opacity-0 invisible transition-opacity duration-300 z-50">
                        <li class="px-4 py-2 text-black hover:bg-cari hover:text-white cursor-pointer"
                            data-value="Rentang Harga">Rentang Harga</li>
                        <li class="px-4 py-2 text-black hover:bg-cari hover:text-white cursor-pointer"
                            data-value="Rp < 2M">Rp &lt; 2M</li>
                        <li class="px-4 py-2 text-black hover:bg-cari hover:text-white cursor-pointer"
                            data-value="Rp 2M - 3M">Rp 2M - 3M</li>
                        <li class="px-4 py-2 text-black hover:bg-cari hover:text-white cursor-pointer"
                            data-value="Rp 3M - 4M">Rp 3M - 4M</li>
                        <li class="px-4 py-2 text-black hover:bg-cari hover:text-white cursor-pointer"
                            data-value="Rp > 4M">Rp &gt; 4M</li>
                    </ul>
                </div>
            </div>

            {{-- LUAS BANGUNAN --}}
            <div class="bangunan flex flex-col">
                <label class="text-black font-medium mb-2 font-poppins" for="luas">Luas Bangunan</label>

                <div class="relative border border-black rounded-md">
                    <span class="absolute inset-y-0 left-0 flex items-center px-2 py-2 bg-cari rounded-l-md">
                        <img src="{{ asset('catalog/img/luasbangunan.png') }}" alt="Ikon luas bangunan"
                            class="w-5 h-5" />
                    </span>

                    <button id="dropdownBangunan"
                        class="font-poppins inline-flex justify-between w-full px-4 py-2 text-black text-sm rounded-md focus:outline-none shadow-md">
                        <span id="dropdownTextBangunan" class="pl-8">Luas Bangunan</span>

                        <svg id="dropdownIconBangunan"
                            class="w-4 h-4 ml-2 mt-1 transform transition-transform duration-300"
                            xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <ul id="dropdownMenuBangunan"
                        class="absolute right-0 mt-2 w-full bg-white border border-gray-300 rounded-md shadow-lg opacity-0 invisible transition-opacity duration-300 z-50">
                        <li class="px-4 py-2 text-black hover:bg-cari hover:text-white cursor-pointer"
                            data-value="Luas Bangunan">Luas Bangunan</li>
                        <li class="px-4 py-2 text-black hover:bg-cari hover:text-white cursor-pointer"
                            data-value="0 m2 - 60 m2">0 m² - 60 m²</li>
                        <li class="px-4 py-2 text-black hover:bg-cari hover:text-white cursor-pointer"
                            data-value="61 m2 - 80 m2">61 m² - 80 m²</li>
                        <li class="px-4 py-2 text-black hover:bg-cari hover:text-white cursor-pointer"
                            data-value="81 m2 - 120 m2">81 m² - 120 m²</li>
                        <li class="px-4 py-2 text-black hover:bg-cari hover:text-white cursor-pointer"
                            data-value="121 m2 - 200 m2">121 m² - 200 m²</li>
                    </ul>
                </div>
            </div>

            {{-- TOMBOL CARI - REMOVED, search is instant --}}

            {{-- UNIT STATUS --}}
            <div class="unit flex flex-col">
                <label class="text-black font-medium mb-2 font-poppins" for="unit">Unit</label>

                <div class="relative border border-black rounded-md">
                    <span class="absolute inset-y-0 left-0 flex items-center px-2 py-2 bg-cari rounded-l-md">
                        <img src="{{ asset('catalog/img/building.png') }}" alt="Ikon unit" class="w-5 h-5" />
                    </span>

                    <button id="dropdownUnit"
                        class="font-poppins inline-flex justify-between w-full px-4 py-2 text-black text-sm rounded-md focus:outline-none shadow-md">
                        <span id="dropdownTextUnit" class="pl-8">Semua Unit</span>

                        <svg id="dropdownIconUnit"
                            class="w-4 h-4 ml-2 mt-1 transform transition-transform duration-300"
                            xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <ul id="dropdownMenuUnit"
                        class="absolute right-0 mt-2 w-full bg-white border border-gray-300 rounded-md shadow-lg opacity-0 invisible transition-opacity duration-300 z-50">
                        <li class="px-4 py-2 text-black hover:bg-cari hover:text-white cursor-pointer"
                            data-value="Semua Unit">Semua Unit</li>
                        <li class="px-4 py-2 text-black hover:bg-cari hover:text-white cursor-pointer"
                            data-value="Siap Huni">Siap Huni</li>
                        <li class="px-4 py-2 text-black hover:bg-cari hover:text-white cursor-pointer"
                            data-value="Unit Available">Unit Available</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    {{-- HASIL DAN URUTAN --}}
    <section class="container mx-auto py-10 px-4">
        <div class="resultrelevansi flex justify-between items-center">
            <div class="text-black">
                <span class="text-[16px] font-medium font-poppins">
                    Menampilkan
                    <span id="total-results" class="text-gray-500 font-medium text-[16px]">0</span>
                    Hasil
                </span>
            </div>

            <div class="relative inline-block text-left">
                <button id="dropdownRelevansi"
                    class="font-poppins inline-flex justify-between items-center w-[223px] h-[42px] px-4 py-2 text-white bg-cari text-[16px] rounded-md focus:outline-none shadow-md">
                    <img src="{{ asset('catalog/img/filter.png') }}" alt="Ikon filter" class="w-[14px] h-[14px]" />

                    <span id="dropdownTextRelevansi">Relevansi</span>

                    <svg id="dropdownIconRelevansi" class="w-4 h-4 ml-2 transform transition-transform duration-300"
                        xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>

                <ul id="dropdownMenuRelevansi"
                    class="absolute right-0 mt-2 w-56 bg-white border border-gray-300 rounded-md shadow-lg opacity-0 invisible transition-opacity duration-300 z-50">
                    <li class="px-4 py-2 rounded-md text-black hover:bg-cari font-poppins hover:text-white cursor-pointer"
                        data-value="Relevansi">Relevansi</li>
                    <li class="px-4 py-2 rounded-md text-black hover:bg-cari font-poppins hover:text-white cursor-pointer"
                        data-value="Harga Tertinggi">Harga Tertinggi</li>
                    <li class="px-4 py-2 rounded-md text-black hover:bg-cari font-poppins hover:text-white cursor-pointer"
                        data-value="Harga Terendah">Harga Terendah</li>
                </ul>
            </div>
        </div>
    </section>

    {{-- DAFTAR PRODUK --}}
    <div
        class="produk card-container container mx-auto px-4 py-8 grid gap-6 grid-cols-3 xa:grid-cols-1 xb:grid-cols-1 xc:grid-cols-1 xd:grid-cols-1 xe:grid-cols-1 xs:grid-cols-1 sm:grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-3">

        @foreach ($products as $item)
            @if (isset($item->is_visible) && $item->is_visible)
                <div class="relative card" id="product-card-{{ $item->id }}" data-id="{{ $item->id }}"
                    data-category="{{ $item->property_type }}" data-price="{{ $item->price ? intval($item->price->price) : 0 }}"
                    data-updated="{{ $item->updated_at }}" data-promo="{{ $item->is_promo ? 1 : 0 }}"
                    data-land-length="{{ $item->land_length ?? 0 }}" data-land-width="{{ $item->land_width ?? 0 }}"
                    data-building-length="{{ $item->building_length ?? 0 }}"
                    data-building-width="{{ $item->building_width ?? 0 }}" data-harga="{{ $item->price }}"
                    data-luas="{{ intval($item->luas_bangunan) }}"
                    data-stock="{{ $item->stock_status ?? 'available' }}">

                    {{-- LABEL PROMO --}}
                    @if (!empty($item->is_promo))
                        <div class="absolute top-[-6px] right-0 mr-[-7px] z-10">
                            <img src="{{ asset('catalog/img/best.png') }}" alt="Promo terbaik"
                                class="w-[100px] h-[100px]" />
                        </div>
                    @endif

                    <div
                        class="slider-card relative bg-white border-[1px] dark:border-gray-700 border-gray-200 rounded-[21.23px] shadow w-full h-auto overflow-hidden">

                        {{-- GAMBAR PRODUK --}}
                        @if (collect($item->images ?? [])->count() > 0)
                            <div class="relative overflow-hidden">
                                <div class="flex transition-transform duration-300"
                                    id="slide-wrapper-{{ $item->id }}">
                                    @foreach ($item->images as $image)
                                        @if (!empty($image['full_image_path']))
                                            <div class="flex-shrink-0">
                                                <a href="{{ url('detail/' . $item->full_slug) }}">
                                                <img class="w-full h-48 object-cover sm:h-56"
                                                    src="{{ $image['full_image_path'] }}"
                                                    alt="{{ $item->parent_name }} - {{ $item->category_name }}"
                                                    loading="lazy" />
                                            </a>
                                        </div>
                                    @endif
                                @endforeach
                            </div>

                            <button class="absolute left-2 top-1/2 -translate-y-1/2 p-2 prev-btn z-10"
                                id="prev-btn-{{ $item->id }}">
                                <img src="{{ asset('catalog/img/Left.png') }}" alt="Sebelumnya" class="w-8 h-8" />
                            </button>

                            <button class="absolute right-2 top-1/2 -translate-y-1/2 p-2 next-btn z-10"
                                id="next-btn-{{ $item->id }}">
                                <img src="{{ asset('catalog/img/Right.png') }}" alt="Berikutnya" class="w-8 h-8" />
                            </button>

                            {{-- STOCK STATUS BADGE - inside image area --}}
                            @if (($item->stock_status ?? 'available') === 'ready_stock')
                                <div class="absolute bottom-2 left-2 z-10 px-3 py-1 rounded-full text-[11px] font-semibold font-poppins shadow"
                                     style="background: rgba(255,255,255,0.95); color: #c62828;">
                                    Siap Huni
                                </div>
                            @endif
                            </div>
                        @endif

                        {{-- KONTEN CARD --}}
                        <div class="p-4">
                            <a href="{{ url('detail/' . $item->full_slug) }}">
                                <h5 class="text-2xl font-poppins font-semibold text-[#545454] truncate">
                                    {{ $item->display_name }}
                                </h5>
                            </a>

                            <div class="flex items-center gap-2 mt-2 overflow-hidden">
                                @if (!empty($item->property_type))
                                    <span
                                        class="truncate px-3 py-1 font-poppins font-normal text-sm text-[#545454] border-[#545454] border-[0.99px] rounded-xl text-[clamp(10px,1vw,14px)]">
                                        {{ $item->property_type }}
                                    </span>
                                @endif

                                @if (!empty($item->luas_tanah) && $item->luas_tanah != 0)
                                    <span
                                        class="truncate px-3 py-1 font-poppins font-normal text-sm text-[#545454] border-[#545454] border-[0.99px] rounded-xl text-[clamp(10px,1vw,14px)]">
                                        LT: {{ intval($item->luas_tanah) }} m²
                                    </span>
                                @endif

                                @if (!empty($item->luas_bangunan) && $item->luas_bangunan != 0)
                                    <span
                                        class="truncate px-3 py-1 font-poppins font-normal text-sm text-[#545454] border-[#545454] border-[0.99px] rounded-xl text-[clamp(10px,1vw,14px)]">
                                        LB: {{ intval($item->luas_bangunan) }} m²
                                    </span>
                                @endif
                            </div>

                            <div class="flex items-center gap-4 mt-4">
                                {{-- KAMAR TIDUR --}}
                                @if ($item->bedroom > 0)
                                    <div class="flex items-center space-x-1">
                                        <img src="{{ asset('catalog/icons/kamartidur.svg') }}" class="w-5 h-5" alt="KT">
                                        <span class="text-sm text-gray-700">{{ $item->bedroom }}@if($item->bedroom_bonus > 0) + {{ $item->bedroom_bonus }}@endif</span>
                                    </div>
                                @endif

                                {{-- KAMAR MANDI --}}
                                @if ($item->bathroom > 0)
                                    <div class="flex items-center space-x-1">
                                        <img src="{{ asset('catalog/icons/kamarmandi.svg') }}" class="w-5 h-5" alt="KM">
                                        <span class="text-sm text-gray-700">{{ $item->bathroom }}@if($item->bathroom_bonus > 0) + {{ $item->bathroom_bonus }}@endif</span>
                                    </div>
                                @endif

                                {{-- CARPORT --}}
                                @if ($item->carport > 0)
                                    <div class="flex items-center space-x-1">
                                        <img src="{{ asset('catalog/icons/carport.svg') }}" class="w-5 h-5" alt="Carport">
                                        <span class="text-sm text-gray-700">{{ $item->carport }}</span>
                                    </div>
                                @endif

                                {{-- VIEW --}}
                                @if (!empty($item->view_direction))
                                    <div class="flex items-center space-x-1">
                                        <img src="{{ asset('catalog/icons/view.svg') }}" class="w-5 h-5" alt="View">
                                        <span class="text-sm text-gray-700">{{ $item->view_direction }}</span>
                                    </div>
                                @endif

                                {{-- DAPUR --}}
                                @if ($item->kitchen > 0)
                                    <div class="flex items-center space-x-1">
                                        <img src="{{ asset('catalog/icons/dapur.svg') }}" class="w-5 h-5" alt="Dapur">
                                        <span class="text-sm text-gray-700">{{ $item->kitchen }}</span>
                                    </div>
                                @endif

                                {{-- LANTAI --}}
                                @if (!empty($item->floor))
                                    <div class="flex items-center space-x-1">
                                        <img src="{{ asset('catalog/icons/lantai.svg') }}" class="w-5 h-5" alt="Lantai">
                                        <span class="text-sm text-gray-700">{{ $item->floor }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>

                        {{-- HARGA --}}
                        @if (!empty($item->price_formatted))
                            <div class="p-4 border-t border-slate-950 flex items-center justify-between">
                                <span class="text-sm font-poppins font-normal text-[#545454]">
                                    Mulai dari
                                </span>

                                <span class="text-2xl font-poppins font-semibold text-[#4f935f]">
                                    {{ $item->price_formatted }}
                                </span>
                            </div>
                        @endif

                        {{-- TOMBOL SIMULASI --}}
                        @if (!empty($item->price_formatted))
                            <div
                                class="p-4 border-t border-slate-950 bg-neutral-700 text-gray-700 text-center py-3 rounded-b-[21.23px] flex items-center justify-center">
                                <img src="{{ asset('catalog/img/calculator.svg') }}" alt="Kalkulator"
                                    class="w-6 h-6 mr-2">

                                <a href="{{ url('detail/' . $item->full_slug) }}#kpr-calculator"
                                    class="font-semibold text-lg">
                                    Simulasi KPR
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            @endif
        @endforeach
    </div>

    {{-- PAGINATION --}}
    <div class="flex justify-center items-center gap-4 mt-12">
        <button id="view-more-btn"
            class="hidden px-4 py-2 bg-gray-300 text-gray-700 rounded-lg font-semibold hover:bg-gray-400 transition-all duration-200">
            Lihat Lagi
        </button>

        <button id="prev-btn"
            class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg font-semibold hover:bg-gray-400 transition-all duration-200"
            disabled>
            Sebelumnya
        </button>

        <div id="page-numbers" class="flex gap-2"></div>

        <button id="next-btn"
            class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg font-semibold hover:bg-gray-400 transition-all duration-200">
            Berikutnya
        </button>
    </div>

    @include('catalog.components.footer')

    <script src="{{ asset('catalog/catalog.js') }}"></script>

    {{-- Autoplay Slideshow Banner --}}
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const slideshow = document.getElementById("slideshow");
            if (!slideshow) return;

            const slides = slideshow.querySelectorAll(".slide");
            if (slides.length <= 1) return;

            let currentIndex = 0;
            const totalSlides = slides.length;

            function goToSlide(index) {
                slideshow.style.transform = "translateX(-" + (index * 100) + "%)";
            }

            function nextSlide() {
                currentIndex = (currentIndex + 1) % totalSlides;
                goToSlide(currentIndex);
            }

            // Autoplay setiap 4 detik
            setInterval(nextSlide, 4000);
        });
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const checkboxes = document.querySelectorAll('.form-check-input');

            checkboxes.forEach(function(checkbox) {
                checkbox.addEventListener('change', function() {
                    const facilityId = checkbox.value;
                    const productCards = document.querySelectorAll('.card');

                    if (checkbox.checked) {
                        productCards.forEach(function(card) {
                            if (card.dataset.id === facilityId) {
                                card.style.display = 'block';
                            }
                        });
                    } else {
                        productCards.forEach(function(card) {
                            if (card.dataset.id === facilityId) {
                                card.style.display = 'none';
                            }
                        });
                    }
                });
            });
        });
    </script>
</body>

</html>

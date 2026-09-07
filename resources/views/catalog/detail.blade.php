@php
    $kprConfig = json_decode(\App\Models\CatalogSetting::get('kpr_config', json_encode([
        'dp' => ['min' => 5, 'max' => 100, 'default' => 5],
        'jangkaWaktu' => ['min' => 3, 'max' => 30, 'default' => 3],
        'periodeBunga' => ['min' => 1, 'max' => 5, 'default' => 1],
        'sukuBungaTetap' => ['min' => 0, 'max' => 15, 'default' => 4, 'step' => 0.1],
        'sukuBungaFloating' => ['min' => 0, 'max' => 15, 'default' => 11, 'step' => 0.1],
    ])), true);
@endphp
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

    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />

    {{-- <script src="https://cdn.tailwindcss.com"></script> --}}

    <link rel="stylesheet" href="{{ asset('catalog/catalog.css') }}" />
    <link rel="shortcut icon" href="{{ asset('fav.ico') }}" type="image/x-icon">
    <title>E-Catalog JGC</title>

    <style>
        /* Navigation arrows */
        .swiper-button-prev::after, .swiper-button-next::after {
            font-size: 16px;
            font-weight: bold;
        }
        .swiper-button-prev, .swiper-button-next {
            top: 50%;
            transform: translateY(-50%);
        }

        /* Make main image full width with rounded corners */
        .main-slider img {
            width: 100%;
            height: 100%;
            cursor: pointer;
            /* Ensures it fills the parent container */
            max-height: 50vh;
            /* Limits the maximum height */
            object-fit: contain;
            border-radius: 20px !important;
            /* Adjust the value as needed */
            /* Ensures the entire image is visible without cropping */
        }

        /* Make all thumbnails the same size, same height, and rounded corners */
        .swiper-thumbnails img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 0.5rem;
            cursor: pointer;
        }

        /* Ensure the swiper thumbnail container has a fixed height */
        .swiper-thumbnails .swiper-slide {
            /* Adjust the height as needed */
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .slider::-webkit-slider-thumb {
            appearance: none;
            width: 16px;
            height: 16px;
            border-radius: 50%;
            background: #448352;
            cursor: pointer;
            border: none;
        }

        .slider::-moz-range-thumb {
            width: 16px;
            height: 16px;
            border-radius: 50%;
            background: #448352;
            cursor: pointer;
            border: none;
        }

        .jangka-waktu-kpr {
            display: inline-block !important;
            /* Pastikan tampil, override rule lain */
            visibility: visible !important;
        }

        /* Styling untuk Hitung Button */
        #generate-button {
            background-color: #05864D;
            /* Hijau */
            color: white;
            border-radius: 10px;
            padding: 10px;
            width: 100%;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: background-color 0.2s ease, box-shadow 0.2s ease;
        }

        /* Hover effect */
        #generate-button:hover {
            background-color: #05864D;
            /* Lebih gelap */
            box-shadow: 0 6px 8px rgba(0, 0, 0, 0.2);
        }

        /* Focus effect */
        #generate-button:focus {
            outline: none;
            border: 2px solid #3e8e41;
        }

        .thead-hijau {
            background-color: #05864D;
            /* emerald-800 */
            color: white;
        }

        .tabel-rounded {
            border-collapse: separate;
            border-spacing: 0;
            border-radius: 12px;
            overflow: hidden;
        }

        .map-card-wrapper {
            width: 100%;
            height: 400px;
            overflow: hidden;
            border-radius: 12px;
            border: 1px solid #EEEEF0;
            background: #ffffff;
        }

        .map-card-wrapper iframe {
            width: 100% !important;
            height: 100% !important;
            max-width: 100% !important;
            display: block;
            border: 0 !important;
        }

        .promo-chip-detail {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 32px;
            padding: 6px 16px;
            background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%);
            color: #2e7d32;
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            font-size: 12px;
            line-height: 1;
            border-radius: 20px;
            border: 1px solid #a5d6a7;
            white-space: nowrap;
            letter-spacing: 0.3px;
        }


        .logo-cluster-detail {
            object-fit: contain !important;
            background: #ffffff;
            padding: 8px;
        }
    </style>
</head>

<body class="">

    @include('catalog.components.navbar')

    <section class="">
        <!-- Slider Foto Utama -->
        <div class="swiper-container main-slider" style="position:relative;">
            <div class="swiper-wrapper">
                @foreach ($productImages as $image)
                    <div class="swiper-slide" style="cursor:pointer;">
                        <img class="w-full h-auto aspect-[16/9] object-cover rounded-[10px]"
                            src="{{ $image->full_img_path }}" alt="Foto Utama" />
                    </div>
                @endforeach
            </div>
            <!-- Navigation Arrows -->
            <div class="swiper-button-prev" style="display:none;"></div>
            <div class="swiper-button-next" style="display:none;"></div>
        </div>

        <!-- Slider Thumbnail -->
        <div class="swiper-container swiper-thumbnails mt-4 px-4">
            <div class="swiper-wrapper">
                @foreach ($productImages as $image)
                    <div class="swiper-slide" style="cursor:pointer;">
                        <img class="w-full h-auto aspect-[16/9] rounded-[10px] border border-[#EEEEF0] object-cover"
                            src="{{ $image->full_img_path }}" alt="Thumbnail Produk" />
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="w-full px-4 md:px-8 lg:px-16 pt-3">
        <div class="flex flex-col md:flex-row w-full gap-6">

            <!-- Bagian Kiri -->
            <div class="w-full md:w-2/3">
                @php
                    $clusterLogo =
                        $typeDetail->cluster_logo_path ??
                        ($typeDetail->logo_path ?? ($typeDetail->cluster_icon_path ?? null));

                    $clusterLogoUrl = null;

                    if (!empty($clusterLogo)) {
                        $clusterLogoUrl = str_starts_with($clusterLogo, 'http') ? $clusterLogo : asset($clusterLogo);
                    }

                    $typeName = $typeDetail->name_id ?? ($typeDetail->name ?? ($typeDetail->name_en ?? ''));

                    $promoItems = collect();

                    foreach (collect($product->promos ?? []) as $promo) {
                        if (is_array($promo)) {
                            $promoName = $promo['name_id'] ?? ($promo['name'] ?? ($promo['name_en'] ?? null));
                        } else {
                            $promoName = $promo->name_id ?? ($promo->name ?? ($promo->name_en ?? null));
                        }

                        if (!empty($promoName)) {
                            $promoItems->push(trim($promoName));
                        }
                    }

                    if (!empty($product->promo_text)) {
                        $promoTextItems = preg_split('/[\r\n,;]+/', $product->promo_text);

                        foreach ($promoTextItems as $promoTextItem) {
                            $promoTextItem = trim($promoTextItem);

                            if (!empty($promoTextItem)) {
                                $promoItems->push($promoTextItem);
                            }
                        }
                    }

                    $promoItems = $promoItems->unique()->values();
                @endphp

                <div class="flex flex-col md:flex-row items-center md:items-start md:ml-8 mt-10 mb-4">
                    @if (!empty($clusterLogoUrl))
                        <img src="{{ $clusterLogoUrl }}?v={{ time() }}" alt="Logo {{ $product->name }}"
                            class="logo-cluster-detail w-[100px] h-[100px] md:w-[120px] md:h-[120px] md:mr-6 border rounded-lg" />
                    @endif

                    <div class="w-full text-center md:text-left mt-4 md:mt-0 flex flex-col justify-center">
                        <h1 class="font-poppins font-semibold text-xl md:text-2xl text-[#333] leading-tight mb-3">
                            {{ $product->display_name }}
                        </h1>

                        @if ($promoItems->count() > 0)
                            <div class="flex flex-wrap justify-center md:justify-start gap-2 mb-3">
                                @foreach ($promoItems as $promoItem)
                                    <span class="promo-chip-detail">{{ $promoItem }}</span>
                                @endforeach
                            </div>
                        @endif

                        <div class="text-[#52525B] text-base flex flex-col md:flex-row items-center justify-center md:justify-start">
                            @if ($product->price != null)
                                <span class="font-poppins font-normal text-sm text-[#777]">Mulai dari</span>
                                <span class="px-2 font-poppins font-semibold text-xl md:text-2xl" style="color:#222;">
                                    {{ 'Rp' . number_format((int) str_replace(['.', ',00'], '', $product->price->formatted_price), 0, ',', '.') }}
                                </span>
                            @else
                                <span class="px-2 font-poppins font-bold text-xl text-black">-</span>
                            @endif
                        </div>

                        @php $priceDisclaimer = \App\Models\CatalogSetting::get('price_disclaimer'); @endphp
                        @if (!empty($priceDisclaimer))
                            <p class="mt-2 text-xs text-gray-400 font-poppins leading-relaxed md:text-left text-center" style="max-width:400px;">
                                <i class="bi bi-info-circle" style="font-size:11px;"></i>
                                {{ $priceDisclaimer }}
                            </p>
                        @endif
                    </div>
                </div>

                <!-- Share Button -->
                <div class="md:ml-8 mt-6">
                    <button onclick="document.getElementById('shareModal').classList.remove('hidden')"
                        class="w-full py-3 rounded-xl font-poppins font-medium text-sm flex items-center justify-center gap-2"
                        style="background:#3a7d44; color:#fff;">
                        <svg class="w-5 h-5" fill="none" stroke="#fff" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/></svg>
                        Share
                    </button>
                </div>

                <!-- Deskripsi Card -->
                @if (!empty($product->cluster_description))
                    <div class="md:ml-8 mt-6 border rounded-xl border-[#eeeef0] p-6">
                        <h5 class="font-poppins font-semibold text-xl text-black">Deskripsi</h5>
                        <p class="font-poppins text-sm text-[#666] leading-relaxed mt-3 mb-0">
                            {{ $product->cluster_description }}
                        </p>
                    </div>
                @endif

                <!-- Share Modal -->
                <div id="shareModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 p-4" onclick="if(event.target===this)this.classList.add('hidden')">
                    <div class="bg-white rounded-2xl p-6 w-full max-w-sm relative shadow-xl">
                        <button onclick="document.getElementById('shareModal').classList.add('hidden')" class="absolute top-4 right-4 text-gray-400 hover:text-black text-xl">&times;</button>

                        <!-- Step 1: Form -->
                        <div id="shareStep1">
                            <h3 class="font-poppins font-bold text-lg">Data Diri</h3>
                            <p class="text-sm text-gray-500 mb-4">Cantumkan data diri yang diperlukan.</p>

                            @php $isSalesLogin = \Illuminate\Support\Facades\Auth::check() && \Illuminate\Support\Facades\Auth::user()->role === 'sales'; @endphp
                            <div class="mb-3">
                                <label class="font-poppins font-medium text-sm block mb-1">Nama Sales</label>
                                @if($isSalesLogin)
                                    <input type="text" class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm bg-gray-50" value="{{ \Illuminate\Support\Facades\Auth::user()->name }}" readonly>
                                    <input type="hidden" id="shareSalesId" value="">
                                @else
                                    <div class="relative" id="salesDropdown">
                                        <input type="text" id="salesSearchInput" autocomplete="off"
                                            class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm bg-white outline-none focus:border-green-600"
                                            placeholder="Ketik nama sales..."
                                            oninput="filterSales()" onfocus="filterSales()">
                                        <svg class="w-4 h-4 text-gray-400 absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                        <div id="salesDDList" class="hidden absolute top-full left-0 right-0 mt-1 bg-white border border-gray-200 rounded-xl shadow-lg z-50 overflow-hidden max-h-48 overflow-y-auto">
                                        </div>
                                        <input type="hidden" id="shareSalesId" value="">
                                    </div>
                                @endif
                            </div>
                            <div class="mb-3">
                                <label class="font-poppins font-medium text-sm block mb-1">Nama Customer</label>
                                <input type="text" id="shareCustomerName" class="w-full border rounded-lg px-3 py-2 text-sm" placeholder="Nama lengkap">
                            </div>
                            <div class="mb-4">
                                <label class="font-poppins font-medium text-sm block mb-1">Nomor Customer</label>
                                <div class="flex items-center border rounded-lg overflow-hidden">
                                    <span class="px-3 py-2 bg-gray-100 text-sm text-gray-600 font-medium">+62</span>
                                    <input type="text" id="shareCustomerPhone" class="flex-1 px-3 py-2 text-sm outline-none" placeholder="81234567890" maxlength="13" oninput="this.value=this.value.replace(/\D/g,'')">
                                </div>
                            </div>
                            <button onclick="submitShare()" class="w-full py-3 rounded-xl text-white font-poppins font-medium text-sm" style="background:#3a7d44;">Submit</button>
                        </div>

                        <!-- Step 2: Link Result -->
                        <div id="shareStep2" class="hidden">
                            <div class="text-center mb-4">
                                <div style="width:56px;height:56px;border-radius:50%;background:#eaf5ec;display:flex;align-items:center;justify-content:center;margin:0 auto;">
                                    <svg class="w-6 h-6" fill="#3a7d44" viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41L9 16.17z"/></svg>
                                </div>
                                <h3 class="font-poppins font-bold text-lg mt-3">Link Berhasil Dibuat!</h3>
                                <p class="text-sm text-gray-500">Salin link di bawah untuk dikirim ke customer.</p>
                            </div>

                            <div class="flex items-center border rounded-lg overflow-hidden bg-gray-50">
                                <input type="text" id="shareResultLink" class="flex-1 px-3 py-3 text-sm text-gray-700 outline-none bg-transparent font-medium" readonly>
                                <button onclick="copyShareLink()" class="px-4 py-3 text-white font-medium text-sm" style="background:#3a7d44;" id="copyBtn">Salin</button>
                            </div>
                            <p id="copiedNotif" class="text-center text-sm mt-2" style="color:#3a7d44;display:none;">Link berhasil disalin!</p>

                            <button onclick="shareToWhatsApp()" class="w-full mt-3 py-3 rounded-xl text-white font-poppins font-medium text-sm flex items-center justify-center gap-2" style="background:#25D366;">
                                <svg class="w-5 h-5" fill="#fff" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.149-.197.297-.767.967-.94 1.164-.173.199-.347.223-.644.075-.297-.149-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.372-.025-.521-.074-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.017-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.625.712.227 1.36.195 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.981.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.99 2.901a9.825 9.825 0 012.893 6.994c-.003 5.45-4.436 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.89-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                                Kirim via WhatsApp
                            </button>
                        </div>
                    </div>
                </div>

                <script>
                    let salesData = [];
                    const isSalesLogin = {{ \Illuminate\Support\Facades\Auth::check() && \Illuminate\Support\Facades\Auth::user()->role === 'sales' ? 'true' : 'false' }};
                    const salesUserPhone = '{{ \Illuminate\Support\Facades\Auth::check() ? \Illuminate\Support\Facades\Auth::user()->phone : '' }}';
                    const salesUserName = '{{ \Illuminate\Support\Facades\Auth::check() ? \Illuminate\Support\Facades\Auth::user()->name : '' }}';

                    function normalizePhone(phone) {
                        if (!phone) return '';
                        return phone.replace(/^[\+]?62/, '').replace(/^0/, '').replace(/[\s\-]/g, '');
                    }

                    // Load sales list
                    fetch('/api/sales').then(r=>r.json()).then(data => {
                        salesData = data;
                        if (isSalesLogin) {
                            const normUserPhone = normalizePhone(salesUserPhone);
                            let matched = normUserPhone ? salesData.find(s => normalizePhone(s.phone) === normUserPhone) : null;
                            if (!matched) {
                                matched = salesData.find(s => s.name.toLowerCase() === salesUserName.toLowerCase());
                            }
                            if (matched) {
                                document.getElementById('shareSalesId').value = matched.id;
                            }
                        } else if (!isSalesLogin) {
                            renderSalesList('');
                        }
                    });

                    function renderSalesList(query) {
                        const list = document.getElementById('salesDDList');
                        list.innerHTML = '';
                        const filtered = salesData.filter(s =>
                            s.name.toLowerCase().includes(query.toLowerCase())
                        );

                        if (filtered.length === 0) {
                            list.innerHTML = '<div style="padding:12px 16px;font-size:14px;color:#999;">Sales tidak ditemukan</div>';
                            return;
                        }

                        filtered.forEach(s => {
                            const item = document.createElement('div');
                            item.style.cssText = 'padding:12px 16px;font-size:14px;cursor:pointer;transition:background 0.15s;';
                            item.textContent = s.name;
                            item.onmouseenter = function() { this.style.background = '#eaf5ec'; };
                            item.onmouseleave = function() { this.style.background = ''; };
                            item.onclick = function() {
                                document.getElementById('shareSalesId').value = s.id;
                                document.getElementById('salesSearchInput').value = s.name;
                                document.getElementById('salesDDList').classList.add('hidden');
                            };
                            list.appendChild(item);
                        });
                    }

                    function filterSales() {
                        const query = document.getElementById('salesSearchInput').value;
                        document.getElementById('shareSalesId').value = '';
                        renderSalesList(query);
                        document.getElementById('salesDDList').classList.remove('hidden');
                    }

                    // Close dropdown when clicking outside
                    document.addEventListener('click', function(e) {
                        if (!document.getElementById('salesDropdown').contains(e.target)) {
                            document.getElementById('salesDDList').classList.add('hidden');
                        }
                    });

                    function submitShare() {
                        const salesId = document.getElementById('shareSalesId').value;
                        const customerName = document.getElementById('shareCustomerName').value;
                        const customerPhone = document.getElementById('shareCustomerPhone').value;

                        if ((!salesId && !isSalesLogin) || !customerName || !customerPhone) {
                            alert('Lengkapi semua data');
                            return;
                        }

                        if (!/^\d{1,13}$/.test(customerPhone)) {
                            alert('Nomor customer hanya boleh angka, maksimal 13 digit');
                            return;
                        }

                        fetch('/api/share', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                            body: JSON.stringify({
                                product_uuid: '{{ $product->uuid ?? $product->parent_id }}',
                                sales_id: salesId ? parseInt(salesId) : 0,
                                sales_name: !salesId ? salesUserName : '',
                                sales_phone: '',
                                customer_name: customerName,
                                customer_phone: '+62' + customerPhone.replace(/^0/, ''),
                            })
                        }).then(r=>r.json()).then(data => {
                            if (data.success) {
                                document.getElementById('shareResultLink').value = data.link;
                                document.getElementById('shareStep1').classList.add('hidden');
                                document.getElementById('shareStep2').classList.remove('hidden');
                            } else {
                                alert(data.message || 'Gagal membuat link');
                            }
                        }).catch(err => alert('Error: ' + err.message));
                    }

                    function copyShareLink() {
                        const input = document.getElementById('shareResultLink');
                        navigator.clipboard.writeText(input.value).then(() => {
                            document.getElementById('copiedNotif').style.display = 'block';
                            document.getElementById('copyBtn').textContent = '✓ Disalin';
                            setTimeout(() => {
                                document.getElementById('copiedNotif').style.display = 'none';
                                document.getElementById('copyBtn').textContent = 'Salin';
                            }, 2000);
                        });
                    }

                    function shareToWhatsApp() {
                        const link = document.getElementById('shareResultLink').value;
                        const customerName = document.getElementById('shareCustomerName').value || 'Bapak/Ibu';
                        const customerPhone = document.getElementById('shareCustomerPhone').value;
                        const productName = '{{ $product->display_name ?? $product->parent_name }}';
                        const message = `Halo ${customerName}, berikut link informasi properti *${productName}* yang dapat Anda lihat:\n${link}`;
                        const encodedMessage = encodeURIComponent(message);
                        let waUrl;
                        if (customerPhone) {
                            const phone = '62' + customerPhone.replace(/^0/, '').replace(/\D/g, '');
                            waUrl = `https://wa.me/${phone}?text=${encodedMessage}`;
                        } else {
                            waUrl = `https://wa.me/?text=${encodedMessage}`;
                        }
                        window.open(waUrl, '_blank');
                    }

                    // Reset modal to step 1 every time it's opened
                    document.querySelector('[onclick*="shareModal"]').addEventListener('click', function() {
                        document.getElementById('shareStep1').classList.remove('hidden');
                        document.getElementById('shareStep2').classList.add('hidden');
                        document.getElementById('shareCustomerName').value = '';
                        document.getElementById('shareCustomerPhone').value = '';
                        if (!isSalesLogin) {
                            document.getElementById('shareSalesId').value = '';
                            document.getElementById('salesSearchInput').value = '';
                            document.getElementById('salesDDList').classList.add('hidden');
                        }
                    });
                </script>

                <!-- Bagian Detail -->
                <div class="md:ml-8 mt-8 border rounded-xl border-[#eeeef0] p-6">
                    <h5 class="font-poppins font-semibold text-xl text-black">Detail</h5>
                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-6 mt-4">

                        @if (($category ?? 'perumahan') === 'perumahan')
                            {{-- PERUMAHAN --}}
                            @if ($typeDetail->luas_tanah)
                                <div>
                                    <p class="text-[#93949d] text-sm font-normal">Luas Tanah</p>
                                    <div class="flex items-center space-x-2">
                                        <img src="{{ asset('catalog/icons/luastanah.svg') }}" class="w-7 h-7" alt="">
                                        <span class="text-black font-medium">{{ intval($typeDetail->luas_tanah) }} m²</span>
                                    </div>
                                </div>
                            @endif
                            @if ($typeDetail->luas_bangunan)
                                <div>
                                    <p class="text-[#93949d] text-sm font-normal">Luas Bangunan</p>
                                    <div class="flex items-center space-x-2">
                                        <img src="{{ asset('catalog/icons/luasbangunan.svg') }}" class="w-7 h-7" alt="">
                                        <span class="text-black font-medium">{{ intval($typeDetail->luas_bangunan) }} m²</span>
                                    </div>
                                </div>
                            @endif
                            @if ($typeDetail->floor)
                                <div>
                                    <p class="text-[#93949d] text-sm font-normal">Lantai</p>
                                    <div class="flex items-center space-x-2">
                                        <img src="{{ asset('catalog/icons/lantai.svg') }}" class="w-7 h-7" alt="">
                                        <span class="text-black font-medium">{{ $typeDetail->floor }}</span>
                                    </div>
                                </div>
                            @endif
                            @if ($typeDetail->bedroom)
                                <div>
                                    <p class="text-[#93949d] text-sm font-normal">Kamar Tidur</p>
                                    <div class="flex items-center space-x-2">
                                        <img src="{{ asset('catalog/icons/kamartidur.svg') }}" class="w-7 h-7" alt="">
                                        <span class="text-black font-medium">{{ $typeDetail->bedroom }}@if($typeDetail->bedroom_bonus > 0) + {{ $typeDetail->bedroom_bonus }}@endif</span>
                                    </div>
                                </div>
                            @endif
                            @if ($typeDetail->bathroom)
                                <div>
                                    <p class="text-[#93949d] text-sm font-normal">Kamar Mandi</p>
                                    <div class="flex items-center space-x-2">
                                        <img src="{{ asset('catalog/icons/kamarmandi.svg') }}" class="w-7 h-7" alt="">
                                        <span class="text-black font-medium">{{ $typeDetail->bathroom }}@if($typeDetail->bathroom_bonus > 0) + {{ $typeDetail->bathroom_bonus }}@endif</span>
                                    </div>
                                </div>
                            @endif
                            @if ($typeDetail->living_room)
                                <div>
                                    <p class="text-[#93949d] text-sm font-normal">Ruang Tamu</p>
                                    <div class="flex items-center space-x-2">
                                        <img src="{{ asset('catalog/icons/ruangtamu.svg') }}" class="w-7 h-7" alt="">
                                        <span class="text-black font-medium">{{ $typeDetail->living_room }}</span>
                                    </div>
                                </div>
                            @endif
                            @if ($typeDetail->ruang_keluarga)
                                <div>
                                    <p class="text-[#93949d] text-sm font-normal">Ruang Keluarga</p>
                                    <div class="flex items-center space-x-2">
                                        <img src="{{ asset('catalog/icons/ruangtamu.svg') }}" class="w-7 h-7" alt="">
                                        <span class="text-black font-medium">{{ $typeDetail->ruang_keluarga }}</span>
                                    </div>
                                </div>
                            @endif
                            @if ($typeDetail->kitchen)
                                <div>
                                    <p class="text-[#93949d] text-sm font-normal">Dapur</p>
                                    <div class="flex items-center space-x-2">
                                        <img src="{{ asset('catalog/icons/dapur.svg') }}" class="w-7 h-7" alt="">
                                        <span class="text-black font-medium">{{ $typeDetail->kitchen }}</span>
                                    </div>
                                </div>
                            @endif
                            @if ($typeDetail->carport)
                                <div>
                                    <p class="text-[#93949d] text-sm font-normal">Carport</p>
                                    <div class="flex items-center space-x-2">
                                        <img src="{{ asset('catalog/icons/carport.svg') }}" class="w-7 h-7" alt="">
                                        <span class="text-black font-medium">{{ $typeDetail->carport }}</span>
                                    </div>
                                </div>
                            @endif
                            @if ($typeDetail->electricity)
                                <div>
                                    <p class="text-[#93949d] text-sm font-normal">Listrik</p>
                                    <div class="flex items-center space-x-2">
                                        <img src="{{ asset('catalog/icons/listrik.svg') }}" class="w-7 h-7" alt="">
                                        <span class="text-black font-medium">{{ $typeDetail->electricity }} W</span>
                                    </div>
                                </div>
                            @endif
                            @if ($typeDetail->sumber_air)
                                <div>
                                    <p class="text-[#93949d] text-sm font-normal">Sumber Air</p>
                                    <div class="flex items-center space-x-2">
                                        <img src="{{ asset('catalog/icons/air.svg') }}" class="w-7 h-7" alt="">
                                        <span class="text-black font-medium">{{ $typeDetail->sumber_air }}</span>
                                    </div>
                                </div>
                            @endif
                            @if ($typeDetail->furnish)
                                <div>
                                    <p class="text-[#93949d] text-sm font-normal">Furnished</p>
                                    <div class="flex items-center space-x-2">
                                        <img src="{{ asset('catalog/icons/furnished.svg') }}" class="w-7 h-7" alt="">
                                        <span class="text-black font-medium">{{ $typeDetail->furnish }}</span>
                                    </div>
                                </div>
                            @endif
                            @if ($typeDetail->view_direction)
                                <div>
                                    <p class="text-[#93949d] text-sm font-normal">View</p>
                                    <div class="flex items-center space-x-2">
                                        <img src="{{ asset('catalog/icons/view.svg') }}" class="w-7 h-7" alt="">
                                        <span class="text-black font-medium">{{ $typeDetail->view_direction }}</span>
                                    </div>
                                </div>
                            @endif

                        @elseif (($category ?? '') === 'apartemen')
                            {{-- APARTEMEN --}}
                            @if ($typeDetail->luas_unit)
                                <div>
                                    <p class="text-[#93949d] text-sm font-normal">Luas Unit</p>
                                    <div class="flex items-center space-x-2">
                                        <img src="{{ asset('catalog/icons/luasunit.svg') }}" class="w-7 h-7" alt="">
                                        <span class="text-black font-medium">{{ intval($typeDetail->luas_unit) }} m²</span>
                                    </div>
                                </div>
                            @endif
                            @if ($typeDetail->floor)
                                <div>
                                    <p class="text-[#93949d] text-sm font-normal">Lantai</p>
                                    <div class="flex items-center space-x-2">
                                        <img src="{{ asset('catalog/icons/lantai.svg') }}" class="w-7 h-7" alt="">
                                        <span class="text-black font-medium">{{ $typeDetail->floor }}</span>
                                    </div>
                                </div>
                            @endif
                            @if ($typeDetail->tower)
                                <div>
                                    <p class="text-[#93949d] text-sm font-normal">Tower</p>
                                    <div class="flex items-center space-x-2">
                                        <img src="{{ asset('catalog/icons/tower.svg') }}" class="w-7 h-7" alt="">
                                        <span class="text-black font-medium">{{ $typeDetail->tower }}</span>
                                    </div>
                                </div>
                            @endif
                            @if ($typeDetail->bedroom)
                                <div>
                                    <p class="text-[#93949d] text-sm font-normal">Kamar Tidur</p>
                                    <div class="flex items-center space-x-2">
                                        <img src="{{ asset('catalog/icons/kamartidur.svg') }}" class="w-7 h-7" alt="">
                                        <span class="text-black font-medium">{{ $typeDetail->bedroom }}@if($typeDetail->bedroom_bonus > 0) + {{ $typeDetail->bedroom_bonus }}@endif</span>
                                    </div>
                                </div>
                            @endif
                            @if ($typeDetail->bathroom)
                                <div>
                                    <p class="text-[#93949d] text-sm font-normal">Kamar Mandi</p>
                                    <div class="flex items-center space-x-2">
                                        <img src="{{ asset('catalog/icons/kamarmandi.svg') }}" class="w-7 h-7" alt="">
                                        <span class="text-black font-medium">{{ $typeDetail->bathroom }}@if($typeDetail->bathroom_bonus > 0) + {{ $typeDetail->bathroom_bonus }}@endif</span>
                                    </div>
                                </div>
                            @endif
                            @if ($typeDetail->balkon)
                                <div>
                                    <p class="text-[#93949d] text-sm font-normal">Balkon</p>
                                    <div class="flex items-center space-x-2">
                                        <img src="{{ asset('catalog/icons/balkon.svg') }}" class="w-7 h-7" alt="">
                                        <span class="text-black font-medium">{{ $typeDetail->balkon }}</span>
                                    </div>
                                </div>
                            @endif
                            @if ($typeDetail->electricity)
                                <div>
                                    <p class="text-[#93949d] text-sm font-normal">Listrik</p>
                                    <div class="flex items-center space-x-2">
                                        <img src="{{ asset('catalog/icons/listrik.svg') }}" class="w-7 h-7" alt="">
                                        <span class="text-black font-medium">{{ $typeDetail->electricity }} W</span>
                                    </div>
                                </div>
                            @endif
                            @if ($typeDetail->furnish)
                                <div>
                                    <p class="text-[#93949d] text-sm font-normal">Furnished</p>
                                    <div class="flex items-center space-x-2">
                                        <img src="{{ asset('catalog/icons/furnished.svg') }}" class="w-7 h-7" alt="">
                                        <span class="text-black font-medium">{{ $typeDetail->furnish }}</span>
                                    </div>
                                </div>
                            @endif
                            @if ($typeDetail->parkir)
                                <div>
                                    <p class="text-[#93949d] text-sm font-normal">Parkir</p>
                                    <div class="flex items-center space-x-2">
                                        <img src="{{ asset('catalog/icons/parkir.svg') }}" class="w-7 h-7" alt="">
                                        <span class="text-black font-medium">{{ $typeDetail->parkir }}@if($typeDetail->parkir_bayar), {{ $typeDetail->parkir_bayar }}@endif</span>
                                    </div>
                                </div>
                            @endif
                            @if ($typeDetail->view_direction)
                                <div>
                                    <p class="text-[#93949d] text-sm font-normal">View</p>
                                    <div class="flex items-center space-x-2">
                                        <img src="{{ asset('catalog/icons/view.svg') }}" class="w-7 h-7" alt="">
                                        <span class="text-black font-medium">{{ $typeDetail->view_direction }}</span>
                                    </div>
                                </div>
                            @endif

                        @elseif (($category ?? '') === 'komersil')
                            {{-- KOMERSIL / RUKO --}}
                            @if ($typeDetail->luas_tanah)
                                <div>
                                    <p class="text-[#93949d] text-sm font-normal">Luas Tanah</p>
                                    <div class="flex items-center space-x-2">
                                        <img src="{{ asset('catalog/icons/luastanah.svg') }}" class="w-7 h-7" alt="">
                                        <span class="text-black font-medium">{{ intval($typeDetail->luas_tanah) }} m²</span>
                                    </div>
                                </div>
                            @endif
                            @if ($typeDetail->luas_bangunan)
                                <div>
                                    <p class="text-[#93949d] text-sm font-normal">Luas Bangunan</p>
                                    <div class="flex items-center space-x-2">
                                        <img src="{{ asset('catalog/icons/luasbangunan.svg') }}" class="w-7 h-7" alt="">
                                        <span class="text-black font-medium">{{ intval($typeDetail->luas_bangunan) }} m²</span>
                                    </div>
                                </div>
                            @endif
                            @if ($typeDetail->floor)
                                <div>
                                    <p class="text-[#93949d] text-sm font-normal">Lantai</p>
                                    <div class="flex items-center space-x-2">
                                        <img src="{{ asset('catalog/icons/lantai.svg') }}" class="w-7 h-7" alt="">
                                        <span class="text-black font-medium">{{ $typeDetail->floor }}</span>
                                    </div>
                                </div>
                            @endif
                            @if ($typeDetail->building_length)
                                <div>
                                    <p class="text-[#93949d] text-sm font-normal">Panjang Bangunan</p>
                                    <div class="flex items-center space-x-2">
                                        <img src="{{ asset('catalog/icons/panjangbangunan.svg') }}" class="w-7 h-7" alt="">
                                        <span class="text-black font-medium">{{ $typeDetail->building_length }} m</span>
                                    </div>
                                </div>
                            @endif
                            @if ($typeDetail->bathroom)
                                <div>
                                    <p class="text-[#93949d] text-sm font-normal">Kamar Mandi</p>
                                    <div class="flex items-center space-x-2">
                                        <img src="{{ asset('catalog/icons/kamarmandi.svg') }}" class="w-7 h-7" alt="">
                                        <span class="text-black font-medium">{{ $typeDetail->bathroom }}</span>
                                    </div>
                                </div>
                            @endif
                            @if ($typeDetail->ruang_usaha)
                                <div>
                                    <p class="text-[#93949d] text-sm font-normal">Ruang Usaha</p>
                                    <div class="flex items-center space-x-2">
                                        <img src="{{ asset('catalog/icons/ruangusaha.svg') }}" class="w-7 h-7" alt="">
                                        <span class="text-black font-medium">{{ $typeDetail->ruang_usaha }}</span>
                                    </div>
                                </div>
                            @endif
                            @if ($typeDetail->kitchen)
                                <div>
                                    <p class="text-[#93949d] text-sm font-normal">Dapur</p>
                                    <div class="flex items-center space-x-2">
                                        <img src="{{ asset('catalog/icons/dapur.svg') }}" class="w-7 h-7" alt="">
                                        <span class="text-black font-medium">{{ $typeDetail->kitchen }}</span>
                                    </div>
                                </div>
                            @endif
                            @if ($typeDetail->electricity)
                                <div>
                                    <p class="text-[#93949d] text-sm font-normal">Listrik</p>
                                    <div class="flex items-center space-x-2">
                                        <img src="{{ asset('catalog/icons/listrik.svg') }}" class="w-7 h-7" alt="">
                                        <span class="text-black font-medium">{{ $typeDetail->electricity }} W</span>
                                    </div>
                                </div>
                            @endif
                            @if ($typeDetail->view_direction)
                                <div>
                                    <p class="text-[#93949d] text-sm font-normal">View</p>
                                    <div class="flex items-center space-x-2">
                                        <img src="{{ asset('catalog/icons/view.svg') }}" class="w-7 h-7" alt="">
                                        <span class="text-black font-medium">{{ $typeDetail->view_direction }}</span>
                                    </div>
                                </div>
                            @endif

                        @elseif (($category ?? '') === 'kavling')
                            {{-- KAVLING --}}
                            @if ($typeDetail->panjang_tanah)
                                <div>
                                    <p class="text-[#93949d] text-sm font-normal">Panjang Tanah</p>
                                    <div class="flex items-center space-x-2">
                                        <img src="{{ asset('catalog/icons/panjangtanah.svg') }}" class="w-7 h-7" alt="">
                                        <span class="text-black font-medium">{{ intval($typeDetail->panjang_tanah) }} m</span>
                                    </div>
                                </div>
                            @endif
                            @if ($typeDetail->lebar_tanah)
                                <div>
                                    <p class="text-[#93949d] text-sm font-normal">Lebar Tanah</p>
                                    <div class="flex items-center space-x-2">
                                        <img src="{{ asset('catalog/icons/lebartanah.svg') }}" class="w-7 h-7" alt="">
                                        <span class="text-black font-medium">{{ intval($typeDetail->lebar_tanah) }} m</span>
                                    </div>
                                </div>
                            @endif
                            @if ($typeDetail->kontur_tanah)
                                <div>
                                    <p class="text-[#93949d] text-sm font-normal">Kontur Tanah</p>
                                    <div class="flex items-center space-x-2">
                                        <img src="{{ asset('catalog/icons/konturtanah.svg') }}" class="w-7 h-7" alt="">
                                        <span class="text-black font-medium">{{ $typeDetail->kontur_tanah }}</span>
                                    </div>
                                </div>
                            @endif
                            @if ($typeDetail->bentuk_tanah)
                                <div>
                                    <p class="text-[#93949d] text-sm font-normal">Bentuk Tanah</p>
                                    <div class="flex items-center space-x-2">
                                        <img src="{{ asset('catalog/icons/konturtanah.svg') }}" class="w-7 h-7" alt="">
                                        <span class="text-black font-medium">{{ $typeDetail->bentuk_tanah }}</span>
                                    </div>
                                </div>
                            @endif
                            @if ($typeDetail->view_direction)
                                <div>
                                    <p class="text-[#93949d] text-sm font-normal">View</p>
                                    <div class="flex items-center space-x-2">
                                        <img src="{{ asset('catalog/icons/view.svg') }}" class="w-7 h-7" alt="">
                                        <span class="text-black font-medium">{{ $typeDetail->view_direction }}</span>
                                    </div>
                                </div>
                            @endif
                        @endif

                    </div>
                </div>

                <!-- Bagian Fasilitas -->
                @if (collect($facilitiesTransaction ?? [])->count() > 0)
                    <div class="md:ml-8 mt-8 border rounded-xl border-[#eeeef0] p-6">
                        <h5 class="font-poppins font-semibold text-xl text-black">Fasilitas</h5>
                        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4 mt-4">
                            @foreach ($facilitiesTransaction as $facility)
                                @if (!empty($facility->fasilitas?->name))
                                    <div class="flex items-center space-x-2">
                                        @if (!empty($facility->fasilitas?->icon))
                                            <img src="{{ asset('storage/' . $facility->fasilitas->icon) }}" class="w-7 h-7 flex-shrink-0"
                                                alt="{{ $facility->fasilitas->name }}" />
                                        @endif
                                        <span class="text-black font-medium text-sm">{{ $facility->fasilitas->name }}</span>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Bagian Fasad / Denah Lantai -->
                @if (isset($fasadImages) && $fasadImages->count() > 0)
                    <div class="md:ml-8 mt-8 border rounded-xl border-[#eeeef0] p-6">
                        <h5 class="font-poppins font-semibold text-xl text-black">Denah Lantai</h5>
                        <div class="flex gap-4 mt-4 overflow-x-auto pb-2" style="scroll-snap-type: x mandatory;">
                            @foreach ($fasadImages as $idx => $fasad)
                                <div class="flex-shrink-0 fasad-lightbox-item" style="width:280px; scroll-snap-align:start; cursor:pointer;" data-img="{{ $fasad->full_img_path }}" data-idx="{{ $idx }}">
                                    <div class="relative border rounded-xl border-[#eeeef0] overflow-hidden" style="background:#fafafa;">
                                        <img src="{{ $fasad->full_img_path }}" alt="Lantai {{ $idx + 1 }}" class="w-full object-contain" style="height:320px;">
                                        <div style="position:absolute;bottom:12px;left:12px;background:rgba(75,75,75,0.75);color:#fff;padding:6px 14px;border-radius:20px;font-size:13px;font-family:'Poppins',sans-serif;font-weight:500;">
                                            Lantai {{ $idx + 1 }}
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Ringkasan -->
                <div id="section-detail-pembayaran" class="md:ml-8 mt-8 border rounded-xl border-[#eeeef0] p-6">
                    <h5 class="font-poppins font-semibold text-xl text-black mb-8">Detail Pembayaran</h5>

                    <!-- Bagian Ringkasan -->
                    <div class="bg-white rounded-lg p-4 border border-gray-100 mb-8">

                        <div class="flex justify-between items-center mb-4">
                            <h3 class="font-medium text-gray-800">Ringkasan Pembiayaan</h3>
                        </div>

                        <div class="space-y-4">
                            <div class="flex justify-between items-center pb-2 border-gray-100">
                                <div>
                                    <p class="text-sm text-gray-500">Harga Properti</p>
                                </div>
                                <p class="text-green-700 font-bold harga-properti" style="color: #38a169 !important;">
                                    Rp - <!-- Akan diganti dengan hasil perhitungan -->
                                </p>

                            </div>

                            <div class="flex justify-between items-center pb-1 border-gray-100">
                                <div>
                                    <p class="text-sm text-gray-500">Uang Muka (DP)</p>
                                </div>
                                <p class="text-green-700 font-bold dp-value" style="color: #38a169 !important;">
                                    Rp - <!-- Akan diganti dengan hasil perhitungan -->
                                </p>
                            </div>

                            <div class="flex justify-between items-center pb-1 border-gray-100">
                                <div>
                                    <p class="text-sm text-gray-500">Sisa Utang Pokok</p>
                                </div>
                                <p class="text-green-700 font-bold sisa-utang-value"
                                    style="color: #38a169 !important;">
                                    Rp - <!-- Akan diganti dengan hasil perhitungan -->
                                </p>
                            </div>

                            <div class="flex justify-between items-center">
                                <div>
                                    <p class="text-sm text-gray-500">Jangka Waktu KPR</p>
                                </div>
                                <p class="text-green-700 font-bold jangka-waktu-kpr"
                                    style="color: #38a169 !important;">-</p>
                            </div>
                        </div>
                    </div>

                    <!-- Bagian Pembayaran -->
                    <div class="bg-white rounded-lg p-4 border border-gray-100">
                        <h3 class="font-medium text-gray-800 mb-4">Estimasi Angsuran</h3>

                        <div class="space-y-4">
                            <div class="flex justify-between items-start">
                                <div>
                                    <p class="text-sm text-gray-500">Angsuran Periode Fixed</p>
                                    <p class="text-xs font-semibold" style="color: #FF0000 !important;">
                                        <span id="jangka-waktu-bunga"></span>
                                        <span id="bunga-rate"></span>
                                    </p>
                                </div>
                                <div class="text-right">
                                    <p class="text-green-700 font-bold" style="color: #38a169 !important;">
                                        <span id="cicilan-fixed">Rp -</span>
                                        <!-- Tempat untuk menampilkan cicilan fixed -->
                                    </p>
                                </div>
                            </div>


                            <div class="flex justify-between items-start">
                                <div>
                                    <p class="text-sm text-gray-500">Angsuran Periode Floating</p>
                                    <p class="text-xs font-semibold" style="color: #FF0000 !important;">
                                        <span id="floating-jangka-waktu"></span>
                                        <span id="floating-bunga"></span>
                                    </p>
                                </div>
                                <div class="text-right">
                                    <p class="text-green-700 font-bold" style="color: #38a169 !important;">
                                        <span id="cicilan-floating">Rp -</span>
                                        <!-- Tempat untuk menampilkan cicilan fixed -->
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Simulasi Angsuran Bulanan -->
                <div class="md:ml-8 mt-8 border rounded-xl border-[#eeeef0] p-4 md:p-6">
                    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 mb-6" style="position:relative;z-index:30;">
                        <div>
                            <h5 class="font-poppins font-semibold text-lg md:text-xl text-black">Angsuran Bulanan</h5>
                            <span style="color:red;font-size:11px;">*Perhitungan ini bersifat estimasi</span>
                        </div>
                        <div class="relative">
                            <!-- Dropdown Button -->
                            <button id="dropdownTahun"
                                class="font-poppins inline-flex items-center text-sm rounded-xl border border-gray-200 bg-white focus:outline-none" style="min-width:140px; padding:0; overflow:hidden;">
                                <span style="background:#3a7d44;color:#fff;padding:8px 14px;font-size:13px;font-weight:600;border-radius:10px 0 0 10px;">Tahun</span>
                                <span id="dropdownTextTahun" class="font-medium text-black" style="font-size:14px;padding:8px 10px;">Pilih</span>
                                <svg id="dropdownIkonTahun"
                                    class="w-4 h-4 transform transition-transform duration-300"
                                    style="margin-left:auto; margin-right:10px;"
                                    xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>

                            <!-- Dropdown Menu -->
                            <ul id="dropdownMenuTahun"
                                class="absolute right-0 mt-2 w-full bg-white border border-gray-200 rounded-lg shadow-xl opacity-0 invisible transition-opacity duration-300 max-h-60 overflow-y-auto" style="z-index:50;">
                                <!-- Options will be dynamically generated here -->
                            </ul>
                        </div>
                    </div>

                    <!-- Table with card styling -->
                    <div class="rounded-xl border border-[#eeeef0]" style="max-height:480px; overflow:auto;">
                        <table style="min-width:600px; width:100%; font-size:13px; text-align:left; color:#374151; font-family:'Poppins',sans-serif;">
                            <thead style="background:#3a7d44; color:#fff; position:sticky; top:0; z-index:2;">
                                <tr>
                                    <th style="padding:10px 12px; font-weight:500; text-align:center;">Bulan</th>
                                    <th style="padding:10px 12px; font-weight:500;">Angsuran Bulanan</th>
                                    <th style="padding:10px 12px; font-weight:500;">Angsuran Bunga</th>
                                    <th style="padding:10px 12px; font-weight:500;">Angsuran Pokok</th>
                                    <th style="padding:10px 12px; font-weight:500;">Sisa Pokok</th>
                                </tr>
                            </thead>
                            <tbody id="angsuran-table-body" style="background:#fff;">
                                <!-- Rows will be dynamically generated here by JavaScript -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Bagian Kanan (Google Maps) -->
            <div class="w-full md:w-1/3 flex flex-col justify-start space-y-6 mt-6 md:mt-0">

                <!-- Google Maps Embed -->
                @if ($productInformationDetail?->map_embed_code)
                    @php $mapCode = $productInformationDetail->map_embed_code; @endphp
                    <div class="w-full">
                        <div class="map-card-wrapper">
                            @if (str_contains($mapCode, '<iframe'))
                                {!! $mapCode !!}
                            @else
                                <iframe src="https://maps.google.com/maps?q={{ $mapCode }}&output=embed"
                                    width="100%" height="100%" style="border:0;"
                                    allowfullscreen="" loading="lazy"
                                    referrerpolicy="no-referrer-when-downgrade"></iframe>
                            @endif
                        </div>
                    </div>
                @endif

                <!-- Kalkulator KPR (Vertically Aligned Below Map) -->
                <div id="kpr-calculator"
                    class="w-full mt-6 bg-white border rounded-lg shadow-lg p-4">

                    <!-- Header -->
                    <div class="mb-6">
                        <h2 class="text-xl font-semibold text-black font-['Poppins'] leading-7">
                            Simulasi KPR
                        </h2>
                        <p class="text-zinc-400 text-base font-normal font-['Poppins'] leading-relaxed mt-1 mr-4">
                            Perhitungan estimasi angsuran KPR
                        </p>
                    </div>

                    <!-- Harga -->
                    <div class="mb-6 mt-4">
                        <label class="text-black font-medium font-poppins mb-2 block" for="proyek">Harga</label>
                        <div class="relative border border-black rounded-md">
                            <!-- Span for Ikon and Background -->
                            <span class="absolute inset-y-0 left-0 flex items-center">
                                <span
                                    class="text-white font-semibold absolute inset-y-0 left-0 flex items-center px-2 py-2 bg-cari rounded-l-md">Rp</span>
                            </span>

                            <!-- Input Field with Ikon on the Left -->
                            <input type="text" id="harga" name="harga" disabled
                                value="{{ $product->price ? number_format((int) str_replace(['.', ',00'], '', $product->price->formatted_price), 0, ',', '.') : '-' }}"
                                class="w-full h-10 pl-10 pr-3 py-2 rounded-md border-none text-black font-normal font-poppins 
                   bg-gray-200 disabled:bg-gray-300 disabled:text-gray-800 
                   focus:outline-none focus:ring-2 focus:ring-emerald-500" />
                        </div>
                    </div>


                    <!-- Uang Muka (DP) -->
                    <div class="mb-6 mt-4">
                        <div class="text-black text-base font-medium font-['Poppins'] mb-2">Uang Muka (DP)</div>

                        <!-- Hidden input untuk nilai murni -->
                        <input type="hidden" id="harga-murni"
                            value="{{ $product->price ? str_replace('.', '', $product->price->formatted_price) : '0' }}">
                        <!-- Input DP dan Persen -->
                        <div class="flex items-center gap-2 mb-2">
                            <!-- Kolom nilai dalam Rupiah -->
                            <div class="relative flex-1 min-w-0">
                                <div class="absolute inset-y-0 left-0 flex items-center">
                                    <span
                                        class="text-white font-semibold absolute inset-y-0 left-0 flex items-center px-2 py-2 bg-cari rounded-l-md">Rp</span>
                                </div>
                                <input id="input-rp" type="text" value="0"
                                    class="w-full h-10 pl-10 pr-3 py-2 rounded border border-black 
                bg-white 
                text-stone-700 
                text-base font-normal font-['Poppins'] focus:outline-none focus:ring-2 focus:ring-emerald-500" />
                            </div>

                            <!-- Kolom persen -->
                            <div class="relative w-24">
                                <input id="input-percentage" type="text" min="{{ $kprConfig['dp']['min'] }}" max="{{ $kprConfig['dp']['max'] }}"
                                    value="{{ $kprConfig['dp']['default'] }}"
                                    class="w-full h-10 pl-3 pr-10 rounded border border-black 
                bg-white 
                text-black 
                text-base font-normal font-['Poppins'] focus:outline-none focus:ring-2 focus:ring-emerald-500" />
                                <div class="absolute inset-y-0 right-0 flex items-center">
                                    <!-- Ganti span dengan gambar -->
                                    <img src="{{ asset('catalog/img/test.png') }}" alt="Simbol Persentase"
                                        class="w-10 h-full object-contain">
                                </div>
                            </div>
                        </div>

                        <!-- Slider DP -->
                        <div class="relative mt-2">
                            <input id="range-slider" type="range" min="{{ $kprConfig['dp']['min'] }}" max="{{ $kprConfig['dp']['max'] }}" value="{{ $kprConfig['dp']['default'] }}"
                                class="w-full h-2 bg-emerald-100 rounded-lg appearance-none cursor-pointer slider" />
                            <div class="flex justify-between text-stone-300 text-sm mt-1">
                                <span>{{ $kprConfig['dp']['min'] }}%</span>
                                <span>{{ $kprConfig['dp']['max'] }}%</span>
                            </div>
                        </div>
                        <div id="dp-hint" class="d-none mt-2 text-sm text-red-500 font-medium"></div>
                    </div>

                    <!-- Jangka Waktu KPR -->
                    <div class="mb-6 mt-4">
                        <div class="text-black text-base font-medium font-['Poppins'] mb-2">Jangka Waktu KPR</div>

                        <!-- Kolom persen -->
                        <div class="flex items-center gap-2 mb-2">
                            <div class="relative w-full">
                                <input id="input-kpr-duration" type="number" min="{{ $kprConfig['jangkaWaktu']['min'] }}" max="{{ $kprConfig['jangkaWaktu']['max'] }}"
                                    value="{{ $kprConfig['jangkaWaktu']['default'] }}"
                                    class="w-full h-10 pl-3 pr-12 rounded border border-black 
                bg-white text-black text-base font-normal font-['Poppins'] focus:outline-none focus:ring-2 focus:ring-emerald-500" />

                                <!-- Gambar dengan penataan yang benar -->
                                <div class="absolute inset-y-0 right-0 flex items-center">
                                    <img src="{{ asset('catalog/img/tahun.png') }}" alt="Simbol Persentase"
                                        class="h-full object-contain">
                                </div>
                            </div>
                        </div>

                        <!-- Slider -->
                        <div class="relative mt-2">
                            <input id="range-slider-kpr" type="range" min="{{ $kprConfig['jangkaWaktu']['min'] }}" max="{{ $kprConfig['jangkaWaktu']['max'] }}"
                                value="{{ $kprConfig['jangkaWaktu']['default'] }}"
                                class="w-full h-2 bg-[#448352] rounded-lg appearance-none cursor-pointer slider" />
                            <div class="flex justify-between text-stone-300 text-sm mt-1">
                                <span>{{ $kprConfig['jangkaWaktu']['min'] }} Tahun</span>
                                <span>{{ $kprConfig['jangkaWaktu']['max'] }} Tahun</span>
                            </div>
                        </div>
                    </div>


                    <!-- Periode Bunga Tetap -->
                    <div class="mb-6 mt-4">
                        <div class="text-black text-base font-medium font-['Poppins'] mb-2">Periode Bunga Tetap</div>

                        <div class="flex items-center gap-2 mb-2">
                            <div class="relative w-full">
                                <input id="input-kredit-fixed-duration" type="number" min="{{ $kprConfig['periodeBunga']['min'] }}" max="{{ $kprConfig['periodeBunga']['max'] }}"
                                    value="{{ $kprConfig['periodeBunga']['default'] }}"
                                    class="w-full h-10 pl-3 pr-12 rounded border border-black 
                bg-white text-black text-base font-normal font-['Poppins'] focus:outline-none focus:ring-2 focus:ring-emerald-500" />
                                <div class="absolute inset-y-0 right-0 flex items-center">
                                    <img src="{{ asset('catalog/img/tahun.png') }}" alt="Tahun"
                                        class="h-full object-contain">
                                </div>
                            </div>
                        </div>

                        <!-- Slider -->
                        <div class="relative mt-2">
                            <input id="range-slider-fixed-duration" type="range" min="{{ $kprConfig['periodeBunga']['min'] }}" max="{{ $kprConfig['periodeBunga']['max'] }}"
                                value="{{ $kprConfig['periodeBunga']['default'] }}"
                                class="w-full h-2 bg-[#448352] rounded-lg appearance-none cursor-pointer slider" />
                            <div class="flex justify-between text-stone-300 text-sm mt-1">
                                <span>{{ $kprConfig['periodeBunga']['min'] }} Tahun</span>
                                <span>{{ $kprConfig['periodeBunga']['max'] }} Tahun</span>
                            </div>
                        </div>
                    </div>

                    <!-- Suku Bunga Tetap -->
                    <div class="mb-6 mt-4">
                        <div class="text-black text-base font-medium font-['Poppins'] mb-2">Suku Bunga Tetap</div>

                        <!-- Kolom persen -->
                        <div class="flex items-center gap-2 mb-2">
                            <div class="relative w-full">
                                <input id="input-percentage-fixed-rate" type="number" min="{{ $kprConfig['sukuBungaTetap']['min'] }}" max="{{ $kprConfig['sukuBungaTetap']['max'] }}"
                                    step="{{ $kprConfig['sukuBungaTetap']['step'] }}" value="{{ $kprConfig['sukuBungaTetap']['default'] }}"
                                    class="w-full h-10 pl-3 pr-10 rounded border border-black 
                bg-white text-black text-base font-normal font-['Poppins'] focus:outline-none focus:ring-2 focus:ring-emerald-500" />
                                <div class="absolute inset-y-0 right-0 flex items-center">
                                    <img src="{{ asset('catalog/img/test.png') }}" alt="Simbol Persentase"
                                        class="w-10 h-full object-contain">
                                </div>
                            </div>
                        </div>

                        <!-- Slider -->
                        <div class="relative mt-2">
                            <input id="range-slider-fixed-rate" type="range" min="{{ $kprConfig['sukuBungaTetap']['min'] }}" max="{{ $kprConfig['sukuBungaTetap']['max'] }}"
                                value="{{ $kprConfig['sukuBungaTetap']['default'] }}"
                                class="w-full h-2 bg-[#448352] rounded-lg appearance-none cursor-pointer slider" />
                            <div class="flex justify-between text-stone-300 text-sm mt-1">
                                <span>{{ $kprConfig['sukuBungaTetap']['min'] }}%</span>
                                <span>{{ $kprConfig['sukuBungaTetap']['max'] }}%</span>
                            </div>
                        </div>
                    </div>


                    <!-- Suku Bunga Floating -->
                    <div class="mb-6 mt-4">
                        <div class="text-black text-base font-medium font-['Poppins'] mb-2">Suku Bunga Floating</div>

                        <!-- Kolom persen -->
                        <div class="flex items-center gap-2 mb-2">
                            <div class="relative w-full">
                                <input id="input-percentage-floating-rate" type="number" min="{{ $kprConfig['sukuBungaFloating']['min'] }}"
                                    max="{{ $kprConfig['sukuBungaFloating']['max'] }}" step="{{ $kprConfig['sukuBungaFloating']['step'] }}" value="{{ $kprConfig['sukuBungaFloating']['default'] }}"
                                    class="w-full h-10 pl-3 pr-10 rounded border border-black 
                bg-white text-black text-base font-normal font-['Poppins'] focus:outline-none focus:ring-2 focus:ring-emerald-500" />
                                <div class="absolute inset-y-0 right-0 flex items-center">
                                    <img src="{{ asset('catalog/img/test.png') }}" alt="Simbol Persentase"
                                        class="w-10 h-full object-contain">
                                </div>
                            </div>
                        </div>

                        <!-- Slider -->
                        <div class="relative mt-2">
                            <input id="range-slider-floating-rate" type="range" min="{{ $kprConfig['sukuBungaFloating']['min'] }}" max="{{ $kprConfig['sukuBungaFloating']['max'] }}"
                                value="{{ $kprConfig['sukuBungaFloating']['default'] }}"
                                class="w-full h-2 bg-[#448352] rounded-lg appearance-none cursor-pointer slider" />
                            <div class="flex justify-between text-stone-300 text-sm mt-1">
                                <span>{{ $kprConfig['sukuBungaFloating']['min'] }}%</span>
                                <span>{{ $kprConfig['sukuBungaFloating']['max'] }}%</span>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6">
                        <!-- Hitung Button -->
                        @if ($product->price != null)
                            <button id="generate-button"
                                class="w-full h-10 text-white rounded shadow-lg hover:bg-emerald-800 transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-emerald-500 font-poppins flex items-center justify-center">
                                <span class="text-base font-medium leading-relaxed">
                                    Hitung
                                </span>
                            </button>
                        @else
                            <button disabled
                                class="w-full h-10 text-black font-bold bg-gray-300 rounded shadow-lg cursor-not-allowed font-poppins flex items-center justify-center">
                                <span class="text-2xl font-bold">
                                    -
                                </span>
                            </button>
                        @endif
                    </div>

                </div>
            </div>
        </div>
    </section>


    @include('catalog.components.footer')

    <script src="https://cdn.jsdelivr.net/npm/flowbite@2.5.2/dist/flowbite.min.js"></script>
    <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
    <script>
        // Initialize Swiper for the main image - smooth autoplay with nav
        const mainSwiper = new Swiper(".main-slider", {
            loop: true,
            effect: 'fade',
            fadeEffect: { crossFade: true },
            speed: 800,
            autoplay: {
                delay: 4000,
                disableOnInteraction: false,
            },
            allowTouchMove: true,
            grabCursor: true,
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
        });

        // Thumbnail swiper - no loop, stops at edges, does NOT auto-slide
        const thumbnailSwiper = new Swiper(".swiper-thumbnails", {
            slidesPerView: 5,
            spaceBetween: 10,
            slideToClickedSlide: false,
            allowTouchMove: true,
            watchOverflow: true,
        });

        // Click thumbnail to change main image only (thumbnail stays in place)
        const thumbnails = document.querySelectorAll(".swiper-thumbnails img");
        thumbnails.forEach((thumbnail, index) => {
            thumbnail.addEventListener("click", () => {
                mainSwiper.slideToLoop(index);
            });
        });

        // Initialize Lightbox for main slider and fasad images
        // Will be handled by custom lightbox below
    </script>

    <script>
        const kprConfig = @json($kprConfig);
        const inputRange = document.getElementById('range-slider');
        const inputRp = document.getElementById('input-rp');
        const inputPercentage = document.getElementById('input-percentage');
        const hargaInput = document.getElementById('harga'); // tampil ke user
        const hargaMurniInput = document.getElementById('harga-murni'); // dipakai hitung

        const formatCurrency = (value) =>
            new Intl.NumberFormat('id-ID').format(value);

        function getHarga() {
            return parseInt(hargaMurniInput.value) || 0;
        }

        function calculateDP(persen, harga) {
            return Math.round((persen / 100) * harga);
        }

        function updateDPDisplay(persen) {
            const harga = getHarga();
            const nominal = calculateDP(persen, harga);
            inputRp.value = formatCurrency(nominal);
        }

        function updateFromSlider() {
            const persen = parseInt(inputRange.value) || 0;
            inputPercentage.value = persen;
            updateDPDisplay(persen);
        }

        function updateFromInputPercentage() {
            let persen = parseInt(inputPercentage.value) || 0;
            if (persen < kprConfig.dp.min) persen = kprConfig.dp.min;
            if (persen > kprConfig.dp.max) persen = kprConfig.dp.max;
            inputPercentage.value = persen;
            inputRange.value = persen;
            updateDPDisplay(persen);
        }

        // Kalau user mengubah harga secara manual (opsional)
        hargaInput.addEventListener('input', () => {
            const cleaned = hargaInput.value.replace(/[^\d]/g, '');
            const numeric = parseInt(cleaned) || 0;
            hargaMurniInput.value = numeric;
            hargaInput.value = formatCurrency(numeric);
            updateFromInputPercentage();
        });

        // Cegah input huruf pada field persentase DP
        inputPercentage.addEventListener('keypress', function(e) {
            if (!/[\d]/.test(e.key)) {
                e.preventDefault();
            }
        });

        // Cegah input huruf pada field nominal DP (hanya angka & separator)
        inputRp.addEventListener('keypress', function(e) {
            if (!/[\d]/.test(e.key)) {
                e.preventDefault();
            }
        });

        // Sanitasi paste pada field persentase
        inputPercentage.addEventListener('paste', function(e) {
            e.preventDefault();
            const text = (e.clipboardData || window.clipboardData).getData('text');
            const numeric = text.replace(/[^\d]/g, '');
            document.execCommand('insertText', false, numeric);
        });

        // Sanitasi paste pada field nominal DP
        inputRp.addEventListener('paste', function(e) {
            e.preventDefault();
            const text = (e.clipboardData || window.clipboardData).getData('text');
            const numeric = text.replace(/[^\d]/g, '');
            document.execCommand('insertText', false, numeric);
        });

        // Update persentase & slider saat nominal DP diketik langsung (tanpa clamp, biar user bisa bebas ketik)
        inputRp.addEventListener('input', function() {
            const numeric = parseInt(this.value.replace(/[^\d]/g, '')) || 0;
            const harga = getHarga();
            let persen = harga > 0 ? Math.round((numeric / harga) * 100) : 0;

            if (persen > kprConfig.dp.max) persen = kprConfig.dp.max;

            inputPercentage.value = persen;
            inputRange.value = persen;

            // Format tampilan tanpa mengubah nominal yang sedang diketik
            if (numeric > 0) {
                this.value = formatCurrency(numeric);
            }
        });

        // Enforce min-max saat field kehilangan fokus
        inputPercentage.addEventListener('blur', function() {
            let persen = parseInt(this.value) || 0;
            if (persen < kprConfig.dp.min) persen = kprConfig.dp.min;
            if (persen > kprConfig.dp.max) persen = kprConfig.dp.max;
            this.value = persen;
            inputRange.value = persen;
            updateDPDisplay(persen);
        });

        inputRp.addEventListener('blur', function() {
            const numeric = parseInt(this.value.replace(/[^\d]/g, '')) || 0;
            const harga = getHarga();
            let persen = harga > 0 ? Math.round((numeric / harga) * 100) : 0;
            let clamped = false;
            if (persen < kprConfig.dp.min) { persen = kprConfig.dp.min; clamped = true; }
            if (persen > kprConfig.dp.max) { persen = kprConfig.dp.max; clamped = true; }
            const clampedNominal = calculateDP(persen, harga);
            this.value = formatCurrency(clampedNominal);
            inputPercentage.value = persen;
            inputRange.value = persen;

            if (clamped) {
                const minNominal = calculateDP(kprConfig.dp.min, harga);
                const maxNominal = calculateDP(kprConfig.dp.max, harga);
                this.classList.add('ring-2', 'ring-red-400');
                setTimeout(() => this.classList.remove('ring-2', 'ring-red-400'), 1500);
                const hint = document.getElementById('dp-hint');
                if (hint) {
                    hint.textContent = 'DP minimal ' + kprConfig.dp.min + '% (Rp ' + formatCurrency(minNominal) + '), maksimal ' + kprConfig.dp.max + '% (Rp ' + formatCurrency(maxNominal) + ')';
                    hint.classList.remove('d-none');
                    setTimeout(() => hint.classList.add('d-none'), 3000);
                }
            }
        });

        inputRange.addEventListener('input', updateFromSlider);
        inputPercentage.addEventListener('input', updateFromInputPercentage);

        // Inisialisasi awal
        updateFromSlider();
    </script>

    <!-- Fixed Rate -->
    <script>
        // Ambil elemen slider dan input untuk Fixed Rate
        const sliderFixedRate = document.getElementById("range-slider-fixed-rate");
        const inputFixedRate = document.getElementById("input-percentage-fixed-rate");

        // Update input value saat slider digeser
        sliderFixedRate.addEventListener("input", function() {
            inputFixedRate.value = sliderFixedRate.value; // Update input dengan nilai slider
        });

        // Update slider saat input value diganti
        inputFixedRate.addEventListener("input", function() {
            let value = parseFloat(inputFixedRate.value); // Ambil nilai dari input
            // Batasi nilai agar sesuai dengan rentang slider
            if (value < kprConfig.sukuBungaTetap.min) value = kprConfig.sukuBungaTetap.min;
            if (value > kprConfig.sukuBungaTetap.max) value = kprConfig.sukuBungaTetap.max;
            inputFixedRate.value = value; // Update nilai input
            sliderFixedRate.value = value; // Update slider dengan nilai input
        });
    </script>

    <!-- Periode Bunga Tetap -->
    <script>
        // Ambil elemen-elemen terkait
        const sliderKpr = document.getElementById("range-slider-kpr");
        const inputKpr = document.getElementById("input-kpr-duration");
        const inputKreditFixed = document.getElementById("input-kredit-fixed-duration");
        const sliderKreditFixed = document.getElementById("range-slider-fixed-duration");

        // Fungsi untuk memperbarui max slider berdasarkan nilai Jangka Waktu KPR
        function updateKreditFixedOptions(jangkaWaktuKpr) {
            const maxDuration = (jangkaWaktuKpr >= kprConfig.periodeBunga.max + 1) ? kprConfig.periodeBunga.max : Math.max(kprConfig.periodeBunga.min, jangkaWaktuKpr - 2);
            sliderKreditFixed.max = maxDuration;
            inputKreditFixed.max = maxDuration;
            if (parseInt(inputKreditFixed.value) > maxDuration) {
                inputKreditFixed.value = maxDuration;
                sliderKreditFixed.value = maxDuration;
            }
        }

        // Sync slider fixed duration with input
        sliderKreditFixed.addEventListener("input", function() {
            inputKreditFixed.value = sliderKreditFixed.value;
        });

        // Clamp input value saat user ketik langsung
        inputKreditFixed.addEventListener("input", function() {
            let value = parseInt(inputKreditFixed.value);
            if (isNaN(value)) return;
            let maxVal = parseInt(sliderKreditFixed.max);
            if (value < kprConfig.periodeBunga.min) value = kprConfig.periodeBunga.min;
            if (value > maxVal) value = maxVal;
            inputKreditFixed.value = value;
            sliderKreditFixed.value = value;
        });

        // Update input dan slider saat slider Jangka Waktu KPR digeser
        sliderKpr.addEventListener("input", function() {
            inputKpr.value = sliderKpr.value;
            updateKreditFixedOptions(parseInt(sliderKpr.value));
        });

        // Update slider dan max saat input Jangka Waktu KPR diganti
        inputKpr.addEventListener("input", function() {
            let value = parseInt(inputKpr.value);
            if (value < kprConfig.jangkaWaktu.min) value = kprConfig.jangkaWaktu.min;
            if (value > kprConfig.jangkaWaktu.max) value = kprConfig.jangkaWaktu.max;
            inputKpr.value = value;
            sliderKpr.value = value;
            updateKreditFixedOptions(value);
        });

        // Inisialisasi awal
        updateKreditFixedOptions(parseInt(inputKpr.value));
    </script>

    <!-- Floating Rate -->
    <script>
        // Ambil elemen slider dan input untuk Floating Rate
        const sliderFloatingRate = document.getElementById("range-slider-floating-rate");
        const inputFloatingRate = document.getElementById("input-percentage-floating-rate");

        // Set nilai default saat halaman dimuat
        sliderFloatingRate.value = kprConfig.sukuBungaFloating.default; // Set nilai slider default
        inputFloatingRate.value = kprConfig.sukuBungaFloating.default; // Set nilai input default

        // Update input value saat slider digeser
        sliderFloatingRate.addEventListener("input", function() {
            inputFloatingRate.value = sliderFloatingRate.value; // Update input dengan nilai slider
        });

        // Update slider saat input value diganti
        inputFloatingRate.addEventListener("input", function() {
            let value = parseFloat(inputFloatingRate.value); // Ambil nilai dari input
            // Batasi nilai agar sesuai dengan rentang slider
            if (value < kprConfig.sukuBungaFloating.min) value = kprConfig.sukuBungaFloating.min;
            if (value > kprConfig.sukuBungaFloating.max) value = kprConfig.sukuBungaFloating.max;
            inputFloatingRate.value = value; // Update nilai input
            sliderFloatingRate.value = value; // Update slider dengan nilai input
        });
    </script>

    <!-- Jangka Waktu -->
    <script>
        // Ambil elemen slider dan input untuk Jangka Waktu KPR
        const sliderKpr = document.getElementById("range-slider-kpr");
        const inputKpr = document.getElementById("input-kpr-duration");

        // Set nilai awal
        sliderKpr.value = kprConfig.jangkaWaktu.default;
        inputKpr.value = kprConfig.jangkaWaktu.default;

        // Update input value saat slider digeser
        sliderKpr.addEventListener("input", function() {
            inputKpr.value = sliderKpr.value; // Update input dengan nilai slider
        });

        // Update slider saat input value diganti
        inputKpr.addEventListener("input", function() {
            let value = parseFloat(inputKpr.value); // Ambil nilai dari input
            // Batasi nilai agar sesuai dengan rentang slider
            if (value < kprConfig.jangkaWaktu.min) value = kprConfig.jangkaWaktu.min;
            if (value > kprConfig.jangkaWaktu.max) value = kprConfig.jangkaWaktu.max;
            inputKpr.value = value; // Update nilai input
            sliderKpr.value = value; // Update slider dengan nilai input
        });
    </script>

    <script>
        document.getElementById('generate-button').addEventListener('click', function() {
            // Ambil nilai harga properti
            const hargaProperti = parseFloat(document.getElementById('harga').value.replace(/[.,]/g, ''));

            // Format Harga Properti ke format ribuan
            document.querySelector('.harga-properti').textContent = `Rp ${hargaProperti.toLocaleString('id-ID')}`;
        });
    </script>

    <script>
        // Fungsi untuk format IDR (Rupiah)
        function formatIDR(value) {
            return value.toLocaleString('id-ID', {
                style: 'currency',
                currency: 'IDR'
            });
        }

        document.getElementById('generate-button').addEventListener('click', function() {
            // Ambil nilai harga properti dari hidden input yang berisi harga murni
            const hargaMurni = document.getElementById('harga-murni')
                .value; // Ini adalah harga murni yang disimpan dalam hidden input

            // Konversi harga menjadi angka (float)
            const hargaProperti = parseFloat(hargaMurni);

            // Ambil nilai persen DP dari slider atau input
            const persenDP = parseFloat(document.getElementById('input-percentage').value);

            // Validasi input
            if (isNaN(hargaProperti) || isNaN(persenDP) || persenDP < kprConfig.dp.min || persenDP > kprConfig.dp.max) {
                alert(`Masukkan angka yang valid untuk harga dan DP. Minimal DP ${kprConfig.dp.min}%.`);
                return; // Berhenti jika ada input yang tidak valid
            }

            // Hitung uang muka (DP)
            const uangMuka = hargaProperti * (persenDP / 100);

            // Format uang muka menjadi format rupiah
            const formatUangMuka = uangMuka.toLocaleString('id-ID');

            // Tampilkan hasil uang muka di elemen dp-value
            document.querySelector('.dp-value').textContent = `Rp ${formatUangMuka}`;

            // Menghitung Uang Muka (DP) dan Sisa Utang Pokok
            const sisaUtang = hargaProperti - uangMuka;

            // Format sisa utang menjadi format ribuan
            const formatSisaUtang = sisaUtang.toLocaleString('id-ID');

            // Update nilai Uang Muka (DP) dan Sisa Utang Pokok
            document.querySelector('.dp-value').textContent = `Rp ${formatUangMuka}`;
            document.querySelector('.sisa-utang-value').textContent = `Rp ${formatSisaUtang}`;

            // Convert to IDR format
            let uangMukaFormatted = formatIDR(uangMuka); // Uang Muka in IDR
            let sisaUtangFormatted = formatIDR(sisaUtang); // Sisa Utang in IDR
        });
    </script>

    <script>
        document.getElementById('generate-button').addEventListener('click', function() {
            // Ambil nilai jangka waktu kredit (dalam tahun)
            const masaKreditFixed = parseInt(document.getElementById('input-kpr-duration').value);

            // Update elemen Jangka Waktu KPR dengan nilai yang sudah dihitung
            const jangkaWaktuKPRElement = document.querySelector('.jangka-waktu-kpr');
            jangkaWaktuKPRElement.textContent = `${masaKreditFixed} Tahun`;
        });
    </script>

    <script>
        document.getElementById('generate-button').addEventListener('click', function() {
            const masaKreditFixed = document.getElementById('input-kredit-fixed-duration').value;
            const bungaFixed = document.getElementById('input-percentage-fixed-rate').value;
            // Update elemen jangka-waktu-bunga dan bunga-rate dengan nilai yang diambil
            document.getElementById('jangka-waktu-bunga').textContent = `${masaKreditFixed.toLocaleString()} Tahun`;
            document.getElementById('bunga-rate').textContent = `(${bungaFixed.toLocaleString()}% Bunga)`;
        });
    </script>

    <script>
        document.getElementById('generate-button').addEventListener('click', function() {
            // Mengambil nilai dari input
            const jangkaWaktuKPR = document.getElementById('input-kpr-duration').value; // Jangka waktu KPR
            const masaKreditFixed = document.getElementById('input-kredit-fixed-duration')
                .value; // Masa kredit fixed
            const bungaFloating = document.getElementById('input-percentage-floating-rate')
                .value; // Suku bunga floating

            // Menghitung tahunnya
            const tahunnya = jangkaWaktuKPR - masaKreditFixed;

            // Update elemen dengan id baru
            document.getElementById('floating-jangka-waktu').textContent = `${tahunnya.toLocaleString()} Tahun`;
            document.getElementById('floating-bunga').textContent = `(${bungaFloating.toLocaleString()}% Bunga)`;
        });
    </script>

    <script>
        document.getElementById('generate-button').addEventListener('click', function() {
            const formatRupiah = (val) => `Rp ${val.toLocaleString('id-ID')}`;

            // Ambil harga dan DP
            const harga = parseFloat(document.getElementById('harga').value.replace(/[.,]/g, ''));
            const persenDP = parseFloat(document.getElementById('input-percentage').value || 10);
            const dp = harga * (persenDP / 100);
            const pokok = harga - dp;

            // FIXED
            const fixedDurasiTeks = document.getElementById('jangka-waktu-bunga').textContent; // "5 Tahun"
            const fixedBungaTeks = document.getElementById('bunga-rate').textContent; // "(4% Bunga)"

            // Ekstrak tahun dari teks dan konversi ke bulan
            const tahunFixed = parseInt(fixedDurasiTeks.match(/\d+/)[0]);
            const bulanFixed = tahunFixed * 12; // Mengalikan tahun dengan 12 untuk konversi ke bulan

            const bungaFixed = parseFloat(fixedBungaTeks.match(/[\d.]+/)[0]) / 100;
            const iFixed = bungaFixed / 12; // Suku bunga per bulan

            // Ambil jangka waktu KPR (dalam tahun) dan konversikan ke bulan (nTotal)
            const jangkaWaktuKpr = parseInt(document.getElementById('input-kpr-duration')
                .value); // Jangka waktu KPR
            const nTotal = jangkaWaktuKpr * 12; // Mengalikan tahun dengan 12 untuk konversi ke bulan

            // Perhitungan angsuran tetap (menggunakan formula PMT)
            const angsuranFixed = (iFixed * pokok) / (1 - Math.pow(1 + iFixed, -nTotal));
            document.getElementById('cicilan-fixed').textContent = formatRupiah(Math.round(angsuranFixed));

            // FLOATING
            const floatingDurasiTeks = document.getElementById('floating-jangka-waktu').textContent; // "10 Tahun"
            const floatingBungaTeks = document.getElementById('floating-bunga').textContent; // "(11% Bunga)"

            // Ekstrak tahun dari teks dan konversi ke bulan
            const tahunFloating = parseInt(floatingDurasiTeks.match(/\d+/)[0]);
            const bulanFloating = tahunFloating * 12; // Mengalikan tahun dengan 12 untuk konversi ke bulan

            const bungaFloating = parseFloat(floatingBungaTeks.match(/[\d.]+/)[0]) / 100;
            const iFloating = bungaFloating / 12; // Suku bunga per bulan

            // Menghitung total cicilan fixed yang sudah dibayar selama periode fixed
            const totalCicilanFixed = angsuranFixed * bulanFixed;

            // Hitung sisa pokok setelah masa fixed selesai (outstanding balance)
            const sisaPokokFloating = pokok * Math.pow(1 + iFixed, bulanFixed) - angsuranFixed * (Math.pow(1 +
                iFixed, bulanFixed) - 1) / iFixed;

            // Perhitungan angsuran floating (menggunakan formula PMT dengan sisa pokok dan bunga floating)
            const angsuranFloating = (iFloating * sisaPokokFloating) / (1 - Math.pow(1 + iFloating, -
                bulanFloating));
            const floatingSpan = document.getElementById('cicilan-floating');
            if (floatingSpan) {
                floatingSpan.textContent = formatRupiah(Math.round(angsuranFloating));
            }
        });
    </script>

    <script>
        document.getElementById('generate-button').addEventListener('click', function() {
            const formatRupiah = (val) => `Rp ${val.toLocaleString('id-ID')}`;

            // Ambil harga dan DP
            const harga = parseFloat(document.getElementById('harga').value.replace(/[.,]/g, ''));
            const persenDP = parseFloat(document.getElementById('input-percentage').value || 10);
            const dp = harga * (persenDP / 100);
            const pokok = harga - dp;

            // FIXED
            const fixedDurasiTeks = document.getElementById('jangka-waktu-bunga').textContent; // "5 Tahun"
            const fixedBungaTeks = document.getElementById('bunga-rate').textContent; // "(4% Bunga)"

            // Ekstrak tahun dari teks dan konversi ke bulan
            const tahunFixed = parseInt(fixedDurasiTeks.match(/\d+/)[0]);
            const bulanFixed = tahunFixed * 12; // Mengalikan tahun dengan 12 untuk konversi ke bulan
            const bungaFixed = parseFloat(fixedBungaTeks.match(/[\d.]+/)[0]) / 100;
            const iFixed = bungaFixed / 12; // Suku bunga per bulan

            // Ambil jangka waktu KPR (dalam tahun) dan konversikan ke bulan (nTotal)
            const jangkaWaktuKpr = parseInt(document.getElementById('input-kpr-duration')
                .value); // Jangka waktu KPR
            const nTotal = jangkaWaktuKpr * 12; // Mengalikan tahun dengan 12 untuk konversi ke bulan

            // Perhitungan angsuran tetap (menggunakan formula PMT)
            const angsuranFixed = (iFixed * pokok) / (1 - Math.pow(1 + iFixed, -nTotal));
            document.getElementById('cicilan-fixed').textContent = formatRupiah(Math.round(angsuranFixed));

            // Tabel Pembayaran Angsuran Bulanan
            const tableBody = document.getElementById('angsuran-table-body');
            let sisaPokok = pokok;

            for (let bulan = 1; bulan <= bulanFixed; bulan++) {
                // Hitung angsuran bunga
                const angsuranBunga = sisaPokok * bungaFixed / 12; // Sisa utang * suku bunga bulanan

                // Hitung angsuran pokok
                const angsuranPokok = angsuranFixed - angsuranBunga;

                // Hitung sisa pokok
                sisaPokok -= angsuranPokok;

                // Buat baris tabel untuk bulan ini
                const row = document.createElement('tr');
                const isEven = (bulan - 1) % 2 === 0;
                row.style.background = isEven ? '#ffffff' : '#f9fdfb';
                row.style.borderBottom = '1px solid #eef2f0';

                row.innerHTML = `
                <td class="px-4 py-3 text-center font-medium">${bulan}</td>
                <td class="px-4 py-3">${formatRupiah(Math.round(angsuranFixed))}</td>
                <td class="px-4 py-3">${formatRupiah(Math.round(angsuranBunga))}</td>
                <td class="px-4 py-3">${formatRupiah(Math.round(angsuranPokok))}</td>
                <td class="px-4 py-3">${formatRupiah(Math.round(sisaPokok))}</td>
            `;

                tableBody.appendChild(row);
            }
        });
    </script>

    <script>
        let sisaPokokArray = [];

        function formatRupiah(value) {
            return `Rp ${value.toLocaleString('id-ID')}`;
        }

        function updateDropdownOptions(jangkaWaktuKpr) {
            const dropdownMenu = document.getElementById('dropdownMenuTahun');
            dropdownMenu.innerHTML = '';
            for (let i = 1; i <= jangkaWaktuKpr; i++) {
                const option = document.createElement('li');
                option.classList.add('cursor-pointer', 'px-4', 'py-2', 'hover:bg-green-200', 'transition-colors');
                option.textContent = `${i}`;
                option.addEventListener('click', function() {
                    document.getElementById('dropdownTextTahun').textContent = `${i}`;
                    generateAngsuranTable(i, jangkaWaktuKpr);
                    dropdownMenu.classList.remove('opacity-100');
                    dropdownMenu.classList.add('opacity-0', 'invisible');
                });
                dropdownMenu.appendChild(option);
            }
            dropdownMenu.classList.add('opacity-0', 'invisible');
        }

        function generateAngsuranTable(selectedYear, totalYears) {
            const monthsPerYear = 12;
            const startMonth = (selectedYear - 1) * monthsPerYear + 1;
            const endMonth = selectedYear * monthsPerYear;

            const tableBody = document.getElementById('angsuran-table-body');
            tableBody.innerHTML = '';

            // Ambil input dari form
            const harga = parseFloat(document.getElementById('harga-murni').value.replace(/\./g, '').replace(',', '.')) ||
                0;

            const persenDP = parseFloat(document.getElementById('input-percentage').value);
            const bungaFixed = parseFloat(document.getElementById('input-percentage-fixed-rate').value) / 100;
            const bungaFloating = parseFloat(document.getElementById('input-percentage-floating-rate').value) / 100;

            console.log(harga);

            // Hitung DP dan pokok
            const dp = harga * (persenDP / 100);
            const pokok = harga - dp;

            // Bunga per bulan
            const iFixed = bungaFixed / 12; // Bunga per bulan (fixed)
            const iFloating = bungaFloating / 12; // Bunga per bulan (floating)

            const totalMonths = totalYears * 12;
            const masaKreditFixed = parseInt(document.getElementById('input-kredit-fixed-duration').value);
            const bulanFixed = masaKreditFixed * 12;
            const bulanFloating = totalMonths - bulanFixed;

            // Perhitungan angsuran tetap
            const angsuranFixed = (iFixed * pokok) / (1 - Math.pow(1 + iFixed, -totalMonths));
            // Perhitungan angsuran floating
            const angsuranFloating = (iFloating * pokok) / (1 - Math.pow(1 + iFloating, -bulanFloating));

            // ------------------------------
            // Simulasi Fixed: Cari sisa pokok terakhir
            // ------------------------------
            let sisaPokok = pokok;
            for (let bulan = 1; bulan <= bulanFixed; bulan++) {
                const bunga = sisaPokok * iFixed; // Bunga per bulan
                const pokokBulanan = angsuranFixed - bunga; // Angsuran tetap - bunga
                sisaPokok -= pokokBulanan; // Kurangi sisa pokok dengan angsuran pokok
            }
            let sisaPokokFloating = sisaPokok;

            // ------------------------------
            // Hitung ulang angsuran floating berdasarkan sisa pokok setelah fixed
            // ------------------------------
            const angsuranFloatingFinal = (iFloating * sisaPokokFloating) / (1 - Math.pow(1 + iFloating, -bulanFloating));

            // ------------------------------
            // Tampilkan tabel untuk bulan tertentu
            // ------------------------------
            sisaPokok = pokok;

            for (let bulan = 1; bulan <= totalMonths; bulan++) {
                let bungaBulanan = 0;
                let pokokBulanan = 0;
                let angsuranBulanan = 0;

                // Hitung angsuran untuk bunga tetap dan bunga floating
                if (bulan <= bulanFixed) {
                    bungaBulanan = sisaPokok * iFixed;
                    angsuranBulanan = angsuranFixed;
                } else {
                    bungaBulanan = sisaPokok * iFloating;
                    angsuranBulanan = angsuranFloatingFinal;
                }

                // Menghitung pokok yang dibayar setiap bulan
                pokokBulanan = angsuranBulanan - bungaBulanan;
                sisaPokok -= pokokBulanan;
                if (sisaPokok < 0) sisaPokok = 0; // Pastikan sisa pokok tidak negatif

                // Hanya tampilkan bulan yang sesuai dengan periode yang dipilih
                if (bulan >= startMonth && bulan <= endMonth) {
                    const row = document.createElement('tr');
                    const isEven = (bulan - startMonth) % 2 === 0;
                    row.style.background = isEven ? '#ffffff' : '#f9fdfb';
                    row.style.borderBottom = '1px solid #eef2f0';
                    row.innerHTML = `
                    <td class="px-4 py-3 text-center font-medium">${bulan}</td>
                    <td class="px-4 py-3">${formatRupiah(Math.round(angsuranBulanan))}</td>
                    <td class="px-4 py-3">${formatRupiah(Math.round(bungaBulanan))}</td>
                    <td class="px-4 py-3">${formatRupiah(Math.round(pokokBulanan))}</td>
                    <td class="px-4 py-3">${formatRupiah(Math.round(sisaPokok))}</td>
                `;
                    tableBody.appendChild(row);
                }
            }
        }

        document.getElementById('dropdownTahun').addEventListener('click', function() {
            const dropdownMenu = document.getElementById('dropdownMenuTahun');
            dropdownMenu.classList.toggle('opacity-100');
            dropdownMenu.classList.toggle('invisible');
        });

        document.getElementById('generate-button').addEventListener('click', function() {
            const jangkaWaktuKpr = parseInt(document.getElementById('input-kpr-duration').value);

            if (isNaN(jangkaWaktuKpr) || jangkaWaktuKpr < kprConfig.jangkaWaktu.min || jangkaWaktuKpr > kprConfig.jangkaWaktu.max) {
                alert(`Masukkan jangka waktu KPR yang valid (antara ${kprConfig.jangkaWaktu.min} hingga ${kprConfig.jangkaWaktu.max} tahun).`);
                return;
            }

            updateDropdownOptions(jangkaWaktuKpr);
            document.getElementById('dropdownTextTahun').textContent = "1";
            generateAngsuranTable(1, jangkaWaktuKpr);

            // Scroll ke section Detail Pembayaran
            setTimeout(function() {
                const target = document.getElementById('section-detail-pembayaran');
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            }, 300);
        });
    </script>




    <script>
        // Mengecek jika ada hash di URL, seperti #kpr-calculator
        window.onload = function() {
            if (window.location.hash === "#kpr-calculator") {
                const targetElement = document.getElementById("kpr-calculator");
                targetElement.scrollIntoView({
                    behavior: "smooth", // Scroll halus
                    block: "start" // Tempatkan di atas
                });
            }
        };
    </script>

    @if ($product->price == null)
        <script>
            // Disable semua input di kalkulator KPR ketika harga null
            document.addEventListener('DOMContentLoaded', function() {
                // Disable semua slider
                const sliders = [
                    'range-slider',
                    'range-slider-kpr',
                    'range-slider-fixed-rate',
                    'range-slider-floating-rate'
                ];

                sliders.forEach(id => {
                    const element = document.getElementById(id);
                    if (element) element.disabled = true;
                });

                // Disable semua input text/number
                const inputs = [
                    'input-rp',
                    'input-percentage',
                    'input-kpr-duration',
                    'input-kredit-fixed-duration',
                    'input-percentage-fixed-rate',
                    'input-percentage-floating-rate'
                ];

                inputs.forEach(id => {
                    const element = document.getElementById(id);
                    if (element) element.disabled = true;
                });
            });
        </script>
    @endif

    <!-- Fullscreen Lightbox -->
    <div id="imgLightbox" style="display:none;position:fixed;inset:0;z-index:9999;background:rgba(0,0,0,0.92);align-items:center;justify-content:center;flex-direction:column;" onclick="closeLightbox(event)">
        <button onclick="closeLightbox()" style="position:absolute;top:16px;right:20px;background:none;border:none;color:#fff;font-size:32px;cursor:pointer;z-index:10;">&times;</button>
        <button id="lbPrev" onclick="lbNav(-1)" style="position:absolute;left:16px;top:50%;transform:translateY(-50%);background:rgba(255,255,255,0.15);border:none;color:#fff;font-size:28px;width:44px;height:44px;border-radius:50%;cursor:pointer;">&#8249;</button>
        <button id="lbNext" onclick="lbNav(1)" style="position:absolute;right:16px;top:50%;transform:translateY(-50%);background:rgba(255,255,255,0.15);border:none;color:#fff;font-size:28px;width:44px;height:44px;border-radius:50%;cursor:pointer;">&#8250;</button>
        <img id="lbImg" src="" style="max-width:90vw;max-height:85vh;object-fit:contain;border-radius:8px;" onclick="event.stopPropagation()">
        <div id="lbCaption" style="color:#fff;font-family:'Poppins',sans-serif;font-size:14px;margin-top:12px;"></div>
    </div>

    <script>
        let lbImages = [];
        let lbIndex = 0;

        function openLightbox(images, startIdx) {
            lbImages = images;
            lbIndex = startIdx || 0;
            showLbImage();
            document.getElementById('imgLightbox').style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }

        function closeLightbox(e) {
            if (e && e.target !== document.getElementById('imgLightbox') && e.target.tagName !== 'BUTTON') return;
            document.getElementById('imgLightbox').style.display = 'none';
            document.body.style.overflow = '';
        }

        function lbNav(dir) {
            event.stopPropagation();
            lbIndex += dir;
            if (lbIndex < 0) lbIndex = lbImages.length - 1;
            if (lbIndex >= lbImages.length) lbIndex = 0;
            showLbImage();
        }

        function showLbImage() {
            document.getElementById('lbImg').src = lbImages[lbIndex].src;
            document.getElementById('lbCaption').textContent = lbImages[lbIndex].caption || '';
        }

        // Keyboard navigation
        document.addEventListener('keydown', function(e) {
            if (document.getElementById('imgLightbox').style.display === 'flex') {
                if (e.key === 'Escape') { document.getElementById('imgLightbox').style.display = 'none'; document.body.style.overflow = ''; }
                if (e.key === 'ArrowLeft') lbNav(-1);
                if (e.key === 'ArrowRight') lbNav(1);
            }
        });

        // Attach to main slider images
        document.addEventListener('DOMContentLoaded', function() {
            const mainImgs = document.querySelectorAll('.main-slider img');
            const mainSources = [];
            mainImgs.forEach((img, i) => {
                mainSources.push({ src: img.src, caption: 'Foto ' + (i + 1) });
            });
            mainImgs.forEach((img, i) => {
                img.style.cursor = 'pointer';
                img.addEventListener('click', function() { openLightbox(mainSources, i); });
            });

            // Attach to fasad images
            const fasadItems = document.querySelectorAll('.fasad-lightbox-item');
            const fasadSources = [];
            fasadItems.forEach((item, i) => {
                fasadSources.push({ src: item.dataset.img, caption: 'Lantai ' + (i + 1) });
            });
            fasadItems.forEach((item, i) => {
                item.addEventListener('click', function() { openLightbox(fasadSources, i); });
            });
        });
    </script>

</body>

</html>

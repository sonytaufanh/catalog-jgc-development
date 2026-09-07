
    <!-- Navbar -->
    <nav class="bg-jgc sticky top-0 z-50" style="height:96px;">
        <div class="container mx-auto flex items-center justify-between px-4 h-full">
            <a href="/">
                <img src="{{ asset('catalog/img/jgc-logo.png') }}" alt="JGC Logo" style="height:60px; width:auto;" />
            </a>
            <div class="flex items-center space-x-4">
                <a href="https://www.facebook.com/JakartaGardenCityOfficialPage/?locale=id_ID" target="_blank">
                    <img src="{{ asset('catalog/img/fb.png') }}" alt="Facebook" class="w-5 h-5" />
                </a>
                <a href="https://www.instagram.com/jakartagardencity/?hl=en" target="_blank">
                    <img src="{{ asset('catalog/img/ig.png') }}" alt="Instagram" class="w-5 h-5" />
                </a>
                <a href="https://www.youtube.com/@jktgardencity/" target="_blank">
                    <img src="{{ asset('catalog/img/yt.png') }}" alt="YouTube" class="w-5 h-5" />
                </a>
                <a href="https://www.tiktok.com/@official_jgc" target="_blank">
                    <img src="{{ asset('catalog/img/tiktok.png') }}" alt="TikTok" class="w-5 h-5" />
                </a>

                @auth
                    @if(Auth::user()->role === 'sales')
                        <span class="font-poppins text-sm font-medium text-white hidden sm:inline">{{ Auth::user()->name }}</span>
                        <a href="{{ url('/logout') }}" class="font-poppins text-sm font-medium px-4 py-2 rounded-lg" style="background:rgba(255,255,255,0.2);color:#fff;">
                            Logout
                        </a>
                    @endif
                @else
                    <a href="{{ url('/login') }}" class="font-poppins text-sm font-medium px-4 py-2 rounded-lg" style="background:#fff;color:#3a7d44;">
                        Login
                    </a>
                @endauth
            </div>
        </div>
    </nav>

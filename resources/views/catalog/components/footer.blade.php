 <!-- Footer Section -->
 <div class="footer relative w-full mt-12">
     <!-- Wrapper for background -->
     <div class="absolute w-full h-full top-0 left-0">
         <img class="background w-full h-full object-cover" src="{{ asset('catalog/img/Background.jpg') }}"
             alt="Background Image" />
     </div>

     <!-- Footer content -->
     <div class="relative z-10 w-full bg-transparent">
         <div class="infososmed max-w-7xl mx-auto py-10 px-6 flex flex-wrap justify-between gap-8">
             <!-- Logo -->
             <div class="logo flex-shrink-0 flex justify-center w-full md:w-auto">
                 <img src="{{ asset('catalog/img/jgc.png') }}" alt="Logo Jakarta Garden City"
                     class="w-[220px] h-[136px]" />
             </div>
             <!-- Hubungi Kami -->
             <div class="info flex-shrink-0 flex justify-center w-full md:w-auto">
                 <div>
                     <h3 class="font-poppins text-[#05864d] text-[21.11px] leading-[29.56px] font-semibold mb-4">
                         Hubungi Kami</h3>
                     <ul class="space-y-4">
                         <li class="flex items-center space-x-4">
                             <img src="{{ asset('catalog/img/hubungi/alamat.png') }}" alt="alamat"
                                 class="w-5 h-5 object-cover" />
                             <span class="text-[#545454] font-normal text-[14.08px] leading-[22.52px]"> Main Boulevard
                                 Jl. Jkt Garden City Boulevard, Jakarta Timur </span>
                         </li>
                         <li class="flex items-center space-x-4">
                             <img src="{{ asset('catalog/img/hubungi/call.png') }}" alt="call"
                                 class="w-5 h-5 object-cover" />
                             <span class="text-[#545454] font-normal text-[14.08px] leading-[22.52px]"> (021) 4683
                                 8888 </span>
                         </li>
                         <li class="flex items-center space-x-4">
                             <img src="{{ asset('catalog/img/hubungi/whatsapp.png') }}" alt="whatsapp"
                                 class="w-5 h-5 object-cover" />
                             <span class="text-[#545454] font-normal text-[14.08px] leading-[22.52px]"> 0813 8888
                                 4446 </span>
                         </li>
                         <li class="flex items-center space-x-4">
                             <img src="{{ asset('catalog/img/hubungi/mail.png') }}" alt="mail"
                                 class="w-5 h-5 object-cover" />
                             <span class="text-[#545454] font-normal text-[14.08px] leading-[22.52px]">
                                 Sales.jgc@modernland.co.id </span>
                         </li>
                         <li class="flex items-center space-x-4">
                             <img src="{{ asset('catalog/img/hubungi/web.png') }}" alt="mail"
                                 class="w-5 h-5 object-cover" />
                             <span class="text-[#545454] font-normal text-[14.08px] leading-[22.52px]">
                                 https://jakartagardencity.com/id</span>
                         </li>
                     </ul>
                 </div>
             </div>


             <!-- Social Media -->
             <div class="socialmedia flex-shrink-0 flex justify-center w-full md:w-auto">
                 <div>
                     <h3 class="font-poppins text-[#05864d] text-[21.11px] leading-[29.56px] font-semibold mb-4">
                         Social Media
                     </h3>
                     <ul class="space-y-4">
                         <li class="flex items-center space-x-4">
                             <a href="https://www.facebook.com/JakartaGardenCityOfficialPage/?locale=id_ID"
                                 target="_blank">
                                 <img src="{{ asset('catalog/img/socmed/facebook_footer.png') }}" alt="Facebook"
                                     class="w-5 h-5 object-cover" />
                             </a>
                             <a href="https://www.facebook.com/JakartaGardenCityOfficialPage/?locale=id_ID"
                                 target="_blank"
                                 class="text-[#545454] font-poppins font-normal text-[14.08px] leading-[22.52px]">
                                 Jakarta Garden City
                             </a>
                         </li>
                         <li class="flex items-center space-x-4">
                             <a href="https://www.instagram.com/jakartagardencity/?hl=en" target="_blank">
                                 <img src="{{ asset('catalog/img/socmed/ig_footer.png') }}" alt="Instagram"
                                     class="w-5 h-5 object-cover" />
                             </a>
                             <a href="https://www.instagram.com/jakartagardencity/?hl=en" target="_blank"
                                 class="text-[#545454] font-poppins font-normal text-[14.08px] leading-[22.52px]">
                                 @jakartagardencity
                             </a>
                         </li>
                         <li class="flex items-center space-x-4">
                             <a href="https://www.tiktok.com/@official_jgc" target="_blank">
                                 <img src="{{ asset('catalog/img/socmed/tk_footer.png') }}" alt="TikTok"
                                     class="w-5 h-5 object-cover" />
                             </a>
                             <a href="https://www.tiktok.com/@official_jgc" target="_blank"
                                 class="text-[#545454] font-poppins font-normal text-[14.08px] leading-[22.52px]">
                                 @official_jgc
                             </a>
                         </li>
                         <li class="flex items-center space-x-4">
                             <a href="https://www.youtube.com/@jktgardencity/" target="_blank">
                                 <img src="{{ asset('catalog/img/socmed/yt_footer.png') }}" alt="YouTube"
                                     class="w-5 h-5 object-cover" />
                             </a>
                             <a href="https://www.youtube.com/@jktgardencity/" target="_blank"
                                 class="text-[#545454] font-poppins font-normal text-[14.08px] leading-[22.52px]">
                                 jakartagardencityofficial
                             </a>
                         </li>
                     </ul>
                 </div>
             </div>

         </div>
         <!-- Garis Batas -->
         <div class="border-t border-[#0c5154] mt-8 mx-20">
             <div class="text-center text-[14.08px] leading-[22.52px] font-poppins text-[#545454] py-4 mt-8">
                 © <span id="currentYear"></span> Jakarta Garden City owned by PT Modernland Realty Tbk
             </div>
         </div>
         <!-- Pita -->
         <img class="pita w-full h-auto py-10 object-contain" src="{{ asset('catalog/img/Pita.png') }}"
             alt="Bottom Overlay" />
     </div>
 </div>
 <script>
     // Mengambil tahun saat ini dan menampilkannya di elemen dengan id "currentYear"
     document.getElementById('currentYear').textContent = new Date().getFullYear();
 </script>

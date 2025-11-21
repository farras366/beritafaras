<nav id="Navbar" class="max-w-[1130px] mx-auto flex justify-between items-center mt-[30px]">

    <!-- 🟠 BAGIAN KIRI: Logo + Garis Pemisah + Form Pencarian -->
    <div class="logo-container flex gap-[30px] items-center">
        <!-- 🔹 Logo -->
        <a href="{{ route('front.index') }}" class="flex shrink-0">
            <img src="{{ asset('assets/images/logos/farras.jpg') }}" 
                alt="logo" 
                style="height:60px; width:auto;">
        </a>

        <!-- 🔹 Garis Vertikal Pemisah -->
        <div class="h-12 border border-[#E8EBF4]"></div>

        <!-- 🔹 Form Search -->
        <form method="GET" action="{{ route('front.search') }}" 
            class="w-[450px] flex items-center rounded-full border border-[#676970] p-[12px_20px] gap-[10px] 
                   focus-within:ring-2 focus-within:ring-[#03356e] transition-all duration-300">
            @csrf

            <!-- Icon Search -->
            <button type="submit" class="flex w-5 h-5 shrink-0">
                <img src="{{ asset('assets/images/icons/search-normal.svg') }}" alt="icon" />
            </button>

            <!-- Input Search -->
            <input type="text" name="keyword" id=""
                class="appearance-none outline-none w-full font-semibold placeholder:font-normal placeholder:text-[#A3A6AE]"
                placeholder="Search hot trendy news today..." />
        </form>
    </div>
    <!-- 🟠 END BAGIAN KIRI -->


    <!-- 🟢 BAGIAN KANAN: Tombol Upgrade Pro & Post Ads -->
    <div class="flex items-center gap-3">

        <!-- 🔸 Tombol UPGRADE PRO -->
        <a href=""
            class="rounded-full p-[12px_22px] flex gap-[10px] font-semibold transition-all duration-300 
                   border border-[#EEF0F7] hover:ring-2 hover:ring-[#03356e]">
            Upgrade Pro
        </a>

        <!-- 🔸 Tombol POST ADS -->
        <a href=""
            class="rounded-full p-[12px_22px] flex gap-[10px] font-bold transition-all duration-300 
                   bg-[#03356e] text-white hover:shadow-[0_10px_20px_0_#03356e]">
            <div class="flex w-6 h-6 shrink-0">
                <img src="{{ asset('assets/images/icons/favorite-chart.svg') }}" alt="icon" />
            </div>
            <span>Post Ads</span>
        </a>
    </div>
    <!-- 🟢 END BAGIAN KANAN -->

</nav>

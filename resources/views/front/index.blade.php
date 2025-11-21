@extends('front.master')
@section('content')
<body class="font-[Poppins] pb-[72px]">
    <x-navbar/>

    {{-- CATEGORY NAV --}}
    <nav id="Category" class="max-w-[1130px] mx-auto flex justify-center items-center gap-4 mt-[30px]">
        @foreach ($categories as $category)
        <a href="{{ route('front.category', $category->slug) }}"
           class="rounded-full p-[12px_22px] flex gap-[10px] font-semibold transition-all duration-300 border border-transparent hover:ring-2 hover:ring-[#03356e]"
           style="background-color: #F2F4F7; color: #1F2937;">
            <div class="flex w-6 h-6 shrink-0">
                <img src="{{ Storage::url($category->icon) }}" alt="icon" />
            </div>
            <span>{{ $category->name }}</span>
        </a>
        @endforeach
    </nav>

    {{-- FEATURED CAROUSEL --}}
    <section id="Featured" class="mt-[30px]">
        <div class="w-full main-carousel">

            @forelse ($featured_articles as $article)
                <div class="featured-news-card relative w-full h-[550px] flex shrink-0 overflow-hidden">
                    <img src="{{ Storage::url($article->thumbnail) }}" class="absolute object-cover w-full h-full thumbnail" alt="icon" />
                    <div class="w-full h-full bg-gradient-to-b from-[rgba(0,0,0,0)] to-[rgba(0,0,0,0.9)] absolute z-10"></div>

                    <div class="card-detail max-w-[1130px] w-full mx-auto flex items-end justify-between pb-10 relative z-20">
                        <div class="flex flex-col gap-[10px]">
                            <p class="text-white">Featured</p>
                            <a href="{{ route('front.details', $article->slug) }}"
                               class="font-bold text-4xl leading-[45px] text-white two-lines hover:underline transition-all duration-300">
                                {{ $article->name }}
                            </a>
                            <p class="text-white">
                                {{ $article->created_at->format('M d, Y') }} • {{ $article->category->name }}
                            </p>
                        </div>

                        <div class="prevNextButtons flex items-center gap-4 mb-[60px]">
                            <button class="button--previous appearance-none w-[38px] h-[38px] flex items-center justify-center rounded-full shrink-0 ring-1 ring-white hover:ring-2 hover:ring-[#03356e] transition-all duration-300">
                                <img src="assets/images/icons/arrow.svg" alt="arrow" />
                            </button>
                            <button class="button--next appearance-none w-[38px] h-[38px] flex items-center justify-center rounded-full shrink-0 ring-1 ring-white hover:ring-2 hover:ring-[#03356e] transition-all duration-300 rotate-180">
                                <img src="assets/images/icons/arrow.svg" alt="arrow" />
                            </button>
                        </div>
                    </div>
                </div>
            @empty
                <p>Belum ada data terbaru...</p>
            @endforelse

        </div>
    </section>

    {{-- LATEST GENERAL --}}
    <section id="Up-to-date" class="max-w-[1130px] mx-auto flex flex-col gap-[30px] mt-[70px]">
        <div class="flex items-center justify-between">
            <h2 class="font-bold text-[26px] leading-[39px]">
                Latest Hot News <br /> Good for Curiosity
            </h2>
            <p class="badge-orange rounded-full p-[8px_18px] bg-[#03356e] font-bold text-sm leading-[21px] text-[#fcfeff] w-fit">
                UP TO DATE
            </p>
        </div>

        <div class="grid grid-cols-3 gap-[30px]">
            @forelse ($articles as $article)
                <a href="{{ route('front.details', $article->slug) }}" class="card-news">
                    <div class="rounded-[20px] ring-1 ring-[#EEF0F7] p-[26px_20px] flex flex-col gap-4 hover:ring-2 hover:ring-[#03356e] transition-all duration-300 bg-white">
                        <div class="thumbnail-container w-full h-[200px] rounded-[20px] overflow-hidden relative">
                            <p class="badge-white absolute top-5 left-5 rounded-full p-[8px_18px] bg-white font-bold text-xs leading-[18px] uppercase">{{ $article->category->name }}</p>
                            <img src="{{ Storage::url($article->thumbnail) }}" class="object-cover w-full h-full" alt="thumbnail" />
                        </div>
                        <div class="card-info flex flex-col gap-[6px]">
                            <h3 class="font-bold text-lg leading-[27px]">{{ $article->name }}</h3>
                            <p class="text-sm leading-[21px] text-[#A3A6AE]">{{ $article->created_at->format('M d, Y') }}</p>
                        </div>
                    </div>
                </a>
            @empty
                <p>Belum ada data...</p>
            @endforelse
        </div>
    </section>

    {{-- BEST AUTHORS --}}
    <section id="Best-authors" class="max-w-[1130px] mx-auto flex flex-col gap-[30px] mt-[70px]">
        <div class="flex flex-col text-center gap-[14px] items-center">
            <p class="rounded-full p-[8px_18px] bg-[#03356e] font-bold text-sm leading-[21px] text-[#fcfeff] w-fit">
                BEST AUTHORS
            </p>
            <h2 class="font-bold text-[26px] leading-[39px]">Explore All Masterpieces <br />Written by People</h2>
        </div>

        <div class="flex gap-6 overflow-x-auto overflow-y-hidden pb-2 px-2 snap-x snap-mandatory scroll-smooth">
            @forelse ($authors as $author)
            <a href="{{ route('front.author', $author->slug) }}" class="snap-start shrink-0 w-[180px] block">
                <div class="h-[220px] rounded-[20px] border border-[#03356e]/30 hover:border-[#03356e] bg-white p-[20px] flex flex-col items-center justify-center gap-3 transition-all duration-300 hover:shadow-md">
                    <div class="w-[70px] h-[70px] shrink-0 rounded-full overflow-hidden">
                        <img src="{{ Storage::url($author->avatar) }}" class="object-cover w-full h-full"/>
                    </div>
                    <p class="font-semibold truncate">{{ $author->name }}</p>
                    <p class="text-sm leading-[21px] text-[#A3A6AE]">{{ $author->news->count() }} News</p>
                </div>
            </a>
            @empty <p>Belum ada data...</p> @endforelse
        </div>
    </section>

    {{-- ADS --}}
    <section id="Advertisement" class="max-w-[1130px] mx-auto flex justify-center mt-[70px]">
        <div class="flex flex-col gap-3 shrink-0 w-fit">
            <a href="{{ $bannerads->link }}">
                <div class="w-[900px] h-[120px] flex shrink-0 border border-[#03356e] rounded-2xl overflow-hidden">
                    <img src="{{ Storage::url($bannerads->thumbnail) }}" class="object-cover w-full h-full" />
                </div>
            </a>
            <p class="font-medium text-sm text-[#A3A6AE] flex gap-1">
                Our Advertisement <img src="assets/images/icons/message-question.svg" class="w-[18px] h-[18px]">
            </p>
        </div>
    </section>


    {{-- ===== LATEST BY CATEGORY : CAKE ===== --}}
    <section id="Latest-cake" class="max-w-[1130px] mx-auto flex flex-col gap-[30px] mt-[70px]">
        <div class="flex items-center justify-between">
            <h2 class="font-bold text-[26px] leading-[39px]">Latest For You <br />in Cake</h2>
        </div>
        <div class="flex items-center justify-between h-fit">
            <div class="featured-news-card relative w-full h-[424px] flex flex-1 rounded-[20px] overflow-hidden">
                <img src="{{ Storage::url($cake_featured_articles->thumbnail) }}" class="absolute object-cover w-full h-full thumbnail" />
                <div class="w-full h-full bg-gradient-to-b from-[rgba(0,0,0,0)] to-[rgba(0,0,0,0.9)] absolute z-10"></div>
                <div class="card-detail w-full flex items-end p-[30px] relative z-20">
                    <div class="flex flex-col gap-[10px]">
                        <p class="text-white">Featured</p>
                        <a href="{{ route('front.details', $cake_featured_articles->slug) }}"
                           class="font-bold text-[30px] text-white hover:underline">
                            {{ $cake_featured_articles->name }}
                        </a>
                        <p class="text-white">{{ $cake_featured_articles->created_at->format('M d,Y') }}</p>
                    </div>
                </div>
            </div>
            <div class="h-[424px] w-fit px-5 overflow-y-scroll custom-scrollbar">
                <div class="w-[455px] flex flex-col gap-5">
                    @foreach ($cake_articles as $article)
                    <a href="{{ route('front.details', $article->slug) }}" class="card py-[2px]">
                        <div class="rounded-[20px] border border-[#03356e] p-[14px] flex items-center gap-4 hover:ring-2 hover:ring-[#03356e] transition-all duration-300">
                            <div class="w-[130px] h-[100px] rounded-[20px] overflow-hidden">
                                <img src="{{ Storage::url($article->thumbnail) }}" class="object-cover w-full h-full"/>
                            </div>
                            <div class="flex flex-col gap-[6px]">
                                <h3 class="font-bold text-lg">{{ $article->name }}</h3>
                                <p class="text-sm text-[#A3A6AE]">{{ $article->created_at->format('M d, Y') }}</p>
                            </div>
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>
        </div>
    </section>


    {{-- ===== DRINK ===== --}}
    <section id="Latest-drink" class="max-w-[1130px] mx-auto flex flex-col gap-[30px] mt-[70px]">
        <div class="flex items-center justify-between">
            <h2 class="font-bold text-[26px] leading-[39px]">Latest For You <br />in Drink</h2>
        </div>
        <div class="flex items-center justify-between h-fit">

            <div class="featured-news-card relative w-full h-[424px] flex flex-1 rounded-[20px] overflow-hidden">
                @if($drink_featured_articles)
                <img src="{{ Storage::url($drink_featured_articles->thumbnail) }}" class="absolute object-cover w-full h-full"/>
                <div class="w-full h-full bg-gradient-to-b from-[rgba(0,0,0,0)] to-[rgba(0,0,0,0.9)] absolute z-10"></div>
                <div class="card-detail w-full flex items-end p-[30px] relative z-20">
                    <div class="flex flex-col gap-[10px]">
                        <p class="text-white">Featured</p>
                        <a href="{{ route('front.details', $drink_featured_articles->slug) }}"
                           class="font-bold text-[30px] text-white hover:underline">
                           {{ $drink_featured_articles->name }}
                        </a>
                        <p class="text-white">{{ $drink_featured_articles->created_at->format('M d,Y') }}</p>
                    </div>
                </div>
                @endif
            </div>

            <div class="h-[424px] w-fit px-5 overflow-y-scroll custom-scrollbar">
                <div class="w-[455px] flex flex-col gap-5">
                    @foreach ($drink_articles as $article)
                    <a href="{{ route('front.details', $article->slug) }}" class="card py-[2px]">
                        <div class="rounded-[20px] border border-[#03356e] p-[14px] flex items-center gap-4 hover:ring-2 hover:ring-[#03356e] transition-all">
                            <div class="w-[130px] h-[100px] rounded-[20px] overflow-hidden">
                                <img src="{{ Storage::url($article->thumbnail) }}" class="object-cover w-full h-full"/>
                            </div>
                            <div class="flex flex-col gap-[6px]">
                                <h3 class="font-bold text-lg">{{ $article->name }}</h3>
                                <p class="text-sm text-[#A3A6AE]">{{ $article->created_at->format('M d,Y') }}</p>
                            </div>
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>

        </div>
    </section>

    {{-- ===== SMARTPHONE ===== --}}
    <section id="Latest-smartphone" class="max-w-[1130px] mx-auto flex flex-col gap-[30px] mt-[70px]">
        <div class="flex items-center justify-between">
            <h2 class="font-bold text-[26px] leading-[39px]">Latest For You <br />in Smartphone</h2>
        </div>
        <div class="flex items-center justify-between h-fit">
            <div class="featured-news-card relative w-full h-[424px] flex flex-1 rounded-[20px] overflow-hidden">
                @if($smartphone_featured_articles)
                <img src="{{ Storage::url($smartphone_featured_articles->thumbnail) }}" class="absolute object-cover w-full h-full"/>
                <div class="w-full h-full bg-gradient-to-b from-[rgba(0,0,0,0)] to-[rgba(0,0,0,0.9)] absolute z-10"></div>
                <div class="card-detail w-full flex items-end p-[30px] relative z-20">
                    <div class="flex flex-col gap-[10px]">
                        <p class="text-white">Featured</p>
                        <a href="{{ route('front.details', $smartphone_featured_articles->slug) }}"
                           class="font-bold text-[30px] text-white hover:underline">
                            {{ $smartphone_featured_articles->name }}
                        </a>
                        <p class="text-white">{{ $smartphone_featured_articles->created_at->format('M d,Y') }}</p>
                    </div>
                </div>
                @endif
            </div>

            <div class="h-[424px] w-fit px-5 overflow-y-scroll custom-scrollbar">
                <div class="w-[455px] flex flex-col gap-5">
                    @foreach ($smartphone_articles as $article)
                    <a href="{{ route('front.details', $article->slug) }}" class="card py-[2px]">
                        <div class="rounded-[20px] border border-[#03356e] p-[14px] flex items-center gap-4 hover:ring-2 hover:ring-[#03356e] transition-all">
                            <div class="w-[130px] h-[100px] rounded-[20px] overflow-hidden">
                                <img src="{{ Storage::url($article->thumbnail) }}" class="object-cover w-full h-full"/>
                            </div>
                            <div class="flex flex-col gap-[6px]">
                                <h3 class="font-bold text-lg">{{ $article->name }}</h3>
                                <p class="text-sm text-[#A3A6AE]">{{ $article->created_at->format('M d,Y') }}</p>
                            </div>
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>

        </div>
    </section>


@endsection


@push('after-styles')
<link rel="stylesheet" href="https://unpkg.com/flickity@2/dist/flickity.min.css" />
@endpush

@push('after-scripts')
<script src="{{ asset('customjs/two-lines-text.js') }}"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://unpkg.com/flickity@2/dist/flickity.pkgd.min.js"></script>
<script src="{{ asset('customjs/carousel.js') }}"></script>
@endpush

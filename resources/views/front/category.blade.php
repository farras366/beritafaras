@extends('front.master')
@section('content')

<body class="font-[Poppins] pb-[83px]">
	<x-navbar/>
	<nav id="Category" class="max-w-[1130px] mx-auto flex justify-center items-center gap-4 mt-[30px]">
@foreach ($categories as $cat)

    @php
        // Warna seragam
        $bgColor = 'bg-[#E3F2FD] text-[#0D47A1] hover:bg-[#BBDEFB]';

        // Efek aktif
        $active = request()->is('category/'.$cat->slug)
            ? 'border-[#2196F3] ring-2 ring-[#2196F3]'
            : 'border-[#EEF0F7] hover:ring-2 hover:ring-[#64B5F6]';
    @endphp

    <a href="{{ route('front.category', $cat->slug) }}"
       class="rounded-full p-[12px_22px] flex gap-[10px] font-semibold transition-all duration-300 border {{ $active }} {{ $bgColor }}">
        <div class="flex w-6 h-6 shrink-0">
            <img src="{{ Storage::url($cat->icon) }}" alt="icon" />
        </div>
        <span>{{ $cat->name }}</span>
    </a>

@endforeach
</nav>

	<section id="Category-result" class="max-w-[1130px] mx-auto flex items-center flex-col gap-[30px] mt-[70px]">
		<h1 class="text-4xl leading-[45px] font-bold text-center">
			Explore Our <br />
			{{ $category->name }} News
		</h1>
		<div id="search-cards" class="grid grid-cols-3 gap-[30px]">

            @forelse ($category->news as $article)
			<a href="details.html" class="card">
				<div
					class="flex flex-col gap-4 p-[26px_20px] transition-all duration-300 ring-1 ring-[#EEF0F7] hover:ring-2 hover:ring-[#03356e] rounded-[20px] overflow-hidden bg-white">
					<div class="thumbnail-container h-[200px] relative rounded-[20px] overflow-hidden">
						<div
							class="badge absolute left-5 top-5 bottom-auto right-auto flex p-[8px_18px] bg-white rounded-[50px]">
                            {{-- uppercase agar huruf besar semua --}}
							<p class="text-xs leading-[18px] font-bold uppercase">{{ $article->category->name }}</p>
						</div>
						<img src="{{ Storage::url($article->thumbnail) }}" alt="thumbnail photo"
							class="object-cover w-full h-full" />
					</div>
					<div class="flex flex-col gap-[6px]">
						<h3 class="text-lg leading-[27px] font-bold">
                            {{ substr($article->name, 0, 55) }}{{ strlen($article->name) > 55 ? '...':''}}
                        </h3>
						<p class="text-sm leading-[21px] text-[#A3A6AE]">
                            {{ $article->created_at->format('M d, Y') }}
                        </p>
					</div>
				</div>
			</a>
            @empty
                <p>belum ada berita kategori berikut</p>
            @endforelse

		</div>
	</section>
	<section id="Advertisement" class="max-w-[1130px] mx-auto flex justify-center mt-[70px]">
		<div class="flex flex-col gap-3 shrink-0 w-fit">
            <a href="{{ $bannerads->link }}">
                <div class="w-[900px] h-[120px] flex shrink-0 border border-[#2196F3] rounded-2xl overflow-hidden">
                    <img src="{{ Storage::url($bannerads->thumbnail) }}" class="object-cover w-full h-full" alt="ads" />
                </div>
            </a>
            <p class="font-medium text-sm leading-[21px] text-[#A3A6AE] flex gap-1">
                Our Advertisement <a href="#" class="w-[18px] h-[18px]"><img src="{{ asset('assets/images/icons/message-question.svg') }} " alt="icon" /></a>
            </p>
        </div>
	</section>
</body>

@endsection

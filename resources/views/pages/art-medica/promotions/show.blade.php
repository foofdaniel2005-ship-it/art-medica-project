<x-layouts.art-medica
    :title="$promotion->title . ' — Арт-Медика'"
    :description="$promotion->excerpt"
    :keywords="$promotion->category . ', акция Арт-Медика, Челябинск'"
    :ogImage="$promotion->image_url">
    <section class="art-container pt-5 pb-16 lg:pt-6 lg:pb-24 flex flex-col gap-6 lg:gap-10">
        {{-- Хлебные крошки --}}
        <nav aria-label="Хлебные крошки" class="flex items-center gap-[15px] text-[15px] sm:text-[18px] leading-[26px] text-[#37241B]">
            <a href="{{ url('/') }}" class="font-normal hover:text-[#91B5D5] transition-colors">Арт-Медика</a>
            <span class="font-normal">&gt;</span>
            <span class="font-medium">{{ $promotion->category }}</span>
        </nav>

        {{-- Верхний заголовок --}}
        <div class="grid grid-cols-1 lg:grid-cols-[41%_1fr] gap-3 lg:gap-5 items-baseline">
            <a href="{{ url('/promotions') }}" class="inline-flex items-center gap-1.5 text-[20px] sm:text-[28px] lg:text-[34px] xl:text-[40px] leading-[1.3] text-[#91B5D5] font-medium hover:opacity-80 transition-opacity w-fit">
                <span>{{ $promotion->category }}</span>
                <svg class="w-[18px] h-[20px] sm:w-[23.5px] sm:h-[25.6px] shrink-0" viewBox="0 0 24 26" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 20L19 6M8 6h11v11" />
                </svg>
            </a>

            <h1 class="text-[clamp(22px,2.1vw,40px)] leading-[1.3] font-medium text-[#37241B]">
                {{ $promotion->title }}
            </h1>
        </div>

        {{-- Основной блок акции из БД --}}
        <div class="grid grid-cols-1 lg:grid-cols-[41%_1fr] gap-5 items-stretch">
            <div class="w-full aspect-[4/3] lg:aspect-auto lg:min-h-[520px] xl:min-h-[607px] rounded-[20px] overflow-hidden bg-[#F4F7FF]">
                <img
                    src="{{ $promotion->image_url }}"
                    alt="{{ $promotion->title }}"
                    class="size-full object-cover">
            </div>

            <div class="flex flex-col justify-center gap-5 text-[clamp(16px,1.46vw,28px)] leading-[1.29] font-normal text-[#212529]">
                @foreach (preg_split('/\R{2,}/', trim($promotion->content)) as $paragraph)
                <p>{{ $paragraph }}</p>
                @endforeach

                <time datetime="{{ $promotion->published_at?->toDateString() }}" class="block text-[clamp(18px,1.25vw,24px)] leading-[1.33] text-[#91B5D5]">
                    {{ $promotion->published_at?->format('d.m.Y') }}
                </time>
            </div>
        </div>

        {{-- Другие акции из БД --}}
        @if ($otherPromotions->isNotEmpty())
        <div class="flex lg:grid lg:grid-cols-2 gap-3.5 lg:gap-5 pt-2 overflow-x-auto lg:overflow-visible snap-x snap-mandatory no-scrollbar -mx-4 px-4 lg:mx-0 lg:px-0">
            @foreach ($otherPromotions as $other)
            <div class="shrink-0 w-[85%] sm:w-[65%] lg:w-auto snap-start">
                <x-art-medica.promo-card
                    :category="$other->category"
                    :title="$other->title"
                    :excerpt="$other->excerpt"
                    :date="$other->published_at?->format('d.m.Y') ?? ''"
                    :image="$other->image_url"
                    :url="route('promotions.show', $other->slug)" />
            </div>
            @endforeach
        </div>
        @endif

        <x-art-medica.pagination />
    </section>
</x-layouts.art-medica>
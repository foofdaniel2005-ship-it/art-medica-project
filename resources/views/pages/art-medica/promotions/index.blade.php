<x-layouts.art-medica
    title="Акции и специальные предложения — Арт-Медика"
    description="Выгодные акции и специальные предложения на популярные услуги пластической хирургии и косметологии в клинике Арт-Медика."
    keywords="акции Арт-Медика, скидки косметология Челябинск, спецпредложения пластическая хирургия">
    <section class="art-container pt-5 pb-16 lg:pt-6 lg:pb-24 flex flex-col gap-6 lg:gap-10">
        {{-- Хлебные крошки --}}
        <nav aria-label="Хлебные крошки" class="flex items-center gap-[15px] text-[15px] sm:text-[18px] leading-[26px] text-[#37241B]">
            <a href="{{ url('/') }}" class="font-normal hover:text-[#91B5D5] transition-colors">Арт-Медика</a>
            <span class="font-normal">&gt;</span>
            <span class="font-medium">Акции</span>
        </nav>

        {{-- Заголовок секции --}}
        <div class="grid grid-cols-1 lg:grid-cols-[260px_1fr] xl:grid-cols-[384px_1fr] gap-3 lg:gap-12 items-start">
            <a href="{{ url('/promotions') }}" class="inline-flex items-center gap-1.5 text-[20px] sm:text-[28px] lg:text-[34px] xl:text-[40px] leading-[1.3] text-[#91B5D5] font-medium hover:opacity-80 transition-opacity w-fit">
                <span>Акции</span>
                <svg class="w-[18px] h-[20px] sm:w-[23.5px] sm:h-[25.6px] shrink-0" viewBox="0 0 24 26" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 20L19 6M8 6h11v11" />
                </svg>
            </a>

            <h1 class="text-[clamp(20px,2.1vw,40px)] leading-[1.3] font-medium text-[#37241B]">
                <span class="inline-block w-16 sm:w-32 lg:w-48 xl:w-[290px]"></span>Мы регулярно предлагаем выгодные акции и специальные предложения на популярные услуги, чтобы вы могли получать качественную медицинскую помощь по привлекательной стоимости
            </h1>
        </div>

        {{-- Сетка карточек акций из БД --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 lg:gap-5">
            @forelse ($promotions as $promo)
            <x-art-medica.promo-card
                :category="$promo->category"
                :title="$promo->title"
                :excerpt="$promo->excerpt"
                :date="$promo->published_at?->format('d.m.Y') ?? now()->format('d.m.Y')"
                :image="$promo->image_url"
                :url="route('promotions.show', $promo->slug)" />
            @empty
            <div class="lg:col-span-2 rounded-[20px] bg-[#F4F7FF] p-8 text-center text-[20px] text-[#212529]/75">
                Актуальные акции скоро появятся.
            </div>
            @endforelse
        </div>

        {{-- Пагинация --}}
        <x-art-medica.pagination />
    </section>
</x-layouts.art-medica>
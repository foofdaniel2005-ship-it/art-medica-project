@props([
'category' => 'Нитевой лифтинг',
'title' => 'Нитевой лифтинг "Лепесток" скидка 50%',
'excerpt' => 'Освежить лицо, подчеркнуть красоту и вернуть коже упругость. Уникальная методика "Лепесток" - это авторская методика, позволяющая эффективно подтянуть среднюю и нижнюю треть лица, обеспечивая естественный и свежий вид кожи.',
'date' => '07.04.2025',
'image' => asset('images/png/promo-cleaning.png'),
'url' => url('/promotions/nitevoj-lifting-lepestok'),
])

<a
    href="{{ $url }}"
    class="group bg-[#F4F7FF] hover:bg-[#91B5D5]/15 rounded-[20px] p-4 sm:p-5 flex flex-col lg:flex-row items-stretch gap-4 sm:gap-5 transition-colors">
    {{-- Изображение со скруглением 10px внутри отступов карточки --}}
    <div class="w-full lg:w-[49%] aspect-[16/11] lg:aspect-auto lg:min-h-[420px] xl:min-h-[517px] shrink-0 rounded-[10px] overflow-hidden bg-[#91B5D5]/20">
        <img
            src="{{ $image }}"
            alt="{{ $title }}"
            class="size-full object-cover group-hover:scale-105 transition-transform duration-300">
    </div>

    {{-- Правая колонка: верх (Акции / категория + стрелка), центр (заголовок + описание), низ (дата) --}}
    <div class="flex-1 flex flex-col justify-between gap-4 py-0.5">
        <div class="flex items-center justify-between gap-3">
            <span class="text-[14px] sm:text-[16px] leading-[24px] text-[#212529]">
                Акции / {{ $category }}
            </span>

            <svg
                class="w-5 h-5 sm:w-6 sm:h-6 shrink-0 text-[#212529] group-hover:translate-x-0.5 group-hover:-translate-y-0.5 transition-transform"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.8"
                stroke-linecap="round"
                stroke-linejoin="round">
                <path d="M7 17L17 7M8 7h9v9" />
            </svg>
        </div>

        <div class="my-auto space-y-3">
            <h3 class="text-[clamp(22px,1.88vw,36px)] leading-[1.22] font-medium text-[#212529] group-hover:text-[#37241B] transition-colors">
                {{ $title }}
            </h3>

            <p class="text-[15px] sm:text-[18px] xl:text-[20px] leading-[1.4] text-[#212529] line-clamp-5">
                {{ $excerpt }}
            </p>
        </div>

        <time class="text-[16px] sm:text-[20px] leading-[28px] text-[#91B5D5] font-normal">
            {{ $date }}
        </time>
    </div>
</a>
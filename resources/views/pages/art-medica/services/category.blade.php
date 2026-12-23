@props([
'categoryTitle' => 'Пластика лица',
'categorySlug' => 'plastika-lica',
'procedures' => [
['name' => 'Блефаропластика', 'slug' => 'blefaroplastika'],
['name' => 'Ринопластика', 'slug' => 'rinoplastika'],
['name' => 'Отопластика', 'slug' => 'otoplastika'],
['name' => 'Фэйслифтинг', 'slug' => 'fejslifting'],
['name' => 'Коррекция губ', 'slug' => 'korrekciya-gub'],
['name' => 'Нитевой лифтинг', 'slug' => 'nitevoj-lifting'],
],
])

<x-layouts.art-medica
    title="{{ $categoryTitle }} — услуги центра Арт-Медика"
    description="{{ $categoryTitle }} в медико-косметологическом центре Арт-Медика в Челябинске: современные методики, опытные хирурги и косметологи."
    keywords="{{ $categoryTitle }}, услуги Арт-Медика, пластическая хирургия Челябинск">
    <section class="art-container pt-5 pb-16 lg:pt-6 lg:pb-24 flex flex-col gap-5 sm:gap-8 lg:gap-10">
        {{-- Хлебные крошки (18px / 26px, gap 15px, без обрезки на узких экранах) --}}
        <nav aria-label="Хлебные крошки" class="flex items-center gap-[15px] text-[15px] sm:text-[18px] leading-[26px] text-[#37241B] overflow-x-auto no-scrollbar whitespace-nowrap">
            <a href="{{ url('/') }}" class="font-normal hover:text-[#91B5D5] transition-colors shrink-0">Арт-Медика</a>
            <span class="font-normal shrink-0">&gt;</span>
            <a href="{{ url('/services') }}" class="font-medium hover:text-[#91B5D5] transition-colors shrink-0">Услуги</a>
            <span class="font-normal shrink-0">&gt;</span>
            <span class="font-medium shrink-0">{{ $categoryTitle }}</span>
        </nav>

        {{-- Заголовок раздела (Пластика лица ↗) --}}
        <div>
            <a href="{{ url('/services/' . $categorySlug) }}" class="inline-flex items-center gap-1 sm:gap-1.5 text-[24px] sm:text-[32px] lg:text-[40px] leading-[1.3] text-[#91B5D5] font-medium hover:opacity-80 transition-opacity w-fit">
                <span>{{ $categoryTitle }}</span>
                <svg class="w-[18px] h-[20px] sm:w-[23.5px] sm:h-[25.6px] shrink-0" viewBox="0 0 24 26" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 20L19 6M8 6h11v11" />
                </svg>
            </a>
        </div>

        {{-- Сетка карточек процедур: на мобильном 1 в ряд (h-96px, gap-12px), на десктопе 3 в ряд (h-244px, gap-20px) --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-[12px] sm:gap-[16px] lg:gap-[20px]">
            @foreach ($procedures as $item)
            <a
                href="{{ url('/services/' . $categorySlug . '/' . $item['slug']) }}"
                class="group w-full h-[96px] sm:h-[180px] lg:h-[220px] xl:h-[244px] rounded-[20px] bg-[#F4F7FF] hover:bg-[#91B5D5]/25 p-4 sm:p-6 flex items-center justify-center text-center transition-colors">
                <h2 class="text-[20px] sm:text-[28px] lg:text-[34px] xl:text-[40px] leading-[1.3] font-medium text-[#212529] group-hover:text-[#37241B] transition-colors">
                    {{ $item['name'] }}
                </h2>
            </a>
            @endforeach
        </div>
    </section>
</x-layouts.art-medica>
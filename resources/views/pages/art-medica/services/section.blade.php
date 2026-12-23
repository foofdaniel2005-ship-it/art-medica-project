@php
$sectionTitle = 'Пластическая хирургия';
$sectionSlug = 'plasticheskaya-hirurgiya';

$subcategories = [
[
'title' => 'Пластика лица',
'slug' => 'plastika-lica',
'description' => 'С учётом сложившейся международной обстановки, новая модель организационной деятельности влечет за собой процесс внедрения и модернизации соответствующих условий активизации.',
'image' => asset('images/png/section-uxod-face.png'),
],
[
'title' => 'Пластика груди',
'slug' => 'plastika-grudi',
'description' => 'С учётом сложившейся международной обстановки, новая модель организационной деятельности влечет за собой процесс внедрения и модернизации соответствующих условий активизации.',
'image' => asset('images/png/section-plastic-body.png'),
],
[
'title' => 'Пластика тела',
'slug' => 'plastika-tela',
'description' => 'С учётом сложившейся международной обстановки, новая модель организационной деятельности влечет за собой процесс внедрения и модернизации соответствующих условий активизации.',
'image' => asset('images/png/section-plastic.png'),
],
[
'title' => 'Интимная пластика для мужчин',
'slug' => 'intimnaya-plastika',
'description' => 'С учётом сложившейся международной обстановки, новая модель организационной деятельности влечет за собой процесс внедрения и модернизации соответствующих условий активизации.',
'image' => asset('images/png/section-intim.png'),
],
[
'title' => 'Комбо-операции',
'slug' => 'kombo-operacii',
'description' => 'С учётом сложившейся международной обстановки, новая модель организационной деятельности влечет за собой процесс внедрения и модернизации соответствующих условий активизации.',
'image' => asset('images/png/section-combo.png'),
],
[
'title' => 'Другие услуги',
'slug' => 'drugie-uslugi',
'description' => 'С учётом сложившейся международной обстановки, новая модель организационной деятельности влечет за собой процесс внедрения и модернизации соответствующих условий активизации.',
'image' => asset('images/png/section-other.png'),
],
];
@endphp

<x-layouts.art-medica
    title="{{ $sectionTitle }} — услуги центра Арт-Медика"
    description="{{ $sectionTitle }} в медико-косметологическом центре Арт-Медика: современные методики, опытные хирурги и индивидуальный подход."
    keywords="{{ $sectionTitle }}, услуги Арт-Медика, пластическая хирургия Челябинск">
    <section class="art-container pt-5 pb-16 lg:pt-6 lg:pb-24 flex flex-col gap-5 sm:gap-8 lg:gap-10">
        {{-- Хлебные крошки --}}
        <nav aria-label="Хлебные крошки" class="flex items-center gap-[15px] text-[16px] leading-[24px] text-[#392D24] overflow-x-auto no-scrollbar whitespace-nowrap">
            <a href="{{ url('/') }}" class="font-normal text-[#000000] hover:text-[#91B5D5] transition-colors shrink-0">Арт-Медика</a>
            <span class="font-normal text-[#000000] shrink-0">&gt;</span>
            <a href="{{ url('/services') }}" class="font-normal hover:text-[#91B5D5] transition-colors shrink-0">Услуги</a>
            <span class="font-normal text-[#000000] shrink-0">&gt;</span>
            <span class="font-normal shrink-0">{{ $sectionTitle }}</span>
        </nav>

        {{-- Заголовок секции --}}
        <div class="grid grid-cols-1 lg:grid-cols-[260px_1fr] xl:grid-cols-[448px_1fr] gap-2.5 lg:gap-12 items-start">
            <a href="{{ url('/services/' . $sectionSlug) }}" class="inline-flex items-center gap-1.5 text-[24px] sm:text-[32px] lg:text-[40px] leading-[1.3] text-[#91B5D5] font-medium hover:opacity-80 transition-opacity w-fit">
                <span>{{ $sectionTitle }}</span>
                <svg class="w-[18px] h-[20px] sm:w-[23.5px] sm:h-[25.6px] shrink-0" viewBox="0 0 24 26" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 20L19 6M8 6h11v11" />
                </svg>
            </a>

            <h1 class="text-[clamp(24px,2.1vw,40px)] leading-[1.3] font-medium text-[#37241B]">
                <span class="inline-block w-24 sm:w-32 lg:w-48 xl:w-[290px]"></span>Подбираем для вас самые актуальные и интересные проекты из нашей практики, медицины и эстетической хирургии, с заботой о вас.
            </h1>
        </div>

        {{-- Список карточек подразделов --}}
        <div class="flex flex-col gap-5">
            @foreach ($subcategories as $sub)
            <a
                href="{{ url('/services/' . $sectionSlug . '/' . $sub['slug']) }}"
                class="group w-full rounded-[20px] bg-[#F4F7FF] hover:bg-[#91B5D5]/15 p-4 lg:p-[20px] min-h-[151px] lg:h-[400px] xl:h-[440px] flex flex-row items-stretch justify-between gap-3 lg:gap-5 transition-colors">
                {{-- Левая часть: на мобильном только заголовок сверху; на десктопе заголовок сверху, описание по центру справа и кнопка «Подробнее» снизу --}}
                <div class="flex-1 flex flex-col justify-between gap-4 min-w-0">
                    <h2 class="text-[20px] sm:text-[28px] xl:text-[36px] leading-[1.3] font-medium text-[#212529] tracking-[0.02em] max-w-[18ch] lg:max-w-none">
                        {{ $sub['title'] }}
                    </h2>

                    {{-- Описание посередине (только на десктопе lg+, как в макете image_1fjd4t.png) --}}
                    <div class="hidden lg:flex justify-end my-auto">
                        <p class="w-full max-w-[425px] text-[17px] xl:text-[20px] leading-[26px] font-normal text-[#212529]">
                            {{ $sub['description'] }}
                        </p>
                    </div>

                    {{-- Кнопка «Подробнее» внизу слева (на десктопе lg+) --}}
                    <div class="hidden lg:block">
                        <span class="inline-flex items-center justify-center rounded-full bg-[#37241B] group-hover:bg-[#212529] text-white text-[20px] xl:text-[24px] leading-[31px] font-medium tracking-[0.03em] px-[40px] py-[16px] transition-colors">
                            Подробнее
                        </span>
                    </div>
                </div>

                {{-- Правая часть: Фото (165x119px на мобильном, 553x400px на десктопе, скругление 10px) --}}
                <div class="w-[165px] h-[119px] sm:w-[240px] sm:h-[175px] lg:w-[440px] lg:h-full xl:w-[553px] shrink-0 rounded-[10px] overflow-hidden bg-[#D9D9D9] self-center lg:self-stretch">
                    <img
                        src="{{ $sub['image'] }}"
                        alt="{{ $sub['title'] }}"
                        class="size-full object-cover group-hover:scale-105 transition-transform duration-300">
                </div>
            </a>
            @endforeach
        </div>
    </section>
</x-layouts.art-medica>
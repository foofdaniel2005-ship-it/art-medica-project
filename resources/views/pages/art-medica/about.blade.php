@php
$clinicStats = [
['10+', 'обучений в год проходят специалисты центра'],
['20', 'проектов уже было реализовано в нашей клинике'],
['90%', 'положительных отзывов'],
];

$outpatientLinks = [
['Оториноларингология', '/services/otorinolaringologiya'],
['Косметология', '/services/kosmetologiya'],
['Дерматология', '/services/dermatologiya'],
['Венерология', '/services/dermatologiya'],
['Эстетическая гинекология', '/services/esteticheskaya-ginekologiya'],
['Неврология', '/services/nevrologiya-i-refleksoterapiya'],
['Диагностика', '/services/terapevticheskij-priem'],
['Терапевтические услуги', '/services/terapevticheskij-priem'],
];

$procedureFilters = [
'Все',
'Блефаропластика',
'Ринопластика',
'Фэйслифтинг',
'Коррекция губ',
'Нитевой лифтинг',
'Маммопластика',
'Липосакция',
'Липофилинг',
];
@endphp

<x-layouts.art-medica
    title="О клинике — медико-косметологический центр Арт-Медика"
    description="Центр «Арт-Медика» — партнер ЮУГМУ, клиническая база МЦНМФО. Поликлиническое и стационарное отделения пластической хирургии и косметологии в Челябинске."
    keywords="о клинике Арт-Медика, стационарное отделение, поликлиническое отделение, пластическая хирургия Челябинск">
    <section class="art-container pt-5 pb-16 lg:pt-6 lg:pb-24 flex flex-col gap-10 lg:gap-[52px]">
        {{-- Хлебные крошки (18px / 26px, gap 15px) --}}
        <nav aria-label="Хлебные крошки" class="flex items-center gap-[15px] text-[15px] sm:text-[18px] leading-[26px]">
            <a href="{{ url('/') }}" class="font-normal text-[#000000] hover:text-[#91B5D5] transition-colors">Арт-Медика</a>
            <span class="font-normal text-[#000000]">&gt;</span>
            <span class="font-medium text-[#392D24]">О клинике</span>
        </nav>

        {{-- 1. О КЛИНИКЕ --}}
        <div class="flex flex-col gap-6 lg:gap-[52px]">
            <div class="grid grid-cols-1 lg:grid-cols-[260px_1fr] xl:grid-cols-[384px_1fr] gap-3 lg:gap-12 items-start">
                <a href="{{ url('/about') }}" class="inline-flex items-center gap-1.5 text-[20px] sm:text-[28px] lg:text-[34px] xl:text-[40px] leading-[1.3] text-[#91B5D5] font-medium hover:opacity-80 transition-opacity w-fit">
                    <span>О клинике</span>
                    <svg class="w-[18px] h-[20px] sm:w-[23.5px] sm:h-[25.6px] shrink-0" viewBox="0 0 24 26" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 20L19 6M8 6h11v11" />
                    </svg>
                </a>

                <h1 class="text-[clamp(20px,2.1vw,40px)] leading-[1.3] font-medium text-[#37241B]">
                    <span class="inline-block w-16 sm:w-32 lg:w-48 xl:w-[290px]"></span>Превращаем заветные мечты пациентов в реальность, невзирая на сложность задачи
                </h1>
            </div>

            <div class="grid items-stretch gap-5 lg:gap-6 min-[1440px]:grid-cols-[.41fr_.59fr]">
                <img
                    src="{{ asset('images/png/clinic-interior.png') }}"
                    alt="Операционная клиники Арт-Медика"
                    class="aspect-[1.45] w-full rounded-[20px] object-cover min-[1440px]:aspect-[1.16]">

                <div class="flex h-full min-w-0 flex-col justify-between gap-6 text-[clamp(16px,1.46vw,28px)] leading-[1.29] font-normal">
                    <div class="space-y-5">
                        <p class="text-[#212529]">Центр «Арт-Медика» — партнер ЮУГМУ, клиническая база «Межрегионального центра непрерывного медицинского и фармацевтического образования» (г. Москва). Наша клиника является участником международных проектов в направлении "Пластическая хирургия и косметология".</p>
                        <p class="text-[#212529]">Качество результата обеспечивает инновационное высокотехнологичное хирургическое, эндоскопическое и лазерное оборудование.</p>
                    </div>

                    {{-- На мобильном первые 2 плашки в ряд, третья на всю ширину; с sm+ все 3 в ряд --}}
                    <dl class="grid grid-cols-2 sm:grid-cols-3 gap-2.5 lg:gap-5">
                        @foreach($clinicStats as [$number, $label])
                        <div @class([ 'min-w-0 rounded-[12px] bg-[#F4F7FF] p-4 sm:p-5 text-[#37241B] lg:p-6' , 'col-span-2 sm:col-span-1'=> $loop->last,
                            ])>
                            <dt class="text-[clamp(28px,3.34vw,64px)] leading-[1.28] font-medium">{{ $number }}</dt>
                            <dd class="mt-1.5 text-[clamp(14px,1.25vw,24px)] leading-[1.33] break-words">{{ $label }}</dd>
                        </div>
                        @endforeach
                    </dl>
                </div>
            </div>
        </div>

        {{-- 2. ПОЛИКЛИНИЧЕСКОЕ И СТАЦИОНАРНОЕ ОТДЕЛЕНИЕ (Общий блок #F4F7FF, rounded-[20px], py-[50px] px-[20px]) --}}
        <div class="w-full rounded-[20px] bg-[#F4F7FF] px-5 py-8 sm:px-8 sm:py-10 lg:px-[20px] lg:py-[50px]">
            <div class="grid grid-cols-1 lg:grid-cols-[36%_1fr] xl:grid-cols-[38%_1fr] gap-8 lg:gap-12 items-start">
                {{-- Левая колонка: Поликлиническое отделение --}}
                <div class="flex flex-col gap-5">
                    <div class="space-y-1.5">
                        <h2 class="text-[clamp(24px,1.88vw,36px)] leading-[1.22] font-medium text-[#37241B]">
                            Поликлиническое отделение
                        </h2>
                        <p class="text-[16px] sm:text-[20px] leading-[28px] font-normal text-[#37241B]">
                            Вы можете получить помощь по направлениям:
                        </p>
                    </div>

                    <ul class="flex flex-col gap-2.5 text-[16px] sm:text-[20px] leading-[28px] font-normal text-[#37241B]">
                        @foreach($outpatientLinks as [$name, $url])
                        <li>
                            <a href="{{ url($url) }}" class="group inline-flex items-center gap-2.5 hover:text-[#91B5D5] transition-colors">
                                <svg class="w-5 h-5 sm:w-6 sm:h-6 shrink-0 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 transition-transform" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M7 17L17 7M8 7h9v9" />
                                </svg>
                                <span>{{ $name }}</span>
                            </a>
                        </li>
                        @endforeach
                    </ul>
                </div>

                {{-- Правая колонка: Стационарное отделение --}}
                <div class="flex flex-col justify-between gap-7 h-full">
                    <div class="space-y-5">
                        <h2 class="text-[clamp(24px,1.88vw,36px)] leading-[1.22] font-medium text-[#37241B]">
                            Стационарное отделение
                        </h2>

                        <div class="space-y-5 text-[16px] sm:text-[20px] leading-[28px] font-normal text-[#37241B] max-w-[930px]">
                            <p>
                                На территории отделения мы ежедневно оказываем помощь даже самым маленьким пациентам, выполняя полный спектр операций по направлению «Лор-хирургия», одним из самых востребованных остаются аденотомия и септопластика (исправление носовой перегородки).
                            </p>
                            <p>
                                В стационарном отделении к вашим услугам палата европейского уровня с 3-х разовым питанием. Медицинская сестра будет сопровождать Вас 24 часа в сутки для создания самых комфортных условий.
                            </p>
                            <p>
                                Также в стационарном отделении мы оказываем полный спектр операций по направлению «Пластическая хирургия», особое место занимает проект «Доступная пластическая хирургия из Милана».
                            </p>
                        </div>
                    </div>

                    {{-- Нижний ряд: Кнопка «Подробнее» слева + 2 официальные ссылки справа --}}
                    <div class="flex flex-col xl:flex-row xl:items-end justify-between gap-6 pt-1">
                        <a
                            href="{{ url('/projects/plasticheskaya-hirurgiya-iz-milana') }}"
                            class="w-fit inline-flex items-center justify-center rounded-full bg-[#37241B] hover:bg-[#212529] text-white text-[15px] sm:text-[16px] leading-[20px] font-semibold px-[40px] py-[16px] transition-colors shrink-0">
                            Подробнее
                        </a>

                        <div class="flex flex-col xl:items-end gap-1.5 text-[14px] sm:text-[20px] leading-[26px] font-normal text-[#37241B]">
                            <a href="https://minzdrav.gov.ru" target="_blank" rel="noopener noreferrer" class="underline hover:text-[#91B5D5] transition-colors">
                                Сайт Министерства здравоохранения Российской Федерации
                            </a>
                            <a href="http://pravo.gov.ru" target="_blank" rel="noopener noreferrer" class="underline hover:text-[#91B5D5] transition-colors">
                                Официальный интернет-портал правовой информации
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- 3. РЕЗУЛЬТАТ ОПЕРАЦИЙ --}}
        <div class="flex flex-col gap-5 lg:gap-10" x-data="{ activeFilter: 'Все' }">
            <div class="grid grid-cols-1 lg:grid-cols-[260px_1fr] xl:grid-cols-[448px_1fr] gap-3 lg:gap-12 items-start">
                <a href="{{ url('/services') }}" class="inline-flex items-center gap-1.5 text-[20px] sm:text-[28px] lg:text-[34px] xl:text-[40px] leading-[1.3] text-[#91B5D5] font-medium hover:opacity-80 transition-opacity w-fit">
                    <span>Результат операций</span>
                    <svg class="w-[18px] h-[20px] sm:w-[23.5px] sm:h-[25.6px] shrink-0" viewBox="0 0 24 26" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 20L19 6M8 6h11v11" />
                    </svg>
                </a>
                <h2 class="text-[clamp(20px,2.1vw,40px)] leading-[1.3] font-medium text-[#212529]">
                    <span class="inline-block w-16 sm:w-32 lg:w-48 xl:w-[290px]"></span>Мы гордимся результатами, которых достигаем вместе с нашими пациентами благодаря современным методикам и золотым рукам хирургов. Убедитесь сами, как тонко и естественно мы умеем работать с красотой.
                </h2>
            </div>

            {{-- Горизонтальные фильтры без скроллбара (rounded-[6px]) --}}
            <div @wheel.prevent="$el.scrollLeft += $event.deltaY" class="flex flex-nowrap items-center gap-3 lg:gap-5 overflow-x-auto no-scrollbar select-none">
                @foreach($procedureFilters as $filter)
                <button
                    type="button"
                    @click="activeFilter = '{{ $filter }}'"
                    :class="activeFilter === '{{ $filter }}' ? 'bg-[#37241B] text-white font-medium' : 'bg-[#F4F7FF] text-[#212529] font-normal'"
                    class="shrink-0 whitespace-nowrap px-6 py-3 rounded-[6px] text-[15px] sm:text-[18px] leading-[26px] transition-colors cursor-pointer">
                    {{ $filter }}
                </button>
                @endforeach
            </div>

            {{-- На мобильном (< sm): свайп-лента по 1 карточке с краем следующей; на десктопе: сетка 2/3 колонки --}}
            <div
                x-ref="resultsTrack"
                class="flex sm:grid sm:grid-cols-2 lg:grid-cols-3 gap-3.5 sm:gap-4 lg:gap-5 overflow-x-auto sm:overflow-visible snap-x snap-mandatory no-scrollbar -mx-4 px-4 sm:mx-0 sm:px-0">
                @foreach ([
                ['images/png/before-after-3.png', 'Ринопластика'],
                ['images/png/before-after-2.png', 'Маммопластика'],
                ['images/png/before-after-1.png', 'Маммопластика'],
                ] as [$image, $group])
                <a
                    href="{{ asset($image) }}"
                    target="_blank"
                    x-show="activeFilter === 'Все' || activeFilter === '{{ $group }}'"
                    class="group block shrink-0 w-[82%] sm:w-auto snap-start overflow-hidden rounded-[20px] bg-[#F4F7FF]"
                    aria-label="Открыть фото результата {{ $loop->iteration }}">
                    <img
                        src="{{ asset($image) }}"
                        alt="Результат операции — {{ $group }}"
                        class="aspect-[1.2] sm:aspect-[1.5] w-full object-cover blur-[10px] group-hover:blur-none transition-all duration-300">
                </a>
                @endforeach
            </div>

            {{-- Кнопки навигации (листают свайп-ленту на мобильном) --}}
            <div class="flex items-center justify-between">
                <button
                    type="button"
                    @click="$refs.resultsTrack.scrollBy({ left: -($refs.resultsTrack.clientWidth * 0.85), behavior: 'smooth' })"
                    aria-label="Предыдущий слайд"
                    class="size-12 sm:size-[60px] rounded-[6px] bg-[#37241B] hover:bg-[#212529] text-white flex items-center justify-center transition-colors cursor-pointer">
                    <svg class="w-6 h-6 sm:w-8 sm:h-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M19 12H5M11 6l-6 6 6 6" />
                    </svg>
                </button>
                <button
                    type="button"
                    @click="$refs.resultsTrack.scrollBy({ left: ($refs.resultsTrack.clientWidth * 0.85), behavior: 'smooth' })"
                    aria-label="Следующий слайд"
                    class="size-12 sm:size-[60px] rounded-[6px] bg-[#37241B] hover:bg-[#212529] text-white flex items-center justify-center transition-colors cursor-pointer">
                    <svg class="w-6 h-6 sm:w-8 sm:h-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 12h14M13 6l6 6-6 6" />
                    </svg>
                </button>
            </div>
        </div>
    </section>
</x-layouts.art-medica>
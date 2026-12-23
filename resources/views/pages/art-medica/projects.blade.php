<x-layouts.art-medica
    title="Проекты клиники — Арт-Медика"
    description="Социальные и международные проекты клиники Арт-Медика: «Красота в тебе», «Доступная пластическая хирургия из Милана в России», «Европейская блефаро-пластика»."
    keywords="проекты Арт-Медика, Красота в тебе, пластическая хирургия Челябинск, европейская блефаропластика">
    <section class="art-container pt-5 pb-16 lg:pt-6 lg:pb-24 flex flex-col gap-6 lg:gap-10">
        {{-- Хлебные крошки (18px / 26px, цвет #37241B, gap 15px) --}}
        <nav aria-label="Хлебные крошки" class="flex items-center gap-[15px] text-[15px] sm:text-[18px] leading-[26px] text-[#37241B]">
            <a href="{{ url('/') }}" class="font-normal hover:text-[#91B5D5] transition-colors">Арт-Медика</a>
            <span class="font-normal">&gt;</span>
            <span class="font-medium">Проекты</span>
        </nav>

        {{-- Заголовок секции --}}
        <div class="grid grid-cols-1 lg:grid-cols-[260px_1fr] xl:grid-cols-[384px_1fr] gap-3 lg:gap-12 items-start">
            <a href="{{ url('/projects') }}" class="inline-flex items-center gap-1.5 text-[20px] sm:text-[28px] lg:text-[34px] xl:text-[40px] leading-[1.3] text-[#91B5D5] font-medium hover:opacity-80 transition-opacity w-fit">
                <span>Проекты</span>
                <svg class="w-[18px] h-[20px] sm:w-[23.5px] sm:h-[25.6px] shrink-0" viewBox="0 0 24 26" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 20L19 6M8 6h11v11" />
                </svg>
            </a>

            <h1 class="text-[clamp(20px,2.1vw,40px)] leading-[1.3] font-medium text-[#37241B]">
                <span class="inline-block w-16 sm:w-32 lg:w-48 xl:w-[290px]"></span>Подбираем для вас самые актуальные и интересные проекты из нашей практики, медицины и эстетической хирургии, с заботой о вас
            </h1>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 items-stretch">
            @foreach ($projects as $project)
            <article class="group bg-[#F4F7FF] hover:bg-[#91B5D5]/15 rounded-[20px] p-4 sm:p-5 flex flex-col lg:flex-row items-stretch gap-5 transition-colors">
                {{-- Фото проекта слева (половина ширины карточки, скругление 10px) --}}
                <a
                    href="{{ $project['url'] }}"
                    class="w-full lg:w-[49.5%] aspect-[16/10] lg:aspect-auto lg:min-h-[420px] xl:min-h-[517px] shrink-0 rounded-[10px] overflow-hidden bg-[#91B5D5]/20 block">
                    <img
                        src="{{ $project['image'] }}"
                        alt="{{ $project['title'] }}"
                        class="size-full object-cover group-hover:scale-105 transition-transform duration-300">
                </a>

                {{-- Правая колонка: верх (Проекты + стрелка), центр (заголовок + описание + кнопка), низ (дата) --}}
                <div class="flex-1 flex flex-col justify-between gap-4 py-0.5">
                    <div class="flex items-center justify-between gap-3">
                        <span class="text-[14px] sm:text-[16px] leading-[20px] text-[#1D293D]">
                            Проекты
                        </span>

                        <a href="{{ $project['url'] }}" aria-label="Открыть проект" class="text-[#1D293D] group-hover:translate-x-0.5 group-hover:-translate-y-0.5 transition-transform">
                            <svg class="w-5 h-5 sm:w-6 sm:h-6 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M7 17L17 7M8 7h9v9" />
                            </svg>
                        </a>
                    </div>

                    <div class="my-auto py-2">
                        <h2 class="text-[clamp(22px,1.88vw,36px)] leading-[1.22] font-medium text-[#212529] mb-3">
                            <a href="{{ $project['url'] }}" class="hover:text-[#37241B] transition-colors">
                                {{ $project['title'] }}
                            </a>
                        </h2>

                        <p class="text-[15px] sm:text-[18px] xl:text-[20px] leading-[1.4] text-[#212529] mb-5 line-clamp-4">
                            {{ $project['description'] }}
                        </p>

                        <a
                            href="{{ $project['url'] }}"
                            class="inline-flex items-center justify-center rounded-full bg-[#37241B] hover:bg-[#212529] text-white text-[15px] sm:text-[16px] leading-[20px] font-semibold px-10 py-4 transition-colors">
                            Подробнее
                        </a>
                    </div>

                    <time datetime="2025-04-07" class="text-[16px] sm:text-[20px] leading-[28px] text-[#91B5D5] font-normal">
                        {{ $project['date'] }}
                    </time>
                </div>
            </article>
            @endforeach
        </div>
    </section>
</x-layouts.art-medica>
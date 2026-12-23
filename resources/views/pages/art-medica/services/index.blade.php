@php
$serviceDirections = [
[
'title' => 'Косметология',
'slug' => 'kosmetologiya',
'descDesktop' => 'Сохраняем молодость и подчеркиваем вашу естественную красоту',
'descMobile' => 'Сохраняем молодость и подчеркиваем вашу естественную красоту',
'image' => asset('images/png/cosmetic.png'),
'mobileOrder' => 'order-1',
],
[
'title' => 'Топ-продукты',
'slug' => 'top-produkty',
'descDesktop' => 'Сохраняем молодость и подчеркиваем вашу естественную красоту',
'descMobile' => 'Эффективный уход для поддержания красоты в домашних условиях',
'image' => asset('images/png/top-products.png'),
'mobileOrder' => 'order-7',
],
[
'title' => 'Оториноларингология',
'slug' => 'otorinolaringologiya',
'descDesktop' => 'Сохраняем молодость и подчеркиваем вашу естественную красоту',
'descMobile' => 'Современная диагностика и лечение заболеваний ЛОР-органов',
'image' => asset('images/png/ororinologia.png'),
'mobileOrder' => 'order-2',
],
[
'title' => 'ЛОР-хирургия',
'slug' => 'lor-hirurgiya',
'descDesktop' => 'Сохраняем молодость и подчеркиваем вашу естественную красоту',
'descMobile' => 'Профессиональная забота о здоровье уха, горла и носа',
'image' => asset('images/png/lor.png'),
'mobileOrder' => 'order-3',
],
[
'title' => 'Эстетическая гинекология',
'slug' => 'esteticheskaya-ginekologiya',
'descDesktop' => 'Сохраняем молодость и подчеркиваем вашу естественную красоту',
'descMobile' => 'Деликатные решения для женского здоровья и уверенности',
'image' => asset('images/png/vibe.png'),
'mobileOrder' => 'order-5',
],
[
'title' => 'Дерматология',
'slug' => 'dermatologiya',
'descDesktop' => 'Сохраняем молодость и подчеркиваем вашу естественную красоту',
'descMobile' => 'Экспертная помощь для здоровья и безупречного вида вашей кожи',
'image' => asset('images/png/dermo.png'),
'mobileOrder' => 'order-6',
],
[
'title' => 'Массаж',
'slug' => 'massazh',
'descDesktop' => 'Сохраняем молодость и подчеркиваем вашу естественную красоту',
'descMobile' => 'Оздоровление организма и глубокое расслабление всего тела',
'image' => asset('images/png/kaif.png'),
'mobileOrder' => 'order-4',
],
[
'title' => 'Пластическая хирургия',
'slug' => 'plasticheskaya-hirurgiya',
'descDesktop' => 'Сохраняем молодость и подчеркиваем вашу естественную красоту',
'descMobile' => 'Эстетическая хирургия для гармонии вашей внешности',
'image' => asset('images/png/plastic.png'),
'mobileOrder' => 'order-8',
],
[
'title' => 'Неврология и рефлексотерапия',
'slug' => 'nevrologiya-i-refleksoterapiya',
'descDesktop' => 'Сохраняем молодость и подчеркиваем вашу естественную красоту',
'descMobile' => 'Восстановление функций нервной системы методами доказательной и восточной медицины',
'image' => asset('images/png/nerv.png'),
'mobileOrder' => 'order-9',
],
[
'title' => 'Терапевтический прием',
'slug' => 'terapevticheskij-priem',
'descDesktop' => 'Сохраняем молодость и подчеркиваем вашу естественную красоту',
'descMobile' => 'Первичная консультация врача с полным осмотром и эффективным лечением',
'image' => asset('images/png/tera.png'),
'mobileOrder' => 'order-10',
],
];
@endphp

<x-layouts.art-medica
    title="Услуги центра — Арт-Медика"
    description="В клинике «Арт-Медика» мы объединили многолетний опыт врачей и современные технологии, чтобы предложить вам максимально широкий спектр медицинских и эстетических услуг."
    keywords="услуги Арт-Медика, пластическая хирургия, косметология, дерматология, оториноларингология, Челябинск">
    <section class="art-container pt-5 pb-16 lg:pt-6 lg:pb-24 flex flex-col gap-6 lg:gap-10">
        {{-- Хлебные крошки (18px / 26px, цвет #37241B, gap 15px) --}}
        <nav aria-label="Хлебные крошки" class="flex items-center gap-[15px] text-[15px] sm:text-[18px] leading-[26px] text-[#37241B]">
            <a href="{{ url('/') }}" class="font-normal hover:text-[#91B5D5] transition-colors">Арт-Медика</a>
            <span class="font-normal">&gt;</span>
            <span class="font-medium">Услуги</span>
        </nav>

        {{-- Заголовок секции --}}
        <div class="grid grid-cols-1 lg:grid-cols-[260px_1fr] xl:grid-cols-[384px_1fr] gap-2.5 lg:gap-12 items-start">
            <a href="{{ url('/services') }}" class="inline-flex items-center gap-1.5 text-[24px] sm:text-[32px] lg:text-[40px] leading-[1.3] text-[#91B5D5] font-medium hover:opacity-80 transition-opacity w-fit">
                <span>Услуги</span>
                <svg class="w-[18px] h-[20px] sm:w-[23.5px] sm:h-[25.6px] shrink-0" viewBox="0 0 24 26" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 20L19 6M8 6h11v11" />
                </svg>
            </a>

            <h1 class="text-[clamp(24px,2.1vw,40px)] leading-[1.3] font-medium text-[#37241B]">
                <span class="inline-block w-20 sm:w-32 lg:w-48 xl:w-[290px]"></span>В клинике «Арт-медика» мы объединили многолетний опыт врачей и современные технологии, чтобы предложить вам максимально широкий спектр медицинских и эстетических услуг.
            </h1>
        </div>

        {{-- Сетка из 10 направлений услуг (1 колонка на мобильном с gap 44px, 2 колонки на десктопе с gap 40px) --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-y-[44px] lg:gap-x-[20px] lg:gap-y-[40px] pt-2 lg:pt-4">
            @foreach ($serviceDirections as $direction)
            <a
                href="{{ url('/services/' . $direction['slug']) }}"
                class="group flex flex-col gap-[18px] lg:gap-[20px] {{ $direction['mobileOrder'] }} lg:order-none">
                {{-- Изображение (на мобильном aspect-[388/228] rounded-[10px], на десктопе aspect-[850/504] rounded-[20px]) --}}
                <div class="w-full aspect-[388/228] lg:aspect-[850/504] rounded-[10px] lg:rounded-[20px] overflow-hidden bg-[#F4F7FF]">
                    <img
                        src="{{ $direction['image'] }}"
                        alt="{{ $direction['title'] }}"
                        class="size-full object-cover group-hover:scale-105 transition-transform duration-300">
                </div>

                {{-- Текстовая подпись под фото --}}
                <div class="flex flex-col gap-[10px] lg:gap-[12px]">
                    <h2 class="text-[24px] sm:text-[30px] xl:text-[36px] leading-[1.25] font-medium text-[#1C1B1F] lg:text-[#212529] group-hover:text-[#91B5D5] transition-colors">
                        {{ $direction['title'] }}
                    </h2>

                    <p class="lg:hidden text-[16px] leading-[24px] font-normal text-[#A09CAB]">
                        {{ $direction['descMobile'] }}
                    </p>

                    <p class="hidden lg:block text-[18px] xl:text-[20px] leading-[28px] font-normal text-[#212529]">
                        {{ $direction['descDesktop'] }}
                    </p>
                </div>
            </a>
            @endforeach
        </div>
    </section>
</x-layouts.art-medica>
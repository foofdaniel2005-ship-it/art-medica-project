<header
    x-data="{ mobileMenuOpen: false, mobileServicesOpen: false, servicesOpen: false, aboutOpen: false }"
    class="sticky top-0 z-50 w-full bg-white">
    {{-- Плавная адаптация от 390px до 2000px с шагом 100-200px --}}
    <div class="art-container h-[72px] min-[540px]:h-[84px] min-[900px]:h-[100px] min-[1280px]:h-[120px] min-[1680px]:h-[144px] flex items-center justify-between gap-3 min-[1024px]:gap-5 min-[1440px]:gap-8">

        {{-- Левая часть: Бургер (до 1150px) + Адаптивный логотип --}}
        <div class="flex items-center gap-3 min-[540px]:gap-5">
            <button
                type="button"
                @click="mobileMenuOpen = true"
                class="min-[1150px]:hidden p-1.5 text-[#212529] focus:outline-none cursor-pointer"
                aria-label="Открыть меню">
                <svg class="w-6 h-6 min-[540px]:w-7 min-[540px]:h-7" viewBox="0 0 28 28" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                    <line x1="4" y1="7" x2="24" y2="7" />
                    <line x1="4" y1="14" x2="24" y2="14" />
                    <line x1="4" y1="21" x2="24" y2="21" />
                </svg>
            </button>

            <a href="{{ url('/') }}" class="shrink-0 flex items-center">
                <picture>
                    <source media="(min-width: 1680px)" srcset="{{ asset('images/svg/logo-xl.svg') }}">
                    <source media="(min-width: 1024px)" srcset="{{ asset('images/svg/logo-lg.svg') }}">
                    <source media="(min-width: 540px)" srcset="{{ asset('images/svg/logo-md.svg') }}">
                    <img
                        src="{{ asset('images/svg/logo-sm.svg') }}"
                        alt="Арт-Медика — медико-косметологический центр"
                        class="h-[38px] min-[540px]:h-[44px] min-[768px]:h-[48px] min-[1024px]:h-[52px] min-[1440px]:h-[56px] min-[1680px]:h-[64px] w-auto transition-all duration-200">
                </picture>
            </a>
        </div>

        {{-- Центральная навигация (Desktop от 1150px: чистый текст без стрелок, как на скриншотах 1440px и 1920px) --}}
        <nav class="hidden min-[1150px]:flex items-center gap-5 min-[1280px]:gap-7 min-[1440px]:gap-9 min-[1680px]:gap-[40px] text-[15px] min-[1280px]:text-[16px] min-[1440px]:text-[18px] leading-[27px] font-medium text-[#212529]">

            {{-- О клинике --}}
            <div class="relative" @mouseenter="aboutOpen = true" @mouseleave="aboutOpen = false">
                <a
                    href="{{ url('/about') }}"
                    class="hover:text-[#91B5D5] transition-colors py-2 whitespace-nowrap block">
                    О клинике
                </a>

                <div
                    x-show="aboutOpen"
                    x-cloak
                    x-transition
                    class="absolute left-0 top-full w-60 bg-white rounded-[20px] shadow-lg border border-[#212529]/10 py-2.5 z-50 text-[16px] font-normal">
                    <a href="{{ url('/about') }}" class="block px-5 py-2 hover:bg-[#F4F7FF] hover:text-[#91B5D5] transition-colors">О клинике</a>
                    <a href="{{ url('/projects') }}" class="block px-5 py-2 hover:bg-[#F4F7FF] hover:text-[#91B5D5] transition-colors">Проекты</a>
                    <a href="{{ url('/news') }}" class="block px-5 py-2 hover:bg-[#F4F7FF] hover:text-[#91B5D5] transition-colors">Новости</a>
                    <a href="{{ url('/faq') }}" class="block px-5 py-2 hover:bg-[#F4F7FF] hover:text-[#91B5D5] transition-colors">Вопросы и ответы</a>
                    <a href="{{ url('/documents') }}" class="block px-5 py-2 hover:bg-[#F4F7FF] hover:text-[#91B5D5] transition-colors">Документы</a>
                </div>
            </div>

            {{-- Услуги --}}
            <div class="relative" @mouseenter="servicesOpen = true" @mouseleave="servicesOpen = false">
                <a
                    href="{{ url('/services') }}"
                    class="hover:text-[#91B5D5] transition-colors py-2 whitespace-nowrap block">
                    Услуги
                </a>

                <div
                    x-show="servicesOpen"
                    x-cloak
                    x-transition
                    class="absolute left-0 top-full w-72 bg-white rounded-[20px] shadow-lg border border-[#212529]/10 py-2.5 z-50 text-[16px] font-normal">
                    <a href="{{ url('/services') }}" class="block px-5 py-2 hover:bg-[#F4F7FF] hover:text-[#91B5D5] transition-colors">Все услуги</a>
                    <a href="{{ url('/price') }}" class="block px-5 py-2 hover:bg-[#F4F7FF] hover:text-[#91B5D5] transition-colors">Цены за услуги</a>
                    <a href="{{ url('/services/plasticheskaya-hirurgiya') }}" class="block px-5 py-2 hover:bg-[#F4F7FF] hover:text-[#91B5D5] transition-colors">Пластическая хирургия</a>
                    <a href="{{ url('/services/kosmetologiya') }}" class="block px-5 py-2 hover:bg-[#F4F7FF] hover:text-[#91B5D5] transition-colors">Косметология</a>
                    <a href="{{ url('/services/top-produkty') }}" class="block px-5 py-2 hover:bg-[#F4F7FF] hover:text-[#91B5D5] transition-colors">Топ-продукты</a>
                    <a href="{{ url('/services/dermatologiya') }}" class="block px-5 py-2 hover:bg-[#F4F7FF] hover:text-[#91B5D5] transition-colors">Дерматология</a>
                    <a href="{{ url('/services/otorinolaringologiya') }}" class="block px-5 py-2 hover:bg-[#F4F7FF] hover:text-[#91B5D5] transition-colors">Оториноларингология</a>
                    <a href="{{ url('/services/lor-hirurgiya') }}" class="block px-5 py-2 hover:bg-[#F4F7FF] hover:text-[#91B5D5] transition-colors">Лор-хирургия</a>
                    <a href="{{ url('/services/nevrologiya-i-refleksoterapiya') }}" class="block px-5 py-2 hover:bg-[#F4F7FF] hover:text-[#91B5D5] transition-colors">Неврология и рефлексотерапия</a>
                    <a href="{{ url('/services/esteticheskaya-ginekologiya') }}" class="block px-5 py-2 hover:bg-[#F4F7FF] hover:text-[#91B5D5] transition-colors">Эстетическая гинекология</a>
                    <a href="{{ url('/services/terapevticheskij-priem') }}" class="block px-5 py-2 hover:bg-[#F4F7FF] hover:text-[#91B5D5] transition-colors">Терапевтический приём</a>
                    <a href="{{ url('/services/massazh') }}" class="block px-5 py-2 hover:bg-[#F4F7FF] hover:text-[#91B5D5] transition-colors">Массаж</a>
                </div>
            </div>

            <a href="{{ url('/doctors') }}" class="hover:text-[#91B5D5] transition-colors whitespace-nowrap">Специалисты</a>
            <a href="{{ url('/promotions') }}" class="hover:text-[#91B5D5] transition-colors whitespace-nowrap">Акции</a>
            <a href="{{ url('/documents') }}" class="hover:text-[#91B5D5] transition-colors whitespace-nowrap">Документы</a>
            <a href="{{ url('/contacts') }}" class="hover:text-[#91B5D5] transition-colors whitespace-nowrap">Контакты</a>
        </nav>

        {{-- Правая часть: Адрес (на 1440px в 2 строки, на 1680px+ в 1 строку + часы работы снизу) и кнопка «Записаться» --}}
        <div class="flex items-center gap-4 min-[1280px]:gap-6 min-[1680px]:gap-[36px]">
            <div class="hidden min-[768px]:flex flex-col text-left text-[14px] min-[1440px]:text-[16px] leading-[20px] text-[#37241B]">
                <span class="font-semibold whitespace-nowrap">
                    Челябинск,<br class="min-[1680px]:hidden"> пр. Ленина 12а
                </span>
                <span class="hidden min-[1680px]:inline font-normal mt-0.5 whitespace-nowrap">
                    ПН–СБ с 9:00 до 20:00
                </span>
            </div>

            <a
                href="#appointment-modal"
                class="inline-flex items-center justify-center rounded-full bg-[#37241B] hover:bg-[#212529] text-white text-[14px] min-[540px]:text-[15px] min-[1440px]:text-[16px] leading-[20px] font-semibold px-6 min-[540px]:px-8 min-[1440px]:px-[40px] py-3 min-[1440px]:py-[16px] transition-colors shrink-0">
                Записаться
            </a>
        </div>
    </div>

    {{-- Мобильное выдвижное меню (340px, #FFFFFF, подложка rgba(29, 41, 61, 0.3)) --}}
    <div
        x-show="mobileMenuOpen"
        x-cloak
        class="fixed inset-0 z-50 min-[1150px]:hidden flex"
        role="dialog"
        aria-modal="true">
        <div
            x-show="mobileMenuOpen"
            x-transition.opacity.duration.200ms
            @click="mobileMenuOpen = false"
            class="fixed inset-0 bg-[#1D293D]/30"></div>

        <div
            x-show="mobileMenuOpen"
            x-transition:enter="transition ease-out duration-250 transform"
            x-transition:enter-start="-translate-x-full"
            x-transition:enter-end="translate-x-0"
            x-transition:leave="transition ease-in duration-200 transform"
            x-transition:leave-start="translate-x-0"
            x-transition:leave-end="-translate-x-full"
            class="relative z-10 w-[340px] max-w-[85vw] h-full bg-white flex flex-col gap-[32px] p-[16px] overflow-y-auto shadow-xl">
            {{-- Шапка меню: логотип 36px + крестик 32px --}}
            <div class="flex items-center justify-between gap-4">
                <a href="{{ url('/') }}" @click="mobileMenuOpen = false" class="shrink-0">
                    <img src="{{ asset('images/svg/logo-sm.svg') }}" alt="Арт-Медика" class="h-[36px] w-auto">
                </a>

                <button
                    type="button"
                    @click="mobileMenuOpen = false"
                    class="size-[32px] flex items-center justify-center text-[#212529] hover:text-[#91B5D5] transition-colors cursor-pointer"
                    aria-label="Закрыть меню">
                    <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                        <line x1="5" y1="5" x2="19" y2="19" />
                        <line x1="19" y1="5" x2="5" y2="19" />
                    </svg>
                </button>
            </div>

            {{-- Навигация (20px / 28px, font-medium, #37241B, gap-[12px]) --}}
            <nav class="flex flex-col items-start gap-[12px] text-[#37241B]">
                {{-- Аккордеон «Услуги ↓ / ↑» --}}
                <div class="flex flex-col items-start gap-[12px] w-full">
                    <button
                        type="button"
                        @click="mobileServicesOpen = !mobileServicesOpen"
                        class="inline-flex items-center gap-[8px] text-[20px] leading-[28px] font-medium text-[#37241B] cursor-pointer">
                        <span>Услуги</span>
                        <svg
                            class="size-[24px] text-[#212529] transition-transform duration-200"
                            :class="{ 'rotate-180': mobileServicesOpen }"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round">
                            <path d="M12 5v14M6 13l6 6 6-6" />
                        </svg>
                    </button>

                    <div
                        x-show="mobileServicesOpen"
                        x-collapse
                        class="flex flex-col items-start gap-[12px] text-[18px] leading-[22px] font-normal text-[#37241B]">
                        <a href="{{ url('/services/plasticheskaya-hirurgiya') }}" class="hover:text-[#91B5D5] transition-colors">Пластическая хирургия</a>
                        <a href="{{ url('/services/kosmetologiya') }}" class="hover:text-[#91B5D5] transition-colors">Косметология</a>
                        <a href="{{ url('/services/top-produkty') }}" class="hover:text-[#91B5D5] transition-colors">Топ-продукты</a>
                        <a href="{{ url('/services/dermatologiya') }}" class="hover:text-[#91B5D5] transition-colors">Дерматология</a>
                        <a href="{{ url('/services/otorinolaringologiya') }}" class="hover:text-[#91B5D5] transition-colors">Оториноларингология</a>
                        <a href="{{ url('/services/lor-hirurgiya') }}" class="hover:text-[#91B5D5] transition-colors">Лор-хирургия</a>
                        <a href="{{ url('/services/nevrologiya-i-refleksoterapiya') }}" class="hover:text-[#91B5D5] transition-colors">Неврология и рефлексотерапия</a>
                        <a href="{{ url('/services/esteticheskaya-ginekologiya') }}" class="hover:text-[#91B5D5] transition-colors">Эстетическая гинекология</a>
                        <a href="{{ url('/services/terapevticheskij-priem') }}" class="hover:text-[#91B5D5] transition-colors">Терапевтический приём</a>
                        <a href="{{ url('/services/massazh') }}" class="hover:text-[#91B5D5] transition-colors">Массаж</a>
                    </div>
                </div>

                {{-- Остальные пункты меню (20px / 28px, font-medium, #37241B) --}}
                <a href="{{ url('/about') }}" class="text-[20px] leading-[28px] font-medium hover:text-[#91B5D5] transition-colors">О клинике</a>
                <a href="{{ url('/doctors') }}" class="text-[20px] leading-[28px] font-medium hover:text-[#91B5D5] transition-colors">Специалисты</a>
                <a href="{{ url('/services') }}" class="text-[20px] leading-[28px] font-medium hover:text-[#91B5D5] transition-colors">Услуги</a>
                <a href="{{ url('/projects') }}" class="text-[20px] leading-[28px] font-medium hover:text-[#91B5D5] transition-colors">Проекты</a>
                <a href="{{ url('/promotions') }}" class="text-[20px] leading-[28px] font-medium hover:text-[#91B5D5] transition-colors">Акции</a>
                <a href="{{ url('/news') }}" class="text-[20px] leading-[28px] font-medium hover:text-[#91B5D5] transition-colors">Новости</a>
                <a href="{{ url('/price') }}" class="text-[20px] leading-[28px] font-medium hover:text-[#91B5D5] transition-colors">Цены</a>
                <a href="{{ url('/contacts') }}" class="text-[20px] leading-[28px] font-medium hover:text-[#91B5D5] transition-colors">Контакты</a>
                <a href="{{ url('/documents') }}" class="text-[20px] leading-[28px] font-medium hover:text-[#91B5D5] transition-colors">Документы</a>
                <a href="{{ url('/faq') }}" class="text-[20px] leading-[28px] font-medium hover:text-[#91B5D5] transition-colors">Вопросы и ответы</a>
            </nav>
        </div>
    </div>
</header>
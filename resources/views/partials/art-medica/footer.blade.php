<footer class="w-full bg-[#F4F7FF] text-[#212529] mt-auto pt-[28px] min-[768px]:pt-[44px] min-[1150px]:pt-[60px]">
    <div class="art-container pb-[20px] min-[768px]:pb-[30px] min-[1150px]:pb-[40px]">

        {{-- МОБИЛЬНАЯ И ПЛАНШЕТНАЯ ВЕРСИЯ (до 1150px) --}}
        <div class="min-[1150px]:hidden flex flex-col gap-5 min-[768px]:gap-7">
            {{-- Верхний ряд: Адаптивный логотип + 3 иконки соцсетей --}}
            <div class="flex items-center justify-between gap-4">
                <a href="{{ url('/') }}" class="shrink-0">
                    <picture>
                        <source media="(min-width: 768px)" srcset="{{ asset('images/svg/logo-lg.svg') }}">
                        <source media="(min-width: 540px)" srcset="{{ asset('images/svg/logo-md.svg') }}">
                        <img
                            src="{{ asset('images/svg/logo-sm.svg') }}"
                            alt="Арт-Медика"
                            class="h-[36px] min-[540px]:h-[42px] min-[768px]:h-[48px] w-auto transition-all duration-200">
                    </picture>
                </a>

                <div class="flex items-center gap-[14px]">
                    <a href="#" target="_blank" rel="noopener" aria-label="МАКС" class="size-[36px] min-[768px]:size-[44px] rounded-full overflow-hidden hover:opacity-85 transition-opacity">
                        <img src="{{ asset('images/icons-message/max-icon.svg') }}" alt="МАКС" class="size-full object-cover">
                    </a>
                    <a href="#" target="_blank" rel="noopener" aria-label="ВКонтакте" class="size-[36px] min-[768px]:size-[44px] rounded-full overflow-hidden hover:opacity-85 transition-opacity">
                        <img src="{{ asset('images/icons-message/vk-icon.svg') }}" alt="ВКонтакте" class="size-full object-cover">
                    </a>
                    <a href="#" target="_blank" rel="noopener" aria-label="Telegram" class="size-[36px] min-[768px]:size-[44px] rounded-full overflow-hidden hover:opacity-85 transition-opacity">
                        <img src="{{ asset('images/icons-message/tg-icon.svg') }}" alt="Telegram" class="size-full object-cover">
                    </a>
                </div>
            </div>

            {{-- Контакты и действия --}}
            <div class="grid grid-cols-1 min-[768px]:grid-cols-2 gap-5">
                <ul class="space-y-3 text-[16px] leading-[24px] font-medium text-[#212529]">
                    <li class="flex items-center gap-2">
                        <svg class="w-5 h-5 shrink-0 text-[#212529]" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5a2.5 2.5 0 0 1 0-5 2.5 2.5 0 0 1 0 5z" />
                        </svg>
                        <span>Челябинск, пр. Ленина 12а</span>
                    </li>
                    <li class="flex items-center gap-2">
                        <svg class="w-5 h-5 shrink-0 text-[#212529]" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M6.62 10.79a15.05 15.05 0 0 0 6.59 6.59l2.2-2.2a1 1 0 0 1 1.01-.24c1.12.37 2.33.57 3.58.57a1 1 0 0 1 1 1V20a1 1 0 0 1-1 1C10.07 21 3 13.93 3 5a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.46.57 3.58a1 1 0 0 1-.25 1.01l-2.2 2.2z" />
                        </svg>
                        <a href="tel:+73517751918" class="hover:text-[#91B5D5] transition-colors">+7 (351) 775-19-18</a>
                    </li>
                    <li class="flex items-center gap-2">
                        <svg class="w-5 h-5 shrink-0 text-[#212529]" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4-8 5-8-5V6l8 5 8-5v2z" />
                        </svg>
                        <a href="mailto:marketing.art-medica@mail.ru" class="hover:text-[#91B5D5] transition-colors break-all">marketing.art-medica@mail.ru</a>
                    </li>
                    <li class="flex items-center gap-2">
                        <svg class="w-5 h-5 shrink-0 text-[#212529]" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm1 11H8v-2h3V6h2v7z" />
                        </svg>
                        <span>09:00 до 20:00 понедельник - суббота</span>
                    </li>
                </ul>

                <div class="flex flex-col justify-between gap-4">
                    {{-- Кнопка «Записаться» (118x40) + круглая кнопка звонка (40x40) --}}
                    <div class="flex items-center gap-3">
                        <a
                            href="#appointment-modal"
                            class="inline-flex items-center justify-center rounded-full bg-[#37241B] hover:bg-[#212529] text-white text-[14px] leading-[18px] font-normal px-5 py-3 transition-colors">
                            Записаться
                        </a>
                        <a
                            href="tel:+73517751918"
                            aria-label="Позвонить в клинику"
                            class="size-[40px] rounded-full bg-[#37241B] hover:bg-[#212529] text-white flex items-center justify-center transition-colors shrink-0">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M6.62 10.79a15.05 15.05 0 0 0 6.59 6.59l2.2-2.2a1 1 0 0 1 1.01-.24c1.12.37 2.33.57 3.58.57a1 1 0 0 1 1 1V20a1 1 0 0 1-1 1C10.07 21 3 13.93 3 5a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.46.57 3.58a1 1 0 0 1-.25 1.01l-2.2 2.2z" />
                            </svg>
                        </a>
                    </div>

                    {{-- Версия для слабовидящих + Копирайт --}}
                    <div class="space-y-3">
                        <button
                            type="button"
                            onclick="document.documentElement.classList.toggle('accessibility-mode')"
                            class="flex items-center gap-1.5 text-[16px] leading-[24px] font-medium text-[#212529] hover:text-[#91B5D5] transition-colors w-fit cursor-pointer">
                            <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M12 5C7 5 2.73 8.11 1 12.5 2.73 16.89 7 20 12 20s9.27-3.11 11-7.5C21.27 8.11 17 5 12 5zm0 12a4.5 4.5 0 1 1 0-9 4.5 4.5 0 0 1 0 9zm0-7a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5z" />
                            </svg>
                            <span>Версия для слабовидящих</span>
                        </button>

                        <div class="text-[14px] leading-[18px] font-normal text-[#212529] space-y-1">
                            <p>© Медико-косметологический центр Арт-медика 2026</p>
                            <p>Категория 18+</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ДЕСКТОПНАЯ ВЕРСИЯ (от 1150px: 1440px и 1920px) --}}
        <div class="hidden min-[1150px]:grid min-[1150px]:grid-cols-[260px_1fr_1fr_275px] min-[1440px]:grid-cols-[295px_1fr_1fr_295px] min-[1680px]:grid-cols-[377px_1fr_1fr_295px] gap-6 min-[1440px]:gap-10 items-start">

            {{-- Колонка 1: Логотип, соцсети (56x56), версия для слабовидящих, копирайт --}}
            <div class="flex flex-col gap-[30px]">
                <a href="{{ url('/') }}" class="w-fit">
                    <picture>
                        <source media="(min-width: 1680px)" srcset="{{ asset('images/svg/logo-xl.svg') }}">
                        <img
                            src="{{ asset('images/svg/logo-lg.svg') }}"
                            alt="Арт-Медика"
                            class="h-[52px] min-[1440px]:h-[60px] min-[1680px]:h-[63px] w-auto transition-all duration-200">
                    </picture>
                </a>

                <div class="flex items-center gap-[14px]">
                    <a href="#" target="_blank" rel="noopener" aria-label="МАКС" class="size-[56px] rounded-full overflow-hidden hover:opacity-85 transition-opacity">
                        <img src="{{ asset('images/icons-message/max-icon.svg') }}" alt="МАКС" class="size-full object-cover">
                    </a>
                    <a href="#" target="_blank" rel="noopener" aria-label="ВКонтакте" class="size-[56px] rounded-full overflow-hidden hover:opacity-85 transition-opacity">
                        <img src="{{ asset('images/icons-message/vk-icon.svg') }}" alt="ВКонтакте" class="size-full object-cover">
                    </a>
                    <a href="#" target="_blank" rel="noopener" aria-label="Telegram" class="size-[56px] rounded-full overflow-hidden hover:opacity-85 transition-opacity">
                        <img src="{{ asset('images/icons-message/tg-icon.svg') }}" alt="Telegram" class="size-full object-cover">
                    </a>
                </div>

                <button
                    type="button"
                    onclick="document.documentElement.classList.toggle('accessibility-mode')"
                    class="flex items-center gap-1.5 text-[16px] min-[1440px]:text-[18px] leading-[22px] font-semibold text-[#212529] hover:text-[#91B5D5] transition-colors w-fit cursor-pointer">
                    <svg class="w-6 h-6 shrink-0" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 5C7 5 2.73 8.11 1 12.5 2.73 16.89 7 20 12 20s9.27-3.11 11-7.5C21.27 8.11 17 5 12 5zm0 12a4.5 4.5 0 1 1 0-9 4.5 4.5 0 0 1 0 9zm0-7a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5z" />
                    </svg>
                    <span>Версия для слабовидящих</span>
                </button>

                <div class="text-[14px] leading-[21px] font-medium text-[#212529] space-y-1">
                    <p>© Медико-косметологический центр Арт-медика 2026</p>
                    <p>Категория 18+</p>
                </div>
            </div>

            {{-- Колонка 2: Клиника (отцентрована в своей колонке) --}}
            <div class="justify-self-center text-left">
                <h3 class="text-[16px] min-[1440px]:text-[18px] leading-[22px] font-semibold text-[#212529] mb-[20px]">Клиника</h3>
                <ul class="space-y-[12px] text-[16px] min-[1440px]:text-[18px] leading-[22px] font-normal text-[#212529]">
                    <li><a href="{{ url('/about') }}" class="hover:text-[#91B5D5] transition-colors">О клинике</a></li>
                    <li><a href="{{ url('/doctors') }}" class="hover:text-[#91B5D5] transition-colors">Специалисты</a></li>
                    <li><a href="{{ url('/services') }}" class="hover:text-[#91B5D5] transition-colors">Услуги</a></li>
                    <li><a href="{{ url('/projects') }}" class="hover:text-[#91B5D5] transition-colors">Проекты</a></li>
                    <li><a href="{{ url('/promotions') }}" class="hover:text-[#91B5D5] transition-colors">Акции</a></li>
                    <li><a href="{{ url('/news') }}" class="hover:text-[#91B5D5] transition-colors">Новости</a></li>
                    <li><a href="{{ url('/price') }}" class="hover:text-[#91B5D5] transition-colors">Цены</a></li>
                    <li><a href="{{ url('/contacts') }}" class="hover:text-[#91B5D5] transition-colors">Контакты</a></li>
                    <li><a href="{{ url('/documents') }}" class="hover:text-[#91B5D5] transition-colors">Документы</a></li>
                    <li><a href="{{ url('/faq') }}" class="hover:text-[#91B5D5] transition-colors">Вопросы и ответы</a></li>
                </ul>
            </div>

            {{-- Колонка 3: Услуги (отцентрована в своей колонке) --}}
            <div class="justify-self-center text-left">
                <h3 class="text-[16px] min-[1440px]:text-[18px] leading-[22px] font-semibold text-[#212529] mb-[20px]">Услуги</h3>
                <ul class="space-y-[12px] text-[16px] min-[1440px]:text-[18px] leading-[22px] font-normal text-[#212529]">
                    <li><a href="{{ url('/services/plasticheskaya-hirurgiya') }}" class="hover:text-[#91B5D5] transition-colors">Пластическая хирургия</a></li>
                    <li><a href="{{ url('/services/kosmetologiya') }}" class="hover:text-[#91B5D5] transition-colors">Косметология</a></li>
                    <li><a href="{{ url('/services/top-produkty') }}" class="hover:text-[#91B5D5] transition-colors">Топ-продукты</a></li>
                    <li><a href="{{ url('/services/dermatologiya') }}" class="hover:text-[#91B5D5] transition-colors">Дерматология</a></li>
                    <li><a href="{{ url('/services/otorinolaringologiya') }}" class="hover:text-[#91B5D5] transition-colors">Оториноларингология</a></li>
                    <li><a href="{{ url('/services/lor-hirurgiya') }}" class="hover:text-[#91B5D5] transition-colors">Лор-хирургия</a></li>
                    <li><a href="{{ url('/services/nevrologiya-i-refleksoterapiya') }}" class="hover:text-[#91B5D5] transition-colors">Неврология и рефлексотерапия</a></li>
                    <li><a href="{{ url('/services/esteticheskaya-ginekologiya') }}" class="hover:text-[#91B5D5] transition-colors">Эстетическая гинекология</a></li>
                    <li><a href="{{ url('/services/terapevticheskij-priem') }}" class="hover:text-[#91B5D5] transition-colors">Терапевтический приём</a></li>
                    <li><a href="{{ url('/services/massazh') }}" class="hover:text-[#91B5D5] transition-colors">Массаж</a></li>
                </ul>
            </div>

            {{-- Колонка 4: Кнопка «Записаться» (295x52) и контакты (gap 20px) --}}
            <div class="flex flex-col gap-[31px] w-full max-w-[295px] justify-self-end">
                <a
                    href="#appointment-modal"
                    class="w-full h-[52px] inline-flex items-center justify-center rounded-full bg-[#37241B] hover:bg-[#212529] text-white text-[16px] leading-[20px] font-semibold px-[40px] transition-colors">
                    Записаться
                </a>

                <ul class="space-y-[20px] text-[16px] min-[1440px]:text-[18px] leading-[22px] font-semibold text-[#212529]">
                    <li class="flex items-center gap-1.5">
                        <svg class="w-6 h-6 shrink-0 text-[#212529]" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5a2.5 2.5 0 0 1 0-5 2.5 2.5 0 0 1 0 5z" />
                        </svg>
                        <span>Челябинск, пр. Ленина 12а</span>
                    </li>
                    <li class="flex items-center gap-1.5">
                        <svg class="w-6 h-6 shrink-0 text-[#212529]" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M6.62 10.79a15.05 15.05 0 0 0 6.59 6.59l2.2-2.2a1 1 0 0 1 1.01-.24c1.12.37 2.33.57 3.58.57a1 1 0 0 1 1 1V20a1 1 0 0 1-1 1C10.07 21 3 13.93 3 5a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.46.57 3.58a1 1 0 0 1-.25 1.01l-2.2 2.2z" />
                        </svg>
                        <a href="tel:+73517751918" class="hover:text-[#91B5D5] transition-colors">+7 (351) 775-19-18</a>
                    </li>
                    <li class="flex items-center gap-1.5">
                        <svg class="w-6 h-6 shrink-0 text-[#212529]" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4-8 5-8-5V6l8 5 8-5v2z" />
                        </svg>
                        <a href="mailto:marketing.art-medica@mail.ru" class="hover:text-[#91B5D5] transition-colors break-all">marketing.art-medica@mail.ru</a>
                    </li>
                    <li class="flex items-start gap-1.5">
                        <svg class="w-6 h-6 shrink-0 text-[#212529]" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm1 11H8v-2h3V6h2v7z" />
                        </svg>
                        <span>09:00 до 20:00<br>понедельник - суббота</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    {{-- Нижняя тёмно-коричневая плашка (62px на десктопе, 60px на мобильном) --}}
    <div class="w-full bg-[#37241B] text-[#FEFEFE] py-3 min-[1150px]:py-[20px] px-4 min-[1150px]:px-10 text-left min-[1150px]:text-center text-[14px] min-[1150px]:text-[18px] leading-[18px] min-[1150px]:leading-[22px] font-normal uppercase">
        ИМЕЮТСЯ ПРОТИВОПОКАЗАНИЯ. НЕОБХОДИМА КОНСУЛЬТАЦИЯ СПЕЦИАЛИСТА
    </div>
</footer>
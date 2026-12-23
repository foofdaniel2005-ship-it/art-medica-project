<x-layouts.art-medica
    title="Контакты — медико-косметологический центр Арт-Медика"
    description="Адрес, телефоны, режим работы, электронная почта и мессенджеры клиники Арт-Медика в Челябинске: пр. Ленина, 12А."
    keywords="контакты Арт-Медика, адрес Арт-Медика Челябинск, телефон клиники, пр Ленина 12а">
    <section class="art-container pt-5 pb-16 lg:pt-6 lg:pb-24 flex flex-col gap-6 lg:gap-10">
        {{-- Хлебные крошки (18px / 26px, цвет #37241B, gap 15px) --}}
        <nav aria-label="Хлебные крошки" class="flex items-center gap-[15px] text-[15px] sm:text-[18px] leading-[26px] text-[#37241B]">
            <a href="{{ url('/') }}" class="font-normal hover:text-[#91B5D5] transition-colors">Арт-Медика</a>
            <span class="font-normal">&gt;</span>
            <span class="font-medium">Контакты</span>
        </nav>

        {{-- Заголовок секции --}}
        <div class="grid grid-cols-1 lg:grid-cols-[236px_1fr] xl:grid-cols-[384px_1fr] gap-3 lg:gap-12 items-start">
            <a href="{{ url('/contacts') }}" class="inline-flex items-center gap-1.5 text-[20px] sm:text-[28px] lg:text-[34px] xl:text-[40px] leading-[1.3] text-[#91B5D5] font-medium hover:opacity-80 transition-opacity w-fit">
                <span>Контакты</span>
                <svg class="w-[18px] h-[20px] sm:w-[23.5px] sm:h-[25.6px] shrink-0" viewBox="0 0 24 26" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 20L19 6M8 6h11v11" />
                </svg>
            </a>

            <h1 class="text-[clamp(20px,2.1vw,40px)] leading-[1.3] font-medium text-[#37241B]">
                <span class="inline-block w-16 sm:w-32 lg:w-48 xl:w-[290px]"></span>Пишите нам, когда вам удобно — даже в выходные или ночью. Ваш запрос будет обработан в ближайшее рабочее время
            </h1>
        </div>

        {{-- Карта проезда (Челябинск, пр. Ленина 12А, скругление 20px) --}}
        <a
            href="https://yandex.ru"
            target="_blank"
            rel="noopener"
            aria-label="Открыть адрес Арт-Медика на Яндекс Картах"
            class="block w-full h-[380px] sm:h-[460px] lg:h-[560px] xl:h-[643px] rounded-[20px] overflow-hidden bg-[#F4F7FF] group">
            <img
                src="{{ asset('images/png/map-contacts.png') }}"
                alt="Карта проезда — Арт-Медика, Челябинск, пр. Ленина 12А"
                class="size-full object-cover object-center group-hover:scale-[1.01] transition-transform duration-300">
        </a>

        {{-- Мобильные иконки соцсетей под картой --}}
        <div class="flex lg:hidden items-center justify-between gap-4 px-2">
            <a href="#" target="_blank" rel="noopener" aria-label="МАКС" class="size-16 rounded-full overflow-hidden hover:opacity-85 transition-opacity">
                <img src="{{ asset('images/icons-message/max-icon.svg') }}" alt="МАКС" class="size-full object-cover">
            </a>
            <a href="#" target="_blank" rel="noopener" aria-label="ВКонтакте" class="size-16 rounded-full overflow-hidden hover:opacity-85 transition-opacity">
                <img src="{{ asset('images/icons-message/vk-icon.svg') }}" alt="ВКонтакте" class="size-full object-cover">
            </a>
            <a href="#" target="_blank" rel="noopener" aria-label="Telegram" class="size-16 rounded-full overflow-hidden hover:opacity-85 transition-opacity">
                <img src="{{ asset('images/icons-message/tg-icon.svg') }}" alt="Telegram" class="size-full object-cover">
            </a>
        </div>

        {{-- Сетка карточек контактов (gap 20px, скругление 20px, отступы 32px) --}}
        <div class="grid grid-cols-1 lg:grid-cols-6 gap-4 lg:gap-5">
            {{-- 1. Адрес --}}
            <div class="order-1 lg:col-span-2 bg-[#F4F7FF] rounded-[20px] p-6 sm:p-8 flex flex-col justify-between gap-4 lg:min-h-[236px]">
                <h2 class="text-[clamp(22px,1.88vw,36px)] leading-[1.22] font-medium text-[#212529]">Адрес</h2>
                <p class="text-[clamp(16px,1.25vw,24px)] leading-[1.33] font-normal text-[#212529]">
                    454007, Челябинская область,<br>
                    г. Челябинск, проспект Ленина 12 "А"<br>
                    (рядом Театр ЧТЗ)
                </p>
            </div>

            {{-- 2. Телефоны --}}
            <div class="order-3 lg:order-2 lg:col-span-2 bg-[#F4F7FF] rounded-[20px] p-6 sm:p-8 flex flex-col justify-between gap-4 lg:min-h-[236px]">
                <h2 class="text-[clamp(22px,1.88vw,36px)] leading-[1.22] font-medium text-[#212529]">Телефоны</h2>
                <div class="text-[clamp(16px,1.25vw,24px)] leading-[1.33] font-normal text-[#212529] space-y-0.5">
                    <p><a href="tel:+73517751918" class="hover:text-[#91B5D5] transition-colors">+7 (351) 775-19-18</a> - запись на приём;</p>
                    <p><a href="tel:+73517751988" class="hover:text-[#91B5D5] transition-colors">+7 (351) 775-19-88</a> - телефон горячей линии</p>
                </div>
            </div>

            {{-- 3. E-mail --}}
            <div class="order-4 lg:order-3 lg:col-span-2 bg-[#F4F7FF] rounded-[20px] p-6 sm:p-8 flex flex-col justify-between gap-4 lg:min-h-[236px]">
                <h2 class="text-[clamp(22px,1.88vw,36px)] leading-[1.22] font-medium text-[#212529]">E-mail</h2>
                <div class="text-[clamp(16px,1.25vw,24px)] leading-[1.33] font-normal text-[#212529] space-y-0.5">
                    <p><a href="mailto:sender@artmdc.ru" class="hover:text-[#91B5D5] transition-colors break-all">sender@artmdc.ru</a> - отправка анализов</p>
                    <p><a href="mailto:marketing.art-medica@mail.ru" class="hover:text-[#91B5D5] transition-colors break-all">marketing.art-medica@mail.ru</a> - приём обращений граждан</p>
                </div>
            </div>

            {{-- 4. Сообщения --}}
            <div class="order-5 lg:order-4 lg:col-span-3 bg-[#F4F7FF] rounded-[20px] p-6 sm:p-8 flex flex-col justify-between gap-4 lg:min-h-[172px]">
                <h2 class="text-[clamp(22px,1.88vw,36px)] leading-[1.22] font-medium text-[#212529]">Сообщения</h2>
                <p class="text-[clamp(16px,1.25vw,24px)] leading-[1.33] font-normal text-[#212529]">
                    <a href="tel:+79123263460" class="hover:text-[#91B5D5] transition-colors">+7 (912) 326-34-60</a> – Telegram, MAX
                </p>
            </div>

            {{-- 5. Режим работы --}}
            <div class="order-2 lg:order-5 lg:col-span-3 bg-[#F4F7FF] rounded-[20px] p-6 sm:p-8 flex flex-col justify-between gap-4 lg:min-h-[172px]">
                <h2 class="text-[clamp(22px,1.88vw,36px)] leading-[1.22] font-medium text-[#212529]">Режим работы</h2>
                <p class="text-[clamp(16px,1.25vw,24px)] leading-[1.33] font-normal text-[#212529]">
                    ПН–СБ с 9:00 до 20:00
                </p>
            </div>
        </div>

        {{-- Десктопные иконки соцсетей справа снизу (80x80px, gap 20px) --}}
        <div class="hidden lg:flex items-center justify-end gap-5 pt-2">
            <a href="#" target="_blank" rel="noopener" aria-label="МАКС" class="size-[80px] rounded-full overflow-hidden hover:opacity-85 transition-opacity">
                <img src="{{ asset('images/icons-message/max-icon.svg') }}" alt="МАКС" class="size-full object-cover">
            </a>
            <a href="#" target="_blank" rel="noopener" aria-label="ВКонтакте" class="size-[80px] rounded-full overflow-hidden hover:opacity-85 transition-opacity">
                <img src="{{ asset('images/icons-message/vk-icon.svg') }}" alt="ВКонтакте" class="size-full object-cover">
            </a>
            <a href="#" target="_blank" rel="noopener" aria-label="Telegram" class="size-[80px] rounded-full overflow-hidden hover:opacity-85 transition-opacity">
                <img src="{{ asset('images/icons-message/tg-icon.svg') }}" alt="Telegram" class="size-full object-cover">
            </a>
        </div>
    </section>
</x-layouts.art-medica>
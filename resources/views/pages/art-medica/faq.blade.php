<x-layouts.art-medica
    title="Вопросы и ответы — медико-косметологический центр Арт-Медика"
    description="Ответы врачей клиники Арт-Медика на частые вопросы пациентов о безопасности оборудования, длительности курсов, противопоказаниях и подготовке к процедурам."
    keywords="вопросы и ответы Арт-Медика, противопоказания косметология, подготовка к процедурам Челябинск">
    <section class="art-container pt-5 pb-16 lg:pt-6 lg:pb-24 flex flex-col gap-6 lg:gap-10">
        {{-- Хлебные крошки (18px / 26px, gap 15px) --}}
        <nav aria-label="Хлебные крошки" class="flex items-center gap-[15px] text-[15px] sm:text-[18px] leading-[26px]">
            <a href="{{ url('/') }}" class="font-normal text-[#000000] hover:text-[#91B5D5] transition-colors">Арт-Медика</a>
            <span class="font-normal text-[#000000]">&gt;</span>
            <span class="font-medium text-[#392D24]">Вопросы и ответы</span>
        </nav>

        {{-- Заголовок секции --}}
        <div class="grid grid-cols-1 lg:grid-cols-[260px_1fr] xl:grid-cols-[384px_1fr] gap-3 lg:gap-12 items-start">
            <a href="{{ url('/faq') }}" class="inline-flex items-center gap-1.5 text-[20px] sm:text-[28px] lg:text-[34px] xl:text-[40px] leading-[1.3] text-[#91B5D5] font-medium hover:opacity-80 transition-opacity w-fit">
                <span>Вопросы и ответы</span>
                <svg class="w-[18px] h-[20px] sm:w-[23.5px] sm:h-[25.6px] shrink-0" viewBox="0 0 24 26" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 20L19 6M8 6h11v11" />
                </svg>
            </a>

            <h1 class="text-[clamp(20px,2.1vw,40px)] leading-[1.3] font-medium text-[#37241B]">
                <span class="inline-block w-16 sm:w-32 lg:w-48 xl:w-[290px]"></span>Прозрачность медицинской помощи начинается с понятных ответов на сложные вопросы. Мы собрали самые частые обращения пациентов и детальные разъяснения наших врачей
            </h1>
        </div>

        {{-- Аккордеон вопросов и ответов --}}
        @php
        $faqs = [
        [
        'question' => 'Насколько безопасны методы и оборудование?',
        'answer' => 'Мы используем только сертифицированные технологии и следуем строгим медицинским стандартам',
        ],
        [
        'question' => 'Сколько времени занимает курс процедур?',
        'answer' => 'Длительность курса зависит от выбранной методики и индивидуальных особенностей пациента: от одного визита до 4–6 сеансов с интервалом, который определяет врач на первичной консультации.',
        ],
        [
        'question' => 'Есть ли противопоказания?',
        'answer' => 'Да, как и у любых медицинских и косметологических вмешательств, существуют общие и индивидуальные противопоказания. Перед началом лечения врач проводит осмотр и при необходимости назначает диагностику.',
        ],
        [
        'question' => 'Можно ли сочетать несколько процедур одновременно?',
        'answer' => 'Многие аппаратные, инъекционные и хирургические методики эффективно дополняют друг друга в рамках комплексной программы. Оптимальную последовательность и совместимость процедур подбирает лечащий врач.',
        ],
        [
        'question' => 'Нужно ли проходить обследование перед процедурой?',
        'answer' => 'Для большинства косметологических процедур достаточно очной консультации специалиста. Перед пластическими операциями и инвазивными вмешательствами назначается стандартный предоперационный комплекс анализов.',
        ],
        [
        'question' => 'Какие процедуры подходят именно мне?',
        'answer' => 'Точный план коррекции врач формирует на очном приёме после диагностики состояния кожи или тканей, учитывая ваши пожелания, возрастные особенности и желаемый срок реабилитации.',
        ],
        ];
        @endphp

        <div x-data="{ openItem: 0 }" class="flex flex-col gap-3 lg:gap-5">
            @foreach ($faqs as $index => $faq)
            <div class="flex flex-col gap-3 lg:gap-5">
                <button
                    type="button"
                    @click="openItem = openItem === {{ $index }} ? null : {{ $index }}"
                    :aria-expanded="openItem === {{ $index }}"
                    class="w-full min-h-[76px] lg:min-h-[116px] rounded-[20px] bg-[#F4F7FF] hover:bg-[#91B5D5]/20 px-5 sm:px-8 py-4 sm:py-6 flex items-center justify-between gap-4 text-left transition-colors cursor-pointer">
                    <span class="text-[clamp(18px,2.1vw,40px)] leading-[1.3] font-medium text-[#212529]">
                        {{ $faq['question'] }}
                    </span>

                    {{-- Стрелка вниз (при открытии поворачивается на 180° вверх) --}}
                    <svg
                        class="w-6 h-6 lg:w-9 lg:h-9 shrink-0 text-[#212529] transition-transform duration-200"
                        :class="{ 'rotate-180': openItem === {{ $index }} }"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2.5"
                        stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="M12 5v14M6 13l6 6 6-6" />
                    </svg>
                </button>

                <div
                    x-show="openItem === {{ $index }}"
                    x-collapse
                    class="px-5 sm:px-8 text-[clamp(16px,1.46vw,28px)] leading-[1.29] font-normal text-[#212529]">
                    <p>{{ $faq['answer'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </section>
</x-layouts.art-medica>
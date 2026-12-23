@php
$documentGroups = [
[
'title' => 'Организационные документы',
'items' => [
['name' => 'Лицензия на осуществление медицинской деятельности', 'file' => '#'],
['name' => 'Выписка из ЕГРЮЛ и свидетельство о государственной регистрации', 'file' => '#'],
['name' => 'Устав ООО «МКЦ «Арт-Медика»', 'file' => '#'],
['name' => 'Реквизиты организации', 'file' => '#'],
],
],
[
'title' => 'Нормативно-правовые документы',
'items' => [
['name' => 'Свидетельство о постановке на учёт', 'file' => asset('files/svidtelstvo_uchet.pdf')],
['name' => 'Свидетельство о регистрации', 'file' => asset('files/svidetelstvo_reg.pdf')],
],
],
[
'title' => 'Другие документы',
'items' => [
['name' => 'Правила внутреннего распорядка для пациентов', 'file' => '#'],
['name' => 'Политика обработки персональных данных', 'file' => '#'],
['name' => 'График приёма граждан руководителем медицинской организации', 'file' => '#'],
],
],
];
@endphp


<x-layouts.art-medica
    title="Документы и лицензии — медико-косметологический центр Арт-Медика"
    description="Организационные, нормативно-правовые и справочные документы медико-косметологического центра «Арт-Медика» в Челябинске."
    keywords="документы Арт-Медика, лицензии клиники, нормативно-правовые документы, Челябинск">
    <section class="art-container pt-5 pb-16 lg:pt-6 lg:pb-24 flex flex-col gap-6 lg:gap-10">
        {{-- Хлебные крошки (18px / 26px, gap 15px) --}}
        <nav aria-label="Хлебные крошки" class="flex items-center gap-[15px] text-[15px] sm:text-[18px] leading-[26px]">
            <a href="{{ url('/') }}" class="font-normal text-[#000000] hover:text-[#91B5D5] transition-colors">Арт-Медика</a>
            <span class="font-normal text-[#000000]">&gt;</span>
            <span class="font-normal text-[#392D24]">Документы</span>
        </nav>

        {{-- Заголовок страницы --}}
        <div>
            <a href="{{ url('/documents') }}" class="inline-flex items-center gap-1.5 text-[24px] sm:text-[32px] lg:text-[40px] leading-[1.3] text-[#91B5D5] font-medium hover:opacity-80 transition-opacity w-fit">
                <span>Документы</span>
                <svg class="w-[18px] h-[20px] sm:w-[23.5px] sm:h-[25.6px] shrink-0" viewBox="0 0 24 26" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 20L19 6M8 6h11v11" />
                </svg>
            </a>
        </div>

        {{-- Аккордеоны категорий документов (второй блок раскрыт по умолчанию как в макете) --}}
        <div x-data="{ openSection: 1 }" class="flex flex-col gap-3 sm:gap-5">
            @foreach ($documentGroups as $index => $group)
            <div class="w-full rounded-[20px] bg-[#F4F7FF] transition-colors">
                {{-- Шапка аккордеона --}}
                <button
                    type="button"
                    @click="openSection = openSection === {{ $index }} ? null : {{ $index }}"
                    :aria-expanded="openSection === {{ $index }}"
                    class="w-full min-h-[72px] sm:min-h-[115px] px-5 sm:px-[32px] py-4 sm:py-[32px] flex items-center justify-between gap-4 text-left cursor-pointer">
                    <span class="text-[clamp(18px,2.1vw,40px)] leading-[1.28] font-medium text-[#212529]">
                        {{ $group['title'] }}
                    </span>

                    <svg
                        class="w-6 h-6 sm:w-9 sm:h-9 shrink-0 text-[#212529] transition-transform duration-200"
                        :class="{ 'rotate-180': openSection === {{ $index }} }"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2.5"
                        stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="M12 5v14M6 13l6 6 6-6" />
                    </svg>
                </button>

                {{-- Список документов внутри блока --}}
                <div
                    x-show="openSection === {{ $index }}"
                    x-collapse
                    class="px-5 sm:px-[32px] pb-6 sm:pb-[32px]">
                    <ul class="flex flex-col gap-4 sm:gap-[20px]">
                        @foreach ($group['items'] as $doc)
                        <li>
                            <a
                                href="{{ $doc['file'] }}"
                                @if ($doc['file'] !=='#' ) download="{{ $doc['name'] }}.pdf" @endif
                                class="group flex items-center justify-between gap-4 pl-2 sm:pl-[33px] text-[#212529] hover:text-[#91B5D5] transition-colors">
                                <span class="flex items-center gap-2.5 sm:gap-[10px] min-w-0">
                                    {{-- Иконка документа (FileText 33x33) --}}
                                    <svg class="w-6 h-6 sm:w-[33px] sm:h-[33px] shrink-0 text-[#212529] group-hover:text-[#91B5D5] transition-colors" viewBox="0 0 33 33" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M19.25 4.125H8.25A2.75 2.75 0 0 0 5.5 6.875v19.25a2.75 2.75 0 0 0 2.75 2.75h16.5a2.75 2.75 0 0 0 2.75-2.75V12.375L19.25 4.125Z" />
                                        <path d="M19.25 4.125v8.25h8.25" />
                                        <path d="M22 17.875H11" />
                                        <path d="M22 23.375H11" />
                                        <path d="M13.75 12.375H11" />
                                    </svg>

                                    <span class="text-[clamp(16px,1.35vw,26px)] leading-[1.27] font-normal">
                                        {{ $doc['name'] }}
                                    </span>
                                </span>

                                {{-- Иконка скачивания (Download 33x33) --}}
                                <svg class="w-6 h-6 sm:w-[33px] sm:h-[33px] shrink-0 text-[#212529] group-hover:text-[#91B5D5] transition-colors" viewBox="0 0 33 33" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M16.5 5.5v15.125" />
                                    <path d="m11 15.125 5.5 5.5 5.5-5.5" />
                                    <path d="M6.875 26.125h19.25" />
                                </svg>
                            </a>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>
            @endforeach
        </div>
    </section>
</x-layouts.art-medica>
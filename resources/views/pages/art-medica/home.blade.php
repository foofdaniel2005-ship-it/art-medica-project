@php
$heroStats = [
['20', 'лет опыта работы в сфере медицины'],
['20', 'видов медицинских направлений деятельности'],
['40+', 'квалифицированных специалистов'],
];

$clinicStats = [
['10+', 'обучений в год проходят специалисты центра'],
['20', 'проектов уже было реализовано в нашей клинике'],
['90%', 'положительных отзывов'],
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

$doctorFilters = [
'Все',
'Руководство',
'Поликлиническое отделение',
'Хирургия',
'Эстетическая гинекология',
'Косметология',
'Дерматология',
'Лор-хирургия',
'Оториноларингология',
'Маммопластика',
'Липосакция',
'Липофилинг',
];

$services = [
'Пластическая хирургия' => [
['name' => 'Пластика лица', 'img' => 'images/png/service-face.png', 'hideImgMobile' => false, 'items' => ['Блефаропластика', 'Ринопластика', 'Отопластика', 'Фэйслифтинг', 'Коррекция губ', 'Нитевой лифтинг']],
['name' => 'Пластика груди', 'img' => 'images/png/service-breast.png', 'hideImgMobile' => false, 'items' => ['Маммопластика', 'Липофилинг']],
['name' => 'Пластика тела', 'img' => 'images/png/service-abdominoplasty.png', 'hideImgMobile' => false, 'items' => ['Абдоминопластика', 'Брахиопластика', 'Липосакция', 'Подтяжка бедер']],
['name' => 'Интимная пластика для мужчин', 'img' => 'images/png/service-body.png', 'hideImgMobile' => false, 'items' => ['Интимная пластика для мужчин']],
['name' => 'Комбо-операции', 'img' => null, 'hideImgMobile' => true, 'items' => ['Маммопластика + Абдоминопластика + Лабиопластика', 'Маммопластика + Абдоминопластика', 'Маммопластика + Ринопластика', 'Маммопластика + Блефаропластика', 'Блефаропластика + Липосакция живота и талии + Липофилинг груди']],
['name' => 'Другие услуги', 'img' => 'images/png/service-skincare.png', 'hideImgMobile' => true, 'items' => ['Обследование перед операцией', 'Подготовка к операции', 'Памятка пациенту перед операцией', 'Программа реабилитации после операции', 'Плацентарные технологии']],
],
'Косметология' => [
['name' => 'Аппаратная косметология', 'img' => 'images/png/promo-lepestok.png', 'hideImgMobile' => false, 'items' => ['Лазерная коррекция дефектов кожи', 'Лазерная шлифовка', 'Фотоэпиляция']],
['name' => 'Инъекционная косметология', 'img' => 'images/png/service-injections.png', 'hideImgMobile' => false, 'items' => ['Ботокс/Диспорт', 'Биоревитализация', 'Мезотерапия', 'Контурная пластика', 'Плацентарные технологии']],
['name' => 'Уходы за лицом и телом', 'img' => 'images/png/service-uxod.png', 'hideImgMobile' => false, 'items' => ['Чистка', 'Уходовые комплексы', 'Пилинг', 'Массаж лица и тела']],
['name' => 'Лазерная система Fotona SP Dynamis', 'img' => 'images/png/service-laser.png', 'hideImgMobile' => false, 'items' => ['Лазерная система Fotona SP Dynamis']],
['name' => 'Нитевой лифтинг', 'img' => 'images/png/service-neck.png', 'hideImgMobile' => false, 'items' => ['Итальянский нитевой лифтинг Happy lift', 'Нитевые технологии Gruzdev Trend']],
],
'Топ-продукты' => [],
'Дерматология' => [],
'Оториноларингология' => [],
'Лор-хирургия' => [],
'Неврология и рефлексотерапия' => [],
'Эстетическая гинекология' => [],
'Терапевтический приём' => [],
'Массаж' => [],
];

$specialists = [
['Кузнецова Ирина Сергеевна', 'images/png/doctor-1.png', 'Директор ООО «МКЦ «Арт-Медика», врач-организатор здравоохранения, дерматовенеролог, косметолог. Рук...', ['Руководство', 'Косметология', 'Дерматология']],
['Бусыгина Анастасия Петровна', 'images/png/doctor-2.png', 'Заведующая амбулаторно-поликлиническим отделением ООО «МКЦ «Арт-Медика». Врач-дерматов...', ['Руководство', 'Поликлиническое отделение', 'Дерматология', 'Косметология']],
['Перевезенцев Юрий Юрьевич', 'images/png/doctor-3.png', 'Заведующий стационарным отделением пластической хирургии ООО «МКЦ «Арт-Медика», врач-плас...', ['Руководство', 'Хирургия', 'Маммопластика', 'Липосакция', 'Липофилинг']],
['Сергеева Евгения Александровна', 'images/png/doctor-4.png', 'Заместитель директора по медицинской части, заведующая стационарным отделением «Оторин...', ['Руководство', 'Оториноларингология', 'Лор-хирургия', 'Эстетическая гинекология']],
];

$reviews = [
[
'name' => 'Ольга',
'date' => '07.04.2025',
'history' => 'К неврологу Фахрисламовой Э.Р. обращалась в первый раз. Узнала об этом специалисте на портале ПроДокторов и при выборе ориентировалась на рейтинг.',
'feedback' => 'Мне полностью понравилось, как прошёл приём у Эльвиры Рифатовны, – считаю, что всё было прекрасно. Специалист опросила, выполнила осмотр, а по итогу визита дала необходимые рекомендации. На мой взгляд, она очень приятный доктор, который располагает к себе. Кроме того, врач ответила на все интересующие вопросы, которые возникали, и полностью закрыла их, доносила информацию доступным языком и без использования сложных медицинских терминов.',
],
[
'name' => 'Александра',
'date' => '07.04.2025',
'history' => 'К Новиковой Татьяне Васильевне я обратилась на прием в первый раз. Когда искала, к какому именно врачу записаться, ориентировалась на опыт работы врача, а также доктор подошла исходя из той проблемы, с которой я пришла.',
'feedback' => 'Мне понравилось, что от Татьяны Васильевны я получила ответы на свои вопросы. Насколько помню, длилось посещение около сорока минут, специалист не спешила и уделила достаточно внимания моей ситуации.',
],
[
'name' => 'Екатерина',
'date' => '05.04.2025',
'history' => 'Обратилась в клинику на консультацию к пластическому хирургу по рекомендации знакомых. Очень волновалась перед приёмом, но атмосфера в центре сразу расположила.',
'feedback' => 'Врач подробно объяснил все этапы подготовки и реабилитации, ответил на каждый вопрос и составил понятный план. Очень благодарна за чуткое отношение и профессионализм всей команды.',
],
];
@endphp

<x-layouts.art-medica
    title="Арт-Медика — медико-косметологический центр в Челябинске"
    description="Медико-косметологический центр с современным оборудованием и опытными специалистами. Пластическая хирургия, косметология, врачи и акции."
    keywords="Арт-Медика, пластическая хирургия Челябинск, косметология, врачи, акции">
    {{-- 1. HERO --}}
    <section aria-labelledby="hero-title" class="relative min-h-[260px] min-[480px]:min-h-[340px] min-[640px]:min-h-[480px] lg:min-h-[700px] 2xl:min-h-[901px] flex overflow-hidden">
        <div class="absolute inset-0 bg-[#848484]">
            <img
                src="{{ asset('images/png/hero-1.png') }}"
                alt="Арт-Медика — медико-косметологический центр"
                fetchpriority="high"
                class="size-full object-cover object-right sm:object-center">
            <div class="absolute inset-0 bg-gradient-to-r from-[#1D293D]/65 via-[#1D293D]/25 to-transparent"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-[#1D293D]/80 via-transparent to-transparent"></div>
        </div>

        <div class="relative z-10 art-container py-5 min-[640px]:py-10 lg:py-[80px] flex flex-col justify-between gap-6 sm:gap-10">
            <div class="text-white max-w-[270px] min-[480px]:max-w-[420px] sm:max-w-[680px] lg:max-w-[950px]">
                <h1 id="hero-title" class="text-[clamp(18px,3.34vw,64px)] leading-[1.28] font-medium">
                    Ваше здоровье — наша забота
                </h1>
                <p class="mt-1 sm:mt-2.5 max-w-[34ch] text-[clamp(14px,1.9vw,36px)] leading-[1.25] font-normal text-white/95">
                    Медико-косметологический центр с современным оборудованием и опытными специалистами
                </p>
            </div>

            <div class="flex items-end justify-between gap-5">
                <dl class="grid w-full max-w-[970px] grid-cols-3 gap-2 sm:gap-5 text-white">
                    @foreach($heroStats as [$number, $label])
                    <div class="min-w-0 rounded-[6px] sm:rounded-[12px] bg-[#1D293D]/45 p-2.5 sm:p-5 lg:p-6 backdrop-blur-md">
                        <dt class="text-[clamp(28px,3.34vw,64px)] leading-[1.25] font-medium">{{ $number }}</dt>
                        <dd class="mt-1 sm:mt-2 text-[clamp(13px,1.25vw,24px)] leading-[1.3] break-words text-white/95">{{ $label }}</dd>
                    </div>
                    @endforeach
                </dl>

                <a
                    href="tel:+73517751918"
                    class="hidden lg:inline-flex size-[64px] 2xl:size-[68px] items-center justify-center rounded-full bg-[#37241B] hover:bg-[#212529] text-white transition-colors shrink-0"
                    aria-label="Позвонить в клинику">
                    <svg class="w-8 h-8" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M6.62 10.79a15.05 15.05 0 0 0 6.59 6.59l2.2-2.2a1 1 0 0 1 1.01-.24c1.12.37 2.33.57 3.58.57a1 1 0 0 1 1 1V20a1 1 0 0 1-1 1C10.07 21 3 13.93 3 5a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.46.57 3.58a1 1 0 0 1-.25 1.01l-2.2 2.2z" />
                    </svg>
                </a>
            </div>
        </div>
    </section>

    <div class="art-container flex flex-col gap-[40px] sm:gap-[64px] lg:gap-[100px] xl:gap-[120px] py-[36px] sm:py-[64px] lg:py-[100px] xl:py-[120px]">

        {{-- 2. УСЛУГИ --}}
        <section id="services" class="flex flex-col gap-5 lg:gap-[60px]">
            <div class="grid grid-cols-1 lg:grid-cols-[260px_1fr] xl:grid-cols-[384px_1fr] gap-3 lg:gap-12 items-start">
                <a href="{{ url('/services') }}" class="inline-flex items-center gap-1 text-[24px] sm:text-[28px] lg:text-[34px] xl:text-[40px] leading-[1.3] text-[#91B5D5] font-medium hover:opacity-80 transition-opacity w-fit">
                    <span>Услуги</span>
                    <svg class="w-[18px] h-[20px] sm:w-[23.5px] sm:h-[25.6px] shrink-0" viewBox="0 0 24 26" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 20L19 6M8 6h11v11" />
                    </svg>
                </a>
                <h2 class="text-[clamp(24px,2.1vw,40px)] leading-[1.3] font-medium text-[#37241B]">
                    <span class="inline-block w-20 sm:w-32 lg:w-48 xl:w-[290px]"></span>В клинике «Арт-медика» мы объединили многолетний опыт врачей и современные технологии, чтобы предложить вам максимально широкий спектр медицинских и эстетических услуг.
                </h2>
            </div>

            <div class="flex flex-col gap-2 sm:gap-4 lg:gap-5">
                @foreach($services as $title => $cards)
                <details id="service-{{ $loop->index }}" class="group" @if($loop->index < 2) open @endif>
                        <summary class="list-none flex min-h-[56px] sm:min-h-[84px] lg:min-h-[116px] cursor-pointer items-center justify-between gap-3 rounded-[20px] bg-[#F4F7FF] hover:bg-[#91B5D5]/20 px-4 sm:px-8 py-3.5 sm:py-5 text-[16px] sm:text-[26px] lg:text-[34px] xl:text-[40px] leading-[1.3] font-medium text-[#212529] transition-colors">
                            <span>{{ $title }}</span>
                            <svg class="w-5 h-5 sm:w-8 sm:h-8 lg:w-9 lg:h-9 shrink-0 transition-transform duration-200 group-open:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M6 9l6 6 6-6" />
                            </svg>
                        </summary>

                        @if($cards)
                        {{-- На мобильном 1 карточка, с sm 2 карточки, с lg 3 карточки в ряд --}}
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2.5 sm:gap-4 lg:gap-5 pt-2.5 sm:pt-4">
                            @foreach($cards as $card)
                            <article class="relative isolate flex min-h-[240px] sm:min-h-[320px] xl:min-h-[373px] flex-col justify-between gap-4 overflow-hidden rounded-[14px] sm:rounded-[20px] bg-[#F4F7FF] p-5 sm:p-7 xl:p-8">
                                @if(!empty($card['img']))
                                {{-- Если картинка ЕСТЬ --}}
                                <img src="{{ asset($card['img']) }}" alt="{{ $card['name'] }}" class="absolute inset-0 -z-30 size-full object-cover object-right-bottom grayscale opacity-80">
                                <div class="absolute inset-0 -z-20 bg-[#B6D3FF]/20 pointer-events-none"></div>
                                <div class="absolute inset-0 -z-20 bg-[#B6D3FF]/10 pointer-events-none"></div>
                                @else
                                {{-- ИНАЧЕ (если картинки НЕТ, например, как на карточке «Комбо-операции») --}}
                                <div class="absolute inset-0 -z-20 bg-[#B6D3FF]/20 pointer-events-none"></div>
                                <div class="absolute inset-0 -z-20 bg-[#B6D3FF]/10 pointer-events-none"></div>
                                @endif

                                <h3 class="max-w-[16ch] text-[20px] sm:text-[28px] xl:text-[36px] leading-[1.22] font-medium text-[#212529]">
                                    {{ $card['name'] }}
                                </h3>

                                <ul @class([ 'grid gap-2 sm:gap-2.5 text-[14px] sm:text-[18px] xl:text-[20px] leading-[1.35] text-[#212529]' , 'w-full'=> ! $card['img'] || $card['hideImgMobile'],
                                    'max-w-[180px] sm:max-w-[240px] xl:max-w-[265px]' => $card['img'] && ! $card['hideImgMobile'],
                                    ])>
                                    @foreach($card['items'] as $item)
                                    @php
                                    $href = ($item === 'Нитевой лифтинг' || str_contains($item, 'Happy lift'))
                                    ? url('/promotions/nitevoj-lifting-lepestok')
                                    : url('/services');
                                    @endphp
                                    <li>
                                        <a
                                            href="{{ $href }}"
                                            class="flex items-center justify-between gap-2 text-[#212529] hover:text-[#91B5D5] transition-colors">
                                            <span class="leading-[1.35]">{{ $item }}</span>
                                            <span aria-hidden="true" class="shrink-0">→</span>
                                        </a>
                                    </li>
                                    @endforeach
                                </ul>
                            </article>
                            @endforeach
                        </div>
                        @else
                        <div class="flex flex-wrap items-center justify-between gap-3 px-4 py-4 sm:px-8 text-[15px] sm:text-[16px] text-[#212529]/80">
                            <p>Подробности и стоимость можно уточнить в клинике.</p>
                            <a class="inline-flex items-center justify-center rounded-full bg-[#37241B] hover:bg-[#212529] text-white text-[14px] sm:text-[15px] px-7 py-2.5 transition-colors" href="tel:+73517751918">
                                Позвонить
                            </a>
                        </div>
                        @endif
                </details>
                @endforeach
            </div>
        </section>

        {{-- 3. О КЛИНИКЕ --}}
        <section id="about" class="flex flex-col gap-5 lg:gap-[52px]">
            <div class="grid grid-cols-1 lg:grid-cols-[260px_1fr] xl:grid-cols-[384px_1fr] gap-2.5 lg:gap-12 items-start">
                <a href="{{ url('/about') }}" class="inline-flex items-center gap-1 text-[24px] sm:text-[28px] lg:text-[34px] xl:text-[40px] leading-[1.3] text-[#91B5D5] font-medium hover:opacity-80 transition-opacity w-fit">
                    <span>О клинике</span>
                    <svg class="w-[18px] h-[20px] sm:w-[23.5px] sm:h-[25.6px] shrink-0" viewBox="0 0 24 26" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 20L19 6M8 6h11v11" />
                    </svg>
                </a>
                <h2 class="text-[clamp(24px,2.1vw,40px)] leading-[1.3] font-medium text-[#37241B]">
                    <span class="inline-block w-24 sm:w-32 lg:w-48 xl:w-[290px]"></span>Превращаем заветные мечты пациентов в реальность, невзирая на сложность задачи
                </h2>
            </div>

            {{-- На 1920px (min-[1500px]) фото слева и текст справа; на 1440px и 420px фото сверху на всю ширину --}}
            <div class="grid items-stretch gap-5 lg:gap-6 min-[1500px]:grid-cols-[.41fr_.59fr]">
                <img
                    src="{{ asset('images/png/clinic-interior.png') }}"
                    alt="Операционная клиники Арт-Медика"
                    class="aspect-[1.16] sm:aspect-[2.1] min-[1500px]:aspect-[1.16] w-full rounded-[20px] object-cover">

                <div class="flex h-full min-w-0 flex-col justify-between gap-5 sm:gap-6 text-[16px] sm:text-[24px] xl:text-[28px] leading-[1.35] font-normal">
                    <div class="space-y-4 sm:space-y-5">
                        <p class="text-[#212529]">Центр «Арт-Медика» — партнер ЮУГМУ, клиническая база «Межрегионального центра непрерывного медицинского и фармацевтического образования» (г. Москва). Наша клиника является участником международных проектов в направлении "Пластическая хирургия и косметология".</p>
                        <p class="text-[#212529]">Качество результата обеспечивает инновационное высокотехнологичное хирургическое, эндоскопическое и лазерное оборудование.</p>
                    </div>

                    <dl class="grid grid-cols-2 sm:grid-cols-3 gap-3 sm:gap-5">
                        @foreach($clinicStats as [$number, $label])
                        <div @class([ 'min-w-0 rounded-[8px] sm:rounded-[12px] bg-[#F4F7FF] p-3.5 sm:p-6 text-[#37241B]' , 'col-span-2 sm:col-span-1'=> $loop->last,
                            ])>
                            <dt class="text-[32px] sm:text-[48px] xl:text-[64px] leading-[1.25] font-medium">{{ $number }}</dt>
                            <dd class="mt-1 sm:mt-2 text-[14px] sm:text-[20px] xl:text-[24px] leading-[1.33] break-words">{{ $label }}</dd>
                        </div>
                        @endforeach
                    </dl>
                </div>
            </div>
        </section>

        {{-- 4. РЕЗУЛЬТАТ ОПЕРАЦИЙ --}}
        <section id="results" class="flex flex-col gap-5 lg:gap-10" x-data="{ activeFilter: 'Все' }">
            <div class="grid grid-cols-1 lg:grid-cols-[260px_1fr] xl:grid-cols-[448px_1fr] gap-2.5 lg:gap-12 items-start">
                <a href="{{ url('/services') }}" class="inline-flex items-center gap-1 text-[24px] sm:text-[28px] lg:text-[34px] xl:text-[40px] leading-[1.3] text-[#91B5D5] font-medium hover:opacity-80 transition-opacity w-fit">
                    <span>Результат операций</span>
                    <svg class="w-[18px] h-[20px] sm:w-[23.5px] sm:h-[25.6px] shrink-0" viewBox="0 0 24 26" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 20L19 6M8 6h11v11" />
                    </svg>
                </a>
                <h2 class="text-[clamp(24px,2.1vw,40px)] leading-[1.3] font-medium text-[#212529]">
                    <span class="inline-block w-24 sm:w-32 lg:w-48 xl:w-[290px]"></span>Мы гордимся результатами, которых достигаем вместе с нашими пациентами благодаря современным методикам и золотым рукам хирургов. Убедитесь сами, как тонко и естественно мы умеем работать с красотой.
                </h2>
            </div>

            {{-- Горизонтальные фильтры без скроллбара --}}
            <div @wheel.prevent="$el.scrollLeft += $event.deltaY" class="flex flex-nowrap items-center gap-2.5 sm:gap-5 overflow-x-auto no-scrollbar select-none">
                @foreach($procedureFilters as $filter)
                <button
                    type="button"
                    @click="activeFilter = '{{ $filter }}'"
                    :class="activeFilter === '{{ $filter }}' ? 'bg-[#37241B] text-white font-medium' : 'bg-[#F4F7FF] text-[#212529] font-normal'"
                    class="shrink-0 whitespace-nowrap px-5 sm:px-6 py-2.5 sm:py-3 rounded-[6px] text-[15px] sm:text-[18px] leading-[26px] transition-colors cursor-pointer">
                    {{ $filter }}
                </button>
                @endforeach
            </div>

            {{-- На мобильном свайп по 1 карточке с краем следующей; на десктопе 3 в ряд --}}
            <div
                x-ref="resultsTrack"
                class="flex sm:grid sm:grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-5 overflow-x-auto sm:overflow-visible snap-x snap-mandatory no-scrollbar -mx-4 px-4 sm:mx-0 sm:px-0">
                @foreach ([
                ['images/png/before-after-3.png', 'Ринопластика'],
                ['images/png/before-after-2.png', 'Маммопластика'],
                ['images/png/before-after-1.png', 'Маммопластика'],
                ] as [$image, $group])
                <a
                    href="{{ asset($image) }}"
                    target="_blank"
                    x-show="activeFilter === 'Все' || activeFilter === '{{ $group }}'"
                    class="group block shrink-0 w-[85%] sm:w-auto snap-start overflow-hidden rounded-[12px] sm:rounded-[20px] bg-[#F4F7FF]"
                    aria-label="Открыть фото результата {{ $loop->iteration }}">
                    <img
                        src="{{ asset($image) }}"
                        alt="Результат операции — {{ $group }}"
                        class="aspect-[1.45] sm:aspect-[1.5] w-full object-cover blur-[10px] group-hover:blur-none transition-all duration-300">
                </a>
                @endforeach
            </div>

            {{-- Нижняя навигация со стрелками (на мобильном скрыта, как в макете 420px) --}}
            <div class="hidden sm:flex items-center justify-between">
                <button
                    type="button"
                    @click="$refs.resultsTrack.scrollBy({ left: -($refs.resultsTrack.clientWidth * 0.85), behavior: 'smooth' })"
                    aria-label="Предыдущий слайд"
                    class="size-[60px] rounded-[6px] bg-[#37241B] hover:bg-[#212529] text-white flex items-center justify-center transition-colors cursor-pointer">
                    <svg class="w-8 h-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M19 12H5M11 6l-6 6 6 6" />
                    </svg>
                </button>
                <button
                    type="button"
                    @click="$refs.resultsTrack.scrollBy({ left: ($refs.resultsTrack.clientWidth * 0.85), behavior: 'smooth' })"
                    aria-label="Следующий слайд"
                    class="size-[60px] rounded-[6px] bg-[#37241B] hover:bg-[#212529] text-white flex items-center justify-center transition-colors cursor-pointer">
                    <svg class="w-8 h-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 12h14M13 6l6 6-6 6" />
                    </svg>
                </button>
            </div>
        </section>

        {{-- 5. НАШИ СПЕЦИАЛИСТЫ --}}
        <section id="specialists" class="flex flex-col gap-5 lg:gap-10" x-data="{ docFilter: 'Все' }">
            <div class="grid grid-cols-1 lg:grid-cols-[260px_1fr] xl:grid-cols-[428px_1fr] gap-2.5 lg:gap-12 items-start">
                <a href="{{ url('/doctors') }}" class="inline-flex items-center gap-1 text-[24px] sm:text-[28px] lg:text-[34px] xl:text-[40px] leading-[1.3] text-[#91B5D5] font-medium hover:opacity-80 transition-opacity w-fit">
                    <span>Наши специалисты</span>
                    <svg class="w-[18px] h-[20px] sm:w-[23.5px] sm:h-[25.6px] shrink-0" viewBox="0 0 24 26" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 20L19 6M8 6h11v11" />
                    </svg>
                </a>
                <h2 class="text-[clamp(24px,2.1vw,40px)] leading-[1.3] font-medium text-[#37241B]">
                    <span class="inline-block w-24 sm:w-32 lg:w-48 xl:w-[290px]"></span>Наши специалисты — это команда профессионалов с многолетним опытом в пластической хирургии и косметологии. Они постоянно повышают своё мастерство, чтобы дарить вам гармонию, уверенность в себе и в своём теле.
                </h2>
            </div>

            <div @wheel.prevent="$el.scrollLeft += $event.deltaY" class="flex flex-nowrap items-center gap-2.5 sm:gap-5 overflow-x-auto no-scrollbar select-none">
                @foreach($doctorFilters as $filter)
                <button
                    type="button"
                    @click="docFilter = '{{ $filter }}'"
                    :class="docFilter === '{{ $filter }}' ? 'bg-[#37241B] text-white font-medium' : 'bg-[#F4F7FF] text-[#37241B] font-normal'"
                    class="shrink-0 whitespace-nowrap px-5 sm:px-6 py-2.5 sm:py-3 rounded-[6px] text-[15px] sm:text-[18px] leading-[26px] transition-colors cursor-pointer">
                    {{ $filter }}
                </button>
                @endforeach
            </div>

            {{-- На мобильном свайп по 1 врачу; на 1440px (lg) 3 врача; на 1920px (min-[1550px]) 4 врача --}}
            <div x-ref="doctorsTrack" class="flex sm:grid sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5 overflow-x-auto sm:overflow-visible snap-x snap-mandatory no-scrollbar -mx-4 px-4 sm:mx-0 sm:px-0">
                @foreach($specialists as [$name, $image, $description, $groups])
                <a
                    href="{{ url('/doctors') }}"
                    x-show="docFilter === 'Все' || {{ json_encode($groups) }}.includes(docFilter)"
                    class="group relative isolate shrink-0 w-[88%] sm:w-auto snap-start flex aspect-[.65] flex-col justify-end overflow-hidden rounded-[17px] sm:rounded-[20px] bg-[#343b43] text-white">
                    <img src="{{ asset($image) }}" alt="{{ $name }}" class="absolute inset-0 -z-20 size-full object-cover object-top group-hover:scale-105 transition-transform duration-300">
                    <div class="absolute inset-0 -z-10 bg-gradient-to-t from-[#1D293D]/85 via-[#1D293D]/25 via-55% to-transparent"></div>
                    <div class="space-y-2.5 p-5 sm:p-6">
                        <h3 class="text-[28px] sm:text-[32px] xl:text-[36px] leading-[1.22] font-medium">{{ $name }}</h3>
                        <p class="line-clamp-3 text-[16px] sm:text-[18px] xl:text-[20px] leading-[1.4] text-white/90">{{ $description }}</p>
                    </div>
                </a>
                @endforeach
            </div>


            <div class="hidden sm:flex items-center justify-between">
                <button
                    type="button"
                    @click="$refs.doctorsTrack.scrollBy({ left: -($refs.doctorsTrack.clientWidth * 0.85), behavior: 'smooth' })"
                    aria-label="Предыдущий специалист"
                    class="size-[60px] rounded-[6px] bg-[#37241B] hover:bg-[#212529] text-white flex items-center justify-center transition-colors cursor-pointer">
                    <svg class="w-8 h-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M19 12H5M11 6l-6 6 6 6" />
                    </svg>
                </button>
                <button
                    type="button"
                    @click="$refs.doctorsTrack.scrollBy({ left: ($refs.doctorsTrack.clientWidth * 0.85), behavior: 'smooth' })"
                    aria-label="Следующий специалист"
                    class="size-[60px] rounded-[6px] bg-[#37241B] hover:bg-[#212529] text-white flex items-center justify-center transition-colors cursor-pointer">
                    <svg class="w-8 h-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 12h14M13 6l6 6-6 6" />
                    </svg>
                </button>
            </div>
        </section>

        {{-- 6. ПРОЕКТЫ (На мобильном порядок order-5, на десктопе order-none) --}}
        <section id="projects" x-data class="order-5 lg:order-none flex flex-col gap-5 lg:gap-10">
            <div class="grid grid-cols-1 lg:grid-cols-[260px_1fr] xl:grid-cols-[384px_1fr] gap-2.5 lg:gap-12 items-start">
                <a href="{{ url('/projects') }}" class="inline-flex items-center gap-1 text-[24px] sm:text-[28px] lg:text-[34px] xl:text-[40px] leading-[1.3] text-[#91B5D5] font-medium hover:opacity-80 transition-opacity w-fit">
                    <span>Проекты</span>
                    <svg class="w-[18px] h-[20px] sm:w-[23.5px] sm:h-[25.6px] shrink-0" viewBox="0 0 24 26" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 20L19 6M8 6h11v11" />
                    </svg>
                </a>
                <h2 class="text-[clamp(24px,2.1vw,40px)] leading-[1.3] font-medium text-[#37241B]">
                    <span class="inline-block w-24 sm:w-32 lg:w-48 xl:w-[290px]"></span>Подбираем для вас самые актуальные и интересные проекты из нашей практики, медицины и эстетической хирургии, с заботой о вас.
                </h2>
            </div>

            <div
                x-ref="projectsTrack"
                class="flex lg:grid lg:grid-cols-4 gap-4 lg:gap-5 overflow-x-auto lg:overflow-visible snap-x snap-mandatory no-scrollbar -mx-4 px-4 lg:mx-0 lg:px-0">
                @foreach($projects as $item)
                @if($loop->first)
                <a href="{{ url('/projects') }}" class="group shrink-0 w-[90%] sm:w-[60%] lg:w-auto snap-start lg:col-span-2 bg-[#F4F7FF] hover:bg-[#91B5D5]/15 rounded-[20px] p-5 flex flex-col lg:grid lg:grid-cols-2 gap-4 lg:gap-5 items-stretch transition-colors">
                    <div class="flex lg:hidden items-center justify-between gap-2 text-[16px] text-[#212529]">
                        <span>{{ $item->category }}</span>
                        <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M7 17L17 7M8 7h9v9" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </div>

                    <div class="overflow-hidden rounded-[10px] aspect-[0.88] lg:aspect-auto">
                        <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="size-full object-cover group-hover:scale-105 transition-transform duration-300">
                    </div>

                    <div class="flex flex-col justify-between gap-4">
                        <div class="hidden lg:flex items-center justify-between gap-2 text-[16px] text-[#212529]">
                            <span>{{ $item->category }}</span>
                            <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path d="M7 17L17 7M8 7h9v9" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </div>

                        <div class="space-y-2.5 lg:space-y-3 my-auto">
                            <h3 class="text-[20px] lg:text-[32px] xl:text-[36px] leading-[1.25] font-normal lg:font-medium text-[#212529]">{{ $item->title }}</h3>
                            <p class="hidden lg:block text-[18px] xl:text-[20px] leading-[1.4] text-[#212529] line-clamp-5">{{ $item->description }}</p>
                        </div>

                        <time datetime="{{ $item->published_at?->toDateString() }}" class="text-[18px] lg:text-[20px] text-[#91B5D5]">
                            {{ $item->published_at?->format('d.m.Y') ?? '07.04.2025' }}
                        </time>
                    </div>
                </a>
                @else
                <a href="{{ url('/projects') }}" class="group shrink-0 w-[90%] sm:w-[60%] lg:w-auto snap-start bg-[#F4F7FF] hover:bg-[#91B5D5]/15 rounded-[20px] p-5 flex flex-col gap-4 transition-colors">
                    <div class="flex items-start justify-between gap-2 text-[16px] text-[#212529] lg:min-h-[48px]">
                        <span class="line-clamp-2">{{ $item->category }}</span>
                        <svg class="w-5 h-5 shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M7 17L17 7M8 7h9v9" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </div>

                    <div class="overflow-hidden rounded-[10px] aspect-[0.88] lg:aspect-[1.05] shrink-0">
                        <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="size-full object-cover group-hover:scale-105 transition-transform duration-300">
                    </div>

                    <div class="flex-1 flex flex-col justify-between gap-2.5">
                        <h3 class="text-[18px] lg:text-[20px] leading-[1.35] font-normal text-[#212529] line-clamp-2">{{ $item->title }}</h3>
                        <time datetime="{{ $item->published_at?->toDateString() }}" class="block text-[18px] lg:text-[20px] text-[#91B5D5]">
                            {{ $item->published_at?->format('d.m.Y') ?? '07.04.2025' }}
                        </time>
                    </div>
                </a>
                @endif
                @endforeach
            </div>

            <div class="hidden sm:flex items-center justify-between">
                <button
                    type="button"
                    @click="$refs.projectsTrack.scrollBy({ left: -($refs.projectsTrack.clientWidth * 0.85), behavior: 'smooth' })"
                    aria-label="Предыдущий проект"
                    class="size-[60px] rounded-[6px] bg-[#37241B] hover:bg-[#212529] text-white flex items-center justify-center transition-colors cursor-pointer">
                    <svg class="w-8 h-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M19 12H5M11 6l-6 6 6 6" />
                    </svg>
                </button>
                <button
                    type="button"
                    @click="$refs.projectsTrack.scrollBy({ left: ($refs.projectsTrack.clientWidth * 0.85), behavior: 'smooth' })"
                    aria-label="Следующий проект"
                    class="size-[60px] rounded-[6px] bg-[#37241B] hover:bg-[#212529] text-white flex items-center justify-center transition-colors cursor-pointer">
                    <svg class="w-8 h-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 12h14M13 6l6 6-6 6" />
                    </svg>
                </button>
            </div>
        </section>

        {{-- 7. НАША РАБОТА (На мобильном выше проектов order-4, на десктопе после проектов) --}}
        <section id="work" class="order-4 lg:order-none flex flex-col gap-5 lg:gap-10">
            <div class="grid grid-cols-1 lg:grid-cols-[260px_1fr] xl:grid-cols-[307px_1fr] gap-2.5 lg:gap-12 items-start">
                <a href="{{ url('/about') }}" class="inline-flex items-center gap-1 text-[24px] sm:text-[28px] lg:text-[34px] xl:text-[40px] leading-[1.3] text-[#91B5D5] font-medium hover:opacity-80 transition-opacity w-fit">
                    <span>Наша работа</span>
                    <svg class="w-[18px] h-[20px] sm:w-[23.5px] sm:h-[25.6px] shrink-0" viewBox="0 0 24 26" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 20L19 6M8 6h11v11" />
                    </svg>
                </a>
                <h2 class="text-[clamp(24px,2.1vw,40px)] leading-[1.3] font-medium text-[#37241B]">
                    <span class="inline-block w-24 sm:w-32 lg:w-48 xl:w-[290px]"></span>Наша работа начинается с глубокой диагностики и детального планирования, а современное оборудование и сертифицированные материалы гарантируют безопасность на каждом этапе.
                </h2>
            </div>

            <div class="relative overflow-hidden rounded-[8px] sm:rounded-[20px] bg-[#212529]">
                <img
                    src="{{ asset('images/png/project-video-cover.png') }}"
                    alt="Специалист клиники осматривает пациента"
                    class="aspect-[2.67] w-full object-cover">
                <a
                    href="{{ asset('images/png/project-video-cover.png') }}"
                    target="_blank"
                    class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 size-10 sm:size-[90px] rounded-[8px] sm:rounded-[20px] bg-[#E7EBEF]/70 hover:bg-white backdrop-blur-sm text-[#37241B] flex items-center justify-center transition-all hover:scale-105"
                    aria-label="Смотреть видео о работе клиники">
                    <svg class="w-4 h-4 sm:w-8 sm:h-8 ml-0.5 sm:ml-1" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M8 5v14l11-7z" />
                    </svg>
                </a>
            </div>
        </section>

        {{-- 8. КЕЙСЫ КЛИЕНТОВ (На мобильном свайп, на десктопе переключение 3-го комментария по кнопкам) --}}
        <section
            id="reviews"
            class="order-6 lg:order-none flex flex-col gap-5 lg:gap-10"
            x-data="{
                offset: 0,
                total: {{ count($reviews) }},
                next() {
                    const maxOffset = Math.max(0, this.total - 2);
                    this.offset = this.offset < maxOffset ? this.offset + 1 : 0;
                },
                prev() {
                    const maxOffset = Math.max(0, this.total - 2);
                    this.offset = this.offset > 0 ? this.offset - 1 : maxOffset;
                }
            }">
            <div class="grid grid-cols-1 lg:grid-cols-[260px_1fr] xl:grid-cols-[384px_1fr] gap-2.5 lg:gap-12 items-start">
                <a href="{{ url('/about') }}" class="inline-flex items-center gap-1 text-[24px] sm:text-[28px] lg:text-[34px] xl:text-[40px] leading-[1.3] text-[#91B5D5] font-medium hover:opacity-80 transition-opacity w-fit">
                    <span>Кейсы клиентов</span>
                    <svg class="w-[18px] h-[20px] sm:w-[23.5px] sm:h-[25.6px] shrink-0" viewBox="0 0 24 26" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 20L19 6M8 6h11v11" />
                    </svg>
                </a>
                <h2 class="text-[clamp(24px,2.1vw,40px)] leading-[1.3] font-medium text-[#37241B]">
                    <span class="inline-block w-20 sm:w-32 lg:w-48 xl:w-[290px]"></span>Высокий уровень доверия и качества медицинской помощи подтверждает рейтинг нашей клиники — 4.5 на основе 118 отзывов о врачах на сайте «ПроДокторов».
                </h2>
            </div>

            {{-- На мобильном (< lg): свайп всех отзывов; на десктопе (lg+): 2 карточки в ряд с переключением 3-го по стрелкам --}}
            <div class="flex lg:grid lg:grid-cols-2 gap-4 lg:gap-5 items-stretch overflow-x-auto lg:overflow-visible snap-x snap-mandatory no-scrollbar -mx-4 px-4 lg:mx-0 lg:px-0">
                @foreach($reviews as $review)
                <article
                    :class="({{ $loop->index }} >= offset && {{ $loop->index }} < offset + 2) ? 'lg:flex' : 'lg:hidden'"
                    class="shrink-0 w-[90%] sm:w-[70%] lg:w-auto snap-start flex flex-col justify-start rounded-[18px] sm:rounded-[20px] bg-[#F4F7FF] p-5 sm:p-6 min-h-[420px] lg:min-h-[460px]">
                    <div class="flex flex-col gap-y-2 mb-6">
                        {{-- Верхняя строка: Имя и стрелка всегда на одном уровне --}}
                        <div class="flex items-center justify-between gap-4 w-full">
                            <h3 class="text-[28px] sm:text-[36px] leading-[1.22] font-medium text-[#212529]">
                                {{ $review['name'] }}
                            </h3>

                            <a href="{{ url('/about') }}" aria-label="Перейти к отзывам" class="text-[#37241B] hover:text-[#91B5D5] transition-colors shrink-0">
                                <svg class="w-5 h-5" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6">
                                    <path d="M4.5 11.5L11.5 4.5M5.5 4.5h6v6" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </a>
                        </div>

                        {{-- Нижняя строка: Звёзды --}}
                        <div role="img" aria-label="5 из 5" class="flex items-center text-[#212529]">
                            @for($star = 0; $star < 5; $star++)
                                <svg class="w-7 h-7 sm:w-8 sm:h-8 -ml-1 first:ml-0" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z" />
                                </svg>
                                @endfor
                        </div>
                    </div>


                    <div class="grid items-start gap-6 sm:grid-cols-2 text-[16px] sm:text-[18px] xl:text-[20px] leading-[1.4] text-[#212529] mb-auto">
                        <div>
                            <h4 class="text-[20px] sm:text-[24px] leading-[1.33] font-medium text-[#212529]">История пациента</h4>
                            <p class="mt-2.5 sm:mt-3 line-clamp-5">{{ $review['history'] }}</p>
                        </div>
                        <div>
                            <h4 class="text-[20px] sm:text-[24px] leading-[1.33] font-medium text-[#212529]">Понравилось</h4>
                            <p class="mt-2.5 sm:mt-3 line-clamp-4">{{ $review['feedback'] }}</p>
                        </div>
                    </div>

                    <time datetime="2025-04-07" class="block pt-6 text-[18px] sm:text-[20px] text-[#91B5D5]">
                        {{ $review['date'] }}
                    </time>
                </article>
                @endforeach
            </div>

            <div class="hidden sm:flex items-center justify-between">
                <button
                    type="button"
                    @click="prev()"
                    aria-label="Предыдущий отзыв"
                    class="size-[60px] rounded-[6px] bg-[#37241B] hover:bg-[#212529] text-white flex items-center justify-center transition-colors cursor-pointer">
                    <svg class="w-8 h-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M19 12H5M11 6l-6 6 6 6" />
                    </svg>
                </button>
                <button
                    type="button"
                    @click="next()"
                    aria-label="Следующий отзыв"
                    class="size-[60px] rounded-[6px] bg-[#37241B] hover:bg-[#212529] text-white flex items-center justify-center transition-colors cursor-pointer">
                    <svg class="w-8 h-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 12h14M13 6l6 6-6 6" />
                    </svg>
                </button>
            </div>
        </section>
    </div>
</x-layouts.art-medica>
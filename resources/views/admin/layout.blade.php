<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Админ-панель') — Арт-Медика</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://googleapis.com">
    <link rel="preconnect" href="https://gstatic.com" crossorigin>
    <link href="https://googleapis.com" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#F4F7FF] text-[#212529] antialiased flex flex-col">
    {{-- Верхняя панель навигации админки --}}
    <header class="bg-white border-b border-[#212529]/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-8 h-20 flex items-center justify-between gap-4">
            <div class="flex items-center gap-6 sm:gap-10">
                <a href="{{ route('admin.promotions.index') }}" class="flex items-center gap-3">
                    <img src="{{ asset('images/svg/logo-sm.svg') }}" alt="Арт-Медика" class="h-9 w-auto">
                    <span class="hidden sm:inline-block text-[14px] font-medium px-2.5 py-1 rounded-md bg-[#F4F7FF] text-[#37241B]">
                        Админ-панель
                    </span>
                </a>

                <nav class="flex items-center gap-2 sm:gap-4 text-[15px] sm:text-[16px] font-medium">
                    <a
                        href="{{ route('admin.promotions.index') }}"
                        @class([ 'px-3.5 py-2 rounded-xl transition-colors' , 'bg-[#37241B] text-white'=> request()->routeIs('admin.promotions.*'),
                        'text-[#212529] hover:bg-[#F4F7FF]' => ! request()->routeIs('admin.promotions.*'),
                        ])
                        >
                        Акции
                    </a>

                    <a
                        href="{{ route('admin.projects.index') }}"
                        @class([ 'px-3.5 py-2 rounded-xl transition-colors' , 'bg-[#37241B] text-white'=> request()->routeIs('admin.projects.*'),
                        'text-[#212529] hover:bg-[#F4F7FF]' => ! request()->routeIs('admin.projects.*'),
                        ])
                        >
                        Проекты
                    </a>
                </nav>
            </div>

            <div class="flex items-center gap-4">
                <a href="{{ url('/') }}" target="_blank" class="text-[14px] sm:text-[15px] font-medium text-[#91B5D5] hover:text-[#37241B] transition-colors">
                    Открыть сайт ↗
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-[14px] text-[#212529]/60 hover:text-[#212529] cursor-pointer">
                        Выйти
                    </button>
                </form>
            </div>
        </div>
    </header>

    <main class="flex-1 w-full max-w-7xl mx-auto px-4 sm:px-8 py-8">
        @if (session('success'))
        <div class="mb-6 rounded-2xl bg-emerald-50 border border-emerald-200 px-5 py-4 text-emerald-900 text-[15px] font-medium">
            {{ session('success') }}
        </div>
        @endif

        @if ($errors->any())
        <div class="mb-6 rounded-2xl bg-red-50 border border-red-200 px-5 py-4 text-red-900 text-[15px]">
            <p class="font-medium mb-1">Проверьте заполнение полей:</p>
            <ul class="list-disc pl-5 space-y-0.5 text-[14px]">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        @yield('content')
    </main>
</body>

</html>
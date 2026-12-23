<nav aria-label="Навигация по страницам" class="flex items-center justify-between gap-3 pt-4 lg:pt-6">
    {{-- Кнопка влево (48x48px на мобильном, 60x60px на десктопе) --}}
    <a
        href="#"
        aria-label="Предыдущая страница"
        class="size-[48px] sm:size-[60px] rounded-[6px] bg-[#37241B] hover:bg-[#212529] text-white flex items-center justify-center transition-colors shrink-0">
        <svg class="w-6 h-6 sm:w-8 sm:h-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M19 12H5M11 6l-6 6 6 6" />
        </svg>
    </a>

    {{-- Ячейки страниц: на мобильном (1, 2, ..., 15) размером 48x48px, на десктопе (1, 2, 3, ..., 15) размером 60x60px --}}
    <div class="flex items-center gap-[5px] sm:gap-[10px] text-[16px] sm:text-[24px] leading-[24px] sm:leading-[31px]">
        <span class="size-[48px] sm:size-[60px] rounded-[5px] sm:rounded-[6px] bg-[#F4F7FF] border border-[#212529] text-[#212529] font-normal sm:font-medium flex items-center justify-center">
            1
        </span>
        <a href="#" class="size-[48px] sm:size-[60px] rounded-[5px] sm:rounded-[6px] bg-[#F4F7FF] hover:bg-[#91B5D5]/20 text-[#212529] font-normal flex items-center justify-center transition-colors">
            2
        </a>
        <a href="#" class="hidden sm:flex size-[60px] rounded-[6px] bg-[#F4F7FF] hover:bg-[#91B5D5]/20 text-[#212529] font-normal items-center justify-center transition-colors">
            3
        </a>
        <span class="size-[48px] sm:size-[60px] rounded-[5px] sm:rounded-[6px] bg-[#F4F7FF] text-[#212529] font-normal flex items-center justify-center">
            ...
        </span>
        <a href="#" class="size-[48px] sm:size-[60px] rounded-[5px] sm:rounded-[6px] bg-[#F4F7FF] hover:bg-[#91B5D5]/20 text-[#212529] font-normal flex items-center justify-center transition-colors">
            15
        </a>
    </div>

    {{-- Кнопка вправо (48x48px на мобильном, 60x60px на десктопе) --}}
    <a
        href="#"
        aria-label="Следующая страница"
        class="size-[48px] sm:size-[60px] rounded-[6px] bg-[#37241B] hover:bg-[#212529] text-white flex items-center justify-center transition-colors shrink-0">
        <svg class="w-6 h-6 sm:w-8 sm:h-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M5 12h14M13 6l6 6-6 6" />
        </svg>
    </a>
</nav>
@extends('admin.layout')

@section('title', 'Управление проектами')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <h1 class="text-[28px] sm:text-[32px] font-medium text-[#37241B]">Проекты клиники</h1>
        <p class="text-[15px] text-[#212529]/70 mt-1">Управление социальными и медицинскими проектами</p>
    </div>

    <a href="{{ route('admin.projects.create') }}" class="inline-flex items-center justify-center rounded-full bg-[#37241B] hover:bg-[#212529] text-white text-[15px] font-semibold px-6 py-3 transition-colors w-fit">
        + Добавить проект
    </a>
</div>

<div class="bg-white rounded-[20px] shadow-xs overflow-hidden border border-[#212529]/10">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-[#212529]/10 bg-[#F4F7FF]/60 text-[14px] font-medium text-[#212529]/70">
                    <th class="py-4 px-5">Фото</th>
                    <th class="py-4 px-5">Категория / Название</th>
                    <th class="py-4 px-5">Дата</th>
                    <th class="py-4 px-5">Статус</th>
                    <th class="py-4 px-5 text-right">Действия</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#212529]/10 text-[15px]">
                @forelse ($projects as $project)
                <tr class="hover:bg-[#F4F7FF]/40 transition-colors">
                    <td class="py-4 px-5 w-24">
                        <img src="{{ $project->image_url }}" alt="{{ $project->title }}" class="w-16 h-12 rounded-lg object-cover bg-[#F4F7FF]">
                    </td>
                    <td class="py-4 px-5">
                        <div class="flex items-center gap-2">
                            <span class="text-[13px] text-[#91B5D5] font-medium">{{ $project->category }}</span>
                            @if ($project->is_featured)
                            <span class="px-2 py-0.5 rounded-full text-[11px] bg-amber-100 text-amber-800 font-medium">Главный</span>
                            @endif
                        </div>
                        <div class="font-medium text-[#212529]">{{ $project->title }}</div>
                    </td>
                    <td class="py-4 px-5 whitespace-nowrap text-[#212529]/75">
                        {{ $project->published_at?->format('d.m.Y') ?? '—' }}
                    </td>
                    <td class="py-4 px-5 whitespace-nowrap">
                        @if ($project->is_active)
                        <span class="inline-flex px-2.5 py-1 rounded-full text-[13px] bg-emerald-100 text-emerald-800 font-medium">Активен</span>
                        @else
                        <span class="inline-flex px-2.5 py-1 rounded-full text-[13px] bg-zinc-100 text-zinc-600">Скрыт</span>
                        @endif
                    </td>
                    <td class="py-4 px-5 text-right whitespace-nowrap">
                        <div class="inline-flex items-center gap-3">
                            <a href="{{ route('admin.projects.edit', $project) }}" class="text-[14px] font-medium text-[#37241B] hover:underline">
                                Изменить
                            </a>
                            <form method="POST" action="{{ route('admin.projects.destroy', $project) }}" onsubmit="return confirm('Удалить этот проект?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-[14px] text-red-600 hover:underline cursor-pointer">
                                    Удалить
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="py-10 text-center text-[#212529]/60">Проектов пока нет. Нажмите «Добавить проект».</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-6">
    {{ $projects->links() }}
</div>
@endsection
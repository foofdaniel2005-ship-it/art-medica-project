@extends('admin.layout')

@section('title', $promotion->exists ? 'Редактировать акцию' : 'Новая акция')

@section('content')
<div class="max-w-3xl">
    <div class="mb-6">
        <a href="{{ route('admin.promotions.index') }}" class="text-[14px] text-[#91B5D5] hover:underline">← Назад к списку акций</a>
        <h1 class="text-[28px] font-medium text-[#37241B] mt-2">
            {{ $promotion->exists ? 'Редактирование акции' : 'Создание новой акции' }}
        </h1>
    </div>

    <form
        method="POST"
        action="{{ $promotion->exists ? route('admin.promotions.update', $promotion) : route('admin.promotions.store') }}"
        enctype="multipart/form-data"
        class="bg-white rounded-[20px] p-6 sm:p-8 border border-[#212529]/10 space-y-5">
        @csrf
        @if ($promotion->exists)
        @method('PUT')
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label class="block text-[14px] font-medium mb-1.5">Категория *</label>
                <input type="text" name="category" value="{{ old('category', $promotion->category) }}" placeholder="Например: Нитевой лифтинг" required class="w-full rounded-xl border border-[#212529]/20 px-4 py-2.5 text-[15px]">
            </div>

            <div>
                <label class="block text-[14px] font-medium mb-1.5">Дата публикации</label>
                <input type="date" name="published_at" value="{{ old('published_at', $promotion->published_at?->format('Y-m-d')) }}" class="w-full rounded-xl border border-[#212529]/20 px-4 py-2.5 text-[15px]">
            </div>
        </div>

        <div>
            <label class="block text-[14px] font-medium mb-1.5">Заголовок акции *</label>
            <input type="text" name="title" value="{{ old('title', $promotion->title) }}" required class="w-full rounded-xl border border-[#212529]/20 px-4 py-2.5 text-[15px]">
        </div>

        <div>
            <label class="block text-[14px] font-medium mb-1.5">Краткий анонс (для карточки) *</label>
            <textarea name="excerpt" rows="3" required class="w-full rounded-xl border border-[#212529]/20 px-4 py-2.5 text-[15px]">{{ old('excerpt', $promotion->excerpt) }}</textarea>
        </div>

        <div>
            <label class="block text-[14px] font-medium mb-1.5">Полное описание акции *</label>
            <textarea name="content" rows="6" required class="w-full rounded-xl border border-[#212529]/20 px-4 py-2.5 text-[15px]">{{ old('content', $promotion->content) }}</textarea>
        </div>

        <div>
            <label class="block text-[14px] font-medium mb-1.5">Изображение</label>
            @if ($promotion->image)
            <img src="{{ $promotion->image_url }}" alt="" class="w-40 h-28 object-cover rounded-xl mb-3 bg-[#F4F7FF]">
            @endif
            <input type="file" name="image" accept="image/*" class="block w-full text-[14px] text-[#212529]/75">
        </div>

        <label class="inline-flex items-center gap-2.5 cursor-pointer">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $promotion->is_active)) class="rounded border-[#212529]/30 text-[#37241B]">
            <span class="text-[15px]">Показывать акцию на сайте</span>
        </label>

        <div class="pt-3 flex items-center gap-3">
            <button type="submit" class="rounded-full bg-[#37241B] hover:bg-[#212529] text-white text-[15px] font-semibold px-8 py-3 transition-colors cursor-pointer">
                Сохранить
            </button>
            <a href="{{ route('admin.promotions.index') }}" class="rounded-full bg-[#F4F7FF] hover:bg-[#91B5D5]/20 text-[#212529] text-[15px] px-6 py-3 transition-colors">
                Отмена
            </a>
        </div>
    </form>
</div>
@endsection
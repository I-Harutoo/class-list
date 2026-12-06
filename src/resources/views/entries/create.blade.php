<h1 class="text-2xl font-bold mb-4">授業を登録</h1>

<form action="{{ route('entries.store') }}" method="POST" class="max-w-md space-y-4">
    @csrf

    <div>
        <label for="day" class="block mb-1">曜日</label>
        <select id="day" name="day" required class="w-full border border-gray-300 px-3 py-2">
            <option value="">曜日を選択してください</option>
            @foreach (['月曜日', '火曜日', '水曜日', '木曜日', '金曜日', '土曜日', '日曜日'] as $day => $label)
                <option value="{{ $day + 1 }}" @selected(old('day') == $day + 1)>{{ $label }}</option>
            @endforeach
        </select>
        @error('day')
            <p class="mt-1 text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="period" class="block mb-1">時限</label>
        <input id="period" name="period" type="number" min="1" max="255" value="{{ old('period') }}" required class="w-full border border-gray-300 px-3 py-2">
        @error('period')
            <p class="mt-1 text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="title" class="block mb-1">授業名</label>
        <input id="title" name="title" type="text" value="{{ old('title') }}" required class="w-full border border-gray-300 px-3 py-2">
        @error('title')
            <p class="mt-1 text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="room" class="block mb-1">教室</label>
        <input id="room" name="room" type="text" value="{{ old('room') }}" class="w-full border border-gray-300 px-3 py-2">
        @error('room')
            <p class="mt-1 text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">登録する</button>
</form>

<a href="{{ route('entries.index') }}" class="inline-block mt-4 text-blue-600 underline">一覧に戻る</a>

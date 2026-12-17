
<h1 class="text-2xl font-bold mb-4">登録済み授業一覧</h1>

<table class="w-full border border-gray-300 border-collapse">
    <thead>
        <tr class="bg-gray-100">
            <th class="border border-gray-300 px-4 py-2">曜日</th>
            <th class="border border-gray-300 px-4 py-2">時限</th>
            <th class="border border-gray-300 px-4 py-2">授業名</th>
            <th class="border border-gray-300 px-4 py-2">教室</th>
            <th class="border border-gray-300 px-4 py-2">操作</th>
        </tr>
    </thead>

    <tbody>
        @forelse ($entries as $entry)
            <tr>
                <td class="border border-gray-300 px-4 py-2">{{ ['', '月曜日', '火曜日', '水曜日', '木曜日', '金曜日', '土曜日', '日曜日'][$entry->day] }}</td>
                <td class="border border-gray-300 px-4 py-2">{{ $entry->period }}</td>
                <td class="border border-gray-300 px-4 py-2">{{ $entry->title }}</td>
                <td class="border border-gray-300 px-4 py-2">{{ $entry->room }}</td>
                <td class="border border-gray-300 px-4 py-2">
                    {{-- 更新ボタン --}}
                    <a href="{{ route('entries.edit', $entry->id) }}" class="px-3 py-1 bg-blue-500 text-white rounded">更新</a>
                    {{-- 削除ボタン --}}
                    <form action="{{ route('entries.destroy', $entry->id) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')

                        <button type="submit"
                                onclick="return confirm('本当に削除しますか？')"
                                class="px-3 py-1 bg-red-500 text-white rounded">
                            削除
                        </button>
                    </form>
                </td>
            </tr>

        @empty
            <tr>
                <td colspan="5" class="border border-gray-300 px-4 py-2 text-center">
                    登録済みの授業はありません
                </td>
            </tr>
        @endforelse
    </tbody>
</table>

<a href="{{ route('entries.create') }}" class="inline-block mt-4 px-4 py-2 bg-blue-600 text-white rounded">授業を登録する</a>

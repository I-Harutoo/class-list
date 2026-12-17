<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>授業編集</title>
</head>
<body>
    <h1>授業編集</h1>
    <form action="{{ route('entries.update', $entry->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>授業名</label>
        <input type="text" name="subject_name" value="{{ old('subject_name', $entry->subject_name) }}">
        <label>教室</label>
        <input type="text" name="room" value="{{ old('room', $entry->room) }}">
        <button type="submit">更新する</button>
    </form>

    <form action="{{ route('entries.destroy', $entry->id) }}" method="POST">
        @csrf
        @method('DELETE')
        <button type="submit" onclick="return confirm('本当に削除しますか？')">削除する</button>
    </form>

    <a href="{{ route('entries.index') }}">一覧に戻る</a>

</body>
</html>
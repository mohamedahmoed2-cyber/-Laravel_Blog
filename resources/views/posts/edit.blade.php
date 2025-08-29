@extends('layouts.app')

@section('content')
<div class="container">
    <h1>✏️ تعديل البوست</h1>

    <form action="{{ route('posts.update', $post) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">العنوان</label>
            <input type="text" name="title" class="form-control" value="{{ old('title', $post->title) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">المحتوى</label>
            <textarea name="content" class="form-control" rows="5" required>{{ old('content', $post->content) }}</textarea>
        </div>

        <button type="submit" class="btn btn-success">💾 حفظ التعديلات</button>
        <a href="{{ route('posts.index') }}" class="btn btn-secondary">⬅️ رجوع</a>
    </form>
</div>
@endsection

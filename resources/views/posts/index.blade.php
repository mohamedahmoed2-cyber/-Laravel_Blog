@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">📌 قائمة البوستات</h1>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="mb-3">
        <a href="{{ route('posts.create') }}" class="btn btn-primary">+ إضافة بوست جديد</a>
    </div>

    @if($posts->isEmpty())
        <p class="text-muted">🚀 لا توجد بوستات حالياً.</p>
    @else
        <div class="list-group">
            @foreach($posts as $post)
                <div class="list-group-item mb-3 shadow-sm rounded">
                    <h4>{{ $post->title }}</h4>
                    <p>{{ $post->content }}</p>
                    <small class="text-muted">
                        ✍️ User ID: {{ $post->user_id }}
                        🕒 {{ $post->created_at->diffForHumans() }}
                    </small>

                    {{-- ✅ أزرار تعديل وحذف تظهر فقط لصاحب البوست --}}
                    @if(auth()->check() && auth()->id() === $post->user_id)
                        <div class="mt-2">
                            <a href="{{ route('posts.edit', $post) }}" class="btn btn-warning btn-sm">✏️ تعديل</a>

                            <form action="{{ route('posts.destroy', $post) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm"
                                    onclick="return confirm('هل أنت متأكد من الحذف؟')">🗑️ حذف</button>
                            </form>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection

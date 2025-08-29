@extends('layouts.app')

@section('content')
    <h2>إضافة بوست جديد</h2>
    <form action="{{ route('posts.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>العنوان</label>
            <input type="text" name="title" class="form-control">
        </div>
        <div class="mb-3">
            <label>المحتوى</label>
            <textarea name="content" class="form-control"></textarea>
        </div>
        <button class="btn btn-success">حفظ</button>
    </form>
@endsection

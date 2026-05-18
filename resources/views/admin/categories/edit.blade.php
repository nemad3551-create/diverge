@extends('layouts.admin')

@section('title', 'تعديل تصنيف')
@section('page-title', '✏️ تعديل التصنيف')

@section('content')

<div class="bg-white rounded-xl shadow-sm p-6">
    <form action="{{ route('admin.categories.update', $category) }}" method="POST">
        @csrf
        @method('PUT')
        @include('admin.categories._form')
    </form>
</div>

@endsection

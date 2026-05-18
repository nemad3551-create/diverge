@extends('layouts.admin')

@section('title', 'إضافة تصنيف')
@section('page-title', '➕ إضافة تصنيف جديد')

@section('content')

<div class="bg-white rounded-xl shadow-sm p-6">
    <form action="{{ route('admin.categories.store') }}" method="POST">
        @csrf
        @include('admin.categories._form')
    </form>
</div>

@endsection

@extends('layouts.admin')
@section('title', 'تعديل وكالة')
@section('page-title', '✏️ تعديل الوكالة')

@section('content')
<div class="bg-white rounded-xl shadow-sm p-6">
    <form action="{{ route('admin.brands.update', $brand) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')
        @include('admin.brands._form')
    </form>
</div>
@endsection
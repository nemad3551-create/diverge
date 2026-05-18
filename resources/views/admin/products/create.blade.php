@extends('layouts.admin')

@section('title', 'إضافة منتج')
@section('page-title', '➕ إضافة منتج جديد')

@section('content')

<div class="bg-white rounded-xl shadow-sm p-6">
    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('admin.products._form')
    </form>
</div>

@endsection

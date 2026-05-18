@extends('layouts.admin')

@section('title', 'تعديل منتج')
@section('page-title', '✏️ تعديل المنتج')

@section('content')

<div class="bg-white rounded-xl shadow-sm p-6">
    <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('admin.products._form')
    </form>
</div>

@endsection

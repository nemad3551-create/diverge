@extends('layouts.admin')
@section('title', 'إضافة وكالة')
@section('page-title', '➕ إضافة وكالة جديدة')

@section('content')
<div class="bg-white rounded-xl shadow-sm p-6">
    <form action="{{ route('admin.brands.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('admin.brands._form')
    </form>
</div>
@endsection
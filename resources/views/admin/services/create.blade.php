@extends('layouts.admin')
@section('title', 'إضافة خدمة')
@section('page-title', '➕ إضافة خدمة جديدة')

@section('content')
<div class="bg-white rounded-xl shadow-sm p-6">
    <form action="{{ route('admin.services.store') }}" method="POST">
        @csrf
        @include('admin.services._form')
    </form>
</div>
@endsection
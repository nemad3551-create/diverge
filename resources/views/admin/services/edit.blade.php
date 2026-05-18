@extends('layouts.admin')
@section('title', 'تعديل خدمة')
@section('page-title', '✏️ تعديل الخدمة')

@section('content')
<div class="bg-white rounded-xl shadow-sm p-6">
    <form action="{{ route('admin.services.update', $service) }}" method="POST">
        @csrf @method('PUT')
        @include('admin.services._form')
    </form>
</div>
@endsection
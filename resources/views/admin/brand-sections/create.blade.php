@extends('layouts.admin')
@section('title', 'إضافة قسم')
@section('page-title', '➕ إضافة قسم جديد')

@section('content')
<div class="bg-white rounded-xl shadow-sm p-6">
    <form action="{{ route('admin.brand-sections.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('admin.brand-sections._form')
    </form>
</div>
@endsection
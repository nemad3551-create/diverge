@extends('layouts.admin')
@section('title', 'تعديل قسم')
@section('page-title', '✏️ تعديل القسم')

@section('content')
<div class="bg-white rounded-xl shadow-sm p-6">
    <form action="{{ route('admin.brand-sections.update', $brandSection) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')
        @include('admin.brand-sections._form')
    </form>
</div>
@endsection
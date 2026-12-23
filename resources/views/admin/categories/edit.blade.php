@extends('layouts.admin')
@section('title', 'Edit Category')
@section('content')
<h1 class="text-2xl font-bold mb-4">កែប្រែប្រភេទ</h1>
<form method="POST" action="{{ route('admin.categories.update', $category) }}" class="bg-white p-6 rounded shadow max-w-lg">
    @method('PUT')
    @include('admin.categories._form')
</form>
@endsection

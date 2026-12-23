@extends('layouts.admin')
@section('title', 'Edit Product')
@section('content')
<h1 class="text-2xl font-bold mb-4">កែប្រែផលិតផល</h1>
<form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data"
      class="bg-white p-6 rounded shadow max-w-3xl">
    @method('PUT')
    @include('admin.products._form')
</form>
@endsection
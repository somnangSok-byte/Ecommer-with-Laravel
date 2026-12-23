@extends('layouts.admin')
@section('title', 'Add Product')
@section('content')
<h1 class="text-2xl font-bold mb-4">បន្ថែមផលិតផលថ្មី</h1>
<form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data"
      class="bg-white p-6 rounded shadow max-w-3xl">
    @include('admin.products._form')
</form>
@endsection

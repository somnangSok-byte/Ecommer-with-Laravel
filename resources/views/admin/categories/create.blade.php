@extends('layouts.admin')
@section('title', 'Add Category')
@section('content')
<h1 class="text-2xl font-bold mb-4">បន្ថែមប្រភេទថ្មី</h1>
<form method="POST" action="{{ route('admin.categories.store') }}" class="bg-white p-6 rounded shadow max-w-lg">
    @include('admin.categories._form')
</form>
@endsection
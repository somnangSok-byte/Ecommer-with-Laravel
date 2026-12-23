@extends('layouts.admin')
@section('title', 'Add User')
@section('content')
<h1 class="text-2xl font-bold mb-4">បន្ថែមអ្នកប្រើប្រាស់</h1>
<form method="POST" action="{{ route('admin.users.store') }}" class="bg-white p-6 rounded shadow max-w-3xl">
    @include('admin.users._form')
</form>
@endsection
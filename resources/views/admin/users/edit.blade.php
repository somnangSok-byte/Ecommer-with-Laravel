@extends('layouts.admin')
@section('title', 'Edit User')
@section('content')
<h1 class="text-2xl font-bold mb-4">កែប្រែអ្នកប្រើប្រាស់</h1>
<form method="POST" action="{{ route('admin.users.update', $user) }}" class="bg-white p-6 rounded shadow max-w-3xl">
    @method('PUT')
    @include('admin.users._form')
</form>
@endsection
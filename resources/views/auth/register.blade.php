@extends('layouts.app')
@section('content')
<form method="POST" action="{{ route('register') }}" class="bg-white p-6 rounded shadow max-w-md mx-auto space-y-3">
    @csrf
    <h1 class="text-xl font-bold">ចុះឈ្មោះ</h1>
    <input name="name" value="{{ old('name') }}" placeholder="ឈ្មោះ" class="border p-2 w-full rounded">
    <input type="email" name="email" value="{{ old('email') }}" placeholder="Email" class="border p-2 w-full rounded">
    <input name="phone" value="{{ old('phone') }}" placeholder="ទូរស័ព្ទ" class="border p-2 w-full rounded">
    <input type="password" name="password" placeholder="Password" class="border p-2 w-full rounded">
    <input type="password" name="password_confirmation" placeholder="បញ្ជាក់ Password" class="border p-2 w-full rounded">
    @if($errors->any())<div class="text-red-600">{{ $errors->first() }}</div>@endif
    <button class="bg-blue-600 text-white w-full py-2 rounded">ចុះឈ្មោះ</button>
</form>
@endsection
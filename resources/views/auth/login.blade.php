@extends('layouts.app')
@section('content')
<form method="POST" action="{{ route('login') }}" class="bg-white p-6 rounded shadow max-w-md mx-auto space-y-3">
    @csrf
    <h1 class="text-xl font-bold">ចូលគណនី</h1>
    <input type="email" name="email" value="{{ old('email') }}" placeholder="Email" class="border p-2 w-full rounded">
    <input type="password" name="password" placeholder="Password" class="border p-2 w-full rounded">
    <label><input type="checkbox" name="remember"> ចងចាំខ្ញុំ</label>
    @error('email')<div class="text-red-600">{{ $message }}</div>@enderror
    <button class="bg-blue-600 text-white w-full py-2 rounded">ចូល</button>
</form>
@endsection
<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <title>Admin Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 min-h-screen flex items-center justify-center">
<form method="POST" action="{{ route('admin.login.submit') }}" class="bg-white p-8 rounded shadow w-full max-w-sm space-y-4">
    @csrf
    <h1 class="text-2xl font-bold text-center">Admin Login</h1>
    <input type="email" name="email" value="{{ old('email') }}" placeholder="Email" class="border p-2 w-full rounded" required>
    <input type="password" name="password" placeholder="Password" class="border p-2 w-full rounded" required>
    <label class="flex items-center gap-2"><input type="checkbox" name="remember"> ចងចាំខ្ញុំ</label>
    @error('email')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
    <button class="bg-gray-900 text-white w-full py-2 rounded">ចូល</button>
</form>
</body>
</html>
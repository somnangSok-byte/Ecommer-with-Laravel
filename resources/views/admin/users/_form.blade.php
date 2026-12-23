@csrf
<div class="grid md:grid-cols-2 gap-4">
    <div>
        <label class="block mb-1 font-medium">ឈ្មោះ</label>
        <input name="name" value="{{ old('name', $user->name) }}" class="border p-2 w-full rounded">
        @error('name')<p class="text-red-600 text-sm">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="block mb-1 font-medium">អ៊ីមែល</label>
        <input type="email" name="email" value="{{ old('email', $user->email) }}" class="border p-2 w-full rounded">
        @error('email')<p class="text-red-600 text-sm">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="block mb-1 font-medium">ទូរស័ព្ទ</label>
        <input name="phone" value="{{ old('phone', $user->phone) }}" class="border p-2 w-full rounded">
        @error('phone')<p class="text-red-600 text-sm">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="block mb-1 font-medium">តួនាទី</label>
        <select name="role" class="border p-2 w-full rounded" @disabled($user->id === auth()->id())>
            <option value="customer" @selected(old('role', $user->role) === 'customer')>Customer</option>
            <option value="admin" @selected(old('role', $user->role) === 'admin')>Admin</option>
        </select>
        @error('role')<p class="text-red-600 text-sm">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="block mb-1 font-medium">Password {{ $user->exists ? '(ទុកទទេបើមិនប្តូរ)' : '' }}</label>
        <input type="password" name="password" class="border p-2 w-full rounded">
        @error('password')<p class="text-red-600 text-sm">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="block mb-1 font-medium">បញ្ជាក់ Password</label>
        <input type="password" name="password_confirmation" class="border p-2 w-full rounded">
    </div>
    <div class="md:col-span-2">
        <label class="flex items-center gap-2">
            <input type="checkbox" name="is_active" value="1"
                   @checked(old('is_active', $user->is_active)) @disabled($user->id === auth()->id())>
            គណនី Active
        </label>
    </div>
</div>

<div class="mt-6 flex gap-2">
    <button class="bg-blue-600 text-white px-6 py-2 rounded">រក្សាទុក</button>
    <a href="{{ route('admin.users.index') }}" class="px-6 py-2 rounded border">បោះបង់</a>
</div>
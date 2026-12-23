@csrf
<label class="block mb-1 font-medium">ឈ្មោះប្រភេទ</label>
<input name="name" value="{{ old('name', $category->name) }}" class="border p-2 w-full rounded" autofocus>
@error('name')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror

<div class="mt-6 flex gap-2">
    <button class="bg-blue-600 text-white px-6 py-2 rounded">រក្សាទុក</button>
    <a href="{{ route('admin.categories.index') }}" class="px-6 py-2 rounded border">បោះបង់</a>
</div>
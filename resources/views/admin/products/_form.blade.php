@csrf
<div class="grid md:grid-cols-2 gap-4">
    <div class="md:col-span-2">
        <label class="block mb-1 font-medium">ឈ្មោះផលិតផល</label>
        <input name="name" value="{{ old('name', $product->name) }}" class="border p-2 w-full rounded">
        @error('name')<p class="text-red-600 text-sm">{{ $message }}</p>@enderror
    </div>

    <div>
        <label class="block mb-1 font-medium">ប្រភេទ</label>
        <select name="category_id" class="border p-2 w-full rounded">
            <option value="">-- ជ្រើសរើស --</option>
            @foreach($categories as $c)
                <option value="{{ $c->id }}" @selected(old('category_id', $product->category_id) == $c->id)>{{ $c->name }}</option>
            @endforeach
        </select>
        @error('category_id')<p class="text-red-600 text-sm">{{ $message }}</p>@enderror
    </div>

    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="block mb-1 font-medium">តម្លៃ ($)</label>
            <input type="number" step="0.01" min="0" name="price" value="{{ old('price', $product->price) }}" class="border p-2 w-full rounded">
            @error('price')<p class="text-red-600 text-sm">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block mb-1 font-medium">ស្តុក</label>
            <input type="number" min="0" name="stock" value="{{ old('stock', $product->stock ?? 0) }}" class="border p-2 w-full rounded">
            @error('stock')<p class="text-red-600 text-sm">{{ $message }}</p>@enderror
        </div>
    </div>

    <div class="md:col-span-2">
        <label class="block mb-1 font-medium">ពិពណ៌នា</label>
        <textarea name="description" rows="4" class="border p-2 w-full rounded">{{ old('description', $product->description) }}</textarea>
    </div>

    <div class="md:col-span-2">
        <label class="block mb-1 font-medium">រូបភាព (jpg, png, webp • ≤ 2MB)</label>

        @if($product->image)
            <div class="mb-2 flex items-center gap-4">
                <img src="{{ asset('storage/'.$product->image) }}" class="w-28 h-28 object-cover rounded border">
                <label class="flex items-center gap-2 text-red-600">
                    <input type="checkbox" name="remove_image" value="1"> លុបរូបបច្ចុប្បន្ន
                </label>
            </div>
        @endif

        <input type="file" name="image" accept="image/*" id="imageInput" class="border p-2 w-full rounded bg-white">
        @error('image')<p class="text-red-600 text-sm">{{ $message }}</p>@enderror
        <img id="preview" class="hidden mt-2 w-28 h-28 object-cover rounded border">
    </div>

    <div class="md:col-span-2">
        <label class="flex items-center gap-2">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active))>
            បង្ហាញលក់ (Active)
        </label>
    </div>
</div>

<div class="mt-6 flex gap-2">
    <button class="bg-blue-600 text-white px-6 py-2 rounded">រក្សាទុក</button>
    <a href="{{ route('admin.products.index') }}" class="px-6 py-2 rounded border">បោះបង់</a>
</div>

<script>
    document.getElementById('imageInput').addEventListener('change', e => {
        const file = e.target.files[0];
        const img = document.getElementById('preview');
        if (file) { img.src = URL.createObjectURL(file); img.classList.remove('hidden'); }
        else { img.classList.add('hidden'); }
    });
</script>
@extends('admin.layout')
@section('content')
<style>
.cats{display:flex;flex-direction:column;gap:20px}
.cats .card{border-radius:18px;border:1px solid var(--border,#e5dfd5);background:var(--card,#fff);padding:20px 22px}
.cats h2{margin:0 0 14px;font-size:18px;font-weight:700;color:var(--text,#1f2924)}

.cats .add-box{display:grid;grid-template-columns:110px 1.3fr 1fr auto;gap:14px;align-items:center}
.cats .input-text{width:100%;padding:10px 12px;font-size:13.5px;border-radius:12px;border:1px solid var(--border,#dcd5c9);background:#fff;color:var(--text,#1f2924)}
.cats .input-text:focus{outline:none;border-color:#3d5f50;box-shadow:0 0 0 3px rgba(61,95,80,.12)}

.cats .upload-btn{position:relative;display:flex;align-items:center;justify-content:center;gap:6px;padding:10px 12px;border-radius:12px;border:1px dashed #bfb6a6;background:var(--soft,#f5f1ea);color:#2d3a33;font-size:12.5px;font-weight:600;cursor:pointer;overflow:hidden;min-width:0}
.cats .upload-btn:hover{border-color:#3d5f50;background:#ece6dc}
.cats .upload-btn input[type=file]{position:absolute;inset:0;opacity:0;cursor:pointer;width:100%}
.cats .upload-name{max-width:120px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;font-weight:500;color:#5a645f}

/* ១ ជួរចេញ ៤ រូប (៤ cards) */
.cats .grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px}
.cats .item{border:1px solid var(--border,#e5dfd5);border-radius:16px;background:#fcfbf8;overflow:hidden;display:flex;flex-direction:column;min-width:0;transition:transform .15s,box-shadow .15s}
.cats .item:hover{transform:translateY(-2px);box-shadow:0 10px 24px rgba(0,0,0,.06)}

.cats .cover{position:relative;width:100%;height:150px;background:var(--soft,#f1ede4);border-bottom:1px solid var(--border,#e5dfd5);display:flex;align-items:center;justify-content:center;overflow:hidden}
.cats .cover img{width:100%;height:100%;object-fit:contain;display:block}
.cats .cover-empty{font-size:12px;font-weight:600;color:#747d78}
.cats .badge{position:absolute;top:10px;right:10px;padding:4px 9px;border-radius:999px;background:rgba(255,255,255,.92);border:1px solid var(--border,#e5dfd5);font-size:11.5px;font-weight:700;color:#25302a}

.cats .body{padding:12px;display:flex;flex-direction:column;gap:8px;flex:1}
.cats .actions{display:flex;gap:6px;align-items:center;margin-top:auto;padding-top:4px}
.cats .btn{padding:8px 10px;font-size:12.5px;border-radius:10px;font-weight:600;cursor:pointer}
.cats .btn.save{flex:1}
.cats .btn.danger[disabled]{opacity:.4;cursor:not-allowed}

@media (max-width:1280px){
  .cats .grid{grid-template-columns:repeat(3,minmax(0,1fr))}
}
@media (max-width:980px){
  .cats .grid{grid-template-columns:repeat(2,minmax(0,1fr))}
}
@media (max-width:640px){
  .cats .add-box{grid-template-columns:1fr}
  .cats .grid{grid-template-columns:1fr}
}
</style>

@php
    $productImages = \Illuminate\Support\Facades\DB::table('products')
        ->whereNotNull('category_id')
        ->whereNotNull('image')
        ->where('image', '!=', '')
        ->orderByDesc('id')
        ->get(['category_id', 'image'])
        ->groupBy('category_id')
        ->map(fn($rows) => $rows->first()->image);

    $fakeCategoryImages = [
        'bedroom'     => 'https://i.pinimg.com/1200x/70/9d/07/709d07e26ae6f669ee88cb2ba5e28d1f.jpg',
        'decorative'  => 'https://i.pinimg.com/1200x/bc/9b/7b/bc9b7b87519658b236589e83ef4b5c88.jpg',
        'dining-room' => 'https://i.pinimg.com/1200x/57/83/36/578336a00d8d3171f71b60e535f15598.jpg',
        'kitchen'     => 'https://i.pinimg.com/736x/3e/53/3e/3e533e03124889d5ad3552e7f967f788.jpg',
        'living-room' => 'https://i.pinimg.com/736x/38/7b/2c/387b2cdaf3285ed1b69502ab465a3eb0.jpg',
        'office'      => 'https://i.pinimg.com/1200x/71/28/d2/7128d2694914e69b0c245a835d7343af.jpg',
        'other'       => 'https://i.pinimg.com/1200x/0c/92/6e/0c926e072c980b15fd52963963484859.jpg',
    ];

    $resolveStoredImage = function (?string $path): ?string {
        if (!$path) {
            return null;
        }
        $trim = trim($path);
        if (\Illuminate\Support\Str::startsWith($trim, ['http://', 'https://'])) {
            return $trim;
        }
        $clean = ltrim(preg_replace('#^(storage/|public/)#', '', $trim), '/');
        foreach ([
            ['disk' => public_path('storage/' . $clean), 'url' => asset('storage/' . $clean)],
            ['disk' => public_path($clean), 'url' => asset($clean)],
        ] as $c) {
            if (is_file($c['disk'])) {
                return $c['url'] . '?v=' . @filemtime($c['disk']);
            }
        }
        return null;
    };

    $findCategoryImageUrl = function (?string $img, string $name, ?string $fallbackProductImg = null) use ($fakeCategoryImages, $resolveStoredImage): string {
        $slug = \Illuminate\Support\Str::slug($name);

        if ($resolved = $resolveStoredImage($img)) {
            return $resolved;
        }

        if (isset($fakeCategoryImages[$slug])) {
            return $fakeCategoryImages[$slug];
        }

        $underscore = str_replace('-', '_', $slug);
        $lower = strtolower(trim($name));
        $variants = array_values(array_unique([$slug, $underscore, $lower]));
        $exts = ['jpg', 'jpeg', 'png', 'webp', 'avif'];
        $dirs = ['images', 'images/categories', 'storage/categories', 'storage/images'];

        foreach ($dirs as $dir) {
            foreach ($variants as $v) {
                foreach ($exts as $ext) {
                    $rel = "{$dir}/{$v}.{$ext}";
                    $disk = public_path($rel);
                    if (is_file($disk)) {
                        return asset($rel) . '?v=' . @filemtime($disk);
                    }
                }
            }
        }

        if ($resolvedProduct = $resolveStoredImage($fallbackProductImg)) {
            return $resolvedProduct;
        }

        return 'https://picsum.photos/seed/' . ($slug ?: 'category') . '/1000/560';
    };
@endphp

<h1>Categories</h1>

@if(session('message')) <div class="card alert">{{ session('message') }}</div> @endif
@if($errors->any()) <div class="card alert">{{ $errors->first() }}</div> @endif

<div class="cats">
    <div class="card">
        <h2>Add category</h2>
        <form class="add-box" method="post" enctype="multipart/form-data" action="{{ route('admin.categories.store') }}">
            @csrf
            <div class="cover" style="width:110px;height:66px;border-radius:12px;border:1px solid var(--border,#e5dfd5)">
                <img id="add-preview" src="" alt="Preview" style="display:none">
                <span class="cover-empty" id="add-empty">Preview</span>
            </div>

            <input class="input-text" name="name" placeholder="Category name" required>

            <label class="upload-btn">
                <span>Upload</span>
                <span class="upload-name" data-file-name>No file</span>
                <input type="file" name="image" accept="image/*" onchange="previewFile(this, 'add-preview', 'add-empty', false, null)">
            </label>

            <button class="btn">Add</button>
        </form>
    </div>

    <div class="card">
        <h2>All categories</h2>
        <div class="grid">
            @forelse($categories as $category)
                @php
                    $productImg = $productImages[$category->id] ?? null;
                    $imgUrl = $findCategoryImageUrl($category->image, $category->name, $productImg);
                    $fallbackUrl = 'https://picsum.photos/seed/' . (\Illuminate\Support\Str::slug($category->name) ?: 'category') . '/1000/560';
                    $count = $counts[$category->id] ?? 0;
                    $formId = 'cat-form-' . $category->id;
                    $imgId = 'cat-cover-' . $category->id;
                    $emptyId = 'cat-empty-' . $category->id;
                @endphp

                <div class="item">
                    <div class="cover">
                        <img id="{{ $imgId }}" src="{{ $imgUrl }}" alt="{{ $category->name }}"
                             data-fallback="{{ $fallbackUrl }}"
                             onerror="if(!this.dataset.tried){this.dataset.tried='1';this.src=this.dataset.fallback;}else{this.style.display='none';document.getElementById('{{ $emptyId }}').style.display='block';}">
                        <span class="cover-empty" id="{{ $emptyId }}" style="display:none">No image</span>
                        <span class="badge">{{ $count }} {{ \Illuminate\Support\Str::plural('product', $count) }}</span>
                    </div>

                    <div class="body">
                        <form id="{{ $formId }}" method="post" enctype="multipart/form-data"
                              action="{{ route('admin.categories.update', $category) }}"
                              style="display:flex;flex-direction:column;gap:8px">
                            @csrf
                            @method('PUT')
                            <input class="input-text" name="name" value="{{ $category->name }}" required>

                            <label class="upload-btn">
                                <span>Change image</span>
                                <span class="upload-name" data-file-name>No file</span>
                                <input type="file" name="image" accept="image/*"
                                       onchange="previewFile(this, '{{ $imgId }}', '{{ $emptyId }}', false, '{{ $formId }}')">
                            </label>
                        </form>

                        <div class="actions">
                            <button class="btn save" form="{{ $formId }}">Save</button>

                            <form method="post" action="{{ route('admin.categories.destroy', $category) }}"
                                  onsubmit="return confirm(@js($count > 0 ? 'Delete this category and handle its ' . $count . ' ' . \Illuminate\Support\Str::plural('product', $count) . '?' : 'Delete this category?'))"
                                  style="margin:0">
                                @csrf
                                @method('DELETE')
                                <button class="btn danger">Delete</button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <p>No categories yet. Add your first one above.</p>
            @endforelse
        </div>
    </div>
</div>

<script>
const AUTO_SAVE_ON_CHANGE = false;

function previewFile(input, imgId, emptyId, canAutoSave, formId) {
    const file = input.files && input.files[0] ? input.files[0] : null;
    const label = input.closest('.upload-btn')?.querySelector('[data-file-name]');
    if (label) label.textContent = file ? file.name : 'No file';

    const img = document.getElementById(imgId);
    const empty = document.getElementById(emptyId);
    if (!file || !img) return;

    img.src = URL.createObjectURL(file);
    img.style.display = 'block';
    if (empty) empty.style.display = 'none';

    if (canAutoSave && AUTO_SAVE_ON_CHANGE && formId) {
        const form = document.getElementById(formId);
        if (form) form.submit();
    }
}
</script>
@endsection





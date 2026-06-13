@extends('admin.layouts.app')

@section('title', 'Edit Category')

@section('topbar-action')
    <a href="{{ route('admin.categories.index') }}" class="btn-ghost">Cancel</a>
    <button form="category-form" type="submit" class="btn-primary">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
        Update
    </button>
@endsection

@section('content')
<div style="margin-bottom:20px;">
    <h1 style="font-size:22px; font-weight:600; color:#1a1a18; font-family:'Playfair Display',serif;">Edit Category</h1>
    <p style="font-size:13px; color:#9b9b8e; margin-top:3px;">Editing: {{ $category->name }}</p>
</div>

<form id="category-form" method="POST" action="{{ route('admin.categories.update', $category) }}" style="max-width:520px;">
    @csrf
    @method('PUT')

    <div class="card" style="padding:24px;">
        <div style="margin-bottom:18px;">
            <label style="font-size:12px; font-weight:600; color:#3a3a36; display:block; margin-bottom:6px;">
                Name <span style="color:#c0392b;">*</span>
            </label>
            <input type="text" id="name" name="name" value="{{ old('name', $category->name) }}" required minlength="3" maxlength="100" autofocus
                style="width:100%; padding:10px 14px; border:1px solid {{ $errors->has('name') ? '#e0a0a0' : '#e5e5e0' }}; border-radius:8px; font-size:13.5px; color:#1a1a18; outline:none;"
                placeholder="e.g. Mental Performance">
            <p id="name-error" style="font-size:11.5px; color:#c0392b; margin-top:5px; display:{{ $errors->has('name') ? 'block' : 'none' }};">
                {{ $errors->first('name') ?: ' ' }}
            </p>
        </div>

        <div style="margin-bottom:18px;">
            <label style="font-size:12px; font-weight:500; color:#6b6b67; display:block; margin-bottom:6px;">Slug</label>
            <div style="display:flex; align-items:stretch; border:1px solid {{ $errors->has('slug') ? '#e0a0a0' : '#e5e5e0' }}; border-radius:8px; overflow:hidden;">
                <span style="display:flex; align-items:center; padding:0 12px; background:#f5f5f0; color:#9b9b8e; font-size:13px; font-family:'Courier New',monospace;">/</span>
                <input type="text" id="slug" name="slug" value="{{ old('slug', $category->slug) }}" maxlength="120"
                    style="flex:1; padding:10px 12px; border:none; outline:none; font-size:13px; color:#1a1a18; font-family:'Courier New',monospace;"
                    placeholder="auto-generated-from-name">
            </div>
            <p style="font-size:11px; color:#b0b0aa; margin-top:5px;">Leave blank to auto-generate from the name. Only letters, numbers, - and _ are allowed.</p>
            <p id="slug-error" style="font-size:11.5px; color:#c0392b; margin-top:5px; display:{{ $errors->has('slug') ? 'block' : 'none' }};">
                {{ $errors->first('slug') ?: ' ' }}
            </p>
        </div>

        <div>
            <label style="font-size:12px; font-weight:500; color:#6b6b67; display:block; margin-bottom:6px;">Icon (FontAwesome class)</label>
            <input type="text" id="icon" name="icon" value="{{ old('icon', $category->icon) }}" maxlength="60"
                style="width:100%; padding:10px 14px; border:1px solid {{ $errors->has('icon') ? '#e0a0a0' : '#e5e5e0' }}; border-radius:8px; font-size:13px; color:#1a1a18; outline:none; font-family:'Courier New',monospace;"
                placeholder="fas fa-dumbbell">
            <p style="font-size:11px; color:#b0b0aa; margin-top:5px;">e.g. fas fa-dumbbell, fas fa-utensils, fas fa-heart</p>
            <p id="icon-error" style="font-size:11.5px; color:#c0392b; margin-top:5px; display:{{ $errors->has('icon') ? 'block' : 'none' }};">
                {{ $errors->first('icon') ?: ' ' }}
            </p>
        </div>
    </div>
</form>

<script>
(function () {
    var form = document.getElementById('category-form');
    var nameInput = document.getElementById('name');
    var slugInput = document.getElementById('slug');
    var iconInput = document.getElementById('icon');
    var slugTouched = slugInput.value.trim().length > 0;

    function slugify(text) {
        return text.toString().toLowerCase().trim()
            .replace(/[^a-z0-9\s-_]/g, '')
            .replace(/[\s-]+/g, '-')
            .replace(/^-+|-+$/g, '');
    }

    nameInput.addEventListener('input', function () {
        if (!slugTouched) {
            slugInput.value = slugify(nameInput.value);
        }
    });

    slugInput.addEventListener('input', function () {
        slugTouched = slugInput.value.trim().length > 0;
    });

    function showError(id, message) {
        var el = document.getElementById(id);
        if (!el) return;
        el.textContent = message;
        el.style.display = 'block';
    }

    function hideError(id) {
        var el = document.getElementById(id);
        if (!el) return;
        el.style.display = 'none';
    }

    form.addEventListener('submit', function (e) {
        var valid = true;

        var name = nameInput.value.trim();
        if (name.length === 0) {
            showError('name-error', 'Nama kategori harus diisi');
            valid = false;
        } else if (name.length < 3) {
            showError('name-error', 'Nama kategori minimal 3 karakter');
            valid = false;
        } else if (name.length > 100) {
            showError('name-error', 'Nama kategori maksimal 100 karakter');
            valid = false;
        } else {
            hideError('name-error');
        }

        var slug = slugInput.value.trim();
        if (slug.length > 0 && !/^[a-zA-Z0-9_-]+$/.test(slug)) {
            showError('slug-error', 'Slug hanya boleh berisi huruf, angka, - dan _');
            valid = false;
        } else if (slug.length > 120) {
            showError('slug-error', 'Slug maksimal 120 karakter');
            valid = false;
        } else {
            hideError('slug-error');
        }

        if (iconInput.value.length > 60) {
            showError('icon-error', 'Icon maksimal 60 karakter');
            valid = false;
        } else {
            hideError('icon-error');
        }

        if (!valid) {
            e.preventDefault();
        }
    });
})();
</script>
@endsection

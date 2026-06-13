@extends('admin.layouts.app')

@section('title', 'New Article')

@section('topbar-action')
    <a href="{{ route('admin.articles.index') }}" class="btn-ghost">Cancel</a>
    <button form="article-form" type="submit" class="btn-primary">Publish</button>
@endsection

@section('content')
<div style="margin-bottom:20px;">
    <h1 style="font-size:22px; font-weight:600; color:#1a1a18; font-family:'Playfair Display',serif;">New Article</h1>
    <p style="font-size:13px; color:#9b9b8e; margin-top:3px;">Write and publish a new article</p>
</div>

<form id="article-form" method="POST" action="{{ route('admin.articles.store') }}" enctype="multipart/form-data">
    @csrf
    <div style="display:grid; grid-template-columns:1fr 280px; gap:14px; align-items:start;">
        <div style="display:flex; flex-direction:column; gap:14px;">
            <!-- Image upload -->
            <div class="card" style="padding:16px 20px; border:2px dashed #e5e5e0; background:#fafaf7; text-align:center;">
                <input type="file" name="image" id="image-upload" accept="image/*" style="display:none;" onchange="previewImage(this)">
                <label for="image-upload" style="cursor:pointer; display:block;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#c0c0bc" stroke-width="2" style="margin:0 auto 10px;"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                    <p style="font-size:13px; color:#9b9b8e;">Click to upload featured image</p>
                    <p style="font-size:11px; color:#b0b0aa; margin-top:3px;">Max 2MB · JPEG, PNG, WebP</p>
                </label>
            </div>

            <!-- Title / Subtitle -->
            <div class="card" style="padding:20px;">
                <div style="margin-bottom:16px;">
                    <label style="font-size:12px; font-weight:600; color:#c0392b; display:block; margin-bottom:6px;">Title <span style="color:#c0392b;">*</span></label>
                    <input type="text" name="title" value="{{ old('title') }}" required autofocus
                        style="width:100%; padding:10px 14px; border:1px solid #e5e5e0; border-radius:8px; font-size:14px; font-weight:500; color:#1a1a18; outline:none; font-family:'Playfair Display',serif;"
                        placeholder="Article title...">
                    @error('title')<p style="font-size:11.5px; color:#c0392b; margin-top:4px;">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label style="font-size:12px; font-weight:500; color:#6b6b67; display:block; margin-bottom:6px;">Subtitle / Excerpt</label>
                    <textarea name="excerpt" rows="2"
                        style="width:100%; padding:10px 14px; border:1px solid #e5e5e0; border-radius:8px; font-size:13px; color:#1a1a18; outline:none; resize:vertical; line-height:1.6;"
                        placeholder="Brief description...">{{ old('excerpt') }}</textarea>
                </div>
            </div>

            <!-- Editor -->
            <div class="card" style="overflow:hidden;">
                <div style="display:flex; gap:2px; padding:12px 16px; border-bottom:1px solid #f0ede7;">
                    @foreach(['B','I','≡','"'] as $tool)
                    <button type="button" style="width:30px; height:30px; border:none; border-radius:5px; background:transparent; cursor:pointer; color:#6b6b67; font-size:13px; font-weight:600; display:flex; align-items:center; justify-content:center;">{{ $tool }}</button>
                    @endforeach
                </div>
                <div style="padding:16px 20px;">
                    <textarea name="content" rows="16"
                        style="width:100%; border:none; outline:none; font-size:14px; color:#1a1a18; line-height:1.8; resize:vertical; font-family:'Inter',sans-serif; background:transparent;"
                        placeholder="Start writing your article here...">{{ old('content') }}</textarea>
                    @error('content')<p style="font-size:11.5px; color:#c0392b; margin-top:4px;">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div style="display:flex; flex-direction:column; gap:14px; position:sticky; top:20px;">
            <div class="card" style="padding:20px;">
                <div style="font-size:14px; font-weight:600; color:#1a1a18; margin-bottom:18px;">Publish Settings</div>

                <div style="margin-bottom:14px;">
                    <label style="font-size:12px; font-weight:500; color:#6b6b67; display:block; margin-bottom:6px;">Category</label>
                    <select name="category_id" required style="width:100%; padding:9px 12px; border:1px solid #e5e5e0; border-radius:8px; font-size:13px; color:#1a1a18; outline:none; background:#fff;">
                        <option value="">Select category</option>
                        @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id')<p style="font-size:11.5px; color:#c0392b; margin-top:4px;">{{ $message }}</p>@enderror
                </div>

                <div style="margin-bottom:14px;">
                    <label style="font-size:12px; font-weight:500; color:#6b6b67; display:block; margin-bottom:6px;">Author</label>
                    <input type="text" name="author" value="{{ old('author', Auth::user()->name) }}" required
                        style="width:100%; padding:9px 12px; border:1px solid #e5e5e0; border-radius:8px; font-size:13px; color:#1a1a18; outline:none;">
                    @error('author')<p style="font-size:11.5px; color:#c0392b; margin-top:4px;">{{ $message }}</p>@enderror
                </div>

                <div style="margin-bottom:18px;">
                    <label style="font-size:12px; font-weight:500; color:#6b6b67; display:block; margin-bottom:6px;">Publish date</label>
                    <input type="datetime-local" name="published_at" value="{{ old('published_at') }}"
                        style="width:100%; padding:9px 12px; border:1px solid #e5e5e0; border-radius:8px; font-size:13px; color:#1a1a18; outline:none; background:#fff;">
                </div>

                <button type="submit" class="btn-primary" style="width:100%; justify-content:center; padding:11px;">Publish Article</button>
                <button type="button" onclick="document.querySelector('[name=published_at]').value=''" class="btn-ghost" style="width:100%; justify-content:center; margin-top:8px; padding:10px;">Save as Draft</button>
            </div>
        </div>
    </div>
</form>
@endsection

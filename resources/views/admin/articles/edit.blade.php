@extends('admin.layouts.app')

@section('title', 'Edit')

@section('topbar-action')
    <a href="{{ route('admin.articles.index') }}" class="btn-ghost">Save Draft</a>
    <button form="article-form" type="submit" class="btn-primary">Update</button>
@endsection

@section('content')
<div style="margin-bottom:20px;">
    <h1 style="font-size:22px; font-weight:600; color:#1a1a18; font-family:'Playfair Display',serif;">Edit Article</h1>
    <p style="font-size:13px; color:#9b9b8e; margin-top:3px;">Editing: {{ $article->title }}</p>
</div>

<form id="article-form" method="POST" action="{{ route('admin.articles.update', $article) }}" enctype="multipart/form-data">
    @csrf @method('PUT')
    <div style="display:grid; grid-template-columns:1fr 280px; gap:14px; align-items:start;">
        <!-- Main -->
        <div style="display:flex; flex-direction:column; gap:14px;">
            <!-- Cover Image -->
            <div class="card" style="overflow:hidden;">
                @if ($article->image)
                <div style="height:280px; overflow:hidden;">
                    <img src="{{ $article->image_url }}" alt="" style="width:100%; height:100%; object-fit:cover;">
                </div>
                @endif
                <div style="padding:16px 20px; border-top:{{ $article->image ? '1px solid #f0ede7' : 'none' }};">
                    <label style="font-size:12.5px; font-weight:500; color:#3a3a36; display:block; margin-bottom:8px;">
                        {{ $article->image ? 'Replace Image' : 'Featured Image' }}
                    </label>
                    <input type="file" name="image" accept="image/*"
                        style="font-size:12.5px; color:#6b6b67; width:100%;">
                    <p style="font-size:11px; color:#b0b0aa; margin-top:5px;">Max 2MB · JPEG, PNG, WebP</p>
                </div>
            </div>

            <!-- Title / Subtitle -->
            <div class="card" style="padding:20px;">
                <div style="margin-bottom:16px;">
                    <label style="font-size:12px; font-weight:600; color:#c0392b; display:block; margin-bottom:6px;">Title <span style="color:#c0392b;">*</span></label>
                    <input type="text" name="title" value="{{ old('title', $article->title) }}" required
                        style="width:100%; padding:10px 14px; border:1px solid #e5e5e0; border-radius:8px; font-size:14px; font-weight:500; color:#1a1a18; outline:none; font-family:'Playfair Display',serif;"
                        placeholder="Article title...">
                    @error('title')<p style="font-size:11.5px; color:#c0392b; margin-top:4px;">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label style="font-size:12px; font-weight:500; color:#6b6b67; display:block; margin-bottom:6px;">Subtitle / Excerpt</label>
                    <textarea name="subtitle" rows="2"
                        style="width:100%; padding:10px 14px; border:1px solid #e5e5e0; border-radius:8px; font-size:13px; color:#1a1a18; outline:none; resize:vertical; line-height:1.6;"
                        placeholder="Brief description...">{{ old('subtitle', $article->excerpt ?? '') }}</textarea>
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
                    <textarea name="content" rows="14"
                        style="width:100%; border:none; outline:none; font-size:14px; color:#1a1a18; line-height:1.8; resize:vertical; font-family:'Inter',sans-serif; background:transparent;"
                        placeholder="Start writing your article here...">{{ old('content', $article->content) }}</textarea>
                    @error('content')<p style="font-size:11.5px; color:#c0392b; margin-top:4px;">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div style="display:flex; flex-direction:column; gap:14px; position:sticky; top:20px;">
            <!-- Publish Settings -->
            <div class="card" style="padding:20px;">
                <div style="font-size:14px; font-weight:600; color:#1a1a18; margin-bottom:18px;">Publish Settings</div>

                <div style="margin-bottom:14px;">
                    <label style="font-size:12px; font-weight:500; color:#6b6b67; display:block; margin-bottom:6px;">Status</label>
                    <select name="status" style="width:100%; padding:9px 12px; border:1px solid #e5e5e0; border-radius:8px; font-size:13px; color:#1a1a18; outline:none; background:#fff;">
                        <option value="published" {{ $article->published_at ? 'selected' : '' }}>Published</option>
                        <option value="draft" {{ !$article->published_at ? 'selected' : '' }}>Draft</option>
                    </select>
                </div>

                <div style="margin-bottom:14px;">
                    <label style="font-size:12px; font-weight:500; color:#6b6b67; display:block; margin-bottom:6px;">Category</label>
                    <select name="category_id" required style="width:100%; padding:9px 12px; border:1px solid #e5e5e0; border-radius:8px; font-size:13px; color:#1a1a18; outline:none; background:#fff;">
                        <option value="">Select category</option>
                        @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" {{ $article->category_id == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id')<p style="font-size:11.5px; color:#c0392b; margin-top:4px;">{{ $message }}</p>@enderror
                </div>

                <div style="margin-bottom:18px;">
                    <label style="font-size:12px; font-weight:500; color:#6b6b67; display:block; margin-bottom:6px;">Author</label>
                    <input type="text" name="author" value="{{ old('author', $article->author) }}" required
                        style="width:100%; padding:9px 12px; border:1px solid #e5e5e0; border-radius:8px; font-size:13px; color:#1a1a18; outline:none;">
                    @error('author')<p style="font-size:11.5px; color:#c0392b; margin-top:4px;">{{ $message }}</p>@enderror
                </div>

                <button type="submit" class="btn-primary" style="width:100%; justify-content:center; padding:11px;">Update Article</button>
                <button type="button" class="btn-ghost" style="width:100%; justify-content:center; margin-top:8px; padding:10px;">Save as Draft</button>
            </div>

            <!-- Card Preview -->
            @if ($article->image)
            <div class="card" style="overflow:hidden;">
                <div style="padding:14px 16px 10px; font-size:13px; font-weight:600; color:#1a1a18;">Card Preview</div>
                <img src="{{ $article->image_url }}" alt="" style="width:100%; height:140px; object-fit:cover;">
                <div style="padding:12px 16px; border-top:1px solid #f0ede7;">
                    <span class="badge-category">{{ $article->category->name }}</span>
                    <p style="font-size:12.5px; font-weight:500; color:#1a1a18; margin-top:8px; line-height:1.4;">{{ Str::limit($article->title, 55) }}</p>
                </div>
            </div>
            @endif
        </div>
    </div>
</form>
@endsection

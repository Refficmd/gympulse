@extends('admin.layouts.app')

@section('title', 'Categories')

@section('topbar-action')
    <a href="{{ route('admin.categories.create') }}" class="btn-primary">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        New Category
    </a>
@endsection

@section('content')
<div style="margin-bottom:20px;">
    <h1 style="font-size:22px; font-weight:600; color:#1a1a18; font-family:'Playfair Display',serif;">Categories</h1>
    <p style="font-size:13px; color:#9b9b8e; margin-top:3px;">{{ $categories->count() }} categories · {{ $categories->sum('articles_count') }} total articles</p>
</div>

<div style="display:grid; grid-template-columns:1fr 280px; gap:14px; align-items:start;">
    <!-- Category List -->
    <div style="display:flex; flex-direction:column; gap:10px;">
        @forelse ($categories as $category)
        @php
            $colors = ['#1a1a18','#4a6741','#b08a2a','#4a6741','#1a1a18'];
            $idx = $loop->index % count($colors);
            $dotColor = $colors[$idx];
        @endphp
        <div class="card" style="padding:20px 24px; display:flex; align-items:center; gap:16px; transition:box-shadow 0.15s;" onmouseover="this.style.boxShadow='0 2px 12px rgba(0,0,0,0.06)'" onmouseout="this.style.boxShadow='none'">
            <div style="width:38px; height:38px; border-radius:8px; background:#f5f5f0; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                <span style="width:10px; height:10px; border-radius:50%; background:{{ $dotColor }}; display:inline-block;"></span>
            </div>
            <div style="flex:1;">
                <div style="display:flex; align-items:center; gap:10px; margin-bottom:4px;">
                    <span style="font-size:15px; font-weight:600; color:#1a1a18;">{{ $category->name }}</span>
                    <span style="font-size:11.5px; color:#9b9b8e; background:#f5f5f0; padding:2px 9px; border-radius:5px; font-family:'Courier New',monospace;">/{{ $category->slug }}</span>
                </div>
                <p style="font-size:13px; color:#6b6b67;">{{ $category->description ?? 'No description.' }}</p>
            </div>
            <div style="text-align:right; margin-right:16px;">
                <div style="font-size:24px; font-weight:700; color:#1a1a18; font-family:'Playfair Display',serif;">{{ $category->articles_count }}</div>
                <div style="font-size:11px; color:#9b9b8e; text-transform:uppercase; letter-spacing:0.06em;">articles</div>
            </div>
            <div style="display:flex; gap:8px;">
                <a href="{{ route('admin.categories.edit', $category) }}" style="padding:6px 14px; font-size:12.5px; border:1px solid #e5e5e0; border-radius:7px; color:#6b6b67; text-decoration:none; background:#fff;">Edit</a>
                <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Delete this category?')">
                    @csrf @method('DELETE')
                    <button type="submit" style="padding:6px 14px; font-size:12.5px; border:1px solid #f5c0c0; border-radius:7px; color:#c0392b; background:#fff; cursor:pointer;">Delete</button>
                </form>
            </div>
        </div>
        @empty
        <div class="card" style="padding:40px; text-align:center; color:#9b9b8e; font-size:13px;">No categories yet.</div>
        @endforelse
    </div>

    <!-- Create category CTA -->
    <div class="card" style="padding:28px 24px; text-align:center; border:1px dashed #d5d5ce;">
        <div style="width:36px; height:36px; border:1.5px dashed #c5c5be; border-radius:8px; display:flex; align-items:center; justify-content:center; margin:0 auto 16px; color:#b0b0aa;">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        </div>
        <div style="font-size:15px; font-weight:600; color:#1a1a18; margin-bottom:8px;">Create a category</div>
        <p style="font-size:12.5px; color:#9b9b8e; margin-bottom:20px; line-height:1.6;">Organise your articles into topic groups.</p>
        <a href="{{ route('admin.categories.create') }}" class="btn-primary" style="width:100%; justify-content:center;">New Category</a>
    </div>
</div>
@endsection

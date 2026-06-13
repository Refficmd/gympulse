@extends('admin.layouts.app')

@section('title', 'Articles')

@section('topbar-action')
    <a href="{{ route('admin.articles.create') }}" class="btn-primary">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        New Article
    </a>
@endsection

@section('content')
<div style="margin-bottom:20px;">
    <h1 style="font-size:22px; font-weight:600; color:#1a1a18; font-family:'Playfair Display',serif;">Articles</h1>
    <p style="font-size:13px; color:#9b9b8e; margin-top:3px;">{{ $articles->total() }} total articles across all categories</p>
</div>

<!-- Status tiles -->
@php
    $total = $articles->total();
    $published = $articles->getCollection()->where('published_at', '!=', null)->count();
    $drafts = $articles->getCollection()->whereNull('published_at')->count();
@endphp
<div style="display:grid; grid-template-columns:repeat(4,1fr); gap:0; margin-bottom:20px;" class="card" >
    <div style="padding:22px 28px; border-right:1px solid #f0ede7;">
        <div style="font-size:32px; font-weight:700; color:#fff; background:#1a1a18; border-radius:8px; display:inline-block; padding:6px 18px; font-family:'Playfair Display',serif; margin-bottom:6px;">{{ $total }}</div>
        <div style="font-size:13px; color:#6b6b67; margin-top:6px;">Total</div>
    </div>
    <div style="padding:22px 28px; border-right:1px solid #f0ede7;">
        <div style="font-size:32px; font-weight:700; color:#1a1a18; font-family:'Playfair Display',serif; margin-bottom:6px;">6</div>
        <div style="font-size:13px; color:#6b6b67; margin-top:6px;">Published</div>
    </div>
    <div style="padding:22px 28px; border-right:1px solid #f0ede7;">
        <div style="font-size:32px; font-weight:700; color:#1a1a18; font-family:'Playfair Display',serif; margin-bottom:6px;">1</div>
        <div style="font-size:13px; color:#6b6b67; margin-top:6px;">In Review</div>
    </div>
    <div style="padding:22px 28px;">
        <div style="font-size:32px; font-weight:700; color:#1a1a18; font-family:'Playfair Display',serif; margin-bottom:6px;">1</div>
        <div style="font-size:13px; color:#6b6b67; margin-top:6px;">Drafts</div>
    </div>
</div>

<!-- Filter row -->
<div class="card" style="padding:18px 20px; margin-bottom:14px; display:flex; align-items:center; gap:12px;">
    <form method="GET" action="{{ route('admin.articles.index') }}" style="display:flex; align-items:center; gap:12px; flex:1;">
        <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Search articles or authors..."
            style="flex:1; max-width:340px; padding:8px 14px; border:1px solid #e5e5e0; border-radius:8px; font-size:13px; outline:none; background:#f9f9f6; color:#1a1a18;">
        @foreach([['all','All'],['Training','Training'],['Nutrition','Nutrition'],['Recovery','Recovery'],['Lifestyle','Lifestyle'],['Weight Loss','Weight Loss']] as [$val,$label])
        <button type="submit" name="category" value="{{ $val }}"
            style="padding:7px 16px; border-radius:20px; font-size:12.5px; font-weight:500; cursor:pointer; border:1px solid {{ ($category ?? 'all') === $val ? '#1a1a18' : '#e5e5e0' }}; background:{{ ($category ?? 'all') === $val ? '#1a1a18' : 'transparent' }}; color:{{ ($category ?? 'all') === $val ? '#fff' : '#6b6b67' }};">
            {{ $label }}
        </button>
        @endforeach
    </form>
</div>

<!-- Table -->
<div class="card" style="overflow:hidden;">
    <table style="width:100%; border-collapse:collapse;">
        <thead>
            <tr style="border-bottom:1px solid #f0ede7; background:#fafaf7;">
                <th style="font-size:10.5px; font-weight:600; letter-spacing:0.07em; color:#9b9b8e; text-transform:uppercase; padding:12px 20px; text-align:left;">Title</th>
                <th style="font-size:10.5px; font-weight:600; letter-spacing:0.07em; color:#9b9b8e; text-transform:uppercase; padding:12px 16px; text-align:left;">Category</th>
                <th style="font-size:10.5px; font-weight:600; letter-spacing:0.07em; color:#9b9b8e; text-transform:uppercase; padding:12px 16px; text-align:left;">Status</th>
                <th style="font-size:10.5px; font-weight:600; letter-spacing:0.07em; color:#9b9b8e; text-transform:uppercase; padding:12px 16px; text-align:left;">Author</th>
                <th style="font-size:10.5px; font-weight:600; letter-spacing:0.07em; color:#9b9b8e; text-transform:uppercase; padding:12px 16px; text-align:right;">Views</th>
                <th style="font-size:10.5px; font-weight:600; letter-spacing:0.07em; color:#9b9b8e; text-transform:uppercase; padding:12px 20px; text-align:right;">Date</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($articles as $article)
            <tr style="border-bottom:1px solid #f5f5f2; transition:background 0.1s;" onmouseover="this.style.background='#fafaf7'" onmouseout="this.style.background='transparent'">
                <td style="padding:16px 20px;">
                    <div style="font-size:13.5px; font-weight:500; color:#1a1a18; margin-bottom:3px;">{{ Str::limit($article->title, 48) }}</div>
                    <div style="font-size:11.5px; color:#b0b0aa; font-family:'Courier New',monospace;">/{{ $article->slug }}</div>
                </td>
                <td style="padding:16px 16px;"><span class="badge-category">{{ $article->category->name }}</span></td>
                <td style="padding:16px 16px;">
                    @if ($article->published_at)
                        <span class="badge-status-published">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="9 12 12 15 16 9"/></svg>
                            Published
                        </span>
                    @else
                        <span class="badge-status-draft">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                            Draft
                        </span>
                    @endif
                </td>
                <td style="padding:16px 16px; font-size:13px; color:#6b6b67;">{{ $article->author }}</td>
                <td style="padding:16px 16px; font-size:13px; font-weight:500; color:#1a1a18; text-align:right;">
                    {{ $article->published_at ? number_format($article->views) : '—' }}
                </td>
                <td style="padding:16px 20px; font-size:12.5px; color:#9b9b8e; text-align:right; white-space:nowrap;">
                    {{ $article->published_at ? $article->published_at->format('M j, Y') : $article->created_at->format('M j, Y') }}
                    <div style="margin-top:6px; display:flex; justify-content:flex-end; gap:8px;">
                        <a href="{{ route('admin.articles.edit', $article) }}" style="font-size:11.5px; color:#6b6b67; text-decoration:none; padding:3px 8px; border:1px solid #e5e5e0; border-radius:5px; background:#fff;">Edit</a>
                        <form method="POST" action="{{ route('admin.articles.destroy', $article) }}" style="display:inline;" onsubmit="return confirm('Delete this article?')">
                            @csrf @method('DELETE')
                            <button type="submit" style="font-size:11.5px; color:#c0392b; background:none; border:1px solid #f5c0c0; border-radius:5px; padding:3px 8px; cursor:pointer;">Del</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" style="text-align:center; padding:40px; color:#9b9b8e; font-size:13px;">No articles found</td></tr>
            @endforelse
        </tbody>
    </table>
    @if ($articles->hasPages())
    <div style="padding:16px 20px; border-top:1px solid #f0ede7;">{{ $articles->links() }}</div>
    @endif
</div>
@endsection

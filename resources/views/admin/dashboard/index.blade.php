@extends('admin.layouts.app')

@section('title', 'Overview')

@section('topbar-action')
    <a href="{{ route('admin.articles.create') }}" class="btn-primary">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        New Article
    </a>
@endsection

@section('content')
<div style="margin-bottom:24px;">
    <h1 style="font-size:22px; font-weight:600; color:#1a1a18; font-family:'Playfair Display',serif;">Overview</h1>
    <p style="font-size:13px; color:#9b9b8e; margin-top:3px;">Platform performance for {{ now()->format('F Y') }}</p>
</div>

<!-- Stats Cards -->
<div style="display:grid; grid-template-columns:repeat(4,1fr); gap:14px; margin-bottom:20px;">
    <!-- Monthly Readers -->
    <div class="card" style="padding:22px;">
        <div style="display:flex; align-items:flex-start; justify-content:space-between; margin-bottom:16px;">
            <div style="width:34px; height:34px; background:#f5f5f0; border-radius:8px; display:flex; align-items:center; justify-content:center;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#6b6b67" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
            </div>
            <span style="font-size:11px; font-weight:600; color:#3d7a4a; background:#f0f7f2; padding:3px 8px; border-radius:20px;">+18%</span>
        </div>
        <div style="font-size:26px; font-weight:700; color:#1a1a18; font-family:'Playfair Display',serif; letter-spacing:-0.02em;">{{ number_format($stats['total_views']) }}</div>
        <div style="font-size:13px; font-weight:500; color:#3a3a36; margin-top:4px;">Monthly Readers</div>
        <div style="font-size:11.5px; color:#9b9b8e; margin-top:2px;">vs. last month</div>
    </div>

    <!-- Total Articles -->
    <div class="card" style="padding:22px;">
        <div style="display:flex; align-items:flex-start; justify-content:space-between; margin-bottom:16px;">
            <div style="width:34px; height:34px; background:#f5f5f0; border-radius:8px; display:flex; align-items:center; justify-content:center;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#6b6b67" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
            </div>
            <span style="font-size:11px; font-weight:600; color:#3d7a4a; background:#f0f7f2; padding:3px 8px; border-radius:20px;">+12</span>
        </div>
        <div style="font-size:26px; font-weight:700; color:#1a1a18; font-family:'Playfair Display',serif; letter-spacing:-0.02em;">{{ $stats['total_articles'] }}</div>
        <div style="font-size:13px; font-weight:500; color:#3a3a36; margin-top:4px;">Total Articles</div>
        <div style="font-size:11.5px; color:#9b9b8e; margin-top:2px;">published this month</div>
    </div>

    <!-- Newsletter Subs -->
    <div class="card" style="padding:22px;">
        <div style="display:flex; align-items:flex-start; justify-content:space-between; margin-bottom:16px;">
            <div style="width:34px; height:34px; background:#f5f5f0; border-radius:8px; display:flex; align-items:center; justify-content:center;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#6b6b67" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            </div>
            <span style="font-size:11px; font-weight:600; color:#3d7a4a; background:#f0f7f2; padding:3px 8px; border-radius:20px;">+640</span>
        </div>
        <div style="font-size:26px; font-weight:700; color:#1a1a18; font-family:'Playfair Display',serif; letter-spacing:-0.02em;">24,800</div>
        <div style="font-size:13px; font-weight:500; color:#3a3a36; margin-top:4px;">Newsletter Subs</div>
        <div style="font-size:11.5px; color:#9b9b8e; margin-top:2px;">this week</div>
    </div>

    <!-- Avg Read Time -->
    <div class="card" style="padding:22px;">
        <div style="display:flex; align-items:flex-start; justify-content:space-between; margin-bottom:16px;">
            <div style="width:34px; height:34px; background:#f5f5f0; border-radius:8px; display:flex; align-items:center; justify-content:center;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#6b6b67" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            </div>
            <span style="font-size:11px; font-weight:600; color:#3d7a4a; background:#f0f7f2; padding:3px 8px; border-radius:20px;">+0.3</span>
        </div>
        <div style="font-size:26px; font-weight:700; color:#1a1a18; font-family:'Playfair Display',serif; letter-spacing:-0.02em;">4.2 <span style="font-size:16px; font-weight:500;">min</span></div>
        <div style="font-size:13px; font-weight:500; color:#3a3a36; margin-top:4px;">Avg. Read Time</div>
        <div style="font-size:11.5px; color:#9b9b8e; margin-top:2px;">per session</div>
    </div>
</div>

<!-- Traffic Chart + Distribution -->
<div style="display:grid; grid-template-columns:1fr 300px; gap:14px; margin-bottom:20px;">
    <!-- Traffic -->
    <div class="card" style="padding:22px;">
        <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:4px;">
            <div>
                <div style="font-size:15px; font-weight:600; color:#1a1a18;">Traffic</div>
                <div style="font-size:12px; color:#9b9b8e; margin-top:2px;">Views &amp; unique readers — Jan to Jun {{ now()->year }}</div>
            </div>
            <div style="display:flex; align-items:center; gap:14px; font-size:12px; color:#6b6b67;">
                <span style="display:flex; align-items:center; gap:5px;"><span style="width:8px;height:8px;border-radius:50%;background:#4a6741;display:inline-block;"></span>Views</span>
                <span style="display:flex; align-items:center; gap:5px;"><span style="width:8px;height:8px;border-radius:50%;background:#b08a2a;display:inline-block;"></span>Readers</span>
            </div>
        </div>
        <div style="height:200px; display:flex; align-items:flex-end; gap:0; padding-top:20px; position:relative;">
            <svg viewBox="0 0 640 160" style="width:100%;height:100%;" preserveAspectRatio="none">
                <defs>
                    <linearGradient id="trafficGrad" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#4a6741" stop-opacity="0.15"/>
                        <stop offset="100%" stop-color="#4a6741" stop-opacity="0.01"/>
                    </linearGradient>
                </defs>
                <!-- Grid lines -->
                <line x1="0" y1="160" x2="640" y2="160" stroke="#f0ede7" stroke-width="1"/>
                <line x1="0" y1="120" x2="640" y2="120" stroke="#f0ede7" stroke-width="1"/>
                <line x1="0" y1="80" x2="640" y2="80" stroke="#f0ede7" stroke-width="1"/>
                <line x1="0" y1="40" x2="640" y2="40" stroke="#f0ede7" stroke-width="1"/>
                <!-- Area fill -->
                <path d="M0,100 C80,95 160,90 213,88 C267,86 320,92 373,78 C427,64 480,30 533,18 C586,6 640,4 640,4 L640,160 L0,160 Z" fill="url(#trafficGrad)"/>
                <!-- Line -->
                <path d="M0,100 C80,95 160,90 213,88 C267,86 320,92 373,78 C427,64 480,30 533,18 C586,6 640,4 640,4" fill="none" stroke="#4a6741" stroke-width="2.5" stroke-linejoin="round" stroke-linecap="round"/>
                <!-- X labels -->
                <text x="0" y="175" fill="#9b9b8e" font-size="11" font-family="Inter">Jan</text>
                <text x="106" y="175" fill="#9b9b8e" font-size="11" font-family="Inter">Feb</text>
                <text x="213" y="175" fill="#9b9b8e" font-size="11" font-family="Inter">Mar</text>
                <text x="320" y="175" fill="#9b9b8e" font-size="11" font-family="Inter">Apr</text>
                <text x="427" y="175" fill="#9b9b8e" font-size="11" font-family="Inter">May</text>
                <text x="533" y="175" fill="#9b9b8e" font-size="11" font-family="Inter">Jun</text>
                <!-- Y labels -->
                <text x="-2" y="163" fill="#9b9b8e" font-size="11" font-family="Inter" text-anchor="end">0k</text>
                <text x="-2" y="123" fill="#9b9b8e" font-size="11" font-family="Inter" text-anchor="end">8k</text>
                <text x="-2" y="83" fill="#9b9b8e" font-size="11" font-family="Inter" text-anchor="end">16k</text>
                <text x="-2" y="43" fill="#9b9b8e" font-size="11" font-family="Inter" text-anchor="end">24k</text>
            </svg>
        </div>
    </div>

    <!-- Distribution -->
    <div class="card" style="padding:22px;">
        <div style="font-size:15px; font-weight:600; color:#1a1a18; margin-bottom:4px;">Distribution</div>
        <div style="font-size:12px; color:#9b9b8e; margin-bottom:20px;">Articles per category</div>
        @foreach([['Training',72,70],['Nutrition',48,46],['Lifestyle',53,51],['Recovery',29,28],['Weight Loss',35,34]] as [$cat,$count,$pct])
        <div style="margin-bottom:14px;">
            <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:5px;">
                <span style="font-size:13px; color:#3a3a36;">{{ $cat }}</span>
                <span style="font-size:13px; font-weight:500; color:#1a1a18;">{{ $count }}</span>
            </div>
            <div style="height:3px; background:#f0ede7; border-radius:4px; overflow:hidden;">
                <div style="height:100%; width:{{ $pct }}%; background:#4a6741; border-radius:4px;"></div>
            </div>
        </div>
        @endforeach
    </div>
</div>

<!-- Top Articles + Quick Actions -->
<div style="display:grid; grid-template-columns:1fr 300px; gap:14px;">
    <!-- Top Articles -->
    <div class="card" style="padding:22px;">
        <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:18px;">
            <div>
                <div style="font-size:15px; font-weight:600; color:#1a1a18;">Top Articles</div>
                <div style="font-size:12px; color:#9b9b8e; margin-top:2px;">By views this month</div>
            </div>
            <a href="{{ route('admin.articles.index') }}" style="font-size:12.5px; color:#6b6b67; text-decoration:none; display:flex; align-items:center; gap:4px;">
                All articles
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
            </a>
        </div>
        @if ($recentArticles->count() > 0)
        <table style="width:100%; border-collapse:collapse;">
            <thead>
                <tr style="border-bottom:1px solid #f0ede7;">
                    <th style="font-size:11px; font-weight:600; letter-spacing:0.06em; color:#9b9b8e; text-transform:uppercase; padding-bottom:10px; text-align:left;">Title</th>
                    <th style="font-size:11px; font-weight:600; letter-spacing:0.06em; color:#9b9b8e; text-transform:uppercase; padding-bottom:10px; text-align:left;">Category</th>
                    <th style="font-size:11px; font-weight:600; letter-spacing:0.06em; color:#9b9b8e; text-transform:uppercase; padding-bottom:10px; text-align:left;">Author</th>
                    <th style="font-size:11px; font-weight:600; letter-spacing:0.06em; color:#9b9b8e; text-transform:uppercase; padding-bottom:10px; text-align:right;">Views</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($recentArticles as $article)
                <tr style="border-bottom:1px solid #f5f5f2;">
                    <td style="padding:12px 0; font-size:13px; color:#1a1a18; max-width:200px;">{{ Str::limit($article->title, 38) }}</td>
                    <td style="padding:12px 8px;"><span class="badge-category">{{ $article->category->name }}</span></td>
                    <td style="padding:12px 0; font-size:12.5px; color:#6b6b67;">{{ $article->author }}</td>
                    <td style="padding:12px 0; font-size:13px; font-weight:500; color:#1a1a18; text-align:right;">{{ number_format($article->views) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <p style="text-align:center; color:#9b9b8e; font-size:13px; padding:24px 0;">No articles yet</p>
        @endif
    </div>

    <!-- Quick Actions -->
    <div class="card" style="padding:22px;">
        <div style="font-size:15px; font-weight:600; color:#1a1a18; margin-bottom:18px;">Quick Actions</div>
        @foreach([
            ['Write new article', route('admin.articles.create')],
            ['Manage categories', route('admin.categories.index')],
            ['View all articles', route('admin.articles.index')],
        ] as [$label, $href])
        <a href="{{ $href }}" style="display:flex; align-items:center; justify-content:space-between; padding:12px 0; border-bottom:1px solid #f5f5f2; text-decoration:none; color:#1a1a18; font-size:13.5px;">
            {{ $label }}
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#9b9b8e" stroke-width="2.5"><polyline points="7 17 17 7"/><polyline points="7 7 17 7 17 17"/></svg>
        </a>
        @endforeach
    </div>
</div>
@endsection

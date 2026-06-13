@extends('layouts.public')

@section('title', 'About — GymPulse')
@section('meta_description', 'Learn about GymPulse — premium fitness intelligence, performance science, and the art of athletic living.')

@section('content')

    {{-- HERO: dark, minimal --}}
    <section style="background: #0a0a0a; padding: 140px 0 80px;">
        <div class="container-premium">
            <div style="max-width: 700px;">
                <div class="flex items-center gap-3 mb-6">
                    <div style="width: 32px; height: 1px; background: #b5804a;"></div>
                    <span style="font-size: 10px; font-weight: 600; letter-spacing: 0.2em; text-transform: uppercase; color: #b5804a; font-family: 'Inter', sans-serif;">About GymPulse</span>
                </div>
                <h1 style="font-family: 'Playfair Display', serif; font-size: clamp(36px, 5vw, 64px); font-weight: 700; color: #fff; line-height: 1.1; margin-bottom: 24px;">
                    Built for athletes<br>
                    <em style="color: #c8a96e; font-style: italic;">who read.</em>
                </h1>
                <p style="font-size: 17px; color: rgba(255,255,255,0.5); line-height: 1.7; max-width: 560px; font-family: 'Inter', sans-serif;">
                    We are a premium fitness editorial platform dedicated to science-backed training intelligence, evidence-based nutrition, and the mindset of champions.
                </p>
            </div>
        </div>
    </section>

    {{-- STORY: cream bg, 2-col text --}}
    <section style="background: #f5f4f0; padding: 100px 0;">
        <div class="container-premium">

            {{-- Big headline --}}
            <div style="margin-bottom: 80px;">
                <h2 style="font-family: 'Playfair Display', serif; font-size: clamp(40px, 6vw, 80px); font-weight: 700; color: #111; line-height: 1.05;">
                    Built for athletes<br>
                    <em style="color: #c8a96e; font-style: italic;">who read.</em>
                </h2>
            </div>

            {{-- 2-col paragraphs with number --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 md:gap-20" style="border-top: 1px solid rgba(0,0,0,0.1); padding-top: 48px;">
                <div class="flex gap-8">
                    <span style="font-size: 11px; color: rgba(0,0,0,0.25); font-family: 'Inter', sans-serif; padding-top: 4px; flex-shrink: 0;">01</span>
                    <p style="font-size: 15px; color: #444; line-height: 1.8; font-family: 'Inter', sans-serif;">
                        GymPulse was founded in 2021 by a group of sports scientists, coaches, and writers who were tired of fitness content that oversimplified, overpromised, or was quietly sponsored by the brands it reviewed.
                    </p>
                </div>
                <div>
                    <p style="font-size: 15px; color: #444; line-height: 1.8; font-family: 'Inter', sans-serif;">
                        We set out to build something different: a publication with the editorial standards of a great magazine, the scientific rigor of an academic journal, and the voice of a trusted training partner.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- MISSION: 2-col split, dark right panel --}}
    <section style="background: #f5f4f0; padding: 0 0 100px;">
        <div class="container-premium">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-0" style="border-top: 1px solid rgba(0,0,0,0.1);">

                {{-- Left: image placeholder / battle rope --}}
                <div style="background: #111; min-height: 500px; position: relative; overflow: hidden;">
                    <div style="position: absolute; bottom: 24px; left: 24px; background: #4a7c59; padding: 16px 20px; display: flex; align-items: center; gap: 12px;">
                        <span style="font-size: 36px; font-weight: 700; color: #fff; font-family: 'Playfair Display', serif; line-height: 1;">5</span>
                        <div>
                            <p style="font-size: 10px; font-weight: 600; letter-spacing: 0.15em; text-transform: uppercase; color: rgba(255,255,255,0.7); font-family: 'Inter', sans-serif;">Years</p>
                            <p style="font-size: 10px; font-weight: 600; letter-spacing: 0.15em; text-transform: uppercase; color: rgba(255,255,255,0.7); font-family: 'Inter', sans-serif;">Publishing</p>
                        </div>
                    </div>
                </div>

                {{-- Right: dark panel with mission text + stats --}}
                <div style="background: #111; padding: 60px 48px;">
                    <div class="flex items-center gap-3 mb-8">
                        <div style="width: 32px; height: 1px; background: #b5804a;"></div>
                        <span style="font-size: 10px; font-weight: 600; letter-spacing: 0.2em; text-transform: uppercase; color: #b5804a; font-family: 'Inter', sans-serif;">Our Mission</span>
                    </div>
                    <h2 style="font-family: 'Playfair Display', serif; font-size: clamp(28px, 3vw, 40px); font-weight: 700; color: #fff; line-height: 1.2; margin-bottom: 28px;">
                        Raise the standard<br>of fitness media.
                    </h2>
                    <p style="font-size: 15px; color: rgba(255,255,255,0.5); line-height: 1.8; margin-bottom: 16px; font-family: 'Inter', sans-serif;">
                        Most fitness content is optimized for clicks, not comprehension. It repeats myths, promotes supplements without evidence, and treats its audience as consumers rather than thinkers.
                    </p>
                    <p style="font-size: 15px; color: rgba(255,255,255,0.5); line-height: 1.8; margin-bottom: 48px; font-family: 'Inter', sans-serif;">
                        We exist to do the opposite. Every article we publish is rigorously researched, editorially independent, and written with the assumption that our readers are intelligent adults who can handle nuance.
                    </p>

                    {{-- Stats row --}}
                    <div class="grid grid-cols-3 gap-8" style="border-top: 1px solid rgba(255,255,255,0.07); padding-top: 40px;">
                        <div>
                            <p style="font-family: 'Playfair Display', serif; font-size: 36px; font-weight: 700; color: #fff; line-height: 1;">240+</p>
                            <p style="font-size: 10px; letter-spacing: 0.15em; text-transform: uppercase; color: rgba(255,255,255,0.3); font-family: 'Inter', sans-serif; margin-top: 6px;">Articles</p>
                        </div>
                        <div>
                            <p style="font-family: 'Playfair Display', serif; font-size: 36px; font-weight: 700; color: #fff; line-height: 1;">58K</p>
                            <p style="font-size: 10px; letter-spacing: 0.15em; text-transform: uppercase; color: rgba(255,255,255,0.3); font-family: 'Inter', sans-serif; margin-top: 6px;">Readers/mo</p>
                        </div>
                        <div>
                            <p style="font-family: 'Playfair Display', serif; font-size: 36px; font-weight: 700; color: #fff; line-height: 1;">12</p>
                            <p style="font-size: 10px; letter-spacing: 0.15em; text-transform: uppercase; color: rgba(255,255,255,0.3); font-family: 'Inter', sans-serif; margin-top: 6px;">Authors</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- EDITORIAL STANDARDS: numbered rows --}}
    <section style="background: #f5f4f0; padding: 80px 0 100px;">
        <div class="container-premium">
            <div class="flex items-center gap-3 mb-8">
                <div style="width: 32px; height: 1px; background: #b5804a;"></div>
                <span style="font-size: 10px; font-weight: 600; letter-spacing: 0.2em; text-transform: uppercase; color: #b5804a; font-family: 'Inter', sans-serif;">Editorial Standards</span>
            </div>
            <h2 style="font-family: 'Playfair Display', serif; font-size: clamp(28px, 4vw, 48px); font-weight: 700; color: #111; line-height: 1.1; margin-bottom: 60px;">
                What We Stand For
            </h2>

            @foreach([
                ['Evidence First', 'Every claim we publish is grounded in peer-reviewed research. We cite sources, question consensus, and update our views when evidence demands it.'],
                ['Depth Over Volume', 'We publish fewer pieces than our competitors. One outstanding article serves our readers better than ten mediocre ones.'],
                ['No Advertising Bias', "We don't accept sponsored content or affiliate-linked reviews. Our editorial independence is the foundation of our credibility."],
                ['Accessible Excellence', 'Expert knowledge should be written for humans, not for other experts. Rigor and readability aren\'t opposites.'],
            ] as $i => $item)
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 md:gap-16" style="border-top: 1px solid rgba(0,0,0,0.08); padding: 32px 0;">
                <div class="flex gap-8 items-start">
                    <span style="font-size: 11px; color: rgba(0,0,0,0.2); font-family: 'Inter', sans-serif; padding-top: 6px; flex-shrink: 0; width: 24px;">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                    <h3 style="font-family: 'Playfair Display', serif; font-size: 22px; font-weight: 700; color: #111; line-height: 1.3;">{{ $item[0] }}</h3>
                </div>
                <p style="font-size: 15px; color: #666; line-height: 1.75; font-family: 'Inter', sans-serif;">{{ $item[1] }}</p>
            </div>
            @endforeach
            <div style="border-top: 1px solid rgba(0,0,0,0.08);"></div>
        </div>
    </section>

    {{-- TEAM --}}
    <section style="background: #0a0a0a; padding: 80px 0 100px;">
        <div class="container-premium">
            <div class="flex items-center gap-3 mb-8">
                <div style="width: 32px; height: 1px; background: rgba(255,255,255,0.3);"></div>
                <span style="font-size: 10px; font-weight: 600; letter-spacing: 0.2em; text-transform: uppercase; color: rgba(255,255,255,0.35); font-family: 'Inter', sans-serif;">The Team</span>
            </div>
            <h2 style="font-family: 'Playfair Display', serif; font-size: clamp(28px, 4vw, 48px); font-weight: 700; color: #fff; margin-bottom: 60px;">
                Who Writes GymPulse
            </h2>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                @foreach([
                    ['Mara Jensen', 'Editor in Chief', 'Former triathlete, 15 years in sports journalism.'],
                    ['Dr. Marcus Reid', 'Lead Science Writer', 'PhD Exercise Physiology, Stanford. Translates research into practice.'],
                    ['Selena Vance', 'Nutrition Editor', 'Certified sports dietitian and former competitive cyclist.'],
                    ['Amara Cole', 'Lifestyle Correspondent', 'Writer covering the intersection of culture and performance.'],
                ] as $member)
                <div>
                    <div style="background: #1a1a1a; aspect-ratio: 3/4; margin-bottom: 16px; overflow: hidden;">
                        {{-- placeholder for team photo --}}
                    </div>
                    <h3 style="font-family: 'Playfair Display', serif; font-size: 18px; font-weight: 700; color: #fff; margin-bottom: 4px;">{{ $member[0] }}</h3>
                    <p style="font-size: 10px; font-weight: 600; letter-spacing: 0.15em; text-transform: uppercase; color: #b5804a; font-family: 'Inter', sans-serif; margin-bottom: 8px;">{{ $member[1] }}</p>
                    <p style="font-size: 13px; color: rgba(255,255,255,0.4); line-height: 1.6; font-family: 'Inter', sans-serif;">{{ $member[2] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- QUOTE --}}
    <section style="background: #f5f4f0; padding: 100px 0;">
        <div class="container-premium">
            <div style="max-width: 760px; margin: 0 auto; text-align: center;">
                <div style="width: 1px; height: 60px; background: rgba(0,0,0,0.15); margin: 0 auto 40px;"></div>
                <blockquote style="font-family: 'Playfair Display', serif; font-size: clamp(20px, 2.8vw, 30px); font-style: italic; color: #1a1a1a; line-height: 1.6; font-weight: 500; margin: 0 0 36px;">
                    "We publish fewer pieces than our competitors. One outstanding article serves our readers better than ten mediocre ones."
                </blockquote>
                <div class="flex items-center justify-center gap-5">
                    <div style="width: 36px; height: 1px; background: #b5804a;"></div>
                    <span style="font-size: 10px; font-weight: 600; letter-spacing: 0.2em; text-transform: uppercase; color: #b5804a; font-family: 'Inter', sans-serif;">Editorial Policy</span>
                    <div style="width: 36px; height: 1px; background: #b5804a;"></div>
                </div>
            </div>
        </div>
    </section>

@endsection

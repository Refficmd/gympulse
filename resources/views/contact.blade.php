@extends('layouts.public')

@section('title', 'Contact — GymPulse')
@section('meta_description', 'Get in touch with the GymPulse team.')

@section('content')

    {{-- HERO --}}
    <section style="background: #0a0a0a; padding: 140px 0 80px;">
        <div class="container-premium">
            <div style="max-width: 600px;">
                <div class="flex items-center gap-3 mb-6">
                    <div style="width: 32px; height: 1px; background: #b5804a;"></div>
                    <span style="font-size: 10px; font-weight: 600; letter-spacing: 0.2em; text-transform: uppercase; color: #b5804a; font-family: 'Inter', sans-serif;">Get in Touch</span>
                </div>
                <h1 style="font-family: 'Playfair Display', serif; font-size: clamp(40px, 6vw, 72px); font-weight: 700; color: #fff; line-height: 1.05; margin-bottom: 0;">
                    We'd love to<br>
                    <em style="color: #c8a96e; font-style: italic;">hear from you.</em>
                </h1>
            </div>
        </div>
    </section>

    {{-- FORM SECTION --}}
    <section style="background: #f5f4f0; padding: 80px 0 100px;">
        <div class="container-premium">

            @if (session('success'))
                <div style="background: #e8f0e8; border: 1px solid #a8c4a8; color: #2a3b2a; padding: 16px 20px; font-size: 14px; margin-bottom: 40px; font-family: 'Inter', sans-serif;">
                    <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 lg:gap-24" style="border-top: 1px solid rgba(0,0,0,0.1); padding-top: 60px;">

                {{-- Left: Form --}}
                <div>
                    {{-- Topic selector --}}
                    <div style="margin-bottom: 40px;">
                        <p style="font-size: 10px; font-weight: 600; letter-spacing: 0.2em; text-transform: uppercase; color: #999; font-family: 'Inter', sans-serif; margin-bottom: 16px;">Topic</p>
                        <div class="flex flex-wrap gap-3">
                            @foreach(['General Inquiry', 'Editorial Pitch', 'Partnership', 'Newsletter'] as $i => $topic)
                            <button type="button"
                                    onclick="selectTopic(this, '{{ $topic }}')"
                                    class="topic-btn"
                                    style="padding: 10px 20px; font-size: 13px; font-family: 'Inter', sans-serif; font-weight: 500; border: 1px solid rgba(0,0,0,0.15); background: {{ $i === 0 ? '#111' : 'transparent' }}; color: {{ $i === 0 ? '#fff' : '#555' }}; cursor: pointer; transition: all 0.2s;">
                                {{ $topic }}
                            </button>
                            @endforeach
                        </div>
                    </div>

                    <form method="POST" action="{{ route('contact.send') }}">
                        @csrf
                        <input type="hidden" name="subject" id="topic-input" value="General Inquiry">

                        {{-- Name + Email --}}
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6" style="margin-bottom: 24px;">
                            <div>
                                <label style="font-size: 10px; font-weight: 600; letter-spacing: 0.15em; text-transform: uppercase; color: #999; font-family: 'Inter', sans-serif; display: block; margin-bottom: 10px;">Full Name</label>
                                <input type="text" name="name" value="{{ old('name') }}" placeholder="Your Name"
                                       style="width: 100%; background: transparent; border: 0; border-bottom: 1px solid rgba(0,0,0,0.2); padding: 10px 0; font-size: 15px; color: #111; font-family: 'Inter', sans-serif; outline: none; transition: border-color 0.2s;"
                                       onfocus="this.style.borderColor='#111'" onblur="this.style.borderColor='rgba(0,0,0,0.2)'">
                                @error('name')<p style="color: #c0392b; font-size: 12px; margin-top: 4px;">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label style="font-size: 10px; font-weight: 600; letter-spacing: 0.15em; text-transform: uppercase; color: #999; font-family: 'Inter', sans-serif; display: block; margin-bottom: 10px;">Email Address</label>
                                <input type="email" name="email" value="{{ old('email') }}" placeholder="your.email@example.com"
                                       style="width: 100%; background: transparent; border: 0; border-bottom: 1px solid rgba(0,0,0,0.2); padding: 10px 0; font-size: 15px; color: #111; font-family: 'Inter', sans-serif; outline: none; transition: border-color 0.2s;"
                                       onfocus="this.style.borderColor='#111'" onblur="this.style.borderColor='rgba(0,0,0,0.2)'">
                                @error('email')<p style="color: #c0392b; font-size: 12px; margin-top: 4px;">{{ $message }}</p>@enderror
                            </div>
                        </div>

                        {{-- Message --}}
                        <div style="margin-bottom: 40px;">
                            <label style="font-size: 10px; font-weight: 600; letter-spacing: 0.15em; text-transform: uppercase; color: #999; font-family: 'Inter', sans-serif; display: block; margin-bottom: 10px;">Message</label>
                            <textarea name="message" rows="5" placeholder="Tell us what's on your mind..."
                                      style="width: 100%; background: transparent; border: 0; border-bottom: 1px solid rgba(0,0,0,0.2); padding: 10px 0; font-size: 15px; color: #111; font-family: 'Inter', sans-serif; outline: none; resize: none; transition: border-color 0.2s;"
                                      onfocus="this.style.borderColor='#111'" onblur="this.style.borderColor='rgba(0,0,0,0.2)'">{{ old('message') }}</textarea>
                            @error('message')<p style="color: #c0392b; font-size: 12px; margin-top: 4px;">{{ $message }}</p>@enderror
                        </div>

                        <button type="submit"
                                style="background: #111; color: #fff; padding: 16px 40px; font-size: 12px; font-weight: 600; letter-spacing: 0.15em; text-transform: uppercase; font-family: 'Inter', sans-serif; border: none; cursor: pointer; transition: background 0.2s;"
                                onmouseover="this.style.background='#333'" onmouseout="this.style.background='#111'">
                            Send Message
                        </button>
                    </form>
                </div>

                {{-- Right: Editorial office card --}}
                <div>
                    <div style="background: #111; padding: 48px; margin-bottom: 32px;">
                        <p style="font-size: 10px; font-weight: 600; letter-spacing: 0.2em; text-transform: uppercase; color: #b5804a; font-family: 'Inter', sans-serif; margin-bottom: 20px;">Editorial Office</p>
                        <h3 style="font-family: 'Playfair Display', serif; font-size: 24px; font-weight: 700; color: #fff; margin-bottom: 16px;">GymPulse Media</h3>
                        <p style="font-size: 14px; color: rgba(255,255,255,0.45); line-height: 1.7; font-family: 'Inter', sans-serif; margin-bottom: 4px;">340 W 23rd Street, Suite 4F</p>
                        <p style="font-size: 14px; color: rgba(255,255,255,0.45); line-height: 1.7; font-family: 'Inter', sans-serif; margin-bottom: 24px;">New York, NY 10011</p>
                        <a href="mailto:editorial@gympulse.com"
                           style="font-size: 14px; color: #b5804a; font-family: 'Inter', sans-serif; text-decoration: none;">
                            editorial@gympulse.com
                        </a>
                    </div>

                    {{-- Social --}}
                    <div>
                        <p style="font-size: 10px; font-weight: 600; letter-spacing: 0.2em; text-transform: uppercase; color: #999; font-family: 'Inter', sans-serif; margin-bottom: 16px;">Follow Us</p>
                        <div class="flex gap-4">
                            @foreach(['instagram', 'twitter', 'youtube'] as $social)
                            <a href="#" style="width: 40px; height: 40px; border: 1px solid rgba(0,0,0,0.15); display: flex; align-items: center; justify-content: center; color: #888; text-decoration: none; transition: all 0.2s;"
                               onmouseover="this.style.borderColor='#111'; this.style.color='#111'"
                               onmouseout="this.style.borderColor='rgba(0,0,0,0.15)'; this.style.color='#888'">
                                <i class="fab fa-{{ $social }}" style="font-size: 14px;"></i>
                            </a>
                            @endforeach
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <script>
    function selectTopic(btn, topic) {
        document.querySelectorAll('.topic-btn').forEach(function(b) {
            b.style.background = 'transparent';
            b.style.color = '#555';
        });
        btn.style.background = '#111';
        btn.style.color = '#fff';
        document.getElementById('topic-input').value = topic;
    }
    </script>

@endsection

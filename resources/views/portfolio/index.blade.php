@extends('layouts.app')

@section('content')

{{-- ════════════════════════════════════
     HERO
════════════════════════════════════ --}}
<section class="hero" id="hero">
    <div class="hero__bg-grid"></div>
    <div class="container hero__inner">
        <div class="hero__text" data-animate>
            <span class="hero__eyebrow">
                <span class="hero__dot"></span> Available for opportunities
            </span>
            <h1 class="hero__name">Hi, I'm <span class="gradient-text">{{ $name }}</span></h1>
            <p class="hero__title">{{ $title }}</p>
            <p class="hero__bio">{{ $bio }}</p>
            <div class="hero__cta">
                <a href="#experience" class="btn btn--primary">View My Work <i data-lucide="arrow-right"></i></a>
                <a href="#contact"  class="btn btn--ghost">Get In Touch</a>
            </div>
            <div class="hero__stats">
                @foreach ($stats as $i => $stat)
                <div class="hero__stat"><span class="hero__stat-num">{{ $stat['num'] }}</span><span>{{ $stat['label'] }}</span></div>
                @if (!$loop->last)<div class="hero__stat-divider"></div>@endif
                @endforeach
            </div>
        </div>
        <div class="hero__visual" data-animate data-delay="200">
            <div class="hero__avatar-wrap">
                <div class="hero__avatar">
                    <div class="hero__avatar-inner">
                        <img src="{{ asset($avatar) }}" alt="{{ $name }}">
                    </div>
                    <div class="hero__avatar-ring hero__avatar-ring--1"></div>
                    <div class="hero__avatar-ring hero__avatar-ring--2"></div>
                </div>
                <div class="hero__floating-card hero__floating-card--1">
                    <i data-lucide="graduation-cap"></i>
                    <span>IT Student</span>
                </div>
                <div class="hero__floating-card hero__floating-card--2">
                    <i data-lucide="award"></i>
                    <span>CCNA Certified</span>
                </div>
            </div>
        </div>
    </div>
    <div class="hero__scroll-hint">
        <span>Scroll</span>
        <i data-lucide="chevrons-down"></i>
    </div>
</section>

{{-- ════════════════════════════════════
     ABOUT
════════════════════════════════════ --}}
<section class="section" id="about">
    <div class="container">
        <div class="section__header" data-animate>
            <span class="section__eyebrow">Who I Am</span>
            <h2 class="section__title">About <span class="gradient-text">Me</span></h2>
        </div>
        <div class="about__content" data-animate>
            @foreach (explode("\n\n", $about) as $para)
            <p class="about__para">{{ $para }}</p>
            @endforeach
        </div>
        <div class="about__quote" data-animate data-delay="100">
            <i data-lucide="quote"></i>
            <p>{{ $tagline }}</p>
        </div>
        <div class="about__grid">
            <div class="about__card" data-animate>
                <div class="about__card-icon"><i data-lucide="briefcase"></i></div>
                <h3>Hospitality Background</h3>
                <p>Over 3 years in hospitality operations and system support, gaining hands-on understanding of business workflows and guest services.</p>
            </div>
            <div class="about__card" data-animate data-delay="100">
                <div class="about__card-icon"><i data-lucide="target"></i></div>
                <h3>Career Goal</h3>
                <p>Becoming a Software Engineer specializing in enterprise applications, hospitality technology, and digital transformation.</p>
            </div>
            <div class="about__card" data-animate data-delay="200">
                <div class="about__card-icon"><i data-lucide="heart-handshake"></i></div>
                <h3>Customer Service</h3>
                <p>1 year resolving customer issues professionally — strengthening communication and client relationship skills.</p>
            </div>
        </div>
    </div>
</section>

{{-- ════════════════════════════════════
     SKILLS
════════════════════════════════════ --}}
<section class="section section--alt" id="skills">
    <div class="container">
        <div class="section__header" data-animate>
            <span class="section__eyebrow">What I Know</span>
            <h2 class="section__title">Technical <span class="gradient-text">Skills</span></h2>
        </div>
        <div class="skills__grid">
            @foreach ($skills as $skill)
            <div class="skill-card" data-animate data-delay="{{ $loop->index * 60 }}">
                <div class="skill-card__top">
                    <span class="skill-card__name">{{ $skill['name'] }}</span>
                    <span class="skill-card__badge">{{ $skill['category'] }}</span>
                </div>
                <div class="skill-card__bar">
                    <div class="skill-card__fill" data-level="{{ $skill['level'] }}" style="width:0%"></div>
                </div>
                <span class="skill-card__pct">{{ $skill['level'] }}%</span>
            </div>
            @endforeach
        </div>

        {{-- Languages --}}
        <div class="section__subheader" data-animate>
            <h3>Languages</h3>
        </div>
        <div class="lang__grid">
            @foreach ($languages as $lang)
            <div class="skill-card" data-animate>
                <div class="skill-card__top">
                    <span class="skill-card__name">{{ $lang['name'] }}</span>
                    <span class="skill-card__badge">{{ $lang['desc'] }}</span>
                </div>
                <div class="skill-card__bar">
                    <div class="skill-card__fill" data-level="{{ $lang['level'] }}" style="width:0%"></div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ════════════════════════════════════
     EXPERIENCE
════════════════════════════════════ --}}
<section class="section" id="experience">
    <div class="container">
        <div class="section__header" data-animate>
            <span class="section__eyebrow">My Journey</span>
            <h2 class="section__title">Work <span class="gradient-text">Experience</span></h2>
        </div>
        <div class="timeline">
            @foreach ($experience as $i => $job)
            <div class="timeline__item" data-animate data-delay="{{ $i * 120 }}">
                <div class="timeline__marker"></div>
                <div class="timeline__card">
                    <div class="timeline__card-top">
                        <div>
                            <h3 class="timeline__role">{{ $job['role'] }}</h3>
                            <span class="timeline__company">{{ $job['company'] }}</span>
                        </div>
                        <span class="timeline__period">{{ $job['period'] }}</span>
                    </div>
                    <p class="timeline__desc">{{ $job['desc'] }}</p>
                    <div class="project-card__tags">
                        @foreach ($job['skills'] as $s)
                        <span class="tag">{{ $s }}</span>
                        @endforeach
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ════════════════════════════════════
     EDUCATION & CERTIFICATIONS
════════════════════════════════════ --}}
<section class="section section--alt" id="education">
    <div class="container">
        <div class="section__header" data-animate>
            <span class="section__eyebrow">My Background</span>
            <h2 class="section__title">Education &amp; <span class="gradient-text">Certifications</span></h2>
        </div>

        <div class="timeline">
            @foreach ($education as $i => $edu)
            <div class="timeline__item" data-animate data-delay="{{ $i * 120 }}">
                <div class="timeline__marker"><i data-lucide="graduation-cap" style="width:16px;height:16px;color:var(--primary)"></i></div>
                <div class="timeline__card">
                    <div class="timeline__card-top">
                        <div>
                            <h3 class="timeline__role">{{ $edu['school'] }}</h3>
                            <span class="timeline__company">{{ $edu['degree'] }}</span>
                        </div>
                        <span class="timeline__period">{{ $edu['period'] }}</span>
                    </div>
                    <p class="timeline__desc">{{ $edu['desc'] }}</p>
                    <div class="project-card__tags">
                        @foreach ($edu['extra'] as $tag)
                        <span class="tag">{{ $tag }}</span>
                        @endforeach
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="section__subheader" data-animate>
            <h3>Certifications</h3>
        </div>
        <div class="services__grid">
            @foreach ($certifications as $i => $cert)
            <div class="service-card" data-animate data-delay="{{ $i * 80 }}">
                <div class="service-card__icon"><i data-lucide="award"></i></div>
                <h3 class="service-card__title">{{ $cert['title'] }}</h3>
                <span class="cert-subtitle">{{ $cert['subtitle'] }}</span>
                <p class="service-card__desc">{{ $cert['desc'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ════════════════════════════════════
     SERVICES
════════════════════════════════════ --}}
<section class="section" id="services">
    <div class="container">
        <div class="section__header" data-animate>
            <span class="section__eyebrow">What I Offer</span>
            <h2 class="section__title">My <span class="gradient-text">Services</span></h2>
        </div>
        <div class="services__grid">
            @foreach ($services as $i => $service)
            <div class="service-card" data-animate data-delay="{{ $i * 80 }}">
                <div class="service-card__icon">
                    <i data-lucide="{{ $service['icon'] }}"></i>
                </div>
                <h3 class="service-card__title">{{ $service['title'] }}</h3>
                <p class="service-card__desc">{{ $service['desc'] }}</p>
            </div>
            @endforeach
        </div>

        {{-- Career Objective --}}
        <div class="about__quote" data-animate data-delay="100" style="margin-top:48px;">
            <i data-lucide="rocket"></i>
            <div>
                @foreach (explode("\n\n", $careerObjective) as $para)
                <p style="margin-bottom:12px;">{{ $para }}</p>
                @endforeach
            </div>
        </div>

        {{-- Interests --}}
        <div class="section__subheader" data-animate>
            <h3>Areas of Interest</h3>
        </div>
        <div class="interests__wrap" data-animate>
            @foreach ($interests as $interest)
            <span class="tag tag--lg">{{ $interest }}</span>
            @endforeach
        </div>
    </div>
</section>

{{-- ════════════════════════════════════
     CONTACT
════════════════════════════════════ --}}
<section class="section section--alt" id="contact">
    <div class="container">
        <div class="section__header" data-animate>
            <span class="section__eyebrow">Let's Talk</span>
            <h2 class="section__title">Get In <span class="gradient-text">Touch</span></h2>
        </div>

        @if (session('success'))
        <div class="alert alert--success" data-animate>
            <i data-lucide="check-circle"></i> {{ session('success') }}
        </div>
        @endif

        <div class="contact__grid">
            <div class="contact__info" data-animate>
                <p class="contact__intro">Have a project in mind, want to collaborate, or just want to say hi? My inbox is always open.</p>
                <div class="contact__details">
                    <div class="contact__detail">
                        <i data-lucide="mail"></i>
                        <a href="mailto:{{ $email }}">{{ $email }}</a>
                    </div>
                    <div class="contact__detail">
                        <i data-lucide="phone"></i>
                        <span>{{ $phone }}</span>
                    </div>
                    <div class="contact__detail">
                        <i data-lucide="map-pin"></i>
                        <span>{{ $location }}</span>
                    </div>
                </div>
                <div class="contact__socials">
                    <a href="{{ $github }}"   target="_blank" class="social-btn"><i data-lucide="github"></i></a>
                    <a href="{{ $linkedin }}" target="_blank" class="social-btn"><i data-lucide="linkedin"></i></a>
                    @if($twitter)
                    <a href="{{ $twitter }}"  target="_blank" class="social-btn"><i data-lucide="twitter"></i></a>
                    @endif
                </div>
            </div>

            <form class="contact__form" action="{{ route('contact.send') }}" method="POST" data-animate data-delay="150">
                @csrf
                <div class="form-row">
                    <div class="form-group">
                        <label for="name">Your Name</label>
                        <input type="text" id="name" name="name" placeholder="John Doe" value="{{ old('name') }}" required>
                        @error('name')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" placeholder="john@example.com" value="{{ old('email') }}" required>
                        @error('email')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                </div>
                <div class="form-group">
                    <label for="subject">Subject</label>
                    <input type="text" id="subject" name="subject" placeholder="Project Inquiry" value="{{ old('subject') }}" required>
                    @error('subject')<span class="form-error">{{ $message }}</span>@enderror
                </div>
                <div class="form-group">
                    <label for="message">Message</label>
                    <textarea id="message" name="message" rows="5" placeholder="Tell me about your project…" required>{{ old('message') }}</textarea>
                    @error('message')<span class="form-error">{{ $message }}</span>@enderror
                </div>
                <button type="submit" class="btn btn--primary btn--full">
                    Send Message <i data-lucide="send"></i>
                </button>
            </form>
        </div>
    </div>
</section>

@endsection

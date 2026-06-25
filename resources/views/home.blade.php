<x-app-layout>
    @push('styles')
        <style>
            :root {
                --magazine-accent: #c0392b;
            }
            .hero-section {
                position: relative;
                min-height: 80vh;
                background-size: cover;
                background-position: center;
                display: flex;
                align-items: flex-end;
            }
            .hero-section::before {
                content: '';
                position: absolute;
                inset: 0;
                background: linear-gradient(to top, rgba(0,0,0,.8) 0%, rgba(0,0,0,.4) 40%, rgba(0,0,0,.1) 100%);
            }
            .hero-content {
                position: relative;
                z-index: 1;
                padding-bottom: 4rem;
            }
            .hero-content .kicker {
                display: inline-block;
                font-size: .75rem;
                letter-spacing: 3px;
                text-transform: uppercase;
                font-weight: 700;
                color: var(--magazine-accent);
                margin-bottom: .75rem;
            }
            .hero-content h1 {
                font-size: clamp(2rem, 5vw, 4rem);
                font-weight: 800;
                line-height: 1.1;
                color: #fff;
                max-width: 720px;
            }
            .hero-content .hero-excerpt {
                font-size: 1.1rem;
                color: rgba(255,255,255,.8);
                max-width: 560px;
                line-height: 1.6;
            }
            .hero-content .hero-meta {
                font-size: .85rem;
                color: rgba(255,255,255,.5);
            }
            .section-title {
                font-size: .7rem;
                letter-spacing: 4px;
                text-transform: uppercase;
                font-weight: 700;
                color: var(--magazine-accent);
                position: relative;
                display: inline-block;
                padding-bottom: .5rem;
                margin-bottom: 2rem;
            }
            .section-title::after {
                content: '';
                position: absolute;
                bottom: 0;
                left: 0;
                width: 40px;
                height: 2px;
                background: var(--magazine-accent);
            }
            .magazine-card {
                border: none;
                border-radius: 0;
                background: transparent;
                transition: transform .3s ease;
            }
            .magazine-card:hover {
                transform: translateY(-4px);
            }
            .magazine-card .card-img-wrap {
                position: relative;
                overflow: hidden;
                aspect-ratio: 16 / 10;
                background: #f0f0f0;
            }
            .magazine-card .card-img-wrap img {
                width: 100%;
                height: 100%;
                object-fit: cover;
                transition: transform .5s ease;
            }
            .magazine-card:hover .card-img-wrap img {
                transform: scale(1.05);
            }
            .magazine-card .card-body {
                padding: 1.25rem 0 0;
            }
            .magazine-card .card-category {
                font-size: .7rem;
                letter-spacing: 2px;
                text-transform: uppercase;
                font-weight: 700;
                color: var(--magazine-accent);
                margin-bottom: .5rem;
            }
            .magazine-card .card-title {
                font-size: 1.2rem;
                font-weight: 700;
                line-height: 1.3;
                margin-bottom: .5rem;
            }
            .magazine-card .card-title a {
                color: #222;
                text-decoration: none;
            }
            .magazine-card .card-title a:hover {
                color: var(--magazine-accent);
            }
            .magazine-card .card-text {
                font-size: .9rem;
                color: #666;
                line-height: 1.6;
            }
            .magazine-card .card-footer {
                background: transparent;
                border: none;
                padding: .75rem 0 0;
                font-size: .8rem;
                color: #999;
            }
            .featured-card {
                position: relative;
                border: none;
                border-radius: 0;
                overflow: hidden;
                min-height: 420px;
                background-size: cover;
                background-position: center;
            }
            .featured-card::before {
                content: '';
                position: absolute;
                inset: 0;
                background: linear-gradient(to top, rgba(0,0,0,.85) 0%, rgba(0,0,0,.4) 50%, rgba(0,0,0,.05) 100%);
            }
            .featured-card .card-body {
                position: relative;
                z-index: 1;
                display: flex;
                flex-direction: column;
                justify-content: flex-end;
                height: 100%;
                padding: 2rem;
            }
            .featured-card .kicker {
                font-size: .65rem;
                letter-spacing: 3px;
                text-transform: uppercase;
                font-weight: 700;
                color: var(--magazine-accent);
            }
            .featured-card .card-title {
                font-size: 1.5rem;
                font-weight: 800;
                color: #fff;
                margin: .5rem 0;
            }
            .featured-card .card-title a {
                color: #fff;
                text-decoration: none;
            }
            .featured-card .card-title a:hover {
                text-decoration: underline;
            }
            .featured-card .card-text {
                color: rgba(255,255,255,.7);
                font-size: .9rem;
            }
            .featured-card .card-footer {
                background: transparent;
                border: none;
                color: rgba(255,255,255,.4);
                font-size: .8rem;
                padding: 0;
            }
            .footer-top {
                background: #1a1a2e;
                color: rgba(255,255,255,.7);
            }
            .footer-top h5 {
                font-size: .8rem;
                letter-spacing: 2px;
                text-transform: uppercase;
                font-weight: 700;
                color: #fff;
                margin-bottom: 1.25rem;
            }
            .footer-top a {
                color: rgba(255,255,255,.6);
                text-decoration: none;
                font-size: .9rem;
            }
            .footer-top a:hover {
                color: #fff;
            }
        </style>
    @endpush

    {{-- Hero Section --}}
    @php $featured = $pages->shift(); @endphp

    @if ($featured)
        <section class="hero-section" style="background-image: url('{{ $featured->banner() }}');">
            <div class="container hero-content">
                <span class="kicker">Featured Story</span>
                <h1>{{ $featured->title }}</h1>
                <p class="hero-excerpt">{{ Str::limit(strip_tags($featured->content), 180) }}</p>
                <p class="hero-meta">
                    <i class="fa-regular fa-calendar me-1"></i> {{ $featured->created_at->format('F j, Y') }}
                </p>
                <a href="{{ route('page.show', $featured->slug) }}" class="btn btn-sm btn-outline-light rounded-0 mt-2 px-4">
                    Read Story <i class="fa-solid fa-arrow-right ms-1"></i>
                </a>
            </div>
        </section>
    @endif

    {{-- Latest Articles Grid --}}
    <section class="py-5">
        <div class="container">
            <h2 class="section-title">Latest Destinations</h2>

            @if ($pages->count() > 0)
                {{-- First row: one large featured card + two stacked --}}
                <div class="row g-4 mb-5">
                    @php $firstRow = $pages->splice(0, 3); @endphp

                    @if ($firstRow->isNotEmpty())
                        <div class="col-lg-6">
                            @php $large = $firstRow->shift(); @endphp
                            <div class="featured-card" style="background-image: url('{{ $large->banner() }}');">
                                <div class="card-body">
                                    <span class="kicker">Discover</span>
                                    <h3 class="card-title">
                                        <a href="{{ route('page.show', $large->slug) }}">{{ $large->title }}</a>
                                    </h3>
                                    <p class="card-text">{{ Str::limit(strip_tags($large->content), 120) }}</p>
                                    <div class="card-footer">{{ $large->created_at->format('M j, Y') }}</div>
                                </div>
                            </div>
                        </div>
                    @endif

                    @if ($firstRow->isNotEmpty())
                        <div class="col-lg-6">
                            <div class="row g-4">
                                @foreach ($firstRow as $page)
                                    <div class="col-md-6">
                                        <div class="card magazine-card">
                                        <div class="card-img-wrap">
                                            <a href="{{ route('page.show', $page->slug) }}">
                                                <img src="{{ $page->banner() }}" alt="{{ $page->title }}">
                                            </a>
                                        </div>
                                            <div class="card-body">
                                                <div class="card-category">Adventure</div>
                                                <h4 class="card-title">
                                                    <a href="{{ route('page.show', $page->slug) }}">{{ $page->title }}</a>
                                                </h4>
                                                <p class="card-text">{{ Str::limit(strip_tags($page->content), 100) }}</p>
                                                <div class="card-footer">
                                                    <i class="fa-regular fa-clock me-1"></i> {{ $page->created_at->format('M j, Y') }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                {{-- Remaining articles grid --}}
                @if ($pages->count() > 0)
                    <div class="row g-4">
                        @foreach ($pages as $page)
                            <div class="col-md-6 col-lg-4">
                                <div class="card magazine-card">
                                    <div class="card-img-wrap">
                                        <a href="{{ route('page.show', $page->slug) }}">
                                            <img src="{{ $page->banner() }}" alt="{{ $page->title }}">
                                        </a>
                                    </div>
                                    <div class="card-body">
                                        <div class="card-category">Travel</div>
                                        <h4 class="card-title">
                                            <a href="{{ route('page.show', $page->slug) }}">{{ $page->title }}</a>
                                        </h4>
                                        <p class="card-text">{{ Str::limit(strip_tags($page->content), 120) }}</p>
                                        <div class="card-footer">
                                            <i class="fa-regular fa-clock me-1"></i> {{ $page->created_at->format('M j, Y') }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            @else
                <div class="text-center py-5">
                    <i class="fa-regular fa-newspaper fa-3x text-muted mb-3"></i>
                    <p class="text-muted">No stories yet. Check back soon.</p>
                </div>
            @endif
        </div>
    </section>

    @push('scripts')
        <script>
            // Ensure hero section fills at least 80vh on short screens
            const hero = document.querySelector('.hero-section');
            if (hero) {
                const adjust = () => hero.style.minHeight = Math.max(window.innerHeight * .8, 480) + 'px';
                adjust();
                window.addEventListener('resize', adjust);
            }
        </script>
    @endpush
</x-app-layout>

<x-app-layout>
    @push('styles')
        <style>
            :root {
                --magazine-accent: #c0392b;
            }
            .article-hero {
                position: relative;
                min-height: 70vh;
                background-size: cover;
                background-position: center;
                display: flex;
                align-items: flex-end;
            }
            .article-hero::before {
                content: '';
                position: absolute;
                inset: 0;
                background: linear-gradient(to top, rgba(0,0,0,.85) 0%, rgba(0,0,0,.4) 40%, rgba(0,0,0,.05) 100%);
            }
            .article-hero .container {
                position: relative;
                z-index: 1;
                padding-bottom: 3rem;
            }
            .article-hero .kicker {
                display: inline-block;
                font-size: .7rem;
                letter-spacing: 3px;
                text-transform: uppercase;
                font-weight: 700;
                color: var(--magazine-accent);
                margin-bottom: .75rem;
            }
            .article-hero h1 {
                font-size: clamp(1.8rem, 4vw, 3.2rem);
                font-weight: 800;
                line-height: 1.15;
                color: #fff;
                max-width: 800px;
            }
            .article-hero .meta {
                font-size: .85rem;
                color: rgba(255,255,255,.55);
                margin-top: 1rem;
            }
            .article-hero .meta span {
                display: inline-block;
            }
            .article-hero .meta .separator {
                margin: 0 .75rem;
                color: rgba(255,255,255,.25);
            }
            .article-body {
                max-width: 720px;
                margin: 0 auto;
                padding: 3rem 1rem 4rem;
                font-size: 1.05rem;
                line-height: 1.85;
                color: #333;
            }
            .article-body p {
                margin-bottom: 1.5rem;
            }
            .article-body h2 {
                font-size: 1.5rem;
                font-weight: 700;
                margin-top: 2.5rem;
                margin-bottom: 1rem;
                color: #222;
            }
            .article-body h3 {
                font-size: 1.2rem;
                font-weight: 600;
                margin-top: 2rem;
                margin-bottom: .75rem;
                color: #222;
            }
            .article-body blockquote {
                border-left: 3px solid var(--magazine-accent);
                padding: .5rem 1.5rem;
                margin: 2rem 0;
                font-style: italic;
                color: #555;
                background: #fafafa;
            }
            .article-body ul, .article-body ol {
                margin-bottom: 1.5rem;
                padding-left: 1.5rem;
            }
            .article-body li {
                margin-bottom: .5rem;
            }
            .article-body img {
                max-width: 100%;
                height: auto;
                margin: 2rem 0;
                border-radius: 4px;
            }
            .article-body figure {
                margin: 2rem 0;
                text-align: center;
            }
            .article-body figcaption {
                font-size: .85rem;
                color: #888;
                margin-top: .5rem;
                font-style: italic;
            }
            .article-body a {
                color: var(--magazine-accent);
                text-decoration: underline;
            }
            .article-body a:hover {
                text-decoration: none;
            }
            .article-divider {
                border: none;
                height: 1px;
                background: linear-gradient(to right, transparent, #ddd, transparent);
                margin: 0;
            }
            .back-link {
                display: inline-flex;
                align-items: center;
                gap: .5rem;
                font-size: .85rem;
                text-transform: uppercase;
                letter-spacing: 2px;
                font-weight: 600;
                color: var(--magazine-accent);
                text-decoration: none;
                transition: gap .2s ease;
            }
            .back-link:hover {
                gap: .75rem;
                color: var(--magazine-accent);
            }
            .related-section {
                background: #f9f9f9;
                padding: 3rem 0;
            }
            .related-section .section-kicker {
                font-size: .65rem;
                letter-spacing: 4px;
                text-transform: uppercase;
                font-weight: 700;
                color: var(--magazine-accent);
                margin-bottom: 1.5rem;
            }
            .related-card {
                border: none;
                border-radius: 0;
                background: transparent;
                transition: transform .3s ease;
            }
            .related-card:hover {
                transform: translateY(-3px);
            }
            .related-card .img-wrap {
                position: relative;
                overflow: hidden;
                aspect-ratio: 16 / 10;
                background: #eee;
            }
            .related-card .img-wrap img {
                width: 100%;
                height: 100%;
                object-fit: cover;
                transition: transform .5s ease;
            }
            .related-card:hover .img-wrap img {
                transform: scale(1.05);
            }
            .related-card .card-body {
                padding: 1rem 0 0;
            }
            .related-card .card-title {
                font-size: 1rem;
                font-weight: 700;
                line-height: 1.3;
            }
            .related-card .card-title a {
                color: #222;
                text-decoration: none;
            }
            .related-card .card-title a:hover {
                color: var(--magazine-accent);
            }
            .related-card .card-text {
                font-size: .85rem;
                color: #777;
                line-height: 1.5;
            }
        </style>
    @endpush

    {{-- Article Hero --}}
    <section class="article-hero" style="background-image: url('{{ $page->banner() }}');">
        <div class="container">
            <a href="{{ route('root') }}" class="back-link mb-3 d-inline-flex">
                <i class="fa-solid fa-arrow-left"></i> Back to Stories
            </a>
            <span class="kicker d-block">Travel Story</span>
            <h1>{{ $page->title }}</h1>
            <div class="meta">
                <span><i class="fa-regular fa-calendar me-1"></i> {{ $page->created_at->format('F j, Y') }}</span>
            </div>
        </div>
    </section>

    <hr class="article-divider">

    {{-- Article Body --}}
    <article class="article-body">
        {!! nl2br(e($page->content)) !!}
    </article>

    <hr class="article-divider">

    {{-- Related Stories --}}
    @php $related = \Takshak\Adash\Models\Page::active()->where('id', '!=', $page->id)->inRandomOrder()->take(3)->get(); @endphp

    @if ($related->isNotEmpty())
        <section class="related-section">
            <div class="container">
                <div class="section-kicker">You May Also Like</div>
                <div class="row g-4">
                    @foreach ($related as $relatedPage)
                        <div class="col-md-4">
                            <div class="card related-card">
                                <div class="img-wrap">
                                    <a href="{{ route('page.show', $relatedPage->slug) }}">
                                        <img src="{{ $relatedPage->banner() }}" alt="{{ $relatedPage->title }}">
                                    </a>
                                </div>
                                <div class="card-body">
                                    <h4 class="card-title">
                                        <a href="{{ route('page.show', $relatedPage->slug) }}">{{ $relatedPage->title }}</a>
                                    </h4>
                                    <p class="card-text">{{ Str::limit(strip_tags($relatedPage->content), 100) }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @push('scripts')
        <script>
            const hero = document.querySelector('.article-hero');
            if (hero) {
                const adjust = () => hero.style.minHeight = Math.max(window.innerHeight * .7, 400) + 'px';
                adjust();
                window.addEventListener('resize', adjust);
            }
        </script>
    @endpush
</x-app-layout>

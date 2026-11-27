<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f7f7fb">
    <title>Linklet — shorter links, simpler sharing</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="shortener-page">
    <div class="page-glow page-glow--one" aria-hidden="true"></div>
    <div class="page-glow page-glow--two" aria-hidden="true"></div>

    <div class="site-shell">
        <header class="site-header">
            <a class="brand" href="{{ url('/') }}" aria-label="Linklet home">
                <span class="brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none">
                        <path d="M10.6 13.4a4.1 4.1 0 0 0 5.8 0l2.1-2.1a4.1 4.1 0 0 0-5.8-5.8l-1.2 1.2" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        <path d="M13.4 10.6a4.1 4.1 0 0 0-5.8 0l-2.1 2.1a4.1 4.1 0 0 0 5.8 5.8l1.2-1.2" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                </span>
                <span>Linklet</span>
            </a>

            <div class="header-note">
                <span class="status-dot" aria-hidden="true"></span>
                Your little link helper
            </div>
        </header>

        <main>
            <section class="hero" aria-labelledby="hero-title">
                <div class="eyebrow"><span aria-hidden="true">✦</span> THE SIMPLE URL SHORTENER</div>
                <h1 id="hero-title">Long links.<br><span>Less to share.</span></h1>
                <p class="hero-copy">Turn a long, messy URL into a clean little link that’s ready to go wherever you do.</p>

                <div class="shortener-card">
                    <form action="{{ route('url.store') }}" method="POST" class="shortener-form">
                        @csrf
                        <label for="url">Paste your long link</label>
                        <div class="input-row">
                            <span class="input-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none">
                                    <path d="M10.6 13.4a4.1 4.1 0 0 0 5.8 0l2.1-2.1a4.1 4.1 0 0 0-5.8-5.8l-1.2 1.2" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                                    <path d="M13.4 10.6a4.1 4.1 0 0 0-5.8 0l-2.1 2.1a4.1 4.1 0 0 0 5.8 5.8l1.2-1.2" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                                </svg>
                            </span>
                            <input
                                type="url"
                                id="url"
                                name="url"
                                value="{{ old('url') }}"
                                placeholder="https://example.com/your-very-long-link"
                                autocomplete="url"
                                inputmode="url"
                                required
                                aria-describedby="url-hint @error('url') url-error @enderror"
                                @error('url') aria-invalid="true" @enderror
                            >
                            <button class="shorten-button" type="submit">
                                <span>Shorten link</span>
                                <svg viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                    <path d="M4 10h11m-4-4 4 4-4 4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </button>
                        </div>
                        <p class="input-hint" id="url-hint">Paste any valid URL and we’ll make it easier to share.</p>
                        @error('url')
                            <p class="form-error" id="url-error" role="alert">{{ $message }}</p>
                        @enderror
                    </form>

                    @if (session('short_url'))
                        <div class="result-card" role="status" aria-live="polite">
                            <span class="result-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none">
                                    <path d="m5 12.5 4.2 4.2L19 7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <div class="result-copy">
                                <span class="result-label">Your shorter link is ready</span>
                                <a href="{{ session('short_url') }}" target="_blank" rel="noopener noreferrer">{{ session('short_url') }}</a>
                            </div>
                            <button class="copy-link" type="button" data-copy-link="{{ session('short_url') }}">
                                <svg viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                    <rect x="7" y="6" width="9" height="11" rx="1.5" stroke="currentColor" stroke-width="1.5"/>
                                    <path d="M13 6V4.5A1.5 1.5 0 0 0 11.5 3h-7A1.5 1.5 0 0 0 3 4.5v9A1.5 1.5 0 0 0 4.5 15H7" stroke="currentColor" stroke-width="1.5"/>
                                </svg>
                                <span>Copy</span>
                            </button>
                            <a class="open-link" href="{{ session('short_url') }}" target="_blank" rel="noopener noreferrer" aria-label="Open your short link in a new tab">
                                <svg viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                    <path d="M11 3h6v6m-1-5-8 8" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M15 11v4a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1h4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                                </svg>
                            </a>
                        </div>
                    @endif

                    @if (session('error'))
                        <p class="flash-error" role="alert">{{ session('error') }}</p>
                    @endif
                </div>

                <div class="privacy-note">
                    <svg viewBox="0 0 20 20" fill="none" aria-hidden="true">
                        <path d="M10 2.5 4 5v4.2c0 3.7 2.5 6.7 6 8.3 3.5-1.6 6-4.6 6-8.3V5l-6-2.5Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
                        <path d="m7.5 10 1.7 1.7 3.5-3.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    No account needed. Just a shorter link.
                </div>
            </section>

            <section class="steps" aria-label="How it works">
                <article class="step-card">
                    <span class="step-number">01</span>
                    <div class="step-icon step-icon--lavender" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none"><path d="M10.6 13.4a4.1 4.1 0 0 0 5.8 0l2.1-2.1a4.1 4.1 0 0 0-5.8-5.8l-1.2 1.2M13.4 10.6a4.1 4.1 0 0 0-5.8 0l-2.1 2.1a4.1 4.1 0 0 0 5.8 5.8l1.2-1.2" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                    </div>
                    <h2>Drop in your URL</h2>
                    <p>Paste the long link you want to make a little neater.</p>
                </article>
                <article class="step-card">
                    <span class="step-number">02</span>
                    <div class="step-icon step-icon--peach" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none"><path d="M7 4v4m10-4v4M5 10h14M6 6h12a1 1 0 0 1 1 1v11H5V7a1 1 0 0 1 1-1Z" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/><path d="m9 14 2 2 4-4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </div>
                    <h2>Make it short</h2>
                    <p>We’ll turn it into a compact link in a moment.</p>
                </article>
                <article class="step-card">
                    <span class="step-number">03</span>
                    <div class="step-icon step-icon--mint" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none"><path d="M8 12.5 10.5 15 16 9.5M20 12a8 8 0 1 1-2.3-5.7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </div>
                    <h2>Share it anywhere</h2>
                    <p>Copy your new link into a message, post, or email.</p>
                </article>
            </section>
        </main>

        <footer class="site-footer">
            <span>Made for links that have places to be.</span>
            <span class="footer-mark"><span aria-hidden="true">✦</span> Linklet</span>
        </footer>
    </div>
</body>
</html>

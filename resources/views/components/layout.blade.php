@props(['school', 'title' => null, 'description' => null])
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ? $title.' | '.$school['name'] : $school['name'].' · A world of possibility' }}</title>
    <meta name="description" content="{{ $description ?? $school['welcome'] }}">
    @if(config('school.demo') || request()->is('admin*'))<meta name="robots" content="noindex, nofollow">@endif
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <meta name="theme-color" content="#103e32">
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body>
<a class="skip-link" href="#main">Skip to content</a>
@if(config('school.demo'))<div class="demo-bar">School template preview <span>·</span> Illustrative content. Please use sample details in forms.</div>@endif
<div class="utility-bar"><div class="container flex flex-wrap justify-between gap-3"><span>Rooted in values. Growing through learning.</span><a href="{{ route('page','contact') }}">Talk to our school</a></div></div>
<header class="site-header"><div class="container header-inner">
    <a class="brand" href="{{ route('home') }}" aria-label="{{ $school['name'] }} home"><img class="brand-logo" src="{{ asset('images/greenfield-logo-light.png') }}" width="1254" height="1254" alt=""><span>{{ $school['name'] }}<small>LEARN · GROW · FLOURISH</small></span></a>
    <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="navigation" hidden>Menu</button>
    <nav id="navigation" aria-label="Main navigation">
        @foreach(['home'=>'Home', 'academics'=>'Learning', 'school-life'=>'School life', 'news'=>'News', 'contact'=>'Contact', 'about'=>'About', 'admissions'=>'Admissions'] as $slug=>$label)
            <a class="nav-link{{ $slug === 'admissions' ? ' nav-admissions' : '' }}" href="{{ in_array($slug, ['home', 'news'], true) ? route($slug) : route('page', $slug) }}"
               @if(($slug === 'home' && request()->routeIs('home')) || ($slug !== 'home' && (request()->is($slug) || request()->is($slug.'/*')))) aria-current="page" @endif>
                {{ $label }}
            </a>
        @endforeach
    </nav>
</div></header>
<main id="main">{{ $slot }}</main>
<section class="invitation"><div class="container flex flex-wrap items-center justify-between gap-8"><div><p class="eyebrow">YOUR CHILD’S NEXT CHAPTER</p><h2>Let’s begin with a conversation.</h2></div><a class="button button-gold" href="{{ route('page','admissions') }}#enquire">Enquire about a place</a></div></section>
<footer class="site-footer"><div class="container footer-grid"><div><a class="footer-logo-link" href="{{ route('home') }}"><img class="footer-logo" src="{{ asset('images/greenfield-logo-dark.png') }}" width="1254" height="1254" alt="{{ $school['name'] }}" loading="lazy"></a><p>{{ $school['tagline'] }}</p></div><div><h3>Explore</h3><a href="{{ route('page','academics') }}">Our learning journey</a><a href="{{ route('page','about') }}">About our school</a><a href="{{ route('page','school-life') }}">School life</a></div><div><h3>For families</h3><a href="{{ route('page','admissions') }}">Admissions & fees</a><a href="{{ route('news') }}">School notices</a><a href="{{ route('page','contact') }}">Contact us</a></div><div><h3>Get in touch</h3>@if($school['email'])<a href="mailto:{{ $school['email'] }}">{{ $school['email'] }}</a>@endif @if($school['phone'])<a href="tel:{{ preg_replace('/[^+0-9]/','',$school['phone']) }}">{{ $school['phone'] }}</a>@endif @if($school['address'])<p>{{ $school['address'] }}</p>@else<a href="{{ route('page','contact') }}">Ask our admissions team</a>@endif</div></div><div class="container footer-bottom"><span>© {{ now()->year }} {{ $school['name'] }}</span><div class="flex flex-wrap gap-6"><a href="{{ route('page','privacy') }}">Privacy notice</a><a href="{{ route('admin.login') }}">Staff sign in</a></div></div></footer>
</body></html>

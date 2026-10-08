<x-layout :school="$school">
<section class="campus-hero container">
    <x-school-image name="assembly" alt="School community gathered outdoors for an assembly" sizes="(max-width: 800px) 100vw, 1280px" :eager="true" class="campus-hero-image" />
    <div class="campus-hero-content">
        <p class="eyebrow">WELCOME TO {{ mb_strtoupper($school['name']) }}</p>
        <h1>A place to learn.<br>A space to <em>flourish.</em></h1>
        <p>{{ $school['welcome'] }}</p>
        <div class="flex flex-wrap gap-4">
            <a class="button button-gold" href="{{ route('page','academics') }}">Discover our school</a>
            <a class="button hero-secondary" href="{{ route('page','admissions') }}">Enquire about a place</a>
        </div>
        <span class="campus-hero-caption">{{ $school['tagline'] }}</span>
    </div>
</section>
<div class="journey-strip"><div class="container flex flex-wrap justify-between gap-6"><span>A learning journey with room to grow</span><span>Curiosity <b>·</b> Character <b>·</b> Confidence</span></div></div>
<section class="section container"><div class="section-title"><div><p class="eyebrow">EVERY STAGE, NEW POSSIBILITIES</p><h2>Find their next chapter.</h2></div><p>Explore the stages of Kenya’s competency-based learning journey.</p></div><x-levels :school="$school" /></section>

<section class="section container school-moments">
    <div class="section-title">
        <div><p class="eyebrow">A WORLD TO EXPLORE</p><h2>Learning comes to life.</h2></div>
        <a class="text-link" href="{{ route('page','school-life') }}">Explore school life</a>
    </div>
    <div class="moments-grid">
        <a class="moment-card moment-feature" href="{{ route('page','academics') }}">
            <x-school-image name="science" alt="A teacher guides learners through a practical plant science activity" sizes="(max-width: 800px) 100vw, 60vw" />
            <div><span class="eyebrow">ASK · EXPLORE · DISCOVER</span><h3>Big ideas start with a question.</h3><span>Explore our approach to learning</span></div>
        </a>
        <a class="moment-card" href="{{ route('page','school-life') }}#activities">
            <x-school-image name="sport" alt="Learners playing football together outdoors" />
            <div><span class="eyebrow">MOVE & CONNECT</span><h3>Room to play. Space to grow.</h3></div>
        </a>
        <a class="moment-card" href="{{ route('page','school-life') }}#activities">
            <x-school-image name="music" alt="Learners singing and making music with their teacher" />
            <div><span class="eyebrow">CREATE & EXPRESS</span><h3>Let every voice find its place.</h3></div>
        </a>
    </div>
</section>
<section class="values-section"><div class="container values-grid"><div><p class="eyebrow">MORE THAN A CLASSROOM</p><h2>Small discoveries.<br>Lasting foundations.</h2><p>{{ $school['about'] }}</p><a class="text-link" href="{{ route('page','about') }}">Get to know our school</a></div><div class="values-visual"><x-school-image name="gardening" alt="Learners and a teacher planting seedlings together in a school garden"/><div class="values-list">@foreach(['01'=>['A curious mind','Making sense of the world by asking, exploring and trying.'],'02'=>['A thoughtful heart','Learning to care for ourselves, others and our environment.'],'03'=>['A confident voice','Finding the courage to contribute, create and be heard.']] as $number=>$value)<div><span>{{ $number }}</span><article><h3>{{ $value[0] }}</h3><p>{{ $value[1] }}</p></article></div>@endforeach</div></div></div></section>
<section class="section container"><div class="section-title"><div><p class="eyebrow">FROM OUR COMMUNITY</p><h2>The school noticeboard.</h2></div><a class="text-link" href="{{ route('news') }}">All school notices</a></div><div class="news-grid">@forelse($announcements as $announcement)<article class="news-card"><p class="eyebrow">{{ $announcement->published_at->format('d M Y') }}</p><h3><a href="{{ route('news.show',$announcement) }}">{{ $announcement->title }}</a></h3><p>{{ Str::limit($announcement->body,150) }}</p><a class="text-link" href="{{ route('news.show',$announcement) }}">Read notice</a></article>@empty<div class="empty-state"><h3>A space to keep families connected.</h3><p>School announcements will appear here when published. For admissions questions, get in touch with the school.</p><a class="text-link" href="{{ route('page','contact') }}">Contact the school</a></div>@endforelse</div></section>
</x-layout>

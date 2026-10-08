@props(['eyebrow','title','intro'=>null])
<section class="page-heading"><div class="container"><p class="eyebrow">{{ $eyebrow }}</p><h1>{{ $title }}</h1>@if($intro)<p class="intro">{{ $intro }}</p>@endif</div></section>

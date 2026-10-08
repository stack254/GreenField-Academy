@props(['school'])
<div class="level-grid">
@foreach(config('school.levels') as $slug=>$level)
@if(count(array_intersect($level['grades'],$school['enabled_grades'])))
<a class="level-card" href="{{ route('academics.level',$slug) }}"><span class="level-number">0{{ $loop->iteration }}</span><span class="eyebrow">{{ count(array_intersect($level['grades'],$school['enabled_grades'])) === count($level['grades']) ? $level['range'] : implode(' · ',array_intersect($level['grades'],$school['enabled_grades'])) }}</span><h3>{{ $level['name'] }}</h3><p>{{ $level['description'] }}</p><span class="text-link">Explore {{ strtolower($level['name']) }}</span></a>
@endif
@endforeach
</div>

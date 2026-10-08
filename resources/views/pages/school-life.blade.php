<x-layout :school="$school" title="School life">
    <x-page-heading eyebrow="BEYOND THE LESSON" title="Room to discover who they are." intro="Friendship, creativity and a sense of belonging are part of the learning journey."/>
    <section class="container life-opening">
        <figure><x-school-image name="play" alt="Learners skipping and playing together in a school playground" :eager="true" sizes="(max-width: 800px) 100vw, 65vw"/></figure>
        <div><p class="eyebrow">THE JOY OF GROWING UP</p><h2>Good days.<br>Shared discoveries.</h2><div class="prose-text">{{ $school['school_life'] }}</div></div>
    </section>
    <section class="section container" id="activities">
        <div class="section-title"><div><p class="eyebrow">BEYOND THE CLASSROOM</p><h2>Different ways to shine.</h2></div><p>A glimpse of the experiences that help children connect, express themselves and grow.</p></div>
        <div class="activity-grid">
            @foreach([
                ['creative-arts','Learners painting and making paper crafts','Creative arts','Ideas in every colour.','Exploring imagination through colour, materials and making.'],
                ['sport','Learners playing football on a school field','Sport & teamwork','Find your stride.','Movement, cooperation and the joy of taking part.'],
                ['music','Learners singing and playing musical instruments','Music & expression','Make room for every voice.','Sharing rhythm, creativity and the confidence to perform.'],
                ['gardening','A teacher and learners planting seedlings','Nature & discovery','Small seeds. New possibilities.','Learning patience and care through the world around us.'],
                ['dining','Learners sharing a meal with teacher supervision','Community','Time to come together.','Everyday moments can build friendship and belonging.'],
                ['celebration','A learner being presented with an achievement certificate','Celebrating growth','Every step is worth recognising.','Encouraging effort, progress and the courage to try.'],
            ] as [$image,$alt,$category,$title,$copy])
            <article class="activity-card"><x-school-image :name="$image" :alt="$alt" sizes="(max-width: 640px) 100vw, (max-width: 1100px) 50vw, 33vw"/><div><p class="eyebrow">{{ $category }}</p><h3>{{ $title }}</h3><p>{{ $copy }}</p></div></article>
            @endforeach
        </div>
        <p class="image-context">Illustrative school-life imagery. Ask admissions about the activities and services available for your child’s grade.</p>
        <div class="source-note"><h3>Day and boarding arrangements</h3><p>@switch($school['boarding'])@case('day')The school is configured as a day school. Contact admissions for the daily timetable and available transport arrangements.@break @case('boarding')The school is configured as a boarding school. Contact admissions to confirm eligible grades, boarding provision and pastoral arrangements.@break @case('both')Day and boarding options are listed. Contact admissions to confirm which grades are eligible and what each option includes.@break @default Please contact admissions to confirm day or boarding arrangements for your child’s grade.@endswitch</p></div>
    </section>
</x-layout>

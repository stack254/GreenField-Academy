<?php

return [
    'demo' => (bool) env('SCHOOL_DEMO', true),
    'enquiries_enabled' => (bool) env('SCHOOL_ENQUIRIES_ENABLED', true),
    'retention_days' => (int) env('SCHOOL_RETENTION_DAYS', 365),
    'grades' => ['PP1', 'PP2', 'Grade 1', 'Grade 2', 'Grade 3', 'Grade 4', 'Grade 5', 'Grade 6', 'Grade 7', 'Grade 8', 'Grade 9', 'Grade 10', 'Grade 11', 'Grade 12'],
    'defaults' => [
        'name' => 'GreenField Academy',
        'tagline' => 'Curiosity today. Possibility tomorrow.',
        'welcome' => 'Every child brings a world of possibility. Our vision is a school where curiosity is encouraged, character matters, and learning connects with everyday life.',
        'about' => 'GreenField Academy brings the learning journey together, from the first discoveries in pre-primary to the choices of senior school. Our educational vision places knowledge, practical skills, values and each learner’s potential at its centre.',
        'school_life' => 'Learning can happen in a conversation, a shared story, a team activity or a question about the world around us. We value opportunities for learners to create, collaborate, move and contribute. Contact the school to discuss the activities available for your child’s grade.',
        'email' => 'support@retailhubpro.com',
        'phone' => '+254100474904',
        'address' => '',
        'boarding' => 'unconfirmed',
        'admissions_note' => 'Start with a conversation about your child’s next step. Ask about available places, entry requirements, fees and the learning environment before making an application.',
        'fees_note' => 'Request the current fee schedule from the admissions team. Confirm tuition and any separate charges for meals, transport, activities or boarding before accepting a place.',
        'privacy_contact' => '',
        'enabled_grades' => ['PP1', 'PP2', 'Grade 1', 'Grade 2', 'Grade 3', 'Grade 4', 'Grade 5', 'Grade 6', 'Grade 7', 'Grade 8', 'Grade 9', 'Grade 10', 'Grade 11', 'Grade 12'],
    ],
    'levels' => [
        'pre-primary' => ['name' => 'Pre-primary', 'range' => 'PP1 & PP2', 'grades' => ['PP1', 'PP2'], 'headline' => 'Little discoveries. Big beginnings.', 'description' => 'A foundation for learning through play, language, movement and everyday discovery.', 'focus' => ['Language and communication', 'Early mathematical thinking', 'Creative and physical activities', 'Social skills and independence']],
        'primary' => ['name' => 'Primary school', 'range' => 'Grades 1–6', 'grades' => ['Grade 1', 'Grade 2', 'Grade 3', 'Grade 4', 'Grade 5', 'Grade 6'], 'headline' => 'Make room for every question.', 'description' => 'Building confidence in literacy, numeracy and practical learning, from lower primary in Grades 1–3 to upper primary in Grades 4–6.', 'focus' => ['Literacy and numeracy', 'Exploring science and the environment', 'Creativity and collaboration', 'Values and responsible citizenship']],
        'junior' => ['name' => 'Junior school', 'range' => 'Grades 7–9', 'grades' => ['Grade 7', 'Grade 8', 'Grade 9'], 'headline' => 'Discover interests. Develop confidence.', 'description' => 'A time to deepen understanding, explore strengths and prepare for the choices ahead in senior school.', 'focus' => ['Broad learning across disciplines', 'Practical projects and problem solving', 'Personal interests and talents', 'Guidance for the senior school transition']],
        'senior' => ['name' => 'Senior school', 'range' => 'Grades 10–12', 'grades' => ['Grade 10', 'Grade 11', 'Grade 12'], 'headline' => 'Give ambition a direction.', 'description' => 'Kenya’s senior school structure offers pathways in STEM, Social Sciences, and Arts & Sports Science. Confirm the pathways and subject combinations available at this school with admissions.', 'focus' => ['Pathway and subject guidance', 'Deeper subject knowledge', 'Practical application of learning', 'Preparation for further study and life']],
    ],
];

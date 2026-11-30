<?php
/**
 * Content transcribed from the KEMI / Ministry of Education (Kenya)
 * "Career Guidance Toolkit for Learners" brochure.
 * Kept as data so the guidance tables can be reused by other pages.
 */
return [
    'source' => [
        'title' => 'Career Guidance Toolkit for Learners',
        'author' => 'Ministry of Education, Republic of Kenya & KEMI',
        'partner' => 'The World Bank',
        'url' => 'https://guidance.kemi.ac.ke',
    ],

    'steps' => [
        1 => ['title' => 'Why we start from pre-primary', 'summary' => 'Children begin developing interests, preferences, abilities and perception about careers from an early age.'],
        2 => ['title' => 'My junior school learning areas', 'summary' => 'The subjects studied in junior school help learners discover their strengths and prepare for senior school subjects and future STEM careers.'],
        3 => ['title' => 'Senior school pathways', 'summary' => 'Three pathways: STEM, Social Sciences, and Arts & Sports Science.'],
        4 => ['title' => 'Choose your senior school pathway', 'summary' => 'STEM has three tracks — Pure Sciences, Applied Sciences and Technical Studies.'],
        5 => ['title' => 'STEM subjects to possible careers', 'summary' => 'See how each STEM subject connects to real careers.'],
        6 => ['title' => 'Social Sciences subject combination', 'summary' => 'Choose subjects from the Language & Literature and Humanities & Business Studies tracks.'],
        7 => ['title' => 'Social Sciences subjects to possible careers', 'summary' => 'See where languages, humanities and business studies can lead.'],
        8 => ['title' => 'Arts & Sports Science subject combination', 'summary' => 'Choose from the Arts and Sports Science tracks.'],
        9 => ['title' => 'Arts & Sports Science subjects to possible careers', 'summary' => 'See how creative and sporting subjects connect to careers.'],
        10 => ['title' => 'Compulsory subjects to possible careers', 'summary' => 'Even the core subjects open doors to many careers.'],
        11 => ['title' => 'Career assessment', 'summary' => 'Six dimensions to help learners understand themselves and choose well.'],
    ],

    'primary' => [
        ['area' => "Creative Activities", 'pre' => "Creative Activities", 'lower' => "Creative Activities", 'upper' => "Creative Arts"],
        ['area' => "Language Activities", 'pre' => "Language Activities", 'lower' => "Kiswahili Activities\nIndigenous Activities\nEnglish Activities", 'upper' => "Kiswahili / Kenya Sign Language\nEnglish"],
        ['area' => "Religious Activities", 'pre' => "Religious Activities", 'lower' => "Religious Activities", 'upper' => "Religious Education"],
        ['area' => "Environmental Activities", 'pre' => "Environmental Activities", 'lower' => "Environmental Activities", 'upper' => "Social Studies\nScience & Technology\nAgriculture"],
        ['area' => "Mathematics Activities", 'pre' => "Mathematics Activities", 'lower' => "Mathematics Activities", 'upper' => "Mathematics"],
    ],

    'junior' => [
        ['area' => "Mathematics", 'senior' => "Core Mathematics / Essential Mathematics"],
        ['area' => "Integrated Science", 'senior' => "Biology, Chemistry, Physics, General Science"],
        ['area' => "Pre-Technical Studies", 'senior' => "Business Studies, Aviation, Electricity, Woodwork, Metal Work, Media Technology, Marine & Fisheries Technology, Power Mechanics, Building Construction, Computer Studies"],
        ['area' => "Agriculture", 'senior' => "Home Science & Agriculture"],
        ['area' => "English", 'senior' => "English Language, Literature in English, Arabic, French, German, Mandarin Chinese"],
        ['area' => "Kiswahili / Kenyan Sign Language", 'senior' => "Fasihi ya Kiswahili, Kiswahili, Kiswahili Language / Kenya Sign Language"],
        ['area' => "Religious Education", 'senior' => "CRE, HRE & IRE (choose one: Christian Religious Education, Islamic Religious Education or Hindu Religious Education)"],
        ['area' => "Creative Arts and Sports", 'senior' => "Physical Education, Sports and Recreation, Music and Dance, Theatre and Film, Fine Arts"],
        ['area' => "Social Studies", 'senior' => "History & Geography"],
    ],

    'pathways' => [
        [
            'name' => 'STEM',
            'focus' => 'The STEM pathway comprises Pure Sciences, Applied Sciences and Technical Studies. Through subjects such as Mathematics, Biology, Chemistry, Physics, Agriculture, Computer Studies and technical subjects, learners develop scientific, technological, creative and practical problem-solving skills for further learning and related careers.',
            'careers' => 'Leads to careers in medicine, engineering, computing, agriculture, construction, and environmental science, among others.',
        ],
        [
            'name' => 'Social Sciences',
            'focus' => 'Focuses on understanding societies, languages, commerce, and human institutions.',
            'careers' => 'Leads to careers in law, business, journalism, education, social work, diplomacy, and governance among others.',
        ],
        [
            'name' => 'Arts & Sports Science',
            'focus' => 'Designed for learners with talents, interests and abilities in creative arts, performing arts and sports. It focuses on creative expression, performance, physical excellence, and artistic disciplines.',
            'careers' => 'Prepares learners for careers in the creative economy, sports industry, media, recreation and wellness sectors, including sports management, music, film, theatre, fine arts and physical education.',
        ],
    ],

    'policy' => [
        '60% of learners join the STEM Pathway.',
        '25% of learners join the Social Sciences Pathway.',
        '15% of learners join the Arts & Sports Science Pathway.',
    ],

    'selectionRules' => [
        ['rule' => 'Total subjects', 'explanation' => '7 subjects (4 compulsory + 3 elective).'],
        ['rule' => 'Pathway recommendation', 'explanation' => 'A learner should take at least 2 elective subjects from their chosen pathway.'],
        ['rule' => 'Cross-pathway flexibility', 'explanation' => 'A learner may take 2 from their chosen pathway + 1 from another pathway.'],
        ['rule' => 'Single-subject-per-pathway', 'explanation' => 'In special cases where a career requires it, a learner may take 1 subject from each pathway.'],
        ['rule' => 'Guidance requirement', 'explanation' => "Subject choices must be guided by the learner's career aspiration, aptitude, interest, and personality."],
    ],

    'stemTracks' => [
        [
            'track' => 'Pure Sciences',
            'subjects' => 'Biology, Chemistry, Physics, General Science',
            'study' => 'Investigate living organisms, matter, energy, and natural systems through experiments and analysis.',
            'careers' => ['Medical Doctor', 'Nurse', 'Pharmacist', 'Biochemist', 'Physicist', 'Environmental Scientist', 'Food Scientist', 'Nutritionist', 'Veterinarian'],
        ],
        [
            'track' => 'Applied Sciences',
            'subjects' => 'Computer Studies, Agriculture, Home Science',
            'study' => 'Apply scientific principles to practical challenges in computing, farming, and household management.',
            'careers' => ['Software Engineer', 'Data Scientist', 'Web Developer', 'App Developer', 'Agronomist', 'Agricultural Extension Officer', 'Nutritionist', 'Dietitian', 'Hotel Manager'],
        ],
        [
            'track' => 'Technical Studies',
            'subjects' => 'Building Construction, Electricity, Metalwork, Power Mechanics, Woodwork, Media Technology, Aviation, Marine and Fisheries Technology',
            'study' => 'Develop hands-on skills in construction, electrical systems, fabrication, maintenance, and specialist technologies.',
            'careers' => ['Civil Engineer', 'Architect', 'Electrical Engineer', 'Mechanical Engineer', 'Automotive Technician', 'Pilot', 'Aerospace Engineer', 'Marine Biologist', 'Fisheries Officer', 'Media Technician', 'Film Editor'],
        ],
    ],

    'stemLinkage' => [
        ['track' => 'Pure Sciences', 'subject' => 'Biology', 'content' => 'Life processes, ecology, cell biology, genetics', 'careers' => ['Doctor', 'Nurse', 'Pharmacist', 'Wildlife Biologist', 'Food Scientist', 'Lab Technician', 'Bioinformatician']],
        ['track' => 'Pure Sciences', 'subject' => 'Chemistry', 'content' => 'Chemical reactions, matter, lab techniques, analytical thinking', 'careers' => ['Chemist', 'Chemical Engineer', 'Pharmacist', 'Environmental Analyst', 'Food Technologist']],
        ['track' => 'Pure Sciences', 'subject' => 'Physics', 'content' => 'Forces, energy, motion, electricity, optics', 'careers' => ['Mechanical Engineer', 'Electrical Engineer', 'Civil Engineer', 'Architect', 'Physicist', 'Radiologist']],
        ['track' => 'Pure Sciences', 'subject' => 'General Science', 'content' => 'Scientific inquiry, observation, experimentation, evidence-based reasoning and application of scientific knowledge', 'careers' => ['Science Teacher', 'Laboratory Technician', 'Environmental Officer', 'Health Researcher', 'Quality-Control Technician', 'Science Communicator', 'Disaster Risk Management Officer', 'Health Promotion Officer']],
        ['track' => 'Applied Sciences', 'subject' => 'Computer Studies', 'content' => 'Programming, systems thinking, data management', 'careers' => ['Software Engineer', 'Cybersecurity Expert', 'Web Developer', 'AI Specialist', 'Game Designer', 'IT Manager']],
        ['track' => 'Applied Sciences', 'subject' => 'Agriculture', 'content' => 'Crop science, soil science, animal husbandry, irrigation', 'careers' => ['Agronomist', 'Crop Scientist', 'Veterinarian', 'Farm Manager', 'Irrigation Engineer', 'Food Security Specialist']],
        ['track' => 'Applied Sciences', 'subject' => 'Home Science', 'content' => 'Nutrition, food preparation, textiles, family resources', 'careers' => ['Nutritionist', 'Dietitian', 'Hotel Manager', 'Chef', 'Interior Designer', 'Fashion Designer', 'Consumer Scientist']],
        ['track' => 'Technical Studies', 'subject' => 'Building Construction', 'content' => 'Structural design, materials, site management', 'careers' => ['Civil Engineer', 'Architect', 'Quantity Surveyor', 'Urban Planner', 'Site Manager']],
        ['track' => 'Technical Studies', 'subject' => 'Electricity', 'content' => 'Electrical systems, electronics, renewable energy', 'careers' => ['Electrical Engineer', 'Electronics Technician', 'Solar Energy Specialist', 'Power Systems Engineer']],
        ['track' => 'Technical Studies', 'subject' => 'Metalwork', 'content' => 'Fabrication, welding, machine tools', 'careers' => ['Mechanical Engineer', 'Welder', 'Fabricator', 'Industrial Designer', 'Manufacturing Engineer']],
        ['track' => 'Technical Studies', 'subject' => 'Power Mechanics', 'content' => 'Automotive systems, engines, maintenance', 'careers' => ['Automotive Engineer', 'Mechanic', 'Maintenance Engineer', 'Diesel Plant Technician']],
        ['track' => 'Technical Studies', 'subject' => 'Woodwork', 'content' => 'Carpentry, joinery, furniture design, measurement and use of woodworking tools', 'careers' => ['Carpenter', 'Furniture Designer', 'Interior Designer', 'Wood Technologist']],
        ['track' => 'Technical Studies', 'subject' => 'Aviation', 'content' => 'Flight principles, navigation, air traffic systems', 'careers' => ['Commercial Pilot', 'Aerospace Engineer', 'Air Traffic Controller', 'Aviation Technician']],
        ['track' => 'Technical Studies', 'subject' => 'Marine & Fisheries Technology', 'content' => 'Aquatic ecosystems, vessel operations, fish processing', 'careers' => ['Marine Biologist', 'Fisheries Officer', 'Naval Engineer', 'Oceanographer', 'Port Manager']],
        ['track' => 'Technical Studies', 'subject' => 'Media Technology', 'content' => 'Audio-visual production, broadcasting technology, digital editing', 'careers' => ['Media Producer', 'Sound Engineer', 'Film Editor', 'Broadcasting Technician', 'Post-Production Specialist']],
    ],

    'socialTracks' => [
        [
            'track' => 'Language & Literature',
            'subjects' => 'Literature in English; Indigenous languages; Kiswahili / Sign language (KSL); Fasihi ya Kiswahili',
            'study' => 'Literary analysis, creative writing, oral traditions, cultural texts, narrative techniques.',
            'careers' => ['Journalist', 'Author', 'Editor', 'Publisher', 'Literary Agent', 'Copywriter', 'Content Creator', 'English/Kiswahili Teacher', 'Translator', 'Speechwriter'],
        ],
        [
            'track' => 'Language & Literature',
            'subjects' => 'Arabic, French, German, Mandarin Chinese',
            'study' => 'Grammar, conversation, cultural context, translation, international communication.',
            'careers' => ['Translator', 'Interpreter', 'Foreign Correspondent', 'Diplomat', 'Language Teacher', 'International Trade Officer', 'Tourism Guide'],
        ],
        [
            'track' => 'Humanities & Business studies',
            'subjects' => 'History and Citizenship; Geography',
            'study' => 'Historical events and processes, civic responsibility, geographical analysis, environmental issues, spatial thinking.',
            'careers' => ['Historian', 'Lawyer', 'Politician', 'Diplomat', 'Policy Analyst', 'Urban Planner', 'Environmental Manager', 'GIS Analyst', 'Tourism Manager', 'Museum Curator', 'Archivist'],
        ],
        [
            'track' => 'Humanities & Business studies',
            'subjects' => 'Business Studies',
            'study' => 'Entrepreneurship, accounting, marketing, finance, trade, economics, management.',
            'careers' => ['Accountant', 'Entrepreneur', 'Marketing Manager', 'Financial Analyst', 'Business Consultant'],
        ],
    ],

    'socialLinkage' => [
        ['track' => 'Languages and Literature', 'subject' => 'Literature in English', 'content' => 'Literary analysis, creativity, interpretation, writing and critical thinking', 'careers' => ['Author', 'Playwright', 'Editor', 'Literary Critic', 'Journalist', 'Teacher', 'Scriptwriter']],
        ['track' => 'Languages and Literature', 'subject' => 'Indigenous languages', 'content' => 'Translation, cultural preservation, oral communication, research and creative expression', 'careers' => ['Language Teacher', 'Translator', 'Cultural Researcher', 'Broadcaster', 'Community Development Officer', 'Author']],
        ['track' => 'Languages and Literature', 'subject' => 'Sign Language (SL)', 'content' => 'Visual communication, interpretation, inclusion and interpersonal communication', 'careers' => ['Sign-Language Interpreter', 'Special-Needs Teacher', 'Inclusion Officer', 'Community Worker', 'Communication Assistant']],
        ['track' => 'Languages and Literature', 'subject' => 'Fasihi ya Kiswahili', 'content' => 'Critical thinking, creativity, communication, literary analysis, cultural appreciation, public speaking, research, collaboration, problem-solving, and self-expression', 'careers' => ['Teaching', 'Journalism', 'Broadcasting', 'Creative Writing', 'Publishing', 'Translation and Interpretation', 'Public Relations', 'Theatre and Film', 'Law', 'Research', 'Civil Service', 'Tourism', 'Cultural Promotion']],
    ],

    'artsTracks' => [
        [
            'track' => 'Arts',
            'subjects' => 'Music and Dance, Theatre and Film, Fine Arts',
            'study' => 'Drawing, painting, sculpture, graphic design, music performance, composition, dance, drama, acting, film production, stage performance, costume and set design, digital and creative arts, appreciation of culture and creativity.',
            'careers' => ['Artist', 'Graphic Designer', 'Animator', 'Musician', 'Music Producer', 'Actor/Actress', 'Film Producer', 'Film Director', 'Theatre Artist', 'Choreographer', 'Interior Designer', 'Fashion Designer', 'Art Teacher', 'Music Teacher'],
        ],
        [
            'track' => 'Sports Science',
            'subjects' => 'Sports and Recreation',
            'study' => 'Physical fitness, leadership, sports management, exercise assessment, injury prevention, nutrition awareness.',
            'careers' => ['Professional Athlete', 'Coach', 'Fitness Trainer', 'Sports Manager', 'Recreation Officer', 'Physical Education Teacher', 'Sports Scientist', 'Sports Nutritionist'],
        ],
    ],

    'artsLinkage' => [
        ['track' => 'Arts', 'subject' => 'Music and Dance', 'content' => 'Singing, instrumental performance, composition, choreography, creativity, teamwork and stage presentation', 'careers' => ['Musician', 'Dancer', 'Choreographer', 'Music Producer', 'Music Teacher', 'Composer', 'Performing Artist']],
        ['track' => 'Arts', 'subject' => 'Theatre and Film', 'content' => 'Acting, scriptwriting, directing, storytelling, film production and public presentation', 'careers' => ['Actor', 'Film Director', 'Scriptwriter', 'Producer', 'Cinematographer', 'Theatre Manager', 'Television Presenter']],
        ['track' => 'Arts', 'subject' => 'Fine Arts', 'content' => 'Drawing, painting, sculpture, design, visual communication and creative expression', 'careers' => ['Visual Artist', 'Illustrator', 'Art Teacher', 'Sculptor', 'Animator', 'Graphic Designer', 'Curator']],
        ['track' => 'Sports Science', 'subject' => 'Sports and Recreation', 'content' => 'Physical fitness, teamwork, coaching, leadership, sports management and strategic thinking, exercise assessment, performance analysis, injury prevention, nutrition awareness and sports research', 'careers' => ['Professional Athlete', 'Coach', 'Fitness Trainer', 'Sports Manager', 'Recreation Officer', 'Physical Education Teacher', 'Sports Scientist', 'Sports Nutritionist', 'Physiotherapist', 'Sports Psychologist', 'Fitness Specialist', 'Sports Researcher']],
    ],

    'compulsory' => [
        ['subject' => 'English', 'content' => 'Communication, Writing, Critical Reading and Presentation', 'careers' => ['Journalism', 'Law', 'Teaching', 'Media', 'Public Relations and Diplomacy']],
        ['subject' => 'Kiswahili / Kenyan Sign Language (KSL)', 'content' => 'Communication, Interpretation, Cultural Awareness and Inclusion', 'careers' => ['Teaching', 'Broadcasting', 'Translation', 'Interpretation and Community Service']],
        ['subject' => 'Core Mathematics and Essential Mathematics', 'content' => 'Numerical Reasoning, Logical Thinking, Data Analysis and Problem-solving', 'careers' => ['Accounting', 'Engineering', 'Architecture', 'Economics', 'Actuarial Science', 'Statistics', 'Finance and Data Science']],
        ['subject' => 'Community Service Learning (CSL)', 'content' => 'Leadership, Teamwork, Citizenship, Problem-solving and Project Management', 'careers' => ['Social Work', 'Public Administration', 'Community Development', 'Project Management and Humanitarian Work']],
    ],

    'note' => 'KSL is for Learners with hearing impairment. Physical Education (PE), and Information Communication Technology (ICT) are offered to all learners to support skills development and well-being.',

    'assessment' => [
        ['dimension' => 'Ability and interests', 'description' => 'What learners can do well and what they enjoy, helping to reveal their strengths, motivation and areas of sustained engagement.'],
        ['dimension' => 'Aptitude', 'description' => "Learner's potential to learn and develop proficiency in a particular area with training and practice."],
        ['dimension' => 'Personality', 'description' => "Learner's characteristics, behaviors and attitudes influence how they interact, respond to situations and perform in different learning and career environments."],
        ['dimension' => 'Career aspirations', 'description' => "Learners' aspirations, values and ambitions, helping them align their educational, training and career choices with their desired future."],
        ['dimension' => 'Co-curricular activities', 'description' => 'Include sports, music, drama, clubs, leadership and community service that reveal learners’ talents, interests and competencies such as teamwork, creativity, leadership and resilience.'],
        ['dimension' => 'Opportunities', 'description' => 'Available chances and environments that enable learners to explore, develop and apply their abilities and interests through mentorship, training, competitions and practical experiences.'],
    ],
];

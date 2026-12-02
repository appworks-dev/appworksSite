<?php
/**
 * The grant projects, one entry each, in the order projects.html lists them
 * (chronological, oldest first). project.php renders /project/{slug} from this,
 * and sitemap.php lists the pages that are ready to be indexed.
 *
 * KEEP IN SYNC WITH projects.html. The cards there are hand-written HTML, not
 * generated from this file, because projects.html is a static page behind the
 * load balancer's HTML cache (see tools/build-nav.mjs for that story). When a
 * project's name, role, period, call or links change, change both.
 *
 * Fields
 *   name          short name, the card heading
 *   title         official project title, or null when there is none
 *   lead          one-sentence summary, the same text as the card
 *   role          AppWorks' role, worded as in the Partner Information Form (PIF)
 *   period        "2022–2024", or "Since 2026" while it runs
 *   funding, call, programme   as on the card
 *   reference     official project number, or null
 *   contribution  what AppWorks does on it, from the PIF; null if the PIF has none
 *   body          the long description, as a list of paragraphs (plain text).
 *                 null until the client supplies it. While it is null the page
 *                 is noindex and stays out of the sitemap: without it the page
 *                 mostly repeats the card, and thin near-duplicates are better
 *                 kept out of the index than in it.
 *   tags          the card's tags
 *   links         label => URL, shown as external links
 */

return [
    'mapapp' => [
        'name'         => 'MapApp',
        'title'        => 'MapApp Interactive Posters',
        'lead'         => 'Recognised as one of 13 most innovative projects in the 2022 acceleration programme, and now deployed in 450+ Serbian schools.',
        'role'         => 'Coordinator',
        'period'       => '2022–2024',
        'funding'      => 'The Innovation Fund of the Republic of Serbia',
        'call'         => 'Mini Grants Programme',
        'programme'    => 'Matching grants',
        'reference'    => null,
        'contribution' => 'We coordinated the project: QR-coded printed posters that connect to videos, quizzes, stories and other interactive material. Forty thematic posters are now in use in more than 450 schools across Serbia.',
        'body'         => null,
        'tags'         => ['QR-code micro-learning', 'Gamification', 'Mobile-first platforms'],
        'links'        => [
            'View Call'       => 'https://www.inovacionifond.rs/en/news/mapapp-knowledge-in-your-pocket',
            'Project Website' => 'https://www.mapapp.app/',
        ],
    ],

    'newlocal' => [
        'name'         => 'NEWLOCAL',
        'title'        => 'NEWLOCAL - New approaches for local media',
        'lead'         => 'Technical partner in a consortium of 10 local media organisations across Slovenia, Croatia, Serbia and Montenegro.',
        'role'         => 'Technical partner',
        'period'       => 'Since 2023',
        'funding'      => 'European Commission, EU',
        'call'         => 'NEWS - Journalism Partnerships',
        'programme'    => 'CREA',
        'reference'    => null,
        'contribution' => 'As technical partner we build cross-border publishing and collaboration tools for local media.',
        'body'         => null,
        'tags'         => ['Multi-platform CMS', 'Collaboration tools', 'Audience analytics'],
        'links'        => [
            'View Call'       => 'https://ec.europa.eu/info/funding-tenders/opportunities/portal/screen/opportunities/projects-details/43251814/101112491/CREA2027?order=DESC&pageNumber=1&pageSize=10&sortBy=es_SortDate&keywords=newlocal',
            'Project Website' => 'https://newlocal.mpanel.app/',
        ],
    ],

    'media-masters' => [
        'name'         => 'Media Masters',
        'title'        => 'Media Masters: Enhancing Media Literacy',
        'lead'         => 'A digital literacy and civic engagement platform.',
        'role'         => 'Partner',
        'period'       => '2024–2026',
        'funding'      => 'European Commission, EU',
        'call'         => "Citizens' engagement and participation",
        'programme'    => 'CERV',
        'reference'    => null,
        'contribution' => 'Our work covers digital media-literacy learning and civic-engagement activities.',
        'body'         => null,
        'tags'         => ['Media literacy tools', 'Democratic participation', 'Community engagement'],
        'links'        => [
            'View Call'       => 'https://ec.europa.eu/info/funding-tenders/opportunities/portal/screen/opportunities/projects-details/43251589/101148165/CERV?order=DESC&pageNumber=1&pageSize=10&sortBy=es_SortDate&keywords=Media%20Masters',
            'Project Website' => 'https://mediamasters.mpanel.app/',
        ],
    ],

    'precise-transcription' => [
        'name'         => 'Precise Transcription of Media Content in Serbian',
        'title'        => null,
        'lead'         => 'Advancing our Litteraworks AI platform, with €150,000+ in research funding.',
        'role'         => 'Coordinator',
        'period'       => '2024–2025',
        'funding'      => 'The Innovation Fund of the Republic of Serbia',
        'call'         => 'GovTech',
        'programme'    => 'GovTech',
        'reference'    => null,
        'contribution' => 'We coordinated the project: research and development of Serbian-language AI transcription for Litteraworks.',
        'body'         => null,
        'tags'         => ['Speech-to-text', 'NLP for Slavic languages', 'Semantic search'],
        'links'        => [
            'Project Website' => 'https://www.inovacionifond.rs/cir/program/govtech/finansirani/govtech-program#dropdown-menu',
        ],
    ],

    'upspace' => [
        'name'         => 'UpSpace',
        'title'        => 'UpSpace: Upcycling and Regeneration of urban Space for green skills',
        'lead'         => 'Upcycling and urban regeneration for green skills, partnering with 7 organisations across Europe.',
        'role'         => 'Beneficiary',
        'period'       => '2024–2027',
        'funding'      => 'European Commission, EU',
        'call'         => 'Cooperation partnerships in school education (KA220-SCH)',
        'programme'    => 'Erasmus+',
        'reference'    => '2024-1-IT02-KA220-SCH-000249480',
        'contribution' => 'We are responsible for the educational platform and the digital resources, and we coordinate dissemination.',
        'body'         => null,
        'tags'         => ['Interactive learning', 'Gamification', 'User-generated content'],
        'links'        => [
            'View Call'       => 'https://erasmus-plus.ec.europa.eu/projects/search/details/2024-1-IT02-KA220-SCH-000249480',
            'Project Website' => 'https://upspace.mpanel.app/en',
        ],
    ],

    'stairs' => [
        'name'         => 'Safeguard the Truth',
        'title'        => 'STAIRS - Safeguard the Truth: AI Solution for Whistleblower Reporting Support',
        'lead'         => 'An AI-assisted reporting system that helps whistleblowers report wrongdoing safely and understand the protections available to them.',
        'role'         => 'Technology partner',
        'period'       => 'Since 2025',
        'funding'      => 'European Commission, EU',
        'call'         => 'CERV-2024-CHAR-LITI',
        'programme'    => 'CERV',
        'reference'    => null,
        'contribution' => 'As technology partner we build the AI-assisted whistleblower reporting-support solution.',
        'body'         => null,
        'tags'         => ['AI & machine learning', 'Democratic participation'],
        'links'        => [
            'View Call'       => 'https://ec.europa.eu/info/funding-tenders/opportunities/portal/screen/opportunities/projects-details/43251589/101214785/CERV',
            'Project Website' => 'https://stairsproject.eu/',
        ],
    ],

    'digi-frame' => [
        'name'         => 'DIGI-FRAME',
        'title'        => 'DIGI-FRAME - AI-Powered Digital Skills Assessment Framework',
        'lead'         => 'An AI-powered framework and platform for assessing digital skills in lower secondary schools, built with 13 partners across six countries.',
        'role'         => 'Partner',
        'period'       => 'Since 2026',
        'funding'      => 'European Commission, EU',
        'call'         => 'Digital education: Assessment of digital skills and competences (ERASMUS-EDU-2025-PI-FORWARD-DIGITAL-SC)',
        'programme'    => 'Erasmus+',
        'reference'    => null,
        'contribution' => 'We work on AI-supported assessment of digital skills for schools.',
        'body'         => null,
        'tags'         => ['AI & machine learning', 'Interactive learning', 'Assessment tools'],
        'links'        => [
            'View Call'       => 'https://ec.europa.eu/info/funding-tenders/opportunities/portal/screen/opportunities/projects-details/43353764/101259579/ERASMUS2027',
            'Project Website' => 'https://www.digiframe.eu/',
        ],
    ],

    'romarights' => [
        'name'         => 'RomaRights',
        'title'        => 'RomaRights – Roma Rights in Action',
        'lead'         => 'A multilingual AI assistant that helps Roma individuals and organisations report discrimination, generate complaint forms adapted to national law, and reach the equality bodies that can act on them. Developed with partners in six countries and released as open source.',
        'role'         => 'Beneficiary',
        'period'       => 'Since 2026',
        'funding'      => 'European Commission, EU',
        // Supplied marked "confirm" and never confirmed; see the note on the card.
        'call'         => 'Fighting against discrimination and racism, xenophobia and other forms of intolerance (CERV-2025-EQUAL-RACI-DISC)',
        'programme'    => 'CERV',
        'reference'    => null,
        'contribution' => 'We build the multilingual AI assistant for discrimination reporting and access to equality bodies.',
        'body'         => null,
        'tags'         => ['AI & machine learning', 'Incident reporting', 'Open-source'],
        'links'        => [
            'View Call' => 'https://ec.europa.eu/info/funding-tenders/opportunities/portal/screen/opportunities/projects-details/43251589/101305905',
        ],
    ],

    'safe-age' => [
        'name'         => 'SAFE.age',
        'title'        => 'Self-protection, Awareness and Empowerment for Senior Adults against AI frauds',
        'lead'         => 'Technical partner in a consortium of six European organisations developing accessible educational resources and AI awareness videos to help older adults recognise, prevent and respond to AI-enabled fraud.',
        'role'         => 'Technical partner',
        'period'       => 'Since 2026',
        'funding'      => 'European Commission, EU',
        'call'         => 'Cooperation partnerships in adult education (KA220-ADU)',
        'programme'    => 'Erasmus+',
        'reference'    => '2026-1-PL01-KA220-ADU-000464955',
        // Not in the 2026 PIF, which predates the project.
        'contribution' => null,
        'body'         => null,
        'tags'         => ['AI fraud prevention', 'Digital safety', 'Adult education'],
        'links'        => [
            'View Call' => 'https://erasmus-plus.ec.europa.eu/sites/default/files/2025-11/Call%202026%20Cooperation%20partnerships%20in%20adult%20education%20%28KA220-ADU%29_watermark.pdf',
        ],
    ],
];

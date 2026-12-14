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
 * The long-form content (overview to consortium) came from the client's
 * "Detalji" document (December 2026), which was compiled from the partners'
 * own project pages and rewritten.
 *
 * Fields
 *   name          short name, the card heading
 *   title         official project title, or null when there is none
 *   lead          one-sentence summary, the same text as the card
 *   role          Appworks' role. "Technology provider" where Appworks works for
 *                 the consortium without being one of its listed members
 *                 (NEWLOCAL, Media Masters, STAIRS): the partners' public lists
 *                 do not name us there, so "Partner" would not check out.
 *   period        short form for the card and the hero: "2022–2024", or
 *                 "Since 2025" while the end date is unknown
 *   dates         exact dates for "At a glance", or null to show only period
 *   funding, call, programme   as on the card (funding may name the agency)
 *   reference     official project number, or null
 *   ref_label     what to call it: "Project number" (default) or "Reference"
 *   contribution  what Appworks does on it, in our own words; null if unknown
 *   overview      the long description, a list of paragraphs (plain text).
 *                 While it is empty the page is noindex and stays out of the
 *                 sitemap: without it the page mostly repeats the card.
 *   deliverables  list; deliverables_intro is an optional sentence above it
 *   objectives    list
 *   audience      who it is for: a string, or a list
 *   figures       list of [value, label] pairs, shown as stat tiles
 *   figures_are_targets  true when the figures are planned, not achieved
 *   consortium    list of [organisation, country, note|null]
 *   consortium_note  sentence under the list (used where we are not a member)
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
        'dates'        => null,
        'funding'      => 'The Innovation Fund of the Republic of Serbia',
        'call'         => 'Mini Grants Programme',
        'programme'    => 'Matching grants',
        'reference'    => null,
        'contribution' => 'We coordinated the project and built the whole product: QR-coded printed posters that connect to videos, quizzes, stories and other interactive material, and the MapApp app behind them. Forty thematic posters are now in use in more than 450 schools across Serbia.',
        'overview'     => [
            'MapApp turns the classic classroom wall poster into a gateway to digital learning. Each poster carries QR codes; scanning one with a phone or tablet opens related videos, short texts and quizzes in the MapApp app. Scanning the code next to Mars on a Solar System poster, for example, opens content about Mars.',
            'The first scan unlocks the whole poster, and its content stays in the app’s Topics menu. New content is added every few weeks.',
        ],
        'deliverables_intro' => null,
        'deliverables' => [
            'The MapApp mobile app for iOS and Android, with content managed centrally and refreshed regularly.',
            'A production line of interactive posters on school topics.',
            'With Yettel: a poster on safe internet use, covering personal data protection, recognising online threats and whom to contact when something goes wrong.',
        ],
        'objectives'   => [
            'Make classroom learning more engaging by meeting students on the devices they already use.',
            'Deliver knowledge in micro-lessons of 2 to 20 minutes.',
            'Teach digital literacy and safe internet use at scale, across the Serbian school network.',
        ],
        'audience'     => 'Primary and secondary school students and their teachers, as well as waiting rooms and workplaces.',
        'figures'      => [
            ['13 of 250+', 'applications selected in the Innovation Fund’s 2022 programme'],
            ['450+', 'Serbian schools using MapApp posters, in every county'],
            ['300 + 150', 'primary and secondary schools reached with Yettel'],
        ],
        'figures_are_targets' => false,
        'consortium'   => [
            ['Appworks', 'Serbia', 'coordinator and developer'],
            ['Yettel Serbia', 'Serbia', 'distribution partner'],
        ],
        'consortium_note' => null,
        'tags'         => ['QR-code micro-learning', 'Gamification', 'Mobile-first platforms'],
        'links'        => [
            'View Call'               => 'https://www.inovacionifond.rs/en/news/mapapp-knowledge-in-your-pocket',
            'Project Website'         => 'https://www.mapapp.app/',
            'Yettel announcement'     => 'https://www.yettel.rs/en/about-yettel/about-us/corporate-responsibility/news/mapapp-education-on-digital-literacy-in-a-fun-way/',
            'MapApp on the App Store' => 'https://apps.apple.com/us/app/id1597945399',
        ],
    ],

    'newlocal' => [
        'name'         => 'NEWLOCAL',
        'title'        => 'NEWLOCAL - New approaches for local media',
        'lead'         => 'Ten branded mobile apps, on one shared framework, for local media outlets across Slovenia, Croatia, Serbia and Montenegro.',
        'role'         => 'Technology provider',
        'period'       => '2023–2025',
        'dates'        => '1 June 2023 – 31 May 2025 (24 months)',
        'funding'      => 'European Commission, EU (EACEA)',
        'call'         => 'NEWS - Journalism Partnerships (CREA-CROSS-2022-JOURPART)',
        'programme'    => 'Creative Europe',
        'reference'    => '101112491',
        'contribution' => 'We developed the ten branded mobile apps on a shared iOS and Android framework, integrated with each outlet’s CMS: push notifications, personalised feeds, polls, quizzes, gamification and tools for user-generated content.',
        'overview'     => [
            'NEWLOCAL helped ten local media companies from Slovenia, Croatia, Serbia and Montenegro compete in a digital market dominated by large platforms.',
            'Each outlet received its own branded mobile app, built on one shared framework, with tools that turn passive readers into an engaged community. The project also opened new revenue paths through advertising and reader contributions.',
        ],
        'deliverables_intro' => null,
        'deliverables' => [
            'Ten mobile apps on a shared iOS and Android framework, integrated with each outlet’s CMS.',
            'Push notifications, personalised feeds, polls, quizzes, gamification and user-generated content tools.',
            'A best-practice guidebook, updated three times during the project.',
            'Two online workshops, staff exchanges and two conferences, recorded on the project’s YouTube channel.',
        ],
        'objectives'   => [
            'Give every partner outlet a branded mobile app for iOS and Android.',
            'Increase audience interaction through polls, quizzes and gamification.',
            'Encourage user-generated content and personalise content based on reader behaviour.',
            'Open new advertising and reader-revenue streams for local media.',
        ],
        'audience'     => 'Local newsrooms and their audiences in four countries of the region.',
        'figures'      => [
            ['10', 'local media outlets, each with its own app'],
            ['4', 'countries: Slovenia, Croatia, Serbia and Montenegro'],
            ['24', 'months, June 2023 to May 2025'],
        ],
        'figures_are_targets' => false,
        'consortium'   => [
            ['Varaždinske vijesti d.d.', 'Croatia', 'coordinator'],
            ['Sjeverni pol d.o.o.', 'Croatia', null],
            ['RI PORTAL j.d.o.o.', 'Croatia', null],
            ['Pro Media d.o.o.', 'Croatia', null],
            ['Tim za razvoj i integracije', 'Serbia', null],
            ['Radio Magnum-18 d.o.o.', 'Serbia', null],
            ['Boom93 d.o.o.', 'Serbia', null],
            ['NT&RC d.o.o.', 'Slovenia', null],
            ['Radio Tednik Ptuj d.o.o.', 'Slovenia', null],
            ['Digital Media Factory d.o.o.', 'Montenegro', null],
        ],
        'consortium_note' => 'The apps were developed by Appworks as the consortium’s technology provider.',
        'tags'         => ['Mobile apps', 'Audience engagement', 'Gamification'],
        'links'        => [
            'View Call'       => 'https://ec.europa.eu/info/funding-tenders/opportunities/portal/screen/opportunities/projects-details/43251814/101112491/CREA2027?order=DESC&pageNumber=1&pageSize=10&sortBy=es_SortDate&keywords=newlocal',
            'Project Website' => 'https://newlocal.mpanel.app/',
            'White paper'     => 'https://newlocal.mpanel.app/storage/files/documents/wp4-deliverable-46-white-paper.pdf',
        ],
    ],

    'media-masters' => [
        'name'         => 'Media Masters',
        'title'        => 'Media Masters: Enhancing Media Literacy',
        'lead'         => 'A digital literacy and civic engagement platform.',
        'role'         => 'Technology provider',
        'period'       => '2024–2026',
        'dates'        => '1 July 2024 – 1 July 2026',
        'funding'      => 'European Commission, EU (EACEA)',
        'call'         => "Citizens' engagement and participation (CERV-2023-CITIZENS-CIV)",
        'programme'    => 'CERV',
        'reference'    => '101148165',
        'contribution' => 'We built the digital side of the project: the Media Masters mobile app and the project website.',
        'overview'     => [
            'Media Masters strengthens media literacy and civic engagement in nine EU countries.',
            'At its heart is a multilingual board game with a companion mobile app: players work through realistic media scenarios, including false and misleading news, and learn to judge what they read. The app adds interactive challenges, real-time feedback and progress tracking.',
        ],
        'deliverables_intro' => null,
        'deliverables' => [
            'The Media Masters board game.',
            'The Media Masters mobile app and the project website.',
            '13 interactive workshops on telling authentic from manipulated media.',
            '13 conferences on the impact of fake news on European democracies.',
            '2 teacher-training workshops on digital literacy in the classroom.',
            '14 hands-on workshops for children, teens and young adults using the game.',
            'A summit in Brussels to share practice and shape a common European approach.',
        ],
        'objectives'   => [
            'Counter disinformation and promote media literacy in democratic debate.',
            'Engage citizens and communities in discussing the future of Europe.',
            'Strengthen the democratic participation of young and older people, women, mobile EU citizens and people with disabilities.',
            'Give children, teenagers and young adults a hands-on understanding of media literacy and EU policymaking.',
        ],
        'audience'     => 'Primary and secondary school students, university students, teachers, school administrators and journalists.',
        'figures'      => [
            ['15,000', 'children'],
            ['12,000', 'students'],
            ['5,000', 'future education professionals'],
            ['900', 'educators'],
            ['500', 'school administrators'],
        ],
        'figures_are_targets' => true,
        'consortium'   => [
            ['Pistes Solidaires', 'France', 'coordinator'],
            ['Politistiko Idryma 1948', 'Cyprus', null],
            ['Innovation Hive', 'Greece', null],
            ['Explora – Museo dei Bambini', 'Italy', null],
            ['Instituto Ikigai', 'Spain', null],
            ['CESIE ETS', 'Italy', null],
            ['Voxeurop SCE', 'France', null],
            ['Faculty of Journalism and Mass Communication, Sofia University', 'Bulgaria', null],
            ['University of Maribor', 'Slovenia', null],
            ['YOUNET APS', 'Italy', null],
            ['Casoris', 'Slovenia', null],
            ['Makerspace Varaždin', 'Croatia', null],
        ],
        'consortium_note' => 'Appworks works on the project as the consortium’s technology provider.',
        'tags'         => ['Media literacy tools', 'Democratic participation', 'Community engagement'],
        'links'        => [
            'View Call'          => 'https://ec.europa.eu/info/funding-tenders/opportunities/portal/screen/opportunities/projects-details/43251589/101148165/CERV?order=DESC&pageNumber=1&pageSize=10&sortBy=es_SortDate&keywords=Media%20Masters',
            'Project Website'    => 'https://mediamasters.mpanel.app/',
            'CESIE project page' => 'https://cesie.org/en/project/medmas/',
        ],
    ],

    'precise-transcription' => [
        'name'         => 'Precise Transcription of Media Content in Serbian',
        'title'        => null,
        'lead'         => 'Advancing our Litteraworks AI platform for Serbian speech, with Radio Television of Serbia as the public partner.',
        'role'         => 'Coordinator (solution provider)',
        'period'       => '2024–2025',
        'dates'        => null,
        'funding'      => 'The Innovation Fund of the Republic of Serbia',
        'call'         => 'GovTech',
        'programme'    => 'GovTech',
        'reference'    => null,
        'contribution' => 'We coordinated the project and built the solution: research and development of Serbian-language AI transcription for Litteraworks.',
        'overview'     => [
            'Radio Television of Serbia (RTS) brought a public-sector challenge to the Innovation Fund’s GovTech programme: a reliable system for automatic speech recognition in Serbian.',
            'Appworks answered with a solution built on its Litteraworks AI transcription platform. The result is a tool for precise transcription of Serbian speech, tuned to the needs of RTS media production.',
        ],
        'deliverables_intro' => null,
        'deliverables' => [
            'A Serbian speech-to-text tool optimised for RTS production.',
            'Litteraworks as a three-part system: web platform, mobile app and Chrome extension, turning audio and video into searchable text within minutes.',
        ],
        'objectives'   => [
            'Improve and adapt the existing Litteraworks platform for public-broadcaster workflows.',
            'Train the AI model on extensive Serbian-language datasets.',
            'Raise recognition accuracy for local expressions, names, accents and dialects.',
        ],
        'audience'     => 'Editors, journalists and archivists at RTS.',
        'figures'      => [
            ['RSD 9.8M', 'total project value (RSD 9,824,204)'],
            ['RSD 6.8M', 'Innovation Fund contribution (RSD 6,829,204)'],
        ],
        'figures_are_targets' => false,
        'consortium'   => [
            ['Radio Television of Serbia', 'Serbia', 'challenge owner, public partner'],
            ['Appworks', 'Serbia', 'solution provider'],
        ],
        'consortium_note' => null,
        'tags'         => ['Speech-to-text', 'NLP for Slavic languages', 'Semantic search'],
        'links'        => [
            'Innovation Fund: funded GovTech projects' => 'https://www.inovacionifond.rs/en/programs/govtech/funded/govtech-program',
            'Litteraworks'                             => 'https://litteraworks.com/',
        ],
    ],

    'upspace' => [
        'name'         => 'UpSpace',
        'title'        => 'UpSpace: Upcycling and Regeneration of urban Space for green skills',
        'lead'         => 'Upcycling and urban regeneration for green skills, partnering with 7 organisations across Europe.',
        'role'         => 'Beneficiary',
        'period'       => '2024–2027',
        // The partners disagree on the end month (March or June 2027), so the
        // page shows years only until that is settled.
        'dates'        => null,
        'funding'      => 'European Commission, EU (Erasmus+ National Agency INDIRE, Italy)',
        'call'         => 'Cooperation partnerships in school education (KA220-SCH)',
        'programme'    => 'Erasmus+',
        'reference'    => '2024-1-IT02-KA220-SCH-000249480',
        'ref_label'    => 'Reference',
        'contribution' => 'We are responsible for the educational platform and the digital resources, and we coordinate dissemination.',
        'overview'     => [
            'UpSpace brings sustainability education into secondary schools through creative, hands-on work. Students and teachers learn upcycling, circular-economy principles and the regeneration of school and urban spaces, and then put them into practice.',
            'The project helps teachers bring environmental topics into every subject, and helps young people become active agents of change in their communities.',
        ],
        'deliverables_intro' => null,
        'deliverables' => [
            'Two training courses on sustainable development and efficient resource use: an online course for teachers and a blended course for students aged 12–16, with a certificate of attendance on the UpSpace e-learning platform.',
            'Upcycling Workshops and Urban Regeneration Labs, led by trained teachers with experts.',
            'An EU contest on urban regeneration.',
            'Consultations with policy-makers on including sustainable development in curricula.',
            'Published resources: a best-practice collection, online curricula, an Upcycling Workshop booklet, Urban Regeneration Lab guidelines, a cross-country study of EU sustainable-development policies, a consultation synopsis and policy recommendations.',
            'A transnational awareness campaign, newsletters, local events and an international conference.',
        ],
        'objectives'   => [
            'Train students and teachers in sustainable management and efficient use of natural resources, and raise awareness of sustainable consumption.',
            'Build green skills and key competences in upcycling and urban regeneration.',
            'Mainstream sustainable development in secondary-school curricula, supported by policy cooperation.',
            'Raise awareness of environmental issues and climate change at local, national and European level.',
        ],
        'audience'     => 'Students aged 12–16, lower and upper secondary teachers, policy-makers, experts and stakeholders.',
        'figures'      => [
            ['160', 'students in the blended course'],
            ['48', 'teachers in the online course'],
            ['60', 'policy-makers consulted'],
            ['80', 'experts and stakeholders at targeted events'],
        ],
        'figures_are_targets' => true,
        'consortium'   => [
            ['CESIE ETS', 'Italy', 'coordinator'],
            ['Appworks d.o.o. Beograd', 'Serbia', null],
            ['Stimmuli for Social Change', 'Greece', null],
            ['Blended Learning Institutions Cooperative (Blinc)', 'Germany', null],
            ['IIS “Duca Abruzzi-Einaudi-Pareto”', 'Italy', null],
            ['Primary school “Mihailo Petrović Alas”', 'Serbia', null],
            ['5th General Lyceum of Thessaloniki', 'Greece', null],
            ['Förderverein RUZ Reinhausen e.V.', 'Germany', null],
        ],
        'consortium_note' => null,
        'tags'         => ['Interactive learning', 'Gamification', 'User-generated content'],
        'links'        => [
            'View Call'          => 'https://erasmus-plus.ec.europa.eu/projects/search/details/2024-1-IT02-KA220-SCH-000249480',
            'Project Website'    => 'https://upspace.mpanel.app/en',
            'CESIE project page' => 'https://cesie.org/en/project/upspace/',
            'Student course'     => 'https://cesie.org/en/resources/upspace-online-course-students-sustainable-development/',
        ],
    ],

    'stairs' => [
        'name'         => 'Safeguard the Truth',
        'title'        => 'STAIRS - Safeguard the Truth: AI Solution for Whistleblower Reporting Support',
        'lead'         => 'An AI-assisted reporting system that helps whistleblowers report wrongdoing safely and understand the protections available to them.',
        'role'         => 'Technology provider',
        'period'       => 'Since 2025',
        'dates'        => null,
        'funding'      => 'European Commission, EU',
        'call'         => 'CERV-2024-CHAR-LITI',
        'programme'    => 'CERV',
        'reference'    => '101214785',
        'contribution' => 'We build the STAIRS Whistleblowing Assistant, the AI chatbot at the centre of the project.',
        'overview'     => [
            'STAIRS (Safeguard the Truth – AI Solution for Whistleblower Reporting Support) helps people who expose wrongdoing, corruption and threats to the public interest do so safely.',
            'Five partners from across Europe combine an AI reporting assistant, capacity building and cross-border cooperation, grounded in the EU Whistleblower Directive (2019/1937). The STAIRS Whistleblowing Assistant is now live and released as open source.',
        ],
        'deliverables_intro' => 'The STAIRS Whistleblowing Assistant, an AI chatbot that offers:',
        'deliverables' => [
            'up-to-date legal information on EU and national whistleblower protection',
            'personal guidance based on the user’s situation',
            '24/7 availability',
            'referrals to mental-health support',
            'guaranteed anonymity',
            'guidelines and links to the right authorities and contacts',
        ],
        'deliverables_outro' => 'Alongside the tool: stakeholder forums, capacity-building workshops for civil society organisations, and dissemination across the partner countries.',
        'objectives'   => [
            'Build capacity to apply the Whistleblower Directive through the AI assistant and public information.',
            'Protect fundamental rights by working with around 60 civil society organisations and giving them tools and direct support.',
            'Train civil society organisations and connect them with institutions, associations and companies.',
            'Raise awareness among the public and potential whistleblowers through forums and campaigns.',
            'Create a safe environment for reporting breaches of EU law.',
            'Collect data on whistleblower reports through the assistant, in strict compliance with the GDPR.',
        ],
        'audience'     => 'Whistleblowers and potential whistleblowers, civil society organisations, the general public, and the public institutions and private companies that run reporting channels.',
        'figures'      => [
            ['5', 'partners in 5 countries'],
            ['~60', 'civil society organisations engaged'],
            ['24/7', 'availability of the assistant'],
        ],
        'figures_are_targets' => false,
        'consortium'   => [
            ['Center for the Study of Democracy (CSD)', 'Bulgaria', null],
            ['Eurocrime Research, Training and Consulting S.r.l.', 'Italy', null],
            ['4459 Innovations OÜ', 'Estonia', null],
            ['Blueprint for Free Speech e.V.', 'Germany', null],
            ['Center for Social Innovation (CSI)', 'Cyprus', null],
        ],
        'consortium_note' => 'Appworks works on the project as the consortium’s technology provider.',
        'tags'         => ['AI & machine learning', 'Democratic participation'],
        'links'        => [
            'View Call'              => 'https://ec.europa.eu/info/funding-tenders/opportunities/portal/screen/opportunities/projects-details/43251589/101214785/CERV',
            'Project Website'        => 'https://stairsproject.eu/',
            'EuroCrime project page' => 'https://eurocrime.eu/project/stairs/',
        ],
    ],

    'digi-frame' => [
        'name'         => 'DIGI-FRAME',
        'title'        => 'DIGI-FRAME - AI-Powered Digital Skills Assessment Framework',
        'lead'         => 'An AI-powered framework and platform for assessing digital skills in lower secondary schools, built with 13 partners across six countries.',
        'role'         => 'Partner',
        'period'       => '2026–2029',
        'dates'        => '2026 – 30 April 2029 (36 months)',
        'funding'      => 'European Commission, EU (EACEA)',
        'call'         => 'Digital education: Assessment of digital skills and competences (ERASMUS-EDU-2025-PI-FORWARD-DIGITAL-SC)',
        'programme'    => 'Erasmus+',
        'reference'    => '101259579',
        'contribution' => 'We work on AI-supported assessment of digital skills for schools.',
        'overview'     => [
            'Young people grow up surrounded by technology, yet schools still lack practical tools to assess how critically and creatively students use it.',
            'DIGI-FRAME closes that gap with an ethical, AI-driven framework and platform for assessing the digital skills of lower secondary students, aligned with the European DigComp framework. It is co-created with the people it serves: teachers, students, school leaders, EdTech experts, researchers and policy-makers. The project kicked off in Palermo on 10–11 June 2026.',
        ],
        'deliverables_intro' => null,
        'deliverables' => [
            'A comparative analysis of digital skills and assessment approaches in six countries, with strategic recommendations.',
            'The AI-based assessment framework, from draft to optimised version.',
            'The AI-based assessment platform, from prototype to optimised version.',
            '15 co-creation workshops with teachers, students and EdTech experts.',
            'School pilots in five countries, and an international training event for educators.',
            'An impact assessment, policy recommendations and a sustainability and transferability plan.',
        ],
        'objectives'   => [
            'Develop an AI-powered digital skills assessment framework and embed it in lower secondary curricula.',
            'Map existing assessment frameworks and good practices across the EU.',
            'Co-design ethical AI assessment systems with teachers and students.',
            'Pilot and finalise the framework and platform in schools.',
            'Maximise impact on target groups and policy-makers, and mainstream the results.',
        ],
        'audience'     => 'Lower secondary teachers and students, school leaders and staff, EdTech experts, researchers and policy-makers.',
        'figures'      => [
            ['13', 'partners in 6 countries'],
            ['15', 'co-creation workshops'],
            ['~50', 'teachers in school pilots'],
            ['~250', 'students in school pilots, in 5 countries'],
        ],
        'figures_are_targets' => true,
        'consortium'   => [
            ['CESIE ETS', 'Italy', 'coordinator'],
            ['I.C. Cassarà-Guida', 'Italy', null],
            ['Headway A.E.', 'Greece', null],
            ['Directorate of Secondary Education of East Thessaloniki', 'Greece', null],
            ['ReadLab', 'Greece', null],
            ['INCOMA', 'Spain', null],
            ['Colegio San Francisco de Paula', 'Spain', null],
            ['CARDET', 'Cyprus', null],
            ['GrantXpert Consulting', 'Cyprus', null],
            ['The Junior and Senior School', 'Cyprus', null],
            ['Appworks d.o.o.', 'Serbia', null],
            ['Primary School “Nada Popović”', 'Serbia', null],
            ['Transilvania University of Brașov', 'Romania', null],
        ],
        'consortium_note' => null,
        'tags'         => ['AI & machine learning', 'Interactive learning', 'Assessment tools'],
        'links'        => [
            'View Call'            => 'https://ec.europa.eu/info/funding-tenders/opportunities/portal/screen/opportunities/projects-details/43353764/101259579/ERASMUS2027',
            'Project Website'      => 'https://www.digiframe.eu/',
            'CARDET kick-off news' => 'https://cardet.org/project-news/digi-frame-kicked-off-in-palermo-assessing-students-digital-skills-with-ai/',
        ],
    ],

    'romarights' => [
        'name'         => 'RomaRights',
        'title'        => 'RomaRights – Roma Rights in Action',
        'lead'         => 'A multilingual AI assistant that helps Roma individuals and organisations report discrimination, generate complaint forms adapted to national law, and reach the equality bodies that can act on them. Developed with partners in six countries and released as open source.',
        'role'         => 'Beneficiary',
        'period'       => '2026–2028',
        'dates'        => '1 July 2026 – 30 June 2028 (24 months)',
        'funding'      => 'European Commission, EU',
        'call'         => 'Fighting against discrimination and racism, xenophobia and other forms of intolerance (CERV-2025-EQUAL-RACI-DISC)',
        'programme'    => 'CERV',
        'reference'    => '101305905',
        'contribution' => 'We build the multilingual AI assistant for discrimination reporting and access to equality bodies.',
        'overview'     => [
            'RomaRights tackles antigypsyism across Europe by combining artificial intelligence, community empowerment and advocacy.',
            'Its centrepiece is a multilingual AI assistant that helps Roma individuals and organisations report discrimination, generate complaint forms adapted to each country’s legal framework, and connect with equality bodies and civil society for follow-up. The assistant will be released as open source. The project kicked off in Berlin in September 2026.',
        ],
        'deliverables_intro' => null,
        'deliverables' => [
            'The RomaRights AI assistant, open source and multilingual.',
            'A Roma Discrimination Monitoring Report.',
            'Ten policy recommendations.',
            'Open-access training materials.',
            'National focus groups, public panels and training workshops in the partner countries.',
            'Memoranda of cooperation with civil society organisations.',
        ],
        'objectives'   => [
            'Turn awareness of rights into reporting and redress through a multilingual digital tool.',
            'Build digital and advocacy capacity in Roma communities and the organisations that support them.',
            'Bring anonymised discrimination data together in a monitoring framework aligned with EU standards.',
            'Deliver evidence-based policy recommendations to national and European institutions.',
        ],
        'audience'     => 'Roma individuals and communities, Roma-led and Roma-supporting organisations, equality bodies, and national and European policy-makers.',
        'figures'      => [
            ['50+', 'civil society organisations in cooperation agreements'],
            ['5', 'national focus groups of 10 participants each'],
            ['5', 'public panels of 30 participants each'],
            ['5', 'national training workshops of 20 participants each'],
        ],
        'figures_are_targets' => true,
        'consortium'   => [
            ['AMARO DROM e.V.', 'Germany', 'coordinator'],
            ['Asociația Nevo Parudimos', 'Romania', null],
            ['Appworks d.o.o.', 'Serbia', null],
            ['Centro per lo Sviluppo Creativo Danilo Dolci', 'Italy', null],
            ['Asociación PILCROW', 'Spain', null],
            ['Romské advokácne a výskumné stredisko', 'Slovakia', null],
        ],
        'consortium_note' => null,
        'tags'         => ['AI & machine learning', 'Incident reporting', 'Open-source'],
        'links'        => [
            'View Call'            => 'https://ec.europa.eu/info/funding-tenders/opportunities/portal/screen/opportunities/projects-details/43251589/101305905',
            'PILCROW project page' => 'https://www.pilcrow.es/projects/romarights/',
        ],
    ],

    'safe-age' => [
        'name'         => 'SAFE.age',
        'title'        => 'Self-protection, Awareness and Empowerment for Senior Adults against AI frauds',
        'lead'         => 'Technical partner in a consortium of six European organisations developing accessible educational resources and AI awareness videos to help older adults recognise, prevent and respond to AI-enabled fraud.',
        'role'         => 'Technical partner',
        'period'       => '2026–2028',
        'dates'        => '1 October 2026 – 30 September 2028 (24 months)',
        'funding'      => 'European Commission, EU (Erasmus+ National Agency FRSE, Poland)',
        'call'         => 'Cooperation partnerships in adult education (KA220-ADU)',
        'programme'    => 'Erasmus+',
        'reference'    => '2026-1-PL01-KA220-ADU-000464955',
        'ref_label'    => 'Reference',
        // Not in the 2026 PIF, which predates the project. Waiting for the
        // client to say what our technical work on it is.
        'contribution' => null,
        'overview'     => [
            'AI has given fraudsters new tools: cloned voices, deepfake recordings and advanced phishing, often aimed at older people.',
            'SAFE.age helps adults aged 65+ recognise, prevent and respond to AI-enabled fraud. Six European organisations produce accessible learning resources and AI awareness videos, and train adult educators and seniors who then pass the knowledge on to their peers.',
        ],
        'deliverables_intro' => null,
        'deliverables' => [
            'A security guide and knowledge base on AI fraud for seniors and trainers.',
            'A practical toolkit for support and response.',
            'An educational package: presentations, a collection of scenarios and AI awareness videos.',
            'Trained adult educators, and a group of seniors who train other seniors.',
            'A project website and open educational resources (OER).',
        ],
        'objectives'   => [
            'Build digital resilience, critical thinking and confidence among seniors aged 65+.',
            'Develop accessible materials for seniors, including a safe-response guide and educational videos.',
            'Strengthen the skills of adult educators through a train-the-trainer model.',
            'Support prevention, fraud detection and recovery after fraud, covering both practical and emotional needs.',
        ],
        'audience'     => [
            'Seniors aged 65+, especially those at risk of digital exclusion, with little knowledge of AI, living alone, or using online banking and messaging.',
            'Adult educators and trainers.',
            'Staff of senior clubs and community animators.',
            'Carers and local organisations working with older people.',
        ],
        'figures'      => [
            ['€250,000', 'EU grant for the project'],
            ['6', 'partners in 6 countries'],
            ['12–18', 'senior community ambassadors'],
            ['260+', 'participants at 6 local events'],
        ],
        'figures_are_targets' => true,
        'consortium'   => [
            ['SYSCO POLSKA Sp. z o.o.', 'Poland', 'coordinator'],
            ['E-SENIORS: Initiation des seniors aux NTIC', 'France', null],
            ['Appworks d.o.o. Beograd', 'Serbia', null],
            ['Geleceğe Doğru Adım Derneği', 'Türkiye', null],
            ['The Hive P.C.', 'Greece', null],
            ['Pnevma LLC', 'Bulgaria', null],
        ],
        'consortium_note' => null,
        'tags'         => ['AI fraud prevention', 'Digital safety', 'Adult education'],
        'links'        => [
            'View Call'                 => 'https://erasmus-plus.ec.europa.eu/sites/default/files/2025-11/Call%202026%20Cooperation%20partnerships%20in%20adult%20education%20%28KA220-ADU%29_watermark.pdf',
            'Sysco Polska project page' => 'https://syscopolska.pl/2026/10/08/projekt-safe-age/',
        ],
    ],
];

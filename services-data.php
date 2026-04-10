<?php
$services = [
    'talk-to-astrologer' => [
        'title' => 'Talk to Astrologer',
        'icon' => 'fas fa-comments',
        'short_desc' => 'One-to-one astrology consultation for personal guidance and life-related concerns.',
        'full_desc' => 'Connect with Acharya Rajeev Kaushik for a personalized, one-on-one session. Whether you are facing uncertainty, seeking clarity, or need deep insights into your birth chart, this service provides a direct line to expert wisdom. With over 25 years of experience, Rajeev Ji listens with empathy and provides practical, honest solutions based on Vedic Astrology.',
        'image' => 'assets/images/service_img1.jpg',
        'features' => [
            'Deep analysis of planetary positions.',
            'Direct conversation with Acharya Rajeev Kaushik.',
            'Simple and effective Vedic remedies.',
            '100% Confidential and personalized.',
            'Clarity on immediate life concerns.'
        ],
        'pricing' => [
            [
                'name' => 'Quick Consultation',
                'price' => '1100',
                'duration' => '15-20 Min',
                'features' => ['1 Specific Question', 'Voice Call', 'Basic Remedies', 'Digital Chart Share'],
                'popular' => false
            ],
            [
                'name' => 'Detailed Discussion',
                'price' => '2100',
                'duration' => '40-45 Min',
                'features' => ['Multiple Questions', 'In-depth Analysis', 'Comprehensive Remedies', 'Life-path Guidance'],
                'popular' => true
            ]
        ],
        'faqs' => [
            ['q' => 'What details are required?', 'a' => 'You need to provide your exact date, time, and place of birth.'],
            ['q' => 'Can I ask about any topic?', 'a' => 'Yes, you can discuss career, health, marriage, finances, or any personal matter.']
        ]
    ],
    'marriage-problem' => [
        'title' => 'Marriage Problem Solution',
        'icon' => 'fas fa-heart',
        'short_desc' => 'Consultation for delays in marriage, marital conflicts, and relationship harmony.',
        'full_desc' => 'Marriage is a sacred union, but planetary alignments can sometimes cause delays or friction. Acharya Rajeev Kaushik specializes in identifying the root causes of marital issuesâ€”be it Manglik Dosha, planetary transits, or Koota mismatchesâ€”and offers spiritual remedies to restore peace and harmony in your married life.',
        'image' => 'assets/images/blog_single2.jpg',
        'features' => [
            'Analysis of 7th house and Venus/Jupiter.',
            'Identification of Marriage Doshas.',
            'Remedies for late marriage.',
            'Conflict resolution through astrology.',
            'Pre and post-marital guidance.'
        ],
        'pricing' => [
            [
                'name' => 'Conflict Resolution',
                'price' => '1500',
                'duration' => '30 Min',
                'features' => ['Chart Comparison', 'Dosha Identification', 'Remedial Measures', 'Follow-up Advice'],
                'popular' => false
            ],
            [
                'name' => 'Delay Solution',
                'price' => '2500',
                'duration' => 'Full Analysis',
                'features' => ['Extensive Chart Study', 'Specific Puja Advice', 'Gemstone Suggestion', 'Timing for Marriage'],
                'popular' => true
            ]
        ],
        'faqs' => [
            ['q' => 'Can astrology help in love marriage?', 'a' => 'Yes, it helps in understanding the approval of families and the long-term success of the union.'],
            ['q' => 'What if I don\'t have my partner\'s time of birth?', 'a' => 'Prashna Kundli can be used to answer specific questions even without full details.']
        ]
    ],
    'kundli-matching' => [
        'title' => 'Kundli Matching',
        'icon' => 'fas fa-venus-mars',
        'short_desc' => 'Horoscope matching for marriage compatibility, Gun Milan, and Manglik analysis.',
        'full_desc' => 'Ensure a lifetime of happiness with traditional Vedic Kundli Matching (Guna Milan). We don\'t just look at the 36 points; we perform a deep analysis of Manglik Dosha, Bhakoot, Gana, and Nadi Dosha to ensure physical, mental, and spiritual compatibility between the couple.',
        'image' => 'assets/images/blog_single1.jpg',
        'features' => [
            '36 Guna Milan (Ashta Koota).',
            'Detailed Manglik Dosha Analysis.',
            'Bhakoot and Nadi Dosha check.',
            'Longevity and Health matching.',
            'Financial stability after marriage.'
        ],
        'pricing' => [
            [
                'name' => 'Basic Matching',
                'price' => '501',
                'duration' => 'Report Only',
                'features' => ['Gun Milan Score', 'Manglik Check', 'Dosha Summary', 'Digital Report'],
                'popular' => false
            ],
            [
                'name' => 'Expert Analysis',
                'price' => '1500',
                'duration' => 'Consultation',
                'features' => ['Detailed Discussion', 'Remedy Suggestions', 'Family Compatibility', 'Success Probability'],
                'popular' => true
            ]
        ],
        'faqs' => [
            ['q' => 'Is low Guna score a problem?', 'a' => 'Not always. We look at overall planetary strength; many low-score matches succeed with remedies.'],
            ['q' => 'What is Nadi Dosha?', 'a' => 'It relates to genetic compatibility and progeny; it is very important in Vedic matching.']
        ]
    ],
    'career-astrology' => [
        'title' => 'Career Astrology',
        'icon' => 'fas fa-user-tie',
        'short_desc' => 'Guidance for job, promotion, profession selection, and career growth.',
        'full_desc' => 'Navigate your professional life with confidence. Career astrology helps you choose the right field, identifies the best time for job changes, and provides remedies for overcoming stagnation or workplace politics. Acharya Rajeev Kaushik analyzes the 10th house and Saturn/Mercury to guide you toward success.',
        'image' => 'assets/images/blog_single3.jpg',
        'features' => [
            'Right profession identification.',
            'Timing for job change or promotion.',
            'Success in competitive exams.',
            'Business vs. Job analysis.',
            'Remedies for career obstacles.'
        ],
        'pricing' => [
            [
                'name' => 'Job Guidance',
                'price' => '1100',
                'duration' => '20 Min',
                'features' => ['Promotion Timing', 'Change Advice', 'Specific Remedies', 'Call Support'],
                'popular' => true
            ],
            [
                'name' => 'Success Path',
                'price' => '2100',
                'duration' => '45 Min',
                'features' => ['Life-long Career Roadmap', 'Business Suitability', 'Government Job Prospects', 'Written Advice'],
                'popular' => false
            ]
        ],
        'faqs' => [
            ['q' => 'When will I get a promotion?', 'a' => 'By analyzing your Dasha and Transits, we can predict highly auspicious periods for growth.'],
            ['q' => 'Should I switch to business?', 'a' => 'Your 7th and 10th houses will clearly indicate if you have the planetary strength for business.']
        ]
    ],
    'business-astrology' => [
        'title' => 'Business Astrology',
        'icon' => 'fas fa-chart-line',
        'short_desc' => 'Astrology consultation for business growth, partnerships, and success planning.',
        'full_desc' => 'Maximize your profits and minimize risks. Business astrology helps in choosing the right trade, checking partner compatibility, naming your brand according to numerology/astrology, and selecting auspicious dates for new launches.',
        'image' => 'assets/images/blog_single4.jpg',
        'features' => [
            'Trade suitability analysis.',
            'Partnership compatibility check.',
            'Brand name suggestion.',
            'Financial risk management.',
            'Expansion timing.'
        ],
        'pricing' => [
            [
                'name' => 'Business Checkup',
                'price' => '2100',
                'duration' => '30 Min',
                'features' => ['Current Loss/Profit Analysis', 'Remedies for Growth', 'Partner Check', 'Auspicious Days'],
                'popular' => false
            ],
            [
                'name' => 'Corporate Guidance',
                'price' => '5100',
                'duration' => 'Ongoing',
                'features' => ['Strategic Planning', 'Vastu for Workspace', 'Brand Alignment', 'Priority Support'],
                'popular' => true
            ]
        ],
        'faqs' => [
            ['q' => 'Is my partner right for me?', 'a' => 'We match your business houses to see if your luck aligns for mutual growth.'],
            ['q' => 'What color should I use for my logo?', 'a' => 'Your lucky planets determine the most favorable colors for your brand identity.']
        ]
    ],
    'vastu-consultation' => [
        'title' => 'Vastu Consultation',
        'icon' => 'fas fa-home',
        'short_desc' => 'Vastu guidance for home, office, and shop for balanced and positive energy.',
        'full_desc' => 'Your living and working space significantly impacts your well-being and success. Acharya Rajeev Kaushik provides Vastu consultations that combine traditional architectural principles with your own birth chart (Astro-Vastu) for a personalized and effective energy balance.',
        'image' => 'assets/images/about.jpg',
        'features' => [
            'Residential Vastu analysis.',
            'Commercial/Office Vastu.',
            'No-demolition remedies.',
            'Energy flow optimization.',
            'Directional balance.'
        ],
        'pricing' => [
            [
                'name' => 'Online Vastu',
                'price' => '2100',
                'duration' => 'Map Based',
                'features' => ['Map Review', 'Direction Check', 'Remedy Suggestions', 'Voice Consultation'],
                'popular' => true
            ],
            [
                'name' => 'On-site Visit',
                'price' => '5100',
                'duration' => 'Location Visit',
                'features' => ['Physical Inspection', 'Energy Scanning', 'Detailed Remedies', 'Follow-up Call'],
                'popular' => false
            ]
        ],
        'faqs' => [
            ['q' => 'Do I need to break walls?', 'a' => 'No, most issues can be resolved using colors, crystals, and small directional changes.'],
            ['q' => 'Can Vastu affect my health?', 'a' => 'Absolutely. The North-East and South-West directions are critical for mental and physical health.']
        ]
    ],
    'gemstone-consultation' => [
        'title' => 'Gemstone Consultation',
        'icon' => 'fas fa-gem',
        'short_desc' => 'Personalized gemstone suggestions based on horoscope and planetary positions.',
        'full_desc' => 'Gemstones are powerful tools to strengthen weak planets and enhance positive influences. However, wearing the wrong stone can be harmful. Get a certified recommendation based on your unique birth chart to ensure you wear the right stone in the right metal on the right day.',
        'image' => 'assets/images/service_img1.jpg',
        'features' => [
            'Strengthening of benefic planets.',
            'Life-stone and Lucky-stone id.',
            'Proper wearing procedure (Vidhi).',
            'Metal and Finger suggestion.',
            'Authentic source guidance.'
        ],
        'pricing' => [
            [
                'name' => 'Quick Recommendation',
                'price' => '501',
                'duration' => 'Report',
                'features' => ['Primary Stone Name', 'Secondary Stone', 'Wearing Method', 'Metal Suggestion'],
                'popular' => true
            ],
            [
                'name' => 'Holistic Session',
                'price' => '1100',
                'duration' => '20 Min',
                'features' => ['Detailed Reasoning', 'Dasha Alignment', 'Donation vs. Gemstone', 'Call Support'],
                'popular' => false
            ]
        ],
        'faqs' => [
            ['q' => 'Are gemstones 100% effective?', 'a' => 'They act as catalysts. Their effectiveness depends on your karma and the quality of the stone.'],
            ['q' => 'Can I wear two stones together?', 'a' => 'Only if the planets are friendly. We check for planetary enmity before suggesting combinations.']
        ]
    ],
    'muhurat-consultation' => [
        'title' => 'Muhurat Consultation',
        'icon' => 'fas fa-calendar-check',
        'short_desc' => 'Auspicious timing for marriage, business start, and important events.',
        'full_desc' => 'Well begun is half done. Choosing the right "Muhurat" ensures that your endeavors are supported by cosmic energies. Whether it is a wedding, a housewarming (Griha Pravesh), or starting a new business, we find the most auspicious second for your success.',
        'image' => 'assets/images/blog_single2.jpg',
        'features' => [
            'Marriage/Engagement timing.',
            'Griha Pravesh Muhurat.',
            'New Business Launch.',
            'Vehicle/Property Purchase.',
            'Auspicious Surgery dates.'
        ],
        'pricing' => [
            [
                'name' => 'Single Event',
                'price' => '501',
                'duration' => 'Selection',
                'features' => ['Best Date & Time', 'Choghadiya Check', 'Individual Tithi', 'Digital Note'],
                'popular' => true
            ],
            [
                'name' => 'Wedding Pack',
                'price' => '2100',
                'duration' => 'Complete',
                'features' => ['Tilak/Sagai Muhurat', 'Haldi/Mehendi', 'Main Wedding Muhurat', 'Vidai Timing'],
                'popular' => false
            ]
        ],
        'faqs' => [
            ['q' => 'Why is Muhurat important?', 'a' => 'It aligns the beginning of an action with favorable planetary vibrations.'],
            ['q' => 'What is Rahu Kaal?', 'a' => 'It is an inauspicious period occurring daily where new beginnings should be avoided.']
        ]
    ]
];


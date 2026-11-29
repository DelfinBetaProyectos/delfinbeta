<?php

/*
| Privacy policy (/privacidad). Paragraphs and list items may contain HTML and these placeholders,
| replaced in resources/views/privacy.blade.php: :email, :araguaneycode_email, :cookie_preferences.
*/

return [
    'meta_title' => 'Privacy policy',
    'meta_description' => 'What data delfinbeta.tech collects, what I use it for, who I share it with and how you can ask me to delete it.',
    'eyebrow' => 'Privacy',
    'title' => 'Privacy policy',
    'updated' => 'Last updated: November 29, 2026',
    'lead' => 'This is my personal website. I collect the minimum data needed to reply to you, protect the form from spam and, with your permission, see which sections get visited. I don\'t sell your data or use it for advertising.',
    'cookie_preferences' => 'change your cookie choice',

    'sections' => [
        [
            'title' => 'Who is responsible',
            'paragraphs' => [
                'Dayan Betancourt, a software developer based in Maracay, Venezuela. For any question about your data, email me at :email.',
            ],
        ],
        [
            'title' => 'What data I collect',
            'items' => [
                '<strong>Contact form:</strong> your name, email, phone (if you give it), the topic and your message, along with the language you viewed the site in and the page you wrote from.',
                '<strong>Technical data:</strong> your IP address, which I use briefly to limit repeated form submissions and which Google reCAPTCHA uses to detect bots.',
                '<strong>Visit statistics:</strong> only if you accept cookies, Google Analytics records which pages you view, from which country and type of device, and downloads of my resume.',
            ],
        ],
        [
            'title' => 'What I use it for',
            'items' => [
                'Replying to your message and sending a confirmation copy to your email.',
                'If you write about a project, sending your message with a copy to AraguaneyCode (:araguaneycode_email), the company I co-founded, where we handle projects.',
                'Protecting the form from spam and abuse.',
                'Understanding which content is useful and improving the site, only if you accepted statistics cookies.',
            ],
        ],
        [
            'title' => 'Who I share it with',
            'paragraphs' => [
                'I don\'t sell or rent your data. I only share it with:',
            ],
            'items' => [
                '<strong>AraguaneyCode</strong>, only when your message is about a project.',
                '<strong>Google</strong>, for Google Analytics (if you accept) and Google reCAPTCHA. You can read <a href="https://policies.google.com/privacy">Google\'s privacy policy</a>.',
                '<strong>Infrastructure providers</strong>: the server that hosts the site (DigitalOcean) and the service that sends the emails (Mailtrap).',
                '<strong>WhatsApp (Meta)</strong>, only if you choose to message me on WhatsApp; that conversation is governed by WhatsApp\'s privacy policy.',
            ],
        ],
        [
            'title' => 'Cookies',
            'paragraphs' => [
                'I use cookies the site needs to work and, only with your permission, statistics cookies. You can :cookie_preferences at any time, also from the "Cookies" link at the bottom of every page.',
            ],
            'items' => [
                '<strong>delfinbeta-session</strong> and <strong>XSRF-TOKEN</strong> (necessary): keep your language and protect the form. They last 2 hours.',
                '<strong>cookie_consent</strong> (necessary): stores whether you accepted or rejected statistics. It lasts 6 months.',
                '<strong>_ga</strong> and <strong>_ga_*</strong> (statistics, optional): set by Google Analytics only if you accept. They last up to 2 years and are deleted if you switch to "Reject".',
                '<strong>reCAPTCHA</strong> (necessary): Google may set its own cookies when you use the contact form, to tell people from bots.',
            ],
        ],
        [
            'title' => 'How long I keep it',
            'paragraphs' => [
                'I keep form messages while I need them to follow up with you and delete them when you ask me to. Google Analytics keeps detailed event data for 2 months and user-level data for 14 months; aggregated reports don\'t identify you.',
            ],
        ],
        [
            'title' => 'International transfers',
            'paragraphs' => [
                'Google and the infrastructure providers may process your data on servers outside your country, mainly in the United States, under their own safeguards.',
            ],
        ],
        [
            'title' => 'Your rights',
            'paragraphs' => [
                'You can ask me to access, correct or delete your data, or object to how I use it, and withdraw your cookie consent whenever you like. Email me at :email and I\'ll reply within 30 days. If you live in the European Union, you can also complain to your country\'s data protection authority.',
            ],
        ],
        [
            'title' => 'Changes to this policy',
            'paragraphs' => [
                'If I change how I use your data, I\'ll update this page and its last-updated date.',
            ],
        ],
    ],
];

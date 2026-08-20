<?php

$EM_CONF[$_EXTKEY] = [
    'title' => 'Parallax',
    'description' => 'Full-viewport parallax content element. The image shifts slower than the page while scrolling.',
    'category' => 'fe',
    'constraints' => [
        'depends' => [
            'typo3' => '13.4.0-14.4.99',
            'fluid_styled_content' => '13.4.0-14.4.99',
        ],
        'conflicts' => [
        ],
    ],
    'state' => 'stable',
    'clearCacheOnLoad' => 1,
    'author' => 'Thomas Johannknecht',
    'author_email' => 'mindbuilding@mailbox.org',
    'author_company' => 'mindbuilding',
    'version' => '1.1.0',
];

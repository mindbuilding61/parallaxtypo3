<?php

declare(strict_types=1);

defined('TYPO3') or die();

use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;

ExtensionManagementUtility::addRecordType(
    [
        'label' => 'LLL:EXT:parallaxtypo3/Resources/Private/Language/locallang_be.xlf:ctype',
        'description' => 'LLL:EXT:parallaxtypo3/Resources/Private/Language/locallang_be.xlf:ctype.description',
        'value' => 'parallaxtypo3',
        'icon' => 'parallaxtypo3',
        'group' => 'default',
    ],
    '
        --palette--;;headers,
        bodytext;LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:bodytext_formlabel,
    --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:media,
        assets,
    --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:appearance,
        --palette--;;frames,
        --palette--;;appearanceLinks,
    --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:categories,
        categories',
    [
        'columnsOverrides' => [
            'bodytext' => [
                'config' => [
                    'enableRichtext' => true,
                ],
            ],
            'assets' => [
                'config' => [
                    'maxitems' => 1,
                    'minitems' => 1,
                    'allowed' => 'common-image-types',
                ],
            ],
        ],
    ]
);

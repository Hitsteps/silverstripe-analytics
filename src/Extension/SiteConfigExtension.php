<?php

namespace Hitsteps\SilverstripeAnalytics\Extension;

use SilverStripe\Core\Extension;
use SilverStripe\Forms\CheckboxField;
use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\TextField;

final class SiteConfigExtension extends Extension
{
    private static array $db = [
        'HitstepsSiteCode' => 'Varchar(64)',
        'HitstepsEnabled' => 'Boolean',
    ];

    private static array $defaults = [
        'HitstepsEnabled' => true,
    ];

    public function updateCMSFields(FieldList $fields): void
    {
        $fields->addFieldToTab(
            'Root.Main',
            TextField::create('HitstepsSiteCode', 'Hitsteps site code')
                ->setDescription('Paste the site code from your Hitsteps tracking-code page.')
        );
        $fields->addFieldToTab(
            'Root.Main',
            CheckboxField::create('HitstepsEnabled', 'Enable Hitsteps tracking')
        );
    }
}

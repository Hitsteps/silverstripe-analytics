<?php

namespace Hitsteps\SilverstripeAnalytics\Extension;

use Hitsteps\SilverstripeAnalytics\Loader;
use SilverStripe\Control\Director;
use SilverStripe\Core\Extension;
use SilverStripe\SiteConfig\SiteConfig;
use SilverStripe\View\Requirements;

final class ContentControllerExtension extends Extension
{
    public function onAfterInit(): void
    {
        if (Director::is_cli()) {
            return;
        }

        $response = $this->owner->getResponse();
        if (!Loader::supportsContentType($response->getHeader('Content-Type'))) {
            return;
        }

        $settings = SiteConfig::current_site_config();
        if (!$settings || !$settings->getField('HitstepsEnabled')) {
            return;
        }

        $code = Loader::normalize($settings->getField('HitstepsSiteCode'));
        if ($code === null) {
            return;
        }

        Requirements::insertHeadTags(Loader::scriptTag($code));
    }
}

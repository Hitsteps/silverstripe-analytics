<?php

namespace Hitsteps\SilverstripeAnalytics\Tasks;

use SilverStripe\Dev\BuildTask;
use SilverStripe\ORM\DB;
use SilverStripe\PolyExecution\PolyOutput;
use Symfony\Component\Console\Input\InputInterface;

/** Run once before composer remove so only this module's settings columns are dropped. */
final class UninstallTask extends BuildTask
{
    protected string $title = 'Remove Hitsteps Silverstripe settings before uninstall';

    protected function execute(InputInterface $input, PolyOutput $output): int
    {
        $schema = DB::get_schema();
        foreach (['HitstepsSiteCode', 'HitstepsEnabled'] as $field) {
            if ($schema->hasField('SiteConfig', $field)) {
                DB::query(sprintf('ALTER TABLE `SiteConfig` DROP COLUMN `%s`', $field));
                $output->writeln("Removed SiteConfig.$field");
            } else {
                $output->writeln("SiteConfig.$field already absent");
            }
        }

        return 0;
    }
}

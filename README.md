# Hitsteps Analytics for Silverstripe CMS

Add real-time visitor analytics and heatmaps to a Silverstripe CMS 6 site.

![Hitsteps live visitors and visitor journey, example data](https://raw.githubusercontent.com/Hitsteps/silverstripe-analytics/main/docs/images/live-visitors.png)

![Hitsteps click heatmap on a page, example data](https://raw.githubusercontent.com/Hitsteps/silverstripe-analytics/main/docs/images/click-heatmap.png)

See each step for Silverstripe, including how to check your first visit, in the [Silverstripe install guide](https://www.hitsteps.com/plugin/?type=silverstripe).

New to Hitsteps? [Create your account](https://www.hitsteps.com/register.php?utm_source=silverstripe&utm_medium=plugin&utm_campaign=silverstripe_plugin), add your website and copy its site code. Choose a plan and confirm a card to start your 7-day trial. Billing starts after the trial unless you cancel before it ends.

## Install

Install the package with Composer, then run `vendor/bin/sake dev/build flush=1`.

Open **Settings → Main**, enter the site code from Hitsteps, and leave **Enable Hitsteps tracking** checked. Save the settings and publish the site.

The integration adds one asynchronous Hitsteps loader to frontend HTML pages. CMS administration and non-HTML responses are excluded. The code is stored in the site's `SiteConfig` record.

## Requirements

- Silverstripe CMS 6
- PHP 8.3–8.5

## Uninstall

Run `vendor/bin/sake tasks:Hitsteps-SilverstripeAnalytics-Tasks-UninstallTask` while the package is installed. Then remove the package with Composer, invalidate stale Silverstripe module manifests, run `vendor/bin/sake dev/build`, and flush Silverstripe's cache as the web-server user. This removes the module's two SiteConfig columns and refreshes the web worker's module manifest.

For the disposable Debian `php:8.3-apache` proof fixture, the verified sequence is:

```sh
docker compose exec -T web vendor/bin/sake tasks:Hitsteps-SilverstripeAnalytics-Tasks-UninstallTask
docker compose exec -T web composer remove hitsteps/silverstripe-analytics --no-interaction
docker compose exec -T web sh -c 'rm -rf /tmp/silverstripe-cache-var-www-html/root-8.3.37 /tmp/silverstripe-cache-var-www-html/www-data-8.3.37'
docker compose exec -T web vendor/bin/sake dev/build
docker compose exec -T -u www-data web vendor/bin/sake flush
```

Both per-user manifest caches matter in this image. A root-only cache flush can leave Apache's separate `www-data` cache stale. Cache directory names vary with the runtime image; remove only the disposable site's matching per-user Silverstripe cache entries. Confirm both `SiteConfig` fields are absent and a frontend GET returns HTTP 200 without the loader after removal.

## License

MIT

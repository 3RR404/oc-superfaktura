<?php

namespace Okle\SuperFaktura\Classes\API;

use Config;
use Okle\SuperFaktura\Models\Settings;
use SuperFaktura\ApiClient\ApiClient;
use SuperFaktura\ApiClient\Authorization\SimpleProvider;

class ClientFactory
{
    public static function make()
    {
        $settings = Settings::instance();

        $sfClient = new \SFAPIclient(
            $settings->email,
            $settings->api_key,
            $settings->app_title ?? config('app.name'),
            'API',
            $settings->company_id,
        );

        return $sfClient;
    }
}

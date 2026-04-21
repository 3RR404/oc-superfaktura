<?php

namespace Okle\SuperFaktura\Models;

use Model;

/**
 * Settings Model
 *
 * @link https://docs.octobercms.com/4.x/extend/system/models.html
 */
class Settings extends Model
{
    public $implement = ['System.Behaviors.SettingsModel'];

    public $settingsCode = 'okle_superfaktura_settings';
    public $settingsFields = 'fields.yaml';
}

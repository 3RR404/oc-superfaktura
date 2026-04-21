<?php

namespace Okle\SuperFaktura;

use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Queue;
use Okle\SuperFaktura\Jobs\CreateInvoiceJob;
use Okle\SuperFaktura\Models\Settings;

use System\Classes\PluginBase;
use System\Classes\PluginManager;
use System\Classes\SettingsManager;

/**
 * Plugin Information File
 *
 * @link https://docs.octobercms.com/4.x/extend/system/plugins.html
 */
class Plugin extends PluginBase
{
    /**
     * pluginDetails about this plugin.
     */
    public function pluginDetails(): array
    {
        return [
            'name' => 'SuperFaktura',
            'description' => 'SuperFaktura integration for OctoberCMS',
            'author' => 'Err404',
            'icon' => 'icon-file-text-o'
        ];
    }

    public function registerSettings(): array
    {
        return [
            'settings' => [
                'label' => 'SuperFaktura',
                'class' => Settings::class,
                'description' => '',
                'permissions' => ['okle.superfaktura.manage'],
                'category' => SettingsManager::CATEGORY_SYSTEM,
                'icon' => 'icon-cog'
            ]
        ];
    }

    public function boot(): void
    {
        Event::listen('mall.order.payment_state.changed', static function ($order) {
            Queue::push(CreateInvoiceJob::class, ['order_id' => $order->id]);
        });

        Event::listen('mall.order.created', static function ($order) {
            Queue::push(CreateInvoiceJob::class, ['order_id' => $order->id]);
        });
    }

    public function registerPermissions(): array
    {
        return [
            'okle.superfaktura.manage' => [
                'tab' => 'okle.superfaktura::lang.plugin.permission.tab',
                'label' => 'okle.superfaktura::lang.plugin.permission.label',
            ]
        ];
    }
}

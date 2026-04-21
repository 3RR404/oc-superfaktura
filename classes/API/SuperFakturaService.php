<?php

namespace Okle\SuperFaktura\Classes\API;

use October\Rain\Support\Facades\Html;
use October\Rain\Support\Facades\Str;
use OFFLINE\Mall\Models\Product;
use OFFLINE\Mall\Models\Variant;

class SuperFakturaService
{
    public function createInvoice(array $data): SuperfakturaResponseInterface
    {
        $client = ClientFactory::make();

        $env = config('okle.superfaktura::superfaktura.app.eviroment');

        if ($env === 'local' || $env === 'dev') {
            $client->useSandBox();
        }

        $client->setClient([
            'name' => $data['customer']['name'],
            'address' => $data['customer']['city'],
            'zip' => $data['customer']['zip'],
            'city' => $data['customer']['city'],
        ]);

        $client->setInvoice([
            'name' => $data['order_number'],
            'type' => $data['order_type'],
            'paydate' => $data['order_paydate'],
            'paydate_type' => $data['order_paydate_type'],
            'due' => $data['order_due_date'],
            'already_paid' => $data['order_paid'],
            'delivery' => $data['delivery'],
        ]);

        /** @var Product|Variant $item */
        foreach ($data['items'] as $item) {
            $client->addItem([
                'name' => $item->product->name,
                'description' => Str::limit(Html::strip($item->product->description), 30),
                'quantity' => $item->quantity,
                'unit' => 'ks',
                'unit_price' => $item->price_post_taxes,
                'tax' => $item->price()->tax ?? 23,
                'discount' => $item->price()->discount ?? 0,
                'discount_description' => '',
            ]);
        }

        $res = $client->save();

        return SuperfakturaResponse::make($res);
    }
}

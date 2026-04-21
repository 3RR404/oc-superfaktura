<?php

namespace Okle\SuperFaktura\Jobs;

use Illuminate\Support\Facades\Log;
use Okle\SuperFaktura\Classes\Ecommerce\Adapters\OfflineMallAdapter;
use Okle\SuperFaktura\Classes\API\SuperFakturaService;

class CreateInvoiceJob
{
    public function fire($job, $data)
    {
        $adapter = new OfflineMallAdapter();
        $order = $adapter->find($data['order_id']);

        try {
            $payload = $adapter->toInvoiceData($order);
            (new SuperFakturaService())->createInvoice($payload);
        } catch (\Exception $e) {
            Log::error('[CreateInvoiceJob] ' . $e->getMessage() . PHP_EOL . ' Stack trace: ' . PHP_EOL . $e->getTraceAsString());
        }

        $job->delete();
    }
}

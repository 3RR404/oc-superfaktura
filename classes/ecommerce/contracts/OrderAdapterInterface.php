<?php

namespace Okle\SuperFaktura\Classes\Ecommerce\Contracts;

interface OrderAdapterInterface
{
    public function find(int $id);
    public function isPaid($order): bool;
    public function toInvoiceData($order): array;
}

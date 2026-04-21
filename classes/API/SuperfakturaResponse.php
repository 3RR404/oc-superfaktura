<?php

namespace Okle\SuperFaktura\Classes\API;

use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property bool $error
 * @property string $error_message
 * @property object $data
 */
class SuperfakturaResponse extends JsonResource implements SuperfakturaResponseInterface
{
    public function toArray($request): array
    {
        if (filter_var($this->error, FILTER_VALIDATE_BOOLEAN)) {
            throw new \RuntimeException($this->error_message);
        }

        return [
            'success' => !filter_var($this->error, FILTER_VALIDATE_BOOLEAN),
            'data' => $this->data
        ];
    }
}

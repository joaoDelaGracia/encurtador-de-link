<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TopBrowsersResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'browser' => $this->browser === null ? "desconhecido" : $this->browser,
            'total' => $this->total,
        ];
    }
}

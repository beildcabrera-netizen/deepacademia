<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AccessValidationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'success' => $this['success'] ?? false,
            'type' => $this['type'] ?? 'error',
            'name' => $this['name'] ?? 'Desconocido',
            'role' => $this['role'] ?? 'N/A',
            'message' => $this['message'] ?? '',
            'sound' => $this['sound'] ?? 'error.wav',
            'additional_info' => $this['additional_info'] ?? [],
        ];
    }
}

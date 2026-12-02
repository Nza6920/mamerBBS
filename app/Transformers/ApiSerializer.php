<?php

namespace App\Transformers;

use PHPOpenSourceSaver\Fractal\Pagination\PaginatorInterface;
use PHPOpenSourceSaver\Fractal\Serializer\ArraySerializer;

class ApiSerializer extends ArraySerializer
{
    public function null(): ?array
    {
        return null;
    }

    public function paginator(PaginatorInterface $paginator): array
    {
        $result = parent::paginator($paginator);
        $links = (array) $result['pagination']['links'];
        $result['pagination']['links'] = $links
            ? $links + ['previous' => null, 'next' => null]
            : null;

        return $result;
    }
}

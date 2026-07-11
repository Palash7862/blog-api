<?php

namespace App\Enums;

enum PostVisibility: int
{
    case PUBLIC = 0;
    case PRIVATE = 1;

    public function getLabel(): string
    {
        return match ($this) {
            self::PUBLIC => 'Public',
            self::PRIVATE => 'Private',
        };
    }
}

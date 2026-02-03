<?php
namespace App\Enums;

use App\Traits\EnumsWithOptions;

enum PageStatus: string
{
    use EnumsWithOptions;

    case DRAFT     = "draft";
    case PUBLISHED = "published";
}

<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

class VerifyCsrfToken extends Middleware
{
    /**
     * The URIs that should be excluded from CSRF verification.
     *
     * @var array<int, string>
     */
    protected $except = [
        //
        'api/uploade_img_profile',
        'api/uploade_img_map',
        'api/uploade_products_reviews',
        'api/upload_video_products_reviews',

    ];
}

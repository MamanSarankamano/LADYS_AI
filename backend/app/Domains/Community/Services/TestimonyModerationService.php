<?php

declare(strict_types=1);

namespace App\Domains\Community\Services;

use App\Models\Testimonial;

final class TestimonyModerationService
{
    public function setValidity(Testimonial $testimonial, bool $isValid): Testimonial
    {
        $testimonial->is_valid = $isValid;
        $testimonial->save();

        return $testimonial;
    }
}

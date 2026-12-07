<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CvController extends Controller
{
    /** Pad van het cv op de 'public' disk (storage/app/public/cv.pdf). */
    private const CV_PATH = 'cv.pdf';

    /**
     * Biedt het cv aan als download. Vervang storage/app/public/cv.pdf door je eigen cv.
     */
    public function __invoke(): StreamedResponse
    {
        abort_unless(Storage::disk('public')->exists(self::CV_PATH), 404);

        $filename = 'CV-'.str(config('portfolio.name'))->slug().'.pdf';

        return Storage::disk('public')->download(self::CV_PATH, $filename);
    }
}

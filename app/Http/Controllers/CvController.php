<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Het cv (PDF) downloaden of in de browser bekijken.
 * Het bestand staat op de 'public' disk (zie config/portfolio.php) en is te vervangen via /admin/cv.
 */
class CvController extends Controller
{
    /** Downloaden als CV_Zakaria_Amazian.pdf. */
    public function download(): StreamedResponse
    {
        return $this->respond('attachment');
    }

    /** Openen in de browser (inline), bijvoorbeeld in een nieuw tabblad. */
    public function show(): StreamedResponse
    {
        return $this->respond('inline');
    }

    private function respond(string $disposition): StreamedResponse
    {
        $path = config('portfolio.cv.path');

        abort_unless(Storage::disk('public')->exists($path), 404);

        return Storage::disk('public')->response(
            $path,
            config('portfolio.cv.filename'),
            ['Content-Type' => 'application/pdf'],
            $disposition,
        );
    }

    /** Of er een cv is, zodat de knoppen alleen getoond worden als het bestand bestaat. */
    public static function exists(): bool
    {
        return Storage::disk('public')->exists(config('portfolio.cv.path'));
    }
}

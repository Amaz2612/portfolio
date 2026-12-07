<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

/**
 * Het cv vervangen vanuit het beheer.
 */
class CvController extends Controller
{
    public function edit(): View
    {
        $disk = Storage::disk('public');
        $path = config('portfolio.cv.path');

        return view('admin.cv.edit', [
            'exists' => $disk->exists($path),
            'size' => $disk->exists($path) ? $disk->size($path) : null,
            'updatedAt' => $disk->exists($path) ? now()->setTimestamp($disk->lastModified($path)) : null,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $request->validate(
            ['cv' => ['required', 'file', 'mimes:pdf', 'max:5120']], // max. 5 MB
            [],
            ['cv' => 'cv'],
        );

        // Altijd onder dezelfde naam opslaan, zodat links en de downloadnaam gelijk blijven.
        $path = config('portfolio.cv.path');
        $request->file('cv')->storeAs(dirname($path), basename($path), 'public');

        return redirect()->route('admin.cv.edit')->with('status', __('admin.cv.updated'));
    }
}

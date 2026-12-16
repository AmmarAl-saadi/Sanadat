<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Language is decided on the server and kept in the session.
 *
 * SetLocaleMiddleware applies it before the view renders, every page sets
 * `lang` and `dir` from the active locale, and all text goes through t().
 */
class LocaleController extends Controller
{
    public const SUPPORTED = ['ar', 'en'];

    public function switch(Request $request, string $locale): RedirectResponse
    {
        abort_unless(in_array($locale, self::SUPPORTED, true), 404);

        $request->session()->put('locale', $locale);
        app()->setLocale($locale);

        return redirect()->back(fallback: route('voucher.index'));
    }
}

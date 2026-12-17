<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

abstract class Controller
{
    /**
     * Form endpoints are not under /{locale}; each form posts its page's
     * language so validation messages come back in that language.
     */
    protected function useFormLocale(Request $request): void
    {
        $locale = $request->input('locale');

        if (in_array($locale, site_locales(), true)) {
            app()->setLocale($locale);
        }
    }

    /** A signed "Pregled" link from the admin (see HasEditorialStatus::previewUrl()). */
    protected function isPreview(Request $request): bool
    {
        return $request->has('pregled') && $request->hasValidSignature();
    }
}

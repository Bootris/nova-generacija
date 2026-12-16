<?php

namespace App\Models\Concerns;

/**
 * Serbian (Latin) is the primary language and lives in the plain column
 * (`title`); English lives in `<column>_en`. On the English site an empty
 * translation falls back to Serbian, so a page is never blank.
 */
trait HasTranslations
{
    public function tr(string $attribute, ?string $locale = null): ?string
    {
        $locale ??= app()->getLocale();

        if ($locale === 'en') {
            $translated = $this->getAttribute($attribute . '_en');

            if (filled(is_string($translated) ? trim(strip_tags($translated)) : $translated)) {
                return $translated;
            }
        }

        return $this->getAttribute($attribute);
    }

    /** True when the English version of the given attribute is filled in. */
    public function hasTranslation(string $attribute): bool
    {
        return filled($this->getAttribute($attribute . '_en'));
    }
}

<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Model;

trait HasTranslations
{
    /**
     * Resolve the translation record for the requested locale with English fallback.
     */
    public function translate(?string $locale = null): ?Model
    {
        $locale = $locale ?: app()->getLocale();
        $translations = $this->relationLoaded('translations')
            ? $this->translations
            : $this->translations()->get();

        $match = $translations->firstWhere('locale', $locale);
        if ($match) {
            return $match;
        }

        if ($locale !== 'en') {
            $english = $translations->firstWhere('locale', 'en');
            if ($english) {
                return $english;
            }
        }

        return $translations->first();
    }

    /**
     * Resolve a single translated field value.
     */
    public function tField(string $field, mixed $default = null, ?string $locale = null): mixed
    {
        $translation = $this->translate($locale);

        if (! $translation) {
            return $default;
        }

        $value = $translation->getAttribute($field);

        if ($value === null || $value === '') {
            if ($locale !== 'en') {
                $english = $this->translate('en');
                if ($english && $english->getAttribute($field)) {
                    return $english->getAttribute($field);
                }
            }

            return $default;
        }

        return $value;
    }
}

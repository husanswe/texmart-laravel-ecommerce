<?php

namespace App\Filament\Concerns;

/**
 * Filament fills edit forms from attributesToArray(), which spatie's
 * HasTranslations does not override, so a translatable field would show its
 * raw JSON — {"uz":"…","ru":"…"} — and saving would write that string back
 * as text. This swaps each translatable field for its text in the current
 * locale (Uzbek in the admin, see AdminLocale). On save, spatie's setter then
 * updates just that translation and leaves ru/en intact.
 */
trait FillsTranslatableFields
{
    protected function mutateFormDataBeforeFill(array $data): array
    {
        $record = $this->getRecord();

        foreach ($record->getTranslatableAttributes() as $attribute) {
            if (array_key_exists($attribute, $data)) {
                $data[$attribute] = $record->getTranslation($attribute, app()->getLocale());
            }
        }

        return $data;
    }
}

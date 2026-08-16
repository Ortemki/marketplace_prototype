<?php
declare(strict_types=1);

namespace App\Support;

class UiTranslations
{
    /**
     * @var list<string>
     */
    private const GROUPS = ['common', 'auth', 'roles', 'marketplace', 'buyer', 'seller', 'manager'];

    /**
     * @return array{locale: string, messages: array<string, array<string, mixed>>}
     */
    public static function forFrontend(): array
    {
        /** @var list<string> $locales */
        $locales = config('app.available_locales', ['en']);
        $messages = [];

        foreach ($locales as $locale) {
            foreach (self::GROUPS as $group) {
                $messages[$locale][$group] = trans('ui/'.$group, [], $locale);
            }
        }

        return [
            'locale' => app()->getLocale(),
            'messages' => $messages,
        ];
    }
}

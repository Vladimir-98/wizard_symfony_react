<?php


namespace App\Helper;

use Symfony\Contracts\Translation\TranslatorInterface;


class Lang
{
    private static ?TranslatorInterface $translator = null;
    private static ?string $locale = null;

    public static function setTranslator(TranslatorInterface $translator, ?string $locale = null): void
    {
        self::$translator = $translator;
        self::$locale = $locale;
    }

    public static function trans(?string $id, array $parameters = [], string $domain = 'system', string $locale = null): ?string
    {
        if(null === $id) return null;

        if (self::$translator === null) {
            throw new \LogicException('Translator not initialized.');
        }

        $locale = $locale ?? self::$locale;

        if ($locale === 'en') {

            $catalog = self::$translator->getCatalogue('ru')->all('system');

            if($key = array_search($id, $catalog, true)) {
                $catalog = self::$translator->getCatalogue($locale)->all('system');
                $id = $catalog[$key] ?? $id;
            }
        }

        return self::$translator->trans($id, $parameters, $domain, $locale);
    }
}

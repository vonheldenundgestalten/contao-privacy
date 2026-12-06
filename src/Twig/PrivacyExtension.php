<?php

declare(strict_types=1);

namespace VHUG\Contao\Privacy\Twig;

use Contao\Config;
use Contao\PageModel;
use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

class PrivacyExtension extends AbstractExtension
{
    public function getFunctions(): array
    {
        return [
            new TwigFunction('privacy_matomo_requires_consent', $this->matomoRequiresConsent(...)),
            new TwigFunction('privacy_google_maps_key', $this->getGoogleMapsKey(...)),
        ];
    }

    public function matomoRequiresConsent(): bool
    {
        return $GLOBALS['privacyShowMatomo'] ?? false;
    }

    public function getGoogleMapsKey(): string
    {
        // The legacy Google Maps bundle may have already registered the external API script.
        $GLOBALS['TL_JAVASCRIPT'] = array_filter(
            $GLOBALS['TL_JAVASCRIPT'] ?? [],
            static fn (string $script): bool => !str_contains($script, 'maps.google.com/maps/api/js')
                && !str_contains($script, 'maps.googleapis.com/maps/api/js'),
        );

        $page = $GLOBALS['objPage'] ?? null;
        $root = $page instanceof PageModel && $page->rootId ? PageModel::findByPk($page->rootId) : null;

        return (string) ($root?->dlh_googlemaps_apikey ?? Config::get('dlh_googlemaps_apikey'));
    }
}

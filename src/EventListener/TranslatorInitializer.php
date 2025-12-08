<?php


namespace App\EventListener;

use App\Helper\Lang;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Contracts\Translation\TranslatorInterface;

class TranslatorInitializer
{
    private TranslatorInterface $translator;
    private RequestStack $requestStack;

    public function __construct(TranslatorInterface $translator, RequestStack $requestStack)
    {
        $this->translator = $translator;
        $this->requestStack = $requestStack;
    }

    public function onKernelRequest(RequestEvent $event): void
    {
        $request = $this->requestStack->getCurrentRequest();
        $locale = $request ? $request->getLocale() : null;
        Lang::setTranslator($this->translator, $locale);
    }
}

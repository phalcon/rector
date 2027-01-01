<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Services\AppGettext;
use Phalcon\Mvc\Controller;
use Phalcon\Translate\Adapter\AdapterInterface;
use Phalcon\Translate\Adapter\NativeArray;
use Phalcon\Translate\Exceptions\MissingContent;
use Phalcon\Translate\InterpolatorFactory;

final class TranslateController extends Controller
{
    /**
     * PHP compares the methods of the two classes when it loads the child. The
     * page does not create this object, because that needs the gettext extension.
     */
    public function indexAction(): void
    {
        $translator = new NativeArray(new InterpolatorFactory(), ['content' => ['hi' => 'Hello']]);

        $this->view->setVar('parent', get_parent_class(AppGettext::class));
        $this->view->setVar('found', $translator->exists('hi') && $this->hasText($translator) ? 'yes' : 'no');
        $this->view->setVar('missing', $this->isContentMissing() ? 'yes' : 'no');
    }

    private function hasText(AdapterInterface $translator): bool
    {
        return $translator->exists('hi');
    }

    private function isContentMissing(): bool
    {
        try {
            new NativeArray(new InterpolatorFactory(), []);
        } catch (MissingContent) {
            return true;
        }

        return false;
    }
}

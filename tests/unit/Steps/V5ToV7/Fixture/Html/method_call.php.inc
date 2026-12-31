<?php

namespace App;

use Phalcon\Forms\Form;
use Phalcon\Html\Escaper;
use Phalcon\Html\TagFactory;

final class Menu
{
    public function __construct(private TagFactory $tag)
    {
    }

    public function getHelpers(Form $form): array
    {
        return [
            $this->tag->newInstance('a'),
            (new TagFactory(new Escaper()))->newInstance('ul'),
            $form->getTagFactory()->newInstance('label'),
            $form->getTagFactory()?->newInstance('label'),
            $this->tag->inputText('name'),
        ];
    }
}

?>
-----
<?php

namespace App;

use Phalcon\Forms\Form;
use Phalcon\Html\Escaper;
use Phalcon\Html\TagFactory;

final class Menu
{
    public function __construct(private \Phalcon\Html\TagLocator $tag)
    {
    }

    public function getHelpers(Form $form): array
    {
        return [
            $this->tag->getInstance('a'),
            (new \Phalcon\Html\TagLocator(new Escaper()))->getInstance('ul'),
            $form->getTagFactory()->getInstance('label'),
            $form->getTagFactory()?->getInstance('label'),
            $this->tag->inputText('name'),
        ];
    }
}

?>

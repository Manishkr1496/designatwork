<?php

namespace DAW\Editor\Editables\Service;

use MediaTown\Frameworks\FrontendEditor\Controls\InlineEditor;
use MediaTown\Frameworks\FrontendEditor\Controls\Link;
use MediaTown\Frameworks\FrontendEditor\EditableAbstract;

class Block4 extends EditableAbstract{

    public function __construct($name, $caption)
    {
        parent::__construct($name);
        $this->caption = $caption;
    }

    public function init()
    {
        $this->registerToPageLayout()
            ->enableInlineEditor()
            ->refreshPageOnEdit();
    }

    protected function getControlFromFactory($controlName)
    {
        $control = null;
        switch ($controlName){
            case "Content": {
                $control = $this->addControl(new InlineEditor($controlName))
                    ->setOriginalValue('Ready for an Image Makeover? <span>Let\'s Chat.</span>');
                break;
            }
            case "Link": {
                $control = $this->addControl(new Link($controlName))
                    ->setCaption("Edit Link:")
                    ->setLinkCaption("contact us")
                    ->setURL("#");
                break;
            }
        }
        $this->getPage()->save();
        return $control;
    }

    public function render()
    {
        parent::renderEditable('ServiceBlock4_Renderer');
    }

}
<?php

namespace DAW\Editor\Editables\About;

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
            ->refreshPageOnEdit()
            ->enableInlineEditor();
    }

    protected function getControlFromFactory($controlName)
    {
        $control = null;
        switch($controlName){
            case "Header": {
                $control = $this->addControl(new InlineEditor($controlName))
                    ->setOriginalValue('Let\'s Get to Work!');
                break;
            }
            case "SubHeader": {
                $control = $this->addControl(new InlineEditor($controlName))
                    ->setOriginalValue('Need a passionate player on your team?');
                break;
            }
            case "Link": {
                $control = $this->addControl(new Link($controlName))
                    ->setCaption('Edit Link:')
                    ->setLinkCaption('let\'s talk about it')
                    ->setURL('#');
                break;
            }
        }
        $this->getPage()->save();
        return $control;
    }

    public function render()
    {
        parent::renderEditable('AboutBlock4_Renderer');
    }

}
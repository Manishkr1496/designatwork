<?php

namespace DAW\Editor\Editables\Contact;

use MediaTown\Frameworks\FrontendEditor\Controls\InlineEditor;
use MediaTown\Frameworks\FrontendEditor\EditableAbstract;

class Block2 extends EditableAbstract{

    public function __construct($name, $caption)
    {
        parent::__construct($name);
        $this->caption = $caption;
    }

    public function init()
    {
        $this->refreshPageOnEdit(true)
            ->enableInlineEditor()
            ->registerToPageLayout();
    }

    protected function getControlFromFactory($controlName)
    {
        $control = null;
        switch($controlName){
            case 'Content1': {
                $control = $this->addControl(new InlineEditor($controlName))
                    ->setOriginalValue(
                        '<p style="font-size: 60px; line-height: 65px; font-weight: bold;">
                            It’s more than your business—
                        </p>
                        <p style="font-size: 40px; font-weight: bold;">
                            IT\'S YOUR <span style="color: #32beca;">BABY.</span>
                        </p>'
                    );
                break;
            }
        }
        $this->getPage()->save();
        return $control;
    }

    public function render()
    {
        parent::renderEditable('ContactBlock2_Renderer');
    }

}
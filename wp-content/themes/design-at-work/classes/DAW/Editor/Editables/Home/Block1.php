<?php

namespace DAW\Editor\Editables\Home;

use MediaTown\Frameworks\FrontendEditor\Controls\InlineEditor;
use MediaTown\Frameworks\FrontendEditor\EditableAbstract;

class Block1 extends EditableAbstract{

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
            case 'Content2': {
                $control = $this->addControl(new InlineEditor($controlName))
                    ->setOriginalValue(
                        'We help you grow your baby.'
                    );
                break;
            }
        }
        $this->getPage()->save();
        return $control;
    }

    public function render()
    {
        parent::renderEditable('HomeBlock1_Renderer');
    }

}
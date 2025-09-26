<?php

namespace DAW\Editor\Editables\Careers;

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
            ->registerToPageLayout()
            ->setEditButtonPosition(\MediaTown\Frameworks\FrontendEditor\EditableAbstract::POSITION_BOTTOM_LEFT);
            //->setEditButtonPosition('POSITION_BOTTOM_LEFT')
    }

    protected function getControlFromFactory($controlName)
    {
        $control = null;
        switch($controlName){
            case 'BackgroundImage': {
    			$control = $this->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\ImageUploader($controlName))
                    ->setCaption("Background Image:")
                    ->registerExtension(new \MediaTown\Frameworks\FrontendEditor\Controls\Extensions\BackgroundParallax("Parallax"));
        		break;
    		}
            case 'Heading': {
                $control = $this->addControl(new InlineEditor($controlName))
                    ->setOriginalValue(
                        '<div class="heading fontWeightOpenSansBold">
                            IT\'S ALL ABOUT
                        </div>
                        <div class="sub-heading fontWeightOpenSansBold">
                             #INITTOWINIT
                        </div>'
                    );
                break;
            }
        }
        $this->getPage()->save();
        return $control;
    }

    public function render()
    {
        parent::renderEditable('CareerBlock1_Renderer');
    }

}
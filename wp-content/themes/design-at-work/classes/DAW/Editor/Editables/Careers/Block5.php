<?php

namespace DAW\Editor\Editables\Careers;

use MediaTown\Frameworks\FrontendEditor\Controls\InlineEditor;
use MediaTown\Frameworks\FrontendEditor\EditableAbstract;

class Block5 extends EditableAbstract{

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
            case 'BackgroundColor': {
    			$control = $this->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\ColorPicker($controlName))
                    ->setCaption("Background Color:");
        		break;
    		}
            case 'Image': {
    			$control = $this->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\ImageUploader($controlName))
                    ->setCaption("Image:");
        		break;
    		}
            case 'Heading': {
                $control = $this->addControl(new InlineEditor($controlName))
                    ->setOriginalValue('Take a Closer Look at DAW\'s Culture');
                break;
            }
            case 'Note': {
                $control = $this->addControl(new InlineEditor($controlName))
                    ->setOriginalValue('FLIP THROUGH DESIGN AT WORK\'S CULTURE BOOK');
                break;
            }
            case 'FooterText': {
                $control = $this->addControl(new InlineEditor($controlName))
                    ->setOriginalValue('to learn how out team stays connected to our clients, our community and each other.');
                break;
            }
        }
        $this->getPage()->save();
        return $control;
    }

    public function render()
    {
        parent::renderEditable('CareerBlock5_Renderer');
    }

}
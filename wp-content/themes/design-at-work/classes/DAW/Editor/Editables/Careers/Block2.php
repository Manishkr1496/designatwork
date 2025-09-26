<?php

namespace DAW\Editor\Editables\Careers;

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
            case 'Content': {
                $control = $this->addControl(new InlineEditor($controlName))
                    ->setOriginalValue(
                        'What makes Design At Work an elite Houston marketing firm and an awesome place to work? It starts with our culture, which centers around our philosophy: [ in it to win it ]. We work hard. 
                        We play hard. It\'s the way we do business. It\'s how we roll.
                        <br /><br />
                        We also live by a shared set of our Core Values that ground us and define our intense focus on 
                        our clients. We eat, breathe, sing and sleep these values. It\'s a state of mind. They\'re what 
                        define our culture now and tomorrow.'
                    );
                break;
            }
        }
        $this->getPage()->save();
        return $control;
    }

    public function render()
    {
        parent::renderEditable('CareerBlock2_Renderer');
    }

}
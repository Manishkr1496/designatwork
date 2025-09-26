<?php

namespace DAW\Editor\Editables\Careers;

use MediaTown\Frameworks\FrontendEditor\Controls\InlineEditor;
use MediaTown\Frameworks\FrontendEditor\EditableAbstract;

class Block3 extends EditableAbstract{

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
            case 'Heading': {
                $control = $this->addControl(new InlineEditor($controlName))
                    ->setOriginalValue(
                        '[ IN IT TO WIN IT VALUES ]'
                    );
                break;
            }
            case 'ImageList': {
    			$control = $this->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\DataList\Manager($controlName, [
                    \MediaTown\Frameworks\FrontendEditor\Controls\DataList\Manager::FEATURE_IMAGE
                ]))
                    ->setFeatureCaption(\MediaTown\Frameworks\FrontendEditor\Controls\DataList\Manager::FEATURE_IMAGE, "Image")
                    ->setCaption("Image List:");
        		break;
    		}
        }
        $this->getPage()->save();
        return $control;
    }

    public function render()
    {
        parent::renderEditable('CareerBlock3_Renderer');
    }

}
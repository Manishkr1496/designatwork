<?php

namespace DAW\Editor\Editables\Service;

use MediaTown\Frameworks\FrontendEditor\Controls\ImageUploader;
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
        $this->registerToPageLayout()
            ->enableInlineEditor()
            ->refreshPageOnEdit();
    }

    protected function getControlFromFactory($controlName)
    {
        $control = null;
        switch ($controlName){
            case "Background": {
                $control = $this->addControl(new ImageUploader($controlName))
                    ->setCaption("Edit Background:");
                break;
            }
            case "Header": {
                $control = $this->addControl(new InlineEditor($controlName))
                    ->setOriginalValue('Picture Perfect.');
                break;
            }
            case "SubHeader": {
                $control = $this->addControl(new InlineEditor($controlName))
                    ->setOriginalValue('You\'ve heard the saying, "Dress for the job you want, not the job you have." That applies to your company\'s image and brand as well. From development of a logo that makes an unforgettable first impression to graphic design integration that sustains it, Design At Work helps you develop an image that will showcase your company the way you want potential customers to view you - today and tomorrow.');
                break;
            }
        }
        $this->getPage()->save();
        return $control;
    }

    public function render()
    {
        parent::renderEditable('ServiceBlock1_Renderer');
    }

}
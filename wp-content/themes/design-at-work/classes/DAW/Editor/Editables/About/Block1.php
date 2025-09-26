<?php

namespace DAW\Editor\Editables\About;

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
        $this->enableInlineEditor()
            ->refreshPageOnEdit()
            ->registerToPageLayout();
    }

    protected function getControlFromFactory($controlName)
    {
        $control = null;
        switch($controlName){
            case 'Background': {
                $control = $this->addControl(new ImageUploader($controlName))
                    ->setCaption("Edit Background:");
                break;
            }
            case 'Header': {
                $control = $this->addControl(new InlineEditor($controlName))
                    ->setOriginalValue('All Together Now.');
                break;
            }
            case 'SubHeader': {
                $control = $this->addControl(new InlineEditor($controlName))
                    ->setOriginalValue('We get it. Nobody knows their business better than you. Nobody cares more about their business than you. So, when you\'re looking for marketing and advertising expertise, you need more than an agency - you need someone who shares your passion and commitment. You need Design At Work.');
            }
        }
        $this->getPage()->save();
        return $control;
    }

    public function render()
    {
        parent::renderEditable('AboutBlock1_Renderer');
    }

}
<?php

namespace DAW\Editor\Editables\Home;

use MediaTown\Frameworks\FrontendEditor\Controls\ImageUploader;
use MediaTown\Frameworks\FrontendEditor\Controls\InlineEditor;
use MediaTown\Frameworks\FrontendEditor\Controls\Link;
use MediaTown\Frameworks\FrontendEditor\EditableAbstract;
use MediaTown\Frameworks\FrontendEditor\Controls\Textbox;

class Block6 extends EditableAbstract
{

    public function __construct($name, $caption)
    {
        parent::__construct($name);
        $this->caption = $caption;
    }

    public function init()
    {
        $this->refreshPageOnEdit(true)
            ->registerToPageLayout();
    }

    protected function getControlFromFactory($controlName)
    {
        $control = null;
        switch ($controlName) {
            case 'WorkImage1': {
                $control = $this->addControl(new ImageUploader($controlName))->setCaption('Edit Work Image#1:');
                break;
            }
            case 'WorkImage2': {
                $control = $this->addControl(new ImageUploader($controlName))->setCaption('Edit Work Image#2:');
                break;
            }
            case 'WorkImage3': {
                $control = $this->addControl(new ImageUploader($controlName))->setCaption('Edit Work Image#3:');
                break;
            }
            case 'CheckOurWork': {
                $control = $this->addControl(new Textbox($controlName))
                    ->setCaption('Edit Check Out Our Work Link: <small>( Must start with http:// | https:// )</small>')
                    ->setValue('#');
                break;
            }
        }
        $this->getPage()->save();
        return $control;
    }

    public function render()
    {
        parent::renderEditable('HomeBlock6_Renderer');
    }
}
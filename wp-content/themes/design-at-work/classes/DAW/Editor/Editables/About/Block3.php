<?php

namespace DAW\Editor\Editables\About;

use MediaTown\Frameworks\FrontendEditor\Controls\DataList\Manager;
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
                    ->setOriginalValue('In other words, we\'re everything you need in a marketing department - all under one roof.');
                break;
            }
            case "FeatureList": {
                $control = $this->addControl(new Manager($controlName, [
                    Manager::FEATURE_IMAGE,
                    Manager::FEATURE_HEADER,
                    Manager::FEATURE_LINK_URL,
                    Manager::FEATURE_LINK_TRAGET
                ]))->setCaption("Features List")
                    ->setFeatureCaption(Manager::FEATURE_IMAGE, "Image:")
                    ->setFeatureCaption(Manager::FEATURE_HEADER, "Feature Title:")
                    ->setFeatureCaption(Manager::FEATURE_LINK_URL, "Link:")
                    ->setFeatureCaption(Manager::FEATURE_LINK_TRAGET, "Link Target:");
                break;
            }
        }
        $this->getPage()->save();
        return $control;
    }

    public function render()
    {
        parent::renderEditable('AboutBlock3_Renderer');
    }

}
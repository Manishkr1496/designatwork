<?php

namespace DAW\Editor\Editables\Home;

use MediaTown\Frameworks\FrontendEditor\Controls\ImageUploader;
use MediaTown\Frameworks\FrontendEditor\Controls\InlineEditor;
use MediaTown\Frameworks\FrontendEditor\Controls\Link;
use MediaTown\Frameworks\FrontendEditor\EditableAbstract;
use MediaTown\Frameworks\FrontendEditor\Controls\Textbox;
use MediaTown\Frameworks\FrontendEditor\Controls\DataList\Manager;

class Block7 extends EditableAbstract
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
            
            case 'CheckOurWork': {
                $control = $this->addControl(new Textbox($controlName))
                    ->setCaption('Edit Check Out Our Work Link: <small>( Must start with http:// | https:// )</small>')
                    ->setValue('#');
                break;
            }
            /*case 'WorkLists': {
                $control = $this->addControl(new \DAW\Editor\Controls\WorkList\Manager($controlName));
                break;
            }*/
            /*case "OurWorkList": {
                $control = $this->addControl(new Manager($controlName, [
                    Manager::FEATURE_IMAGE,
                    Manager::FEATURE_LINK_CAPTION,
                    Manager::FEATURE_LINK_URL,
                    Manager::FEATURE_LINK_TRAGET
                ]))->setCaption("Work List")
                    ->setFeatureCaption(Manager::FEATURE_IMAGE, "Image:")
                    ->setFeatureCaption(Manager::FEATURE_LINK_CAPTION, "Link Caption:")
                    ->setFeatureCaption(Manager::FEATURE_LINK_URL, "Link:")
                    ->setFeatureCaption(Manager::FEATURE_LINK_TRAGET, "Link Target:");
                break;
            }*/
            case "OurWorkList": {
                $control = $this->addControl(new Manager($controlName, [
                    Manager::FEATURE_IMAGE,
                    Manager::FEATURE_BACKGROUD_IMAGE,
                    Manager::FEATURE_LINK_CAPTION,
                    Manager::FEATURE_LINK_URL,
                    Manager::FEATURE_LINK_TRAGET
                ]))->setCaption("Work List")
                    ->setFeatureCaption(Manager::FEATURE_IMAGE, "Small Image:")
                    ->setFeatureCaption(Manager::FEATURE_BACKGROUD_IMAGE, "Large Image:")
                    ->setFeatureCaption(Manager::FEATURE_LINK_CAPTION, "Link Caption:")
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
        parent::renderEditable('HomeBlock7_Renderer');
    }
}
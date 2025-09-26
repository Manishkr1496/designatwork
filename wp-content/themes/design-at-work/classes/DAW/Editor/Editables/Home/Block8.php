<?php

namespace DAW\Editor\Editables\Home;

use MediaTown\Frameworks\FrontendEditor\Controls\ImageUploader;
use MediaTown\Frameworks\FrontendEditor\Controls\InlineEditor;
use MediaTown\Frameworks\FrontendEditor\Controls\Link;
use MediaTown\Frameworks\FrontendEditor\EditableAbstract;
use MediaTown\Frameworks\FrontendEditor\Controls\Textbox;
use MediaTown\Frameworks\FrontendEditor\Controls\DataList\Manager;

class Block8 extends EditableAbstract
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
            case "blockContentList": {
                $control = $this->addControl(new Manager($controlName, [
                    Manager::FEATURE_HEADER,
                    Manager::FEATURE_CONTENT,
                    Manager::FEATURE_LINK_CAPTION,
                    Manager::FEATURE_LINK_URL,
                    Manager::FEATURE_LINK_TRAGET
                ]))->setCaption("Block Content List")
                    ->setFeatureCaption(Manager::FEATURE_HEADER, "Title:")
                    ->setFeatureCaption(Manager::FEATURE_CONTENT, "Content:")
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
        parent::renderEditable('HomeBlock8_Renderer');
    }
}
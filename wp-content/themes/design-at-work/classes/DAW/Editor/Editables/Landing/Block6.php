<?php

namespace DAW\Editor\Editables\Landing;

use MediaTown\Frameworks\FrontendEditor\Controls\ImageUploader;
use MediaTown\Frameworks\FrontendEditor\Controls\InlineEditor;
use MediaTown\Frameworks\FrontendEditor\Controls\Link;
use MediaTown\Frameworks\FrontendEditor\Controls\StandardEditor;
use MediaTown\Frameworks\FrontendEditor\Controls\Textbox;
use MediaTown\Frameworks\FrontendEditor\Controls\ColorPicker;
use \MediaTown\Frameworks\FrontendEditor\Controls\DataList\Manager;
use MediaTown\Frameworks\FrontendEditor\EditableAbstract;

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
            ->enableInlineEditor()
            ->registerToPageLayout();
    }

    protected function getControlFromFactory($controlName)
    {
        $control = null;
        switch ($controlName) {
            case 'BackgroundColor': {
                $control = $this->addControl(new ColorPicker($controlName))
                    ->setCaption('Edit Background Color:');
                break;
            }
            case 'Heading': {
                $control = $this->addControl(new InlineEditor($controlName))
                    ->setOriginalValue('
                        <h2 class="heading">
                            don\'t take our word for it
                        </h2>
                        <p class="top-desc">
                            Click on our clients\' logos to see how we created successful marketing campaigns and strong brand identities for small businesses across most industries.
                        </p>
                    ');
                break;
            }
            case 'BlockContentList': {
    			$control = $blockContentList = new Manager($controlName,[
                    Manager::FEATURE_IMAGE,
                    Manager::FEATURE_HEADER,
                    Manager::FEATURE_SUB_HEADER,
                    Manager::FEATURE_CONTENT,
                    Manager::FEATURE_BACKGROUD_IMAGE,
                    Manager::FEATURE_LINK_URL
                ]);
                $blockContentList->setFeatureCaption( Manager::FEATURE_IMAGE, "Image:")
                    ->setFeatureCaption( Manager::FEATURE_HEADER, "Title:")
                    ->setFeatureCaption( Manager::FEATURE_SUB_HEADER, "Sub Title:")
                    ->setFeatureCaption( Manager::FEATURE_CONTENT, "Description:")
                    ->setFeatureCaption( Manager::FEATURE_BACKGROUD_IMAGE, "Right Icon (Optional):")
                    ->setFeatureCaption( Manager::FEATURE_LINK_URL, "Right Icon Link URL (Optional):");
                $this->addControl($blockContentList)->setCaption("Block Content List:");
    			break;
    		}
        }
        $this->getPage()->save();
        return $control;
    }

    public function render()
    {
        parent::renderEditable('LandingBlock6_Renderer');
    }
}
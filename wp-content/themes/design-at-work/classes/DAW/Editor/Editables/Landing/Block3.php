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
                $control = $this->addControl(new ColorPicker($controlName))
                    ->setCaption('Edit Background Color:');
                break;
            }
            case 'Heading': {
                $control = $this->addControl(new InlineEditor($controlName))
                    ->setOriginalValue('
                        <h2>
                            Houston-Based Design At Work <br /> 
                            offers Every Client:
                        </h2>           
                    ');
                break;
            }
            case 'BlockContentList': {
    			$control = $blockContentList = new Manager($controlName,[
                    Manager::FEATURE_IMAGE,
                    Manager::FEATURE_HEADER,
                    Manager::FEATURE_CONTENT,
                    Manager::FEATURE_LINK_URL
                ]);
                $blockContentList->setFeatureCaption( Manager::FEATURE_IMAGE, "Image:")
                    ->setFeatureCaption( Manager::FEATURE_HEADER, "Title:")
                    ->setFeatureCaption( Manager::FEATURE_CONTENT, "Description:")  
                    ->setFeatureCaption( Manager::FEATURE_CONTENT, "Link URL:");
                $this->addControl($blockContentList)->setCaption("Block Content List:");
    			break;
    		}
        }
        $this->getPage()->save();
        return $control;
    }

    public function render()
    {
        parent::renderEditable('LandingBlock3_Renderer');
    }

}
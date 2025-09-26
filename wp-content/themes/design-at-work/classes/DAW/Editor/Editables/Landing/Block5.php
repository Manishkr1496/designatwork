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
class Block5 extends EditableAbstract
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
                        <h2>
                            We\'re Taking Care of Business
                        </h2>
                        <p>
                            Click on our clients\' logos to see how we created successful marketing campaigns and strong brand
                            identities for small businesses across multiple industries.
                        </p>
                    ');
                break;
            }
            case 'LogoList': {
    			$control = $blockContentList = new Manager($controlName,[
                    Manager::FEATURE_IMAGE,
                    Manager::FEATURE_HEADER
                ]);
                $blockContentList->setFeatureCaption( Manager::FEATURE_IMAGE, "Logo:")
                    ->setFeatureCaption( Manager::FEATURE_HEADER, "Title:");
                $this->addControl($blockContentList)->setCaption("Logo List:");
    			break;
    		}
        }
        $this->getPage()->save();
        return $control;
    }

    public function render()
    {
        parent::renderEditable('LandingBlock5_Renderer');
    }
}
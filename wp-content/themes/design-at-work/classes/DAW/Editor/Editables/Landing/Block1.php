<?php

namespace DAW\Editor\Editables\Landing;

use MediaTown\Frameworks\FrontendEditor\Controls\ImageUploader;
use MediaTown\Frameworks\FrontendEditor\Controls\InlineEditor;
use MediaTown\Frameworks\FrontendEditor\Controls\Link;
use MediaTown\Frameworks\FrontendEditor\Controls\StandardEditor;
use MediaTown\Frameworks\FrontendEditor\Controls\Textbox;
use MediaTown\Frameworks\FrontendEditor\Controls\ColorPicker;
use MediaTown\Frameworks\FrontendEditor\EditableAbstract;

class Block1 extends EditableAbstract{

    public function __construct($name, $caption)
    {
        parent::__construct($name);
        $this->caption = $caption;
        $this->setEditButtonPosition(\MediaTown\Frameworks\FrontendEditor\EditableAbstract::POSITION_BOTTOM_LEFT);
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
                    ->setOriginalValue(
                        "<h1>
                            Let's get down to business - your business.
                        </h1>
                        <h2>
                            we're here to help you Grow.
                        </h2>"
                    );
                break;
            }
            case 'BabyImage': {
                $control = $this->addControl(new ImageUploader($controlName))
                    ->setCaption('Edit Baby Image:');
                break;
            }
            case 'Book15MinChat': {
                $control = $this->addControl(new Link($controlName))
                    ->setCaption("Edit Book A 15 Min Chat:")
                    ->setLinkCaption('book a 15 min chat')
                    ->setURL('#');
                break;
            }
        }
        $this->getPage()->save();
        return $control;
    }

    public function render()
    {
        parent::renderEditable('LandingBlock1_Renderer');
    }

}
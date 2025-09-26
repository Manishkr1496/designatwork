<?php

namespace DAW\Editor\Editables\Landing;

use MediaTown\Frameworks\FrontendEditor\Controls\ImageUploader;
use MediaTown\Frameworks\FrontendEditor\Controls\InlineEditor;
use MediaTown\Frameworks\FrontendEditor\Controls\Link;
use MediaTown\Frameworks\FrontendEditor\Controls\StandardEditor;
use MediaTown\Frameworks\FrontendEditor\Controls\Textbox;
use MediaTown\Frameworks\FrontendEditor\Controls\ColorPicker;
use MediaTown\Frameworks\FrontendEditor\EditableAbstract;

class Block4 extends EditableAbstract{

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
            case 'Image': {
                $control = $this->addControl(new ImageUploader($controlName))
                    ->setCaption('Edit Image:');
                break;
            }
            case 'Content': {
                $control = $this->addControl(new InlineEditor($controlName))
                    ->setOriginalValue('
                        <h3 class="title">
                            work with a team who wants your business to succeed just as much as you do!    
                        </h3>
                        <p class="desc">
                            Contact us today for a free consultation to discuss the strength of your marketing efforts.
                        </p>
                    ');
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
        parent::renderEditable('LandingBlock4_Renderer');
    }

}
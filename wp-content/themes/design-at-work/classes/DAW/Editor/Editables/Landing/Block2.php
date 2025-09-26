<?php

namespace DAW\Editor\Editables\Landing;

use MediaTown\Frameworks\FrontendEditor\Controls\ImageUploader;
use MediaTown\Frameworks\FrontendEditor\Controls\InlineEditor;
use MediaTown\Frameworks\FrontendEditor\Controls\Link;
use MediaTown\Frameworks\FrontendEditor\Controls\StandardEditor;
use MediaTown\Frameworks\FrontendEditor\Controls\Textbox;
use MediaTown\Frameworks\FrontendEditor\Controls\ColorPicker;
use MediaTown\Frameworks\FrontendEditor\EditableAbstract;

class Block2 extends EditableAbstract{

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
            case 'LeftColumnContent': {
                $control = $this->addControl(new InlineEditor($controlName))
                    ->setOriginalValue('
                        <p>
                            Work with a <span>Marketing Team</span> that Cares about Your Business Like You Do
                        </p>
                    ');
                break;
            }
            case 'RightColumnContent': {
                $control = $this->addControl(new InlineEditor($controlName))
                    ->setOriginalValue('
                        <p>
                            You know you need marketing. But as a business owner, you just don\'t have the time to do something about it. If only there was a one-stop marketing solution to help you generate leads and close business. Lucky for you, there\'s Design At Work.
                        </p>
                        <p>
                            <strong>Ask any of the hundreds of companies we\'ve worked with, and they\'ll tell you Design At Work is amazing at small and mid-size business marketing.</strong>
                        </p>
                        <p>
                            We can work as an extension of your marketing team or even replace your marketing department. With a flat monthly rate, you get account management, public relations, copywriting, graphic design and website development all under one roof.
                        </p>
                        <p>
                            And to us, you\'re not just another client. We share your commitment and passion for your business and work hard to help you succeed. Really, just ask around, and our clients will tell you there isn\'t a more dedicated marketing agency out there.
                        </p>
                    ');
                break;
            }
        }
        $this->getPage()->save();
        return $control;
    }

    public function render()
    {
        parent::renderEditable('LandingBlock2_Renderer');
    }

}
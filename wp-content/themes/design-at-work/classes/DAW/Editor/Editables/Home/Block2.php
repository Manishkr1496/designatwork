<?php

namespace DAW\Editor\Editables\Home;

use MediaTown\Frameworks\FrontendEditor\Controls\InlineEditor;
use MediaTown\Frameworks\FrontendEditor\Controls\Link;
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
            case 'LeftColumn': {
                $control = $this->addControl(new InlineEditor($controlName))
                    ->setOriginalValue('In your business, you\'re constantly looking for an edge to help you reach more potential customers, outpace your competition and increase your bottom line. marketing. Existing relationships and word-of-mouth can only get you so far. Taking your business to the next level requires effective marketing.');
                break;
            }
            case 'RightColumn': {
                $control = $this->addControl(new InlineEditor($controlName))
                    ->setOriginalValue('Since 1990, Design At Work has delivered branding, a0dvertising, marketing and public relations expertise to hundreds of businesses like yours. As a leading full-service Houston marketing and advertising agency, we help our clients develop a unique image, build awareness, generate buzz and create demand for their product or service. Leveraging a proven methodology, our team can function seamlessly as an extension of your marketing team or as a fully-outsourced marketing solution.');
                break;
            }
            case 'Link': {
                $control = $this->addControl(new Link($controlName))
                    ->setCaption("Edit Link:")
                    ->setLinkCaption('see what we can do')
                    ->setURL('#');
                break;
            }
        }
        $this->getPage()->save();
        return $control;
    }

    public function render()
    {
        parent::renderEditable('HomeBlock2_Renderer');
    }

}
<?php

namespace DAW\Editor\Editables\Careers;

use MediaTown\Frameworks\FrontendEditor\Controls\InlineEditor;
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
    			$control = $this->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\ColorPicker($controlName))
                    ->setCaption("Background Color:");
        		break;
    		}
            case 'Content': {
                $control = $this->addControl(new InlineEditor($controlName))
                    ->setOriginalValue(
                        'We love our team and we only hire the best. Our people love the high-energy, fast-paced atmosphere, our amazing clients and the employee anniversary perks, to name just a few things.
                        <br /><br />
                        If you\'re a hardworking and talented creative professional interested in joining a phenomenal team, we\'d love to hear from you. To apply for one of the coolest marketing jobs Houston has to offer, email your resume and portfolio/samples to  <span class="fontWeightOpenSansSemiBold" style="color: #00929f;">jobs@designatwork.com</span>. If we have an open position that matches your qualifications, we\'ll call you. Please note: Phone calls or resumes sent to an alternate email address will not be considered.'
                    );
                break;
            }
        }
        $this->getPage()->save();
        return $control;
    }

    public function render()
    {
        parent::renderEditable('CareerBlock4_Renderer');
    }

}
<?php

namespace DAW\Editor\Editables\Service;

use MediaTown\Frameworks\FrontendEditor\Controls\InlineEditor;
use MediaTown\Frameworks\FrontendEditor\EditableAbstract;

class Block3 extends EditableAbstract{

    public function __construct($name, $caption)
    {
        parent::__construct($name);
        $this->caption = $caption;
    }

    public function init()
    {
        $this->registerToPageLayout()
            ->enableInlineEditor()
            ->refreshPageOnEdit();
    }

    protected function getControlFromFactory($controlName)
    {
        $control = null;
        switch ($controlName){
            case "Content": {
                $control = $this->addControl(new InlineEditor($controlName))
                    ->setOriginalValue('
                        <div class="row">
                            <div class="col-md-4">
                                <ul class="other-services-list-box fontWeightOpenSansLight">
                                    <li>
                                        Print + Online Ads
                                        <span>.................................</span>
                                    </li>
                                    <li>
                                        Brochures
                                        <span>.................................</span>
                                    </li>
                                    <li>
                                        Mailers + Invitations
                                        <span>.................................</span>
                                    </li>
                                    <li>
                                        Flyers
                                    </li>
                                </ul>
                            </div>
                            <div class="col-md-4">
                                <ul class="other-services-list-box fontWeightOpenSansLight">
                                    <li>
                                        Signage
                                        <span>.................................</span>
                                    </li>
                                    <li>
                                        Billboards
                                        <span>.................................</span>
                                    </li>
                                    <li>
                                        Promotional Items
                                        <span>.................................</span>
                                    </li>
                                    <li>
                                        Stationery
                                    </li>
                                </ul>
                            </div>
                            <div class="col-md-4">
                                <ul class="other-services-list-box fontWeightOpenSansLight">
                                    <li>
                                        Sales Presentations
                                        <span>.................................</span>
                                    </li>
                                    <li>
                                        Trade Show  + Event Materials
                                        <span>.................................</span>
                                    </li>
                                    <li>
                                        Product Packaging
                                        <span>.................................</span>
                                    </li>
                                    <li>
                                        Vehicle Graphics + Wraps
                                    </li>
                                </ul>
                            </div>
                        </div>
                    ');
                break;
            }
        }
        $this->getPage()->save();
        return $control;
    }

    public function render()
    {
        parent::renderEditable('ServiceBlock3_Renderer');
    }

}
<?php

namespace MediaTown\Frameworks\FrontendEditor\Editables\ModalCreator;

use MediaTown\Frameworks\FrontendEditor\ControlAbstract;

final class ModalManagerControl extends ControlAbstract{

    public function __construct($name)
    {
        parent::__construct(uniqid('ModalManager-'), $name, ControlAbstract::TYPE_CONTROL_CUSTOM);
    }

    public function render()
    {
        require 'views/ModalManagerControl.phtml';
    }

    public function saveControl()
    {
        $orderedControls = array();
        if(!empty($_REQUEST['corderModalManager'])){
            foreach($_REQUEST['corderModalManager'] as $order){
                $orderedControls[] = $this->controls[$order];
            }
        }
        $this->controls = $orderedControls;
    }

    public function addNewModal()
    {
        $control = new ModalControl(uniqid('ModalControl-'));
        $control->setParentControl($this);
        return $this->addControl($control);
    }
}
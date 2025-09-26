<?php

namespace MediaTown\Frameworks\FrontendEditor\Editables\ModalCreator;

use MediaTown\Frameworks\FrontendEditor\ControlAbstract;
use MediaTown\Frameworks\FrontendEditor\Controls\ColorPicker;
use MediaTown\Frameworks\FrontendEditor\Controls\DropDown;
use MediaTown\Frameworks\FrontendEditor\Controls\Radio;
use MediaTown\Frameworks\FrontendEditor\Controls\StandardEditor;
use MediaTown\Frameworks\FrontendEditor\Controls\Textbox;

final class ModalControl extends ControlAbstract{

    public function __construct($name){
        parent::__construct(uniqid('ModalControlId-'), $name, ControlAbstract::TYPE_CONTROL_CUSTOM);
    }

    public function init()
    {
        $this->addControl(new Textbox("ModalTitle"))
            ->setCaption("Modal Title: <small>( will be displayed in modal header )</small>");
        $this->addControl(new Radio("ShowModalHeader"))
            ->setCaption("Show Modal Header: <small>( Modal header render with close modal button )</small>")
            ->setOptions([1 => 'Yes, show modal header', 0 => 'Hide modal header'])
            ->setValue(1);
        $this->addControl(new Radio("ShowModalFooter"))
            ->setCaption("Show Modal Footer: <small>( Modal Footer will be rendered with close modal button )</small>")
            ->setOptions([1 => 'Yes, show modal footer', 0 => 'Hide modal footer'])
            ->setValue(0);
        $this->addControl(new StandardEditor("ModalContent"))
            ->setCaption("Modal Content: <small>( will be displayed in modal body )</small>");
        $this->addControl(new DropDown("ModalStyle"))
            ->setCaption("Select Modal Style:")
            ->setOptions(['normal' => 'Normal Mode', 'fullscreen' => 'Full Screen Mode']);
        $this->addControl(new ColorPicker("ModalBackgroundColor"))
            ->setCaption("Modal Background Color:")
            ->setValue('ffffff');
        $this->addControl(new ColorPicker("ModalForegroundColor"))
            ->setCaption("Modal Foreground Color:")
            ->setValue('000000');
        $this->addControl(new DropDown("ModalTransparency"))
            ->setCaption("Modal Transparency:")
            ->setOptions([100 => 'No Transparency', 95 => '5% Transparent', 90 => '10% Transparent', 85 => '15% Transparent', 80 => '20% Transparent', 70 => '30% Transparent', 60 => '40% Transparent', 50 => '50% Transparent', 40 => '60% Transparent'])
            ->setValue(100);
    }

    public function render(){
        require 'views/ModalControl.phtml';
    }

    public function saveControl()
    {
        $modalTitle = trim($_REQUEST['ModalTitle']);
        if(empty($modalTitle))
            throw new \Exception('Modal Title is required field.');
        $this->getControlByName("ModalTitle")->saveControl();
        $this->getControlByName("ShowModalHeader")->saveControl();
        $this->getControlByName("ShowModalFooter")->saveControl();
        $this->getControlByName("ModalContent")->saveControl();
        $this->getControlByName("ModalStyle")->saveControl();
        $this->getControlByName("ModalBackgroundColor")->saveControl();
        $this->getControlByName("ModalForegroundColor")->saveControl();
        $this->getControlByName("ModalTransparency")->saveControl();
    }

}
<?php 

    namespace DAW\Editor\Controls\OurWork;
    
    use MediaTown\Frameworks\FrontendEditor\Controls\StandardEditor;
    use MediaTown\Frameworks\FrontendEditor\Controls\DropDown;
    
    class Entry extends \MediaTown\Frameworks\FrontendEditor\ControlAbstract{
        
        public function __construct($name){
            parent::__construct(uniqid('OurWork_'), $name, \MediaTown\Frameworks\FrontendEditor\ControlAbstract::TYPE_CONTROL_CUSTOM);
        }
        
        public function init(){
            $this->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\StandardEditor("Content"));
            $this->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\ImageUploader("Image"));
            $this->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\Textbox("LinkUrl")); 
            $this->addControl(new DropDown("OverlayColor"))
                ->setCaption("Overlay Color:")
                ->setOptions(['bg-green' => 'Green', 'bg-orange' => 'Orange', 'bg-purple' => 'Purple'])
                ->setValue('bg-purple');
            $this->addControl(new DropDown("OverlayPosition"))
                ->setCaption("Overlay Color:")
                ->setOptions(['slide-top' => 'Top', 'slide-right' => 'Right', 'slide-bottom' => 'Bottom', 'slide-left' => 'Left',])
                ->setValue('slide-top');
        }
        
        public function render(){
               require 'views/entry.phtml';
        }
        
        public function saveControl(){
            $request = $this->getRequest();
            $this->getControlByName('Content')->saveControl();
            $this->getControlByName('Image')->saveControl();
            $this->getControlByName('LinkUrl')->saveControl();
            $this->getControlByName('OverlayColor')->saveControl();
            $this->getControlByName('OverlayPosition')->saveControl();
        }    
    }
    

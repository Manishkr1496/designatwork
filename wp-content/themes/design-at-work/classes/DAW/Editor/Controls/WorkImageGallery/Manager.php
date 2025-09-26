<?php

    namespace DAW\Editor\Controls\WorkImageGallery;
    
    class Manager extends \MediaTown\Frameworks\FrontendEditor\ControlAbstract{
        
        public function __construct($name, $settings = null){
            parent::__construct(uniqid('WorkImageGallery_'), $name, \MediaTown\Frameworks\FrontendEditor\ControlAbstract::TYPE_CONTROL_CUSTOM);
        }
        
        public function render(){
            require 'views/manager.phtml';
        }
        
        public function saveControl(){
            //will save the list sequence
            $orderedControls = array();
            foreach($_REQUEST['corder1'] as $order){
                $orderedControls[] = $this->controls[$order];
            }
            $this->controls = $orderedControls;
        }
        
        public function addNewImage(){
            $control = new Entry(uniqid('WorkImageGalleryId_'), uniqid('WorkImageGalleryName_'));
            $control->setParentControl($this);
            $control->setEditable($this->getEditable());
            $this->addControl($control);
            foreach($control->getControls() as $ctrl){
                if($ctrl->getType() == \MediaTown\Frameworks\FrontendEditor\ControlAbstract::TYPE_CONTROL_IMAGE)
                    $ctrl->setEditable($this->getEditable());
            }
            return $control;
        }
    }
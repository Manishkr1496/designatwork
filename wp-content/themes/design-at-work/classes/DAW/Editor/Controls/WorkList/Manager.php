<?php

    namespace DAW\Editor\Controls\WorkList;
    
    class Manager extends \MediaTown\Frameworks\FrontendEditor\ControlAbstract{
        
        public function __construct($name, $settings = null){
            parent::__construct(uniqid('WorkList_'), $name, \MediaTown\Frameworks\FrontendEditor\ControlAbstract::TYPE_CONTROL_CUSTOM);
        }
        
        public function render(){
            require 'views/manager.phtml';
        }
        
        public function saveControl(){
            //will save the list sequence
            $orderedControls = array();
            foreach($_REQUEST['corder3'] as $order){
                $orderedControls[] = $this->controls[$order];
            }
            $this->controls = $orderedControls;
        }
        
        public function addNewImage(){
            $control = new Entry(uniqid('WorkListId_'), uniqid('WorkListName_'));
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
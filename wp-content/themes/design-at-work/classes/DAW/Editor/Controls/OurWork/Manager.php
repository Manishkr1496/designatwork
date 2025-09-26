<?php

    namespace DAW\Editor\Controls\OurWork;
    
    class Manager extends \MediaTown\Frameworks\FrontendEditor\ControlAbstract{
        
        public function __construct($name, $settings = null){
            parent::__construct(uniqid('OurWork_'), $name, \MediaTown\Frameworks\FrontendEditor\ControlAbstract::TYPE_CONTROL_CUSTOM);
        }
        
        public function render(){
            require 'views/manager.phtml';
        }
        
        public function saveControl(){
            //will save the list sequence
            $orderedControls = array();
            foreach($_REQUEST['corder'] as $order){
                $orderedControls[] = $this->controls[$order];
            }
            $this->controls = $orderedControls;
        }
        
        public function addNewWork(){
            $control = new Entry(uniqid('workId_'), uniqid('workName_'));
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
<?php 

    namespace DAW\Editor\Controls\WorkImageGallery;
    
    use MediaTown\Frameworks\FrontendEditor\Controls\StandardEditor;
    use MediaTown\Frameworks\FrontendEditor\Controls\DropDown;
    
    class Entry extends \MediaTown\Frameworks\FrontendEditor\ControlAbstract{
        
        public function __construct($name){
            parent::__construct(uniqid('WorkImageGallery'), $name, \MediaTown\Frameworks\FrontendEditor\ControlAbstract::TYPE_CONTROL_CUSTOM);
        }
        
        public function init(){
            $this->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\ImageUploader("Image"));
            $this->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\Textbox("ImageLinkUrl"));
            $this->addControl(new DropDown("ImageContainer"))
                ->setCaption("Choose Image Container:")
                ->setOptions(['small' => 'Small', 'medium' => 'Medium', 'large' => 'Large'])
                ->setValue('small');
        }
        
        public function render(){
            if(!$this->hasControl("ImageLinkUrl")){
                $this->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\Textbox("ImageLinkUrl"));
                $this->getEditable()->getPage()->save();  
            }
            require 'views/entry.phtml';
        }
        
        public function saveControl(){
            $request = $this->getRequest();
            $this->getControlByName('Image')->saveControl();
            $this->getControlByName('ImageContainer')->saveControl();
            $this->getControlByName('ImageLinkUrl')->saveControl();
        }    
    }
    

<?php 

    namespace DAW\Editor\Controls\WorkList;
    
    use MediaTown\Frameworks\FrontendEditor\Controls\StandardEditor;
    use MediaTown\Frameworks\FrontendEditor\Controls\DropDown;
    use MediaTown\Frameworks\FrontendEditor\Controls\DataList\Manager;
    
    class Entry extends \MediaTown\Frameworks\FrontendEditor\ControlAbstract{
        
        public function __construct($name){
            parent::__construct(uniqid('WorkList'), $name, \MediaTown\Frameworks\FrontendEditor\ControlAbstract::TYPE_CONTROL_CUSTOM);
        }
        
        public function init(){
            $this->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\ImageUploader("Image"));
            $this->addControl(new Manager("SlideList", [
                Manager::FEATURE_IMAGE,
                Manager::FEATURE_LINK_CAPTION,
                Manager::FEATURE_LINK_URL,
                Manager::FEATURE_LINK_TRAGET
            ]))->setCaption("Slide List")
                ->setFeatureCaption(Manager::FEATURE_IMAGE, "Image:")
                ->setFeatureCaption(Manager::FEATURE_LINK_CAPTION, "Link Caption:")
                ->setFeatureCaption(Manager::FEATURE_LINK_URL, "Link:")
                ->setFeatureCaption(Manager::FEATURE_LINK_TRAGET, "Link Target:");
        }
        
        public function render(){
            require 'views/entry.phtml';
        }
        
        public function saveControl(){
            $request = $this->getRequest();
            $this->getControlByName('Image')->saveControl();
            $this->getControlByName('SlideList')->saveControl();
        }    
    }
    

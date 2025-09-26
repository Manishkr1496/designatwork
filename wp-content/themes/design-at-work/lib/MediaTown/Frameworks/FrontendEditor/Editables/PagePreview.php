<?php

    namespace MediaTown\Frameworks\FrontendEditor\Editables;
    
    use MediaTown\Frameworks\FrontendEditor\EditableAbstract;
    use MediaTown\Frameworks\FrontendEditor\Engine;
    use MediaTown\Frameworks\FrontendEditor\PageAbstract;

    final class PagePreview extends EditableAbstract{
        
        private static $instance = null;
        
        public function __construct(PageAbstract $page){
            parent::__construct("PagePreview");
        }
        
        public static function getInstance(PageAbstract $page){
            if($page->hasEditable("PagePreview")){
                self::$instance = $page->getEditableByName("PagePreview");
            }else{
                self::$instance = new PagePreview($page);
                $page->addEditable(self::$instance);
                $page->save();
            }
            return self::$instance;
        }
        
        public function renderSilent($renderCallback = null){
            if(Engine::getInstance()->isEditorEnabled())
                require 'views/PagePreview.phtml';
        }
        
    }
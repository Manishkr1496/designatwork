<?php

namespace MediaTown\Frameworks\FrontendEditor\Editables\ModalCreator;

use MediaTown\Frameworks\FrontendEditor\EditableAbstract;
use MediaTown\Frameworks\FrontendEditor\Engine;
use MediaTown\Frameworks\FrontendEditor\PageAbstract;

final class ModalManager extends EditableAbstract{

    private static $instance = null;

    public function __construct(PageAbstract $page){
        parent::__construct("ModalManager");
    }

    public function init()
    {
        $this->addControl(new ModalManagerControl("Manager"));
        $this->refreshPageOnEdit(true);
    }

    public function renderSilent($renderCallback = null)
    {
        require 'views/ModalManager.phtml';
    }
    
    public static function getInstance(PageAbstract $page){
        if($page->hasEditable("ModalManager")){
            self::$instance = $page->getEditableByName("ModalManager");
        }else{
            self::$instance = new ModalManager($page);
            $page->addEditable(self::$instance);
            $page->save();
        }
        return self::$instance;
    }

}
<?php

namespace MediaTown\Frameworks\FrontendEditor\Editables;

use MediaTown\Frameworks\FrontendEditor\Controls\Textarea;
use MediaTown\Frameworks\FrontendEditor\EditableAbstract;
use MediaTown\Frameworks\FrontendEditor\PageAbstract;

final class MenuManager extends EditableAbstract{

    public static function getInstance(PageAbstract $pageInstance, $name, $caption){
        if($pageInstance->hasEditable($name))
            return $pageInstance->getEditableByName($name);
        $menuManager = new MenuManager($name, $caption);
        $pageInstance->addEditable($menuManager);
        $pageInstance->save();
        return $menuManager;
    }

    public function __construct($name, $caption)
    {
        parent::__construct($name);
        $this->setCaption($caption);
    }

    public function init()
    {
        $this->setEditButtonCaption($this->getCaption());
        $this->refreshPageOnEdit(true);
    }

    protected function getControlFromFactory($controlName)
    {
        $control = null;
        switch($controlName){
            case 'MenuData': {
                $control = $this->addControl(new Textarea($controlName));
                break;
            }
        }
        $this->getPage()->save();
        return $control;
    }

    public function getFrontendEditor() {
        require 'views/MenuManager.phtml';
    }

}
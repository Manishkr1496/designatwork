<?php

namespace MediaTown\Frameworks\FrontendEditor;

use DeepCopy\DeepCopy;

class GlobalPage extends PageAbstract{

    public function __construct( $id, $name ) {
        parent::__construct( $id, $name );
    }

    /**
     * @param $id
     *
     * @return GlobalPage
     */
    public static function initialize($id){
        if(Engine::getInstance()->hasPage($id)){
            return Engine::getInstance()->getPage($id);
        }else{
            $globalPage = new GlobalPage($id, $id);
            return Engine::getInstance()->registerPage($globalPage);
        }
    }

    /**
     * @param EditableAbstract $editable
     *
     * @return $this|bool
     */
    public function addEditableByType(EditableAbstract $editable){
        $editableCollection = $this->getEditables();
        foreach($editableCollection as $entry){
            if(get_class($entry) == get_class($editable))
                return false;
        }
        $deepCopy = new DeepCopy();
        $editableCopy = $deepCopy->copy($editable);
        $editableCopy->setPage($this);
        $this->addEditable($editableCopy, true);
        $this->save();
        return $this;
    }

    /**
     * @param EditableAbstract $editable
     *
     * @return bool|EditableAbstract
     */
    public function getEditableByType(EditableAbstract $editable){
        $editableCollection = $this->getEditables();
        foreach($editableCollection as $entry){
            if(get_class($entry) == get_class($editable))
                return $entry;
        }
        return false;
    }

    /**
     * @param EditableAbstract $editable
     *
     * @return bool
     */
    public function saveEditableByType(EditableAbstract $editable){
        $editableCollection = $this->getEditables();
        foreach($editableCollection as $entry){
            if(get_class($entry) == get_class($editable)){
                $this->removeEditable($entry->getName());
                $deepCopy = new DeepCopy();
                $editableCopy = $deepCopy->copy($editable);
                $editableCopy->setPage($this);
                $this->addEditable($editableCopy, true);
                $this->save();
                return true;
            }
        }
        return false;
    }

    /**
     * @param EditableAbstract $editable
     *
     * @return bool
     */
    public function removeEditableByType(EditableAbstract $editable){
        $editableCollection = $this->getEditables();
        foreach($editableCollection as $entry) {
            if ( get_class( $entry ) == get_class( $editable ) ) {
                $this->removeEditable( $entry );
                $this->save();

                return true;
            }
        }
        return false;
    }

}
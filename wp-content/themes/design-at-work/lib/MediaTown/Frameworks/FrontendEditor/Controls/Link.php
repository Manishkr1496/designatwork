<?php

namespace MediaTown\Frameworks\FrontendEditor\Controls;

use MediaTown\Frameworks\FrontendEditor\ControlAbstract;
use MediaTown\Frameworks\FrontendEditor\Engine;

class Link extends \MediaTown\Frameworks\FrontendEditor\ControlAbstract{

    private $_linkType = 'url';
    private $_linkURL = null;
    private $_linkTarget = '_self';
    private $_linkCaption = 'Link';
    private $_linkAnchor = null;
    private $_linkModal = null;
    private $_linkHubspotCTA = null;

    public function __construct($name){
        usleep(10);
        parent::__construct(uniqid('CMSControlLink_'), $name);
    }

    /**
     * @param $name
     * @param $arguments
     *
     * @return bool|null|string|ControlAbstract
     */
    public function __call($name, $arguments){
        switch($name){
            case 'getType': return $this->_linkType;
            case 'getURL': return $this->_linkURL;
            case 'getTarget': return $this->_linkTarget;
            case 'getLinkCaption': return $this->_linkCaption;
            case 'getAnchor': return $this->_linkAnchor;
            case 'getModal': return $this->_linkModal;
            case 'getHubspotCTA': return $this->_hubspotCTA;
            case 'isURL': return ($this->_linkType == 'url' ? true : false);
            case 'isAnchor': return ($this->_linkType == 'anchor');
            case 'isModal': return ($this->_linkType == 'modal');
            case 'isHubspotCTA': return ($this->_linkType == 'hubcta');
            case 'isEmpty': {
                $caption = trim($this->_linkCaption);
                return empty($caption);
            }
            case 'setLinkCaption': $this->_linkCaption = $arguments[0]; return $this;
            case 'setURL': $this->_linkURL = $arguments[0]; return $this;
        }
    }

    public function getValue(){
        if($this->_linkType == 'url'){
            $html = '<a href="'.$this->_linkURL.'" target="'.$this->_linkTarget.'">'.$this->_linkCaption.'</a>';
        }else if($this->_linkType == 'anchor'){
            $html = '<a href="javascript:" onclick="$(\'html,body\').animate({scrollTop: ($(\''.$this->_linkAnchor.'\').offset().top - 50)})">'.$this->_linkCaption.'</a>';
        }else if($this->_linkType == 'modal'){
            $html = '<a href="#' . $this->_linkModal . '" data-toggle="modal">' . $this->_linkCaption . '</a>';
        }else if($this->_linkType == 'hubcta'){
            if(Engine::getInstance()->isEditorEnabled()) {
                $html = '<a href="javascript:;" class="btn btn-default" style="background: #ddd;">HubCTA</a>';
            }else{
                $html = '{% cta "' . $this->getId().'" label="Select A CTA" '.(empty($this->_linkHubspotCTA) ? '' : ", guid='".$this->_linkHubspotCTA."'").' %}';
            }
        }
        return $html;
    }

    public function render(){
        ob_start();
        require 'views/Link.phtml';
        return ob_get_clean();
    }

    public function saveControl(){
        $this->_linkType = $_REQUEST[$this->name]['_linkType'];
        $this->_linkURL = $_REQUEST[$this->name]['_linkURL'];
        $this->_linkTarget = $_REQUEST[$this->name]['_linkTarget'];
        $this->_linkCaption = $_REQUEST[$this->name]['_linkCaption'];
        $this->_linkAnchor = (isset($_REQUEST[$this->name]['_linkAnchor']) ? $_REQUEST[$this->name]['_linkAnchor'] : '');
        $this->_linkModal = (isset($_REQUEST[$this->name]['_linkModal']) ? $_REQUEST[$this->name]['_linkModal'] : '');
        $this->_linkHubspotCTA = (isset($_REQUEST[$this->name]['_linkHubspotCTA']) ? $_REQUEST[$this->name]['_linkHubspotCTA'] : '');
        $this->saveExtensions();
    }

}
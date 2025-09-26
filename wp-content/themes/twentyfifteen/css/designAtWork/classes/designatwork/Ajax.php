<?php

    namespace designatwork;
    
    use stdClass;
    use Exception;
    
    class Ajax extends \MediaTown\Helpers\AjaxHandler{
        
        public function __construct(){
            parent::__construct($this);
        }
        
        public static function initialize(){
            new Ajax();
        }
        
        /** DO NOT EDIT ANYTHING ABOVE THIS **/
       
        
        
    }
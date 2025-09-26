<?php

namespace DAW;

use stdClass;
use Exception;

use MediaTown\Frameworks\FrontendEditor\Helpers\Response;
use MediaTown\Helpers\AjaxHandler;

class Ajax extends AjaxHandler
{

    public function __construct()
    {
        parent::__construct($this);
    }

    public static function initialize()
    {
        new Ajax();
    }

    /** DO NOT EDIT ANYTHING ABOVE THIS **/
    
    public function loadmorepostsHandler(){
        $response = new stdClass;
        $response->error = false;
        $response->success = false;
        
        try{
            $pageSize = 4;
            $page = $this->getRequest()->page_no;
            $posts = get_posts(array(
                'post_type' => 'post',
                'post_status' => 'publish',
                'posts_per_page' => -1,
                'fields' => 'ids'
            ));
            
            $totalPages = ceil(count($posts) / $pageSize);
            if($page > $totalPages) $page = 1;
            
            $posts = get_posts(array(
                'post_type' => 'post',
                'post_status' => 'publish',
                'posts_per_page' => $pageSize,
                'paged' => $page,
                'fields' => 'ids'
            ));
            
            $this->getResponse()->posts = $posts;
            $response->posts = $this->getResponse()->renderScript(get_template_directory() . '/classes/DAW/views/loadmoreposts.phtml', false, true);
            $response->totalPages = $totalPages;
            $response->success = true;
        }catch(Exception $e){
            $response->error = true;
            $response->errorMessage = $e->getMessage();
        }
        
        $this->getResponse()->sendJSON($response);
    }
    
    public function loadmoreresultHandler(){
        $response = new stdClass;
        $response->error = false;
        $response->success = false;
        //var_dump($_REQUEST);
        try{
            $pageSize = 10;
            $keyword = $this->getRequest()->keyword;
            $page = $this->getRequest()->page_no;
            $blogResult = get_posts(array(
                'post_type' => 'post',
                'post_status' => 'publish',
                'posts_per_page' => -1,
                's' => $keyword,
                'fields' => 'ids'
            ));
            
            $totalPages = ceil(count($blogResult) / $pageSize);
            if($page > $totalPages) $page = 1;
            
            $blogResult = get_posts(array(
                'post_type' => 'post',
                'post_status' => 'publish',
                'posts_per_page' => $pageSize,
                'paged' => $page,
                's' => $keyword,
                'fields' => 'ids'
            ));
            
            $this->getResponse()->blogResult = $blogResult;
            $response->blogResult = $this->getResponse()->renderScript(get_template_directory() . '/classes/DAW/views/loadmoreresult.phtml', false, true);
            $response->totalPages = $totalPages;
            $response->success = true;
        }catch(Exception $e){
            $response->error = true;
            $response->errorMessage = $e->getMessage();
        }
        
        $this->getResponse()->sendJSON($response);
    }
    
    public function loadmorecategorypostsHandler(){
        $response = new stdClass;
        $response->error = false;
        $response->success = false;
        
        try{
            $pageSize = 4;
            $page = $this->getRequest()->page_no;
            $termId = $this->getRequest()->term_id;
            $posts = get_posts(array(
                'post_type' => 'post',
                'post_status' => 'publish',
                'posts_per_page' => -1,
                'fields' => 'ids',
                'tax_query' => array(
                    array(
                        'taxonomy' => 'category',
                        'field' => 'term_id',
                        'terms' => $termId
                    )
                )
            ));
            
            $totalPages = ceil(count($posts) / $pageSize);
            if($page > $totalPages) $page = 1;
            
            $posts = get_posts(array(
                'post_type' => 'post',
                'post_status' => 'publish',
                'posts_per_page' => $pageSize,
                'paged' => $page,
                'fields' => 'ids',
                'tax_query' => array(
                    array(
                        'taxonomy' => 'category',
                        'field' => 'term_id',
                        'terms' => $termId
                    )
                )
            ));
            
            $this->getResponse()->posts = $posts;
            $response->posts = $this->getResponse()->renderScript(get_template_directory() . '/classes/DAW/views/loadmoreposts.phtml', false, true);
            $response->totalPages = $totalPages;
            $response->success = true;
        }catch(Exception $e){
            $response->error = true;
            $response->errorMessage = $e->getMessage();
        }
        
        $this->getResponse()->sendJSON($response);
    }
    
    public function contactHandler(){
        $response = new stdclass;
        $response->error = false;
        $response->success = false;
            
        try{
            $fname = trim($this->getRequest()->first_name);
            $lname = trim($this->getRequest()->last_name);
            $company = trim($this->getRequest()->company);
            $email = trim($this->getRequest()->email);
            $phone = trim($this->getRequest()->phone);
            $website = trim($this->getRequest()->website);
            $subject = trim($this->getRequest()->subject);
            $message = trim($this->getRequest()->message);
            
            if(empty($fname) || empty($lname) || empty($email) || empty($phone) || empty($subject) || empty($message))
                throw new Exception("Mandatory fields are found empty.");
            if(!preg_match('#@#i', $email))
                throw new Exception("Invalid email address");
            $message = \Swift_Message::newInstance()
                ->setSubject("New Contact form received")
                ->setTo(unserialize(NOTIFICATION_EMAILS))
                ->setBody(
                    '<html><head><title>New Contact form received</title></head><body>' .
                    '<p>New Contact form has been received. Please find the details below:</p>' .
                    '<ul><li><strong>Name:</strong> '.$fname.' '.$lname.'</li>' .
                    '<li><strong>Company:</strong> '.$company.'</li>' .
                    '<li><strong>Email:</strong> '.$email.'</li>' .
                    '<li><strong>Phone:</strong> '.$phone.'</li>' .
                    '<li><strong>Website:</strong> '.$website.'</li>' .
                    '<li><strong>Subject:</strong> '.$subject.'</li>' .
                    '<li><strong>Message:</strong> '.$message.'</li></ul>' .
                    "<br /><p><em><strong>DesignAtWork...</strong></em></p>" .
                    '</body></html>',
                    'text/html',
                    'utf8'
                );
            
            \MediaTown\Helpers\Mailer::getInstance()->send($message);
            
            $response->success = true;                 
            
        }catch(Exception $e){
            $response->error = true;
            $response->errorMessage = $e->getMessage();
        }
        
        $this->getResponse()->sendJSON($response);    
    }

}

<?php

    require_once 'vendor/autoload.php';
    
    add_action('init', function(){
       global $wp_query;
        
        //initializing Editor System
        $enableEditor = false;
        if(is_user_logged_in() and !isset($_REQUEST['mtm-editor-preview'])){
            $roles = wp_get_current_user()->roles;
            if(in_array('administrator', $roles) || in_array('editor', $roles)) $enableEditor = true;
        }
        if(isset($_REQUEST['mtm-editor-preview']))
            show_admin_bar(false);
        \MediaTown\Frameworks\FrontendEditor\Engine::initialize(array(
            'enableEditor' => $enableEditor,
            'mode' => \MediaTown\Frameworks\FrontendEditor\Engine::MODE_PAGE_CREATOR,
            'appBaseURL' => '/designatwork/',
            'assetsBaseURL' => 'http://localhost/stlawyers/wp-content/themes/designAtWork/bower_components',
            'databaseSettingsTable' => 'wp_editor_settings',
            'optimizeEditorJS' => false,
            'database' => array(
                'server' => 'localhost',
                'username' => 'root',
                'password' => '123456',
                'schema' => 'designatwork',
                'port' => 3306
            ),
            'imageManager' => array(
                'baseURL' => '/uploads',
                'uploadDir' => ABSPATH . '/wp-content/uploads'
            ),
            'fileManager' => array(
                'baseURL' => '/uploads',
                'uploadDir' => ABSPATH . '/wp-content/uploads'
            ),
            'params' => array(
                'wp_query' => $wp_query
            )
        ));
        
        //Initializing AJAX Engine
        \designatwork\Ajax::initialize();
        //Initializing WP Admin Message System
        \MediaTown\Helpers\WPAdminMessages::initialize();
    });
   
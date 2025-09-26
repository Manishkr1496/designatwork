<?php

require_once 'vendor/autoload.php';

define('NOTIFICATION_EMAILS', serialize(array(
    //'paul.c@mediatownmarketing.com',
    //'john@designatwork.com',
    //'tricia@designatwork.com',
    'devman2@mediatownmarketing.com',
)));

add_action('init', function(){
    global $wp_query;
    add_post_type_support('page', 'excerpt');
    //initializing Editor System
    $enableEditor = false;
    if (is_user_logged_in()) {
        $roles = wp_get_current_user()->roles;
        if (in_array('administrator', $roles) || in_array('editor', $roles)) $enableEditor = true;
    }
    if (isset($_REQUEST['mtm-editor-preview'])) show_admin_bar(false);
    \MediaTown\Frameworks\FrontendEditor\Engine::initialize(array(
        'enableEditor' => (isset($_REQUEST['mtm-editor-preview']) ? false : $enableEditor),
        'appBaseURL' => '/designatwork/',
        'databaseSettingsTable' => 'wp_editor_settings',
        'optimizeEditorJS' => false,
        'assetsBaseURL' => 'http://localhost/designatwork/wp-content/themes/design-at-work/bower_components',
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
    
    //Initialize Mailer
    \MediaTown\Helpers\Mailer::initialize(array(
        'server' => 'smtp.socketlabs.com',
		'port' => 2525,
		'username' => 'server10454',
		'password' => 'z9Z7SbTn4q6J8',
		'sender' => 'success@listpopular.com'
    ));
    
    //Initializing Ajax Handler
    \DAW\Ajax::initialize();
    //Initializng WPAdmin Message Handler
    \MediaTown\Helpers\WPAdminMessages::initialize();
    
    add_theme_support('post-thumbnails');
    
});
    // Register Custom Post Type
function custom_post_type() {

    $labels = array(
        'name'                  => _x( 'Team', 'Post Type General Name', 'daw' ),
        'singular_name'         => _x( 'Team', 'Post Type Singular Name', 'daw' ),
        'menu_name'             => __( 'Our Team', 'daw' ),
        'name_admin_bar'        => __( 'Our Team', 'daw' ),
        'archives'              => __( 'Item Archives', 'daw' ),
        'attributes'            => __( 'Item Attributes', 'daw' ),
        'parent_item_colon'     => __( 'Parent Item:', 'daw' ),
        'all_items'             => __( 'All Team Members', 'daw' ),
        'add_new_item'          => __( 'Add New Member', 'daw' ),
        'add_new'               => __( 'Add New Member', 'daw' ),
        'new_item'              => __( 'New Team Member', 'daw' ),
        'edit_item'             => __( 'Edit Team Member', 'daw' ),
        'update_item'           => __( 'Update Team Member', 'daw' ),
        'view_item'             => __( 'View Team Member', 'daw' ),
        'view_items'            => __( 'View Team Members', 'daw' ),
        'search_items'          => __( 'Search Item', 'daw' ),
        'not_found'             => __( 'Not found', 'daw' ),
        'not_found_in_trash'    => __( 'Not found in Trash', 'daw' ),
        'featured_image'        => __( 'Featured Image', 'daw' ),
        'set_featured_image'    => __( 'Set Member Photo', 'daw' ),
        'remove_featured_image' => __( 'Remove photo', 'daw' ),
        'use_featured_image'    => __( 'Use as featured image', 'daw' ),
        'insert_into_item'      => __( 'Insert into item', 'daw' ),
        'uploaded_to_this_item' => __( 'Uploaded to this item', 'daw' ),
        'items_list'            => __( 'Items list', 'daw' ),
        'items_list_navigation' => __( 'Items list navigation', 'daw' ),
        'filter_items_list'     => __( 'Filter items list', 'daw' ),
    );
    $args = array(
        'label'                 => __( 'Team', 'daw' ),
        'description'           => __( 'Design At Work Team', 'daw' ),
        'labels'                => $labels,
        'supports'              => array( 'title', 'thumbnail' ),
        'hierarchical'          => false,
        'public'                => true,
        'show_ui'               => true,
        'show_in_menu'          => true,
        'menu_position'         => 5,
        'show_in_admin_bar'     => true,
        'show_in_nav_menus'     => true,
        'can_export'            => true,
        'has_archive'           => true,
        'exclude_from_search'   => false,
        'publicly_queryable'    => true,
        'capability_type'       => 'page',
    );
    register_post_type( 'team', $args );

    $labels = array(
        'name'                  => _x( 'Work', 'Post Type General Name', 'daw' ),
        'singular_name'         => _x( 'Work', 'Post Type Singular Name', 'daw' ),
        'menu_name'             => __( 'Our Work', 'daw' ),
        'name_admin_bar'        => __( 'Our Work', 'daw' ),
        'archives'              => __( 'Item Archives', 'daw' ),
        'attributes'            => __( 'Item Attributes', 'daw' ),
        'parent_item_colon'     => __( 'Parent Item:', 'daw' ),
        'all_items'             => __( 'All Work', 'daw' ),
        'add_new_item'          => __( 'Add New', 'daw' ),
        'add_new'               => __( 'Add New', 'daw' ),
        'new_item'              => __( 'New Item', 'daw' ),
        'edit_item'             => __( 'Edit Item', 'daw' ),
        'update_item'           => __( 'Update Item', 'daw' ),
        'view_item'             => __( 'View Item', 'daw' ),
        'view_items'            => __( 'View Items', 'daw' ),
        'search_items'          => __( 'Search Item', 'daw' ),
        'not_found'             => __( 'Not found', 'daw' ),
        'not_found_in_trash'    => __( 'Not found in Trash', 'daw' ),
        'featured_image'        => __( 'Featured Image', 'daw' ),
        'set_featured_image'    => __( 'Set featured image', 'daw' ),
        'remove_featured_image' => __( 'Remove featured image', 'daw' ),
        'use_featured_image'    => __( 'Use as featured image', 'daw' ),
        'insert_into_item'      => __( 'Insert into item', 'daw' ),
        'uploaded_to_this_item' => __( 'Uploaded to this item', 'daw' ),
        'items_list'            => __( 'Items list', 'daw' ),
        'items_list_navigation' => __( 'Items list navigation', 'daw' ),
        'filter_items_list'     => __( 'Filter items list', 'daw' ),
    );
    $args = array(
        'label'                 => __( 'Work', 'daw' ),
        'description'           => __( 'Design At Work Projects', 'daw' ),
        'labels'                => $labels,
        'supports'              => array( 'title' ),
        'hierarchical'          => false,
        'public'                => true,
        'show_ui'               => true,
        'show_in_menu'          => true,
        'menu_position'         => 5,
        'show_in_admin_bar'     => true,
        'show_in_nav_menus'     => true,
        'can_export'            => true,
        'has_archive'           => true,
        'exclude_from_search'   => false,
        'publicly_queryable'    => true,
        'capability_type'       => 'page',
    );
    register_post_type( 'work', $args );

    $labels = array(
        'name'                  => _x( 'Service', 'Post Type General Name', 'daw' ),
        'singular_name'         => _x( 'Service', 'Post Type Singular Name', 'daw' ),
        'menu_name'             => __( 'Our Work', 'daw' ),
        'name_admin_bar'        => __( 'Our Work', 'daw' ),
        'archives'              => __( 'Item Archives', 'daw' ),
        'attributes'            => __( 'Item Attributes', 'daw' ),
        'parent_item_colon'     => __( 'Parent Item:', 'daw' ),
        'all_items'             => __( 'All Work', 'daw' ),
        'add_new_item'          => __( 'Add New', 'daw' ),
        'add_new'               => __( 'Add New', 'daw' ),
        'new_item'              => __( 'New Item', 'daw' ),
        'edit_item'             => __( 'Edit Item', 'daw' ),
        'update_item'           => __( 'Update Item', 'daw' ),
        'view_item'             => __( 'View Item', 'daw' ),
        'view_items'            => __( 'View Items', 'daw' ),
        'search_items'          => __( 'Search Item', 'daw' ),
        'not_found'             => __( 'Not found', 'daw' ),
        'not_found_in_trash'    => __( 'Not found in Trash', 'daw' ),
        'featured_image'        => __( 'Featured Image', 'daw' ),
        'set_featured_image'    => __( 'Set featured image', 'daw' ),
        'remove_featured_image' => __( 'Remove featured image', 'daw' ),
        'use_featured_image'    => __( 'Use as featured image', 'daw' ),
        'insert_into_item'      => __( 'Insert into item', 'daw' ),
        'uploaded_to_this_item' => __( 'Uploaded to this item', 'daw' ),
        'items_list'            => __( 'Items list', 'daw' ),
        'items_list_navigation' => __( 'Items list navigation', 'daw' ),
        'filter_items_list'     => __( 'Filter items list', 'daw' ),
    );
    $args = array(
        'label'                 => __( 'Work', 'daw' ),
        'description'           => __( 'Design At Work Projects', 'daw' ),
        'labels'                => $labels,
        'supports'              => array( 'title', 'thumbnail', 'excerpt' ),
        'hierarchical'          => false,
        'public'                => true,
        'show_ui'               => true,
        'show_in_menu'          => true,
        'menu_position'         => 5,
        'show_in_admin_bar'     => true,
        'show_in_nav_menus'     => true,
        'can_export'            => true,
        'has_archive'           => true,
        'exclude_from_search'   => false,
        'publicly_queryable'    => true,
        'capability_type'       => 'page',
    );
    register_post_type( 'work', $args );
}
add_action( 'init', 'custom_post_type', 0 );

add_action('add_meta_boxes', function(){
    if(!preg_match('#post-new\.php#i', $_SERVER['REQUEST_URI'])) {
        add_meta_box('MetaboxTeamLaunchEditor', 'Launch Editor', function ($post) {
            include get_template_directory() . '/includes/metaboxes/team/metabox-launch-editor.phtml';
        }, ['team', 'work'], 'side', 'high');
    }
});

add_action('save_post', function($postId){
    switch(get_post_type($postId)){
        case 'team': {

        }
    }
});

    //Register Header Menu
    function register_menu(){
        register_nav_menu('header-menu',__('Header Menu'));
    }
    add_action( 'init', 'register_menu' ); 
  
//To get Previous Post  
function get_previous_post_id($post_id){
    global $post;
    $oldGlobal = $post;
    $post = get_post( $post_id );
    $previous_post = get_previous_post();
    $post = $oldGlobal;
    if('' == $previous_post) 
        return 0;
    return $previous_post->ID; 
} 

//To get Next Post
function get_next_post_id($post_id){
    global $post;
    $oldGlobal = $post;
    $post = get_post( $post_id );
    $next_post = get_next_post();
    $post = $oldGlobal;
    if('' == $next_post) 
        return 0;
    return $next_post->ID; 
} 
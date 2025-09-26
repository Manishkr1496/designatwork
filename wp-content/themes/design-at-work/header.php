<?php

use MediaTown\Frameworks\FrontendEditor\AnonPage;
use MediaTown\Frameworks\FrontendEditor\AnonEditable;use MediaTown\Frameworks\FrontendEditor\EditableAbstract;

AnonPage::initialize("SitePage", "SitePage");
$pageInstance = AnonPage::get("SitePage");

$pageHeader = AnonEditable::initialize('PageHeader', $pageInstance, function(EditableAbstract $editor){
    $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\Textarea("Code"))
        ->setCaption("Edit Page Header Code: <small>( Renders code just before closing &lt;/head&gt; )</small>");
    $editor->setEditButtonCaption('Edit Head Code');
    $editor->refreshPageOnEdit(true);
});
$pageHeader->renderSilent();
$pageBody = AnonEditable::initialize('PageBody', $pageInstance, function(EditableAbstract $editor){
    $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\Textarea("Code"))
        ->setCaption("Edit Page Body Code: <small>( Renders code just after opening &lt;body&gt; )</small>");
    $editor->setEditButtonCaption('Edit Body Code');
    $editor->refreshPageOnEdit(true);
});
$pageBody->renderSilent();

?><!DOCTYPE html>
<html lang="en">
<head>
    <base href="<?php echo get_template_directory_uri() ?>/" />
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1"/>
    <meta content='width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0' name='viewport' />
    <title><?php wp_title() ?></title>

    <!-- Bootstrap -->
    <link rel="stylesheet" href="bower_components/bootstrap/dist/css/bootstrap.min.css" />
    <link rel="stylesheet" href="bower_components/bootstrap/dist/css/bootstrap-theme.min.css" />

    <!-- Bootstrap Pro -->
    <link href="assets/css/gsdk.css" rel="stylesheet"/>
    <link rel="stylesheet" href="assets/css/common.css?<?php echo uniqid('Common_') ?>" />

    <!-- Other Important CSSs -->
    <link rel="stylesheet" href="assets/css/header.css?<?php echo uniqid() ?>" />
    <link rel="stylesheet" href="assets/css/footer.css" />
    <link rel="stylesheet" href="assets/css/animate.css" />
    <link rel="stylesheet" href="bower_components/nivo-lightbox/themes/default/default.css" />
    <link rel="stylesheet" href="bower_components/nivo-lightbox/nivo-lightbox.css" />
    <link rel="stylesheet" href="bower_components/jquery-colorbox/example1/colorbox.css" />
    <link rel="stylesheet" href="assets/css/hover-min.css" />

    <!-- Custom CSSs -->
    <?php if(is_page('home')): ?>
    <!--
    <link rel="stylesheet" type="text/css" href="assets/css/home.css?<?php echo uniqid('Home_') ?>" />
    -->
    <?php elseif(preg_match('#page-how-we-do-it\.php#i', $_SERVER['REQUEST_URI'])): ?>
    <link rel="stylesheet" type="text/css" href="assets/css/how-we-do-it.css?<?php echo uniqid('HowWeDo_') ?>" />
    <?php elseif(
            preg_match('#page-services\.php#i', $_SERVER['REQUEST_URI']) || 
            preg_match('#page-public-relations\.php#i', $_SERVER['REQUEST_URI']) ||
            preg_match('#page-graphic-design\.php#i', $_SERVER['REQUEST_URI']) ||
            preg_match('#page-website-seo\.php#i', $_SERVER['REQUEST_URI']) ||
            preg_match('#page-account-management\.php#i', $_SERVER['REQUEST_URI'])  
        ): 
    ?>
    <link rel="stylesheet" type="text/css" href="assets/css/services.css?<?php echo uniqid('Service_') ?>" />
    <?php elseif(
            preg_match('#page-work-landing\.php#i', $_SERVER['REQUEST_URI']) || 
            preg_match('#page-work-ape-companies\.php#i', $_SERVER['REQUEST_URI'])
        ): 
    ?>
    <link rel="stylesheet" type="text/css" href="assets/css/work.css?<?php echo uniqid('Work_') ?>" />
    <?php elseif(
            preg_match('#page-team\.php#i', $_SERVER['REQUEST_URI']) || 
            preg_match('#page-team-member-details\.php#i', $_SERVER['REQUEST_URI'])
        ): 
    ?>
    <link rel="stylesheet" type="text/css" href="assets/css/team.css?<?php echo uniqid('Team_') ?>" />
    <?php elseif(
            preg_match('#page-blog\.php#i', $_SERVER['REQUEST_URI']) || 
            preg_match('#page-blog-inner\.php#i', $_SERVER['REQUEST_URI'])
        ): 
    ?>
    <link rel="stylesheet" type="text/css" href="assets/css/blog.css?<?php echo uniqid('Blog_') ?>" />
    <?php elseif(preg_match('#page-contact\.php#i', $_SERVER['REQUEST_URI'])): ?>
    <link rel="stylesheet" type="text/css" href="assets/css/contact-us.css?<?php echo uniqid('Contactus_') ?>" />
    <?php elseif(preg_match('#page-culture\.php#i', $_SERVER['REQUEST_URI'])): ?>
    <link rel="stylesheet" type="text/css" href="assets/css/culture.css?<?php echo uniqid('Culture_') ?>" />
    <?php endif; ?>
	
	<link rel="stylesheet" type="text/css" href="assets/css/designatwork.css?<?php echo uniqid('DAW_') ?>" />
    <link rel="stylesheet" type="text/css" href="assets/css/landing-blocks.css?<?php echo uniqid('DAW_') ?>" />

    <!-- Font Family -->
    <link href='//fonts.googleapis.com/css?family=Open+Sans:400,300,600,700' rel='stylesheet' type='text/css' />
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" />
    <!-- Animate.CSS -->
    <?php if(!\MediaTown\Frameworks\FrontendEditor\Engine::getInstance()->isEditorEnabled()): ?>
    <link rel="stylesheet" href="bower_components/animate.css/animate.min.css" />
    <?php endif; ?>

    <?php wp_head(); ?>

    <?php echo $pageHeader->getControlByName("Code")->getValue() ?>

</head>

<body <?php body_class() ?>>

    <?php echo $pageHeader->getControlByName("Code")->getValue() ?>
    <?php
        AnonEditable::initialize('HeaderSetting', $pageInstance, function($editor){
            $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\StandardEditor("NewText"))
                ->setCaption('Update Header Text:')
                ->setValue('
                    <ul class="navbar-left header-new-text-list-box fontWeightOpenSansLight hidden-xs hidden-sm hidden-md">
                        <li>
                            ADVERTISING 
                        </li>
                        <li>|</li>
                        <li>
                            BRANDING 
                        </li>
                        <li>|</li>
                        <li>
                            MARKETING 
                        </li>
                    </ul>
                ');
            $editor->setEditButtonCaption("Header Setting")->refreshPageOnEdit(true);
        })->renderSilent();
    ?>
    <header id="header-container">
        <nav class="navbar"  style="background: transparent; border: 0px;"> <!-- role="navigation" -->
            <div class="container">
                <!-- Brand and toggle get grouped for better mobile display -->
                <div class="navbar-header">
                    <button id="menu-toggle" type="button" class="navbar-toggle">
                        <span class="sr-only">Toggle navigation</span>
                        <span class="icon-bar bar1"></span>
                        <span class="icon-bar bar2"></span>
                        <span class="icon-bar bar3"></span>
                    </button>
                    <a class="navbar-brand" href="<?php echo home_url('/home/'); ?>">
                        <img src="assets/images/common/company-logo.svg" alt="" class="img-responsive company-logo"  />
                    </a>
                </div>
                <!-- Collect the nav links, forms, and other content for toggling -->
                <div class="collapse navbar-collapse" data-nav-image=''>
                    <?php echo $pageInstance->getEditableByName('HeaderSetting')->getControlByName('NewText')->getValue(); ?>
                    <?php 
                        $mods = get_option('theme_mods_design-at-work', null);
                        $navTermId = $mods["nav_menu_locations"]["header-menu"];
                        $navMenuItems = wp_get_nav_menu_items($navTermId);
                        $menuItems = array();
                        if($navMenuItems){
                            foreach($navMenuItems as $item){
                                if($item->menu_item_parent == 0){
                                    $menuItems[$item->ID]['item'] = $item;
                                    $menuItems[$item->ID]['hasChild'] = false;
                                }else{
                                    $menuItems[$item->menu_item_parent]['hasChild'] = true;
                                    $menuItems[$item->menu_item_parent]['children'][$item->ID]['item'] = $item;
                                }
                            }
                        }
                    ?>
                    <ul class="nav navbar-nav navbar-right">
                        <!--
                        <li>
                            <a href="#" class="fontWeightOpenSansLight">How we do it</a>
                        </li>
                        <li>
                            <a href="#" class="fontWeightOpenSansLight">Services</a>
                        </li>
                        -->
                        <?php if(count($menuItems) > 0): ?>
                        <?php foreach($menuItems as $navItem):?>
                            <?php if($navItem['hasChild']): ?>
                                <li class="<?php if(get_the_ID() == $navItem['item']->object_id) echo 'active'; ?> dropdown">
                                    <a id="dLabel"  data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" href="#" class="fontWeightOpenSansLight"><?php echo $navItem['item']->title; ?></a>
                                    <ul class="dropdown-menu fontWeightOpenSansLight" aria-labelledby="dLabel">
                                        <?php foreach($navItem['children'] as $item): ?>
                                        <li>
                                            <a href="<?php echo $item['item']->url; ?>">
                                                <?php echo $item['item']->title; ?>
                                            </a>
                                        </li>
                                        <?php endforeach; ?>
                                        <!--
                                        <li>
                                            <a href="#">Advertising + Branding + Marketing</a>
                                        </li>
                                        <li>
                                            <a href="#">Public Relations + Copywriting</a>
                                        </li>
                                        <li>
                                            <a href="#">Graphic Design</a>
                                        </li>
                                        <li>
                                            <a href="#">Website + SEO</a>
                                        </li>
                                        <li>
                                            <a href="#">Account Management</a>
                                        </li>
                                        -->
                                    </ul>
                                </li>
                                 <?php else: ?>
                                    <li class="<?php if(get_the_ID() == $navItem['item']->object_id) echo 'active'; ?>">
                                        <a class="fontWeightOpenSansLight" href="<?php echo $navItem['item']->url; ?>"><?php echo $navItem['item']->title; ?></a>
                                    </li>
                                <?php endif; ?>
                            <?php endforeach; ?>
                            <?php endif; ?>
                        <!--
                        <li>
                            <a href="#" class="fontWeightOpenSansLight">People</a>
                        </li>
                        <li>
                            <a href="#" class="fontWeightOpenSansLight">Blog</a>
                        </li>
                        <li>
                            <a href="#" class="fontWeightOpenSansLight">Culture + Careers</a>
                        </li>
                        <li>
                            <a href="#" class="fontWeightOpenSansLight">Contact</a>
                        </li>
                        -->
                        <li>
                            <a style="color: #dcd087; border: none;" href="#modal-search-box" data-toggle="modal" class="fontWeightOpenSansLight visible-xs visible-sm"><span class="fa fa-search"></span></a>
                            <div class="search-btn hidden-xs hidden-sm">
                                <form method="get" action="<?php echo home_url('/') ?>" style="display: inline-block;">
                                    <input type="text" name="s" placeholder="Search..." class="form-control search-control" style="background-image: url(assets/images/common/icon-search.png);" />
                                </form>
                            </div>
                        </li>
                   </ul>      
                </div>
            </div>
        </nav>
    </header>
    
    <!-- Search Box Modal -->
    <div class="modal fade" id="modal-search-box" data-backdrop="static">
        <br /><br />
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-body">
                    <button class="close" type="button" data-dismiss="modal" style="margin-left: 15px;">&times;</button>
                    <form method="get" action="<?php echo home_url('/') ?>">
                        <div class="input-group">
                            <span class="input-group-addon">Search</span>
                            <input type="text" name="s" class="form-control" />
                            <span class="input-group-btn">
                                <button type="submit" class="btn btn-default"><i class="fa fa-search"></i></button>
                            </span>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

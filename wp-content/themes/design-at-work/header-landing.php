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
        <link rel="stylesheet" href="assets/css/common.css" />
        
        <!-- Other Important CSSs -->
        <link rel="stylesheet" href="assets/css/header.css?<?php echo uniqid('Header_') ?>" />
        <link rel="stylesheet" href="assets/css/footer.css?<?php echo uniqid('Footer_') ?>" />
        <link rel="stylesheet" href="assets/css/animate.css" />
        <link rel="stylesheet" href="bower_components/nivo-lightbox/themes/default/default.css" />
        <link rel="stylesheet" href="bower_components/nivo-lightbox/nivo-lightbox.css" />
        <link rel="stylesheet" href="assets/css/hover-min.css" />
        
        <!-- Custom CSSs -->
        <link rel="stylesheet" type="text/css" href="assets/css/landing.css?<?php echo time(); ?>" />
        
        <!-- Font Family -->
        <link href='//fonts.googleapis.com/css?family=Open+Sans:400,300,600,700' rel='stylesheet' type='text/css' />
          
        <!-- Font Awesome -->
        <link rel="stylesheet" href="bower_components/font-awesome/css/font-awesome.min.css" />
        
        <?php wp_head(); ?>

        <?php echo $pageHeader->getControlByName("Code")->getValue() ?>
               
    </head>

    <body <?php body_class() ?>>
    
        <?php echo $pageHeader->getControlByName("Code")->getValue() ?>
        
        <header id="header-container" style="background-color: #3F2B56;">
            <div class="container" style="max-width: 1170px!important; margin: 0 auto;">
                <a href="<?php echo home_url('/') ?>">
                    <img src="assets/images/landing/company-logo.png" alt="" class="img-responsive company-lgo"  />
                </a>
            </div>
        </header>
        
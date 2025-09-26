<!DOCTYPE html>
<html lang="en">
    <head>
        <base href="<?php echo get_template_directory_uri(); ?>/" />
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    	<meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1"/>
        <meta content='width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0' name='viewport' />
    	<title><?php echo wp_title(); ?></title>
        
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
        <?php if(is_page('home')): ?>
        <link rel="stylesheet" type="text/css" href="assets/css/home.css?<?php echo uniqid('Home_') ?>" />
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
        
        <!-- Font Family -->
        <link href='//fonts.googleapis.com/css?family=Open+Sans:400,300,600,700' rel='stylesheet' type='text/css' />
          
        <!-- Font Awesome -->
        <link rel="stylesheet" href="bower_components/font-awesome/css/font-awesome.min.css" />
       
        <?php wp_head(); ?>
       
    </head>

    <body <?php body_class(); ?> style="margin: 0;">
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
                        <a class="navbar-brand" href="#">
                            <img src="assets/images/common/company-logo.png" alt="" class="img-responsive"  />
                        </a>
                    </div>
                    <!-- Collect the nav links, forms, and other content for toggling -->
                    <div class="collapse navbar-collapse" data-nav-image=''>
                        <ul class="nav navbar-nav navbar-right">
                            <li>
                                <a href="#" class="fontWeightOpenSansLight">How we do it</a>
                            </li>
                            <li>
                                <a href="#" class="fontWeightOpenSansLight">Services</a>
                            </li>
                            <li class="active dropdown">
                                <a id="dLabel"  data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" href="#" class="fontWeightOpenSansLight">Work</a>
                                <ul class="dropdown-menu fontWeightOpenSansLight" aria-labelledby="dLabel">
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
                                </ul>
                            </li>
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
                            <li>
                                <a style="color: #dcd087; border: none;" href="#" class="fontWeightOpenSansLight"><span class="fa fa-search"></span></a>
                            </li>
                       </ul>      
                    </div>
                </div>
            </nav>
        </header>
        
<?php

use MediaTown\Frameworks\FrontendEditor\AnonPage;
use MediaTown\Frameworks\FrontendEditor\AnonEditable;
use MediaTown\Frameworks\FrontendEditor\EditableAbstract;

add_action('wp_head', function(){ ?>
    <link rel="stylesheet" type="text/css" href="assets/css/work.css?<?php echo uniqid('Work_') ?>" />
<?php
});
AnonPage::initialize("WorkLandingPage", "WorkLandingPage");
$pageInstance = AnonPage::get("WorkLandingPage");
get_header();
?>
<div class="body">

    <?php AnonEditable::initialize("Hero", $pageInstance, function (EditableAbstract $editor){
        $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\ImageUploader("Background"))
            ->setCaption("Edit Background");
        $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\InlineEditor("Content"))
            ->setOriginalValue('
                <div class="heading fontWeightOpenSansBold">
                    Taking Care of Business.
                </div>
                <div class="desc fontWeightOpenSansLight" style="max-width: 800px; margin: 0 auto;">
                    25+ years. Hundreds of clients. Thousands of impactful marketing pieces. Infinite possibilities. When it comes to creating marketing materials across multiple industries, we\'ve done it.  
                </div>
            ');
        $editor->enableInlineEditor()->refreshPageOnEdit();
    })->renderEditable(function(EditableAbstract $editor){ ?>
    <section class="work-hero-section">
        <div class="work-hero-section-back setBackground"
             style="background-image: url(<?php echo (empty($editor->getControlByName("Background")->getFullImage()) ? "assets/images/work/work-page-hero-section-back.jpg" : $editor->getControlByName("Background")->getFullImage()) ?>);">
            <div class="container">
                <div class="work-hero-section-content-wrapper">
                    <div class="work-hero-content-box">
                        <div style="max-width: 970px; margin: 0 auto;">
                            <?php echo $editor->getControlByName("Content")->getValue() ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End of <section class="work-hero-section"> -->
    <?php }); ?>
    
    <?php AnonEditable::initialize("OurWork", $pageInstance, function (EditableAbstract $editor){
        $editor->addControl(new \DAW\Editor\Controls\OurWork\Manager('OurWorkList'));
    })->renderEditable(function(EditableAbstract $editor){ ?>
    <section class="work-listing-section">
        <div class="container">
            <!--
            <ul class="work-list-container">
                <?php
                    $projects = get_posts([
                        'post_status' => 'publish',
                        'post_type' => 'work',
                        'posts_per_page' => -1
                    ]);
                    foreach($projects as $project):
                        $projectImage = "assets/images/work/work-img1.jpg";
                        if(has_post_thumbnail($project->ID))
                            $projectImage = wp_get_attachment_image_url(get_post_thumbnail_id($project->ID), 'full');
                ?>
                <li>
                    <a class="work-item-box" href="<?php echo get_permalink($project->ID) ?>">
                        <img src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7" alt="Work Image" class="work-image-box img-responsive setBackground" style="background-image: url(<?php echo $projectImage ?>);" />
                        <span class="content-box  fontWeightOpenSansLight slide-right bg-green">
                            <span class="fontWeightOpenSansBold"><?php echo $project->post_title ?></span>
                            <br /><br />
                            <?php echo $project->post_excerpt; ?>
                            <br /><br />
                            <img src="assets/images/home/icon-arrow.png" alt="Arrow" />
                        </span>
                    </a>
                </li>
                <?php endforeach; ?>
            </ul>
            -->
            <?php
                $ourWorkList = $editor->getControlByName('OurWorkList')->getControls();
                if(count($ourWorkList) > 0): 
            ?>
            <!--
            <div class="row">
                <?php foreach($ourWorkList as $index => $entry): ?>
                <div class="col-sm-4 work-item-box-padding-left work-item-box-padding-right">
                    <a class="work-item-box" href="<?php echo $entry->getControlByName('LinkUrl')->getValue(); ?>">
                        <img src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7" alt="Work Image" class="work-image-box img-responsive setBackground" style="background-image: url(<?php echo $entry->getControlByName('Image')->getFullImage(); ?>);" />
                        <span class="content-box  fontWeightOpenSansLight <?php echo $entry->getControlByName('OverlayColor')->getValue(); ?> <?php echo $entry->getControlByName('OverlayPosition')->getValue(); ?>">
                            <span class="fontWeightOpenSansBold">Island Famous</span> 
                            <br /><br />
                            <?php echo $entry->getControlByName('Content')->getValue(); ?>
                            <img src="assets/images/home/icon-arrow.png" alt="Arrow" />  
                        </span>
                    </a>
                </div>
                <?php endforeach; ?>
            </div>
            -->
            
            <div class="row">
                <?php
                $counter = 0; 
                foreach($ourWorkList as $index => $entry){
                    if($counter != 0 and $counter % 3 == 0){
                        echo '</div><div class="row">';
                    }
                    if($counter == 0):
                    ?>
                        <div class="col-sm-offset-1 col-sm-4 work-item-box-padding-right">
                            <a class="work-item-box" href="<?php echo $entry->getControlByName('LinkUrl')->getValue(); ?>">
                                <img src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7" alt="Work Image" class="work-image-box img-responsive setBackground" style="background-image: url(<?php echo $entry->getControlByName('Image')->getFullImage(); ?>);" />
                                <span class="content-box  fontWeightOpenSansLight <?php echo $entry->getControlByName('OverlayColor')->getValue(); ?> <?php echo $entry->getControlByName('OverlayPosition')->getValue(); ?>">
                                    <span class="fontWeightOpenSansBold">Island Famous</span> 
                                    <br /><br />
                                    <?php echo $entry->getControlByName('Content')->getValue(); ?>
                                    <img src="assets/images/home/icon-arrow.png" alt="Arrow" />  
                                </span>
                            </a>
                        </div>
                    <?php else:
                       switch($counter % 6){
                            case 0: { echo '<div class="col-sm-offset-1 col-sm-4 work-item-box-padding-right">'; break; }
                            case 1: { echo '<div class="col-sm-3 work-item-box-padding-right work-item-box-padding-left">'; break; }
                            case 2: { echo '<div class="col-sm-3 work-item-box-padding-right work-item-box-padding-left">'; break; }
                            case 3: { echo '<div class="col-sm-offset-1 col-sm-3 work-item-box-padding-right">'; break; }
                            case 4: { echo '<div class="col-sm-3 work-item-box-padding-right work-item-box-padding-left">'; break; }
                            case 5: { echo '<div class="col-sm-4 work-item-box-padding-right">'; break; }
                        }
                        
                        echo '
                              <a class="work-item-box" href="'.$entry->getControlByName('LinkUrl')->getValue().'">
                                    <img src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7" alt="Work Image" class="work-image-box img-responsive setBackground" style="background-image: url('.$entry->getControlByName('Image')->getFullImage().');" />
                                    <span class="content-box  fontWeightOpenSansLight '.$entry->getControlByName('OverlayColor')->getValue().'  '.$entry->getControlByName('OverlayPosition')->getValue().'">
                                        <span class="fontWeightOpenSansBold">Island Famous</span> 
                                        <br /><br />
                                        '.$entry->getControlByName('Content')->getValue().'
                                        <img src="assets/images/home/icon-arrow.png" alt="Arrow" />
                                    </span>
                                </a>
                            </div>
                        ';
                    endif;
                 $counter++;
                } ?>
                </div>
            
            <?php 
                /*
                $createRow = 0; 
                foreach($ourWorkList as $index => $entry): ?>
                <?php if($createRow != 0 and $createRow % 3 == 0): ?>
                    <div class="row">
                        <div class="col-sm-4 work-item-box-padding-right">
                            <a class="work-item-box" href="<?php echo $entry->getControlByName('LinkUrl')->getValue(); ?>">
                                <img src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7" alt="Work Image" class="work-image-box img-responsive setBackground" style="background-image: url(<?php echo $entry->getControlByName('Image')->getFullImage(); ?>);" />
                                <span class="content-box  fontWeightOpenSansLight <?php echo $entry->getControlByName('OverlayColor')->getValue(); ?> <?php echo $entry->getControlByName('OverlayPosition')->getValue(); ?>">
                                    <span class="fontWeightOpenSansBold">Island Famous</span> 
                                    <br /><br />
                                    <?php echo $entry->getControlByName('Content')->getValue(); ?>
                                    <img src="assets/images/home/icon-arrow.png" alt="Arrow" />  
                                </span>
                            </a>
                        </div>
                    </div>
                    <?php else: ?>
                    <div class="row">
                        <div class="col-sm-4 work-item-box-padding-right">
                            <a class="work-item-box" href="<?php echo $entry->getControlByName('LinkUrl')->getValue(); ?>">
                                <img src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7" alt="Work Image" class="work-image-box img-responsive setBackground" style="background-image: url(<?php echo $entry->getControlByName('Image')->getFullImage(); ?>);" />
                                <span class="content-box  fontWeightOpenSansLight <?php echo $entry->getControlByName('OverlayColor')->getValue(); ?> <?php echo $entry->getControlByName('OverlayPosition')->getValue(); ?>">
                                    <span class="fontWeightOpenSansBold">Island Famous</span> 
                                    <br /><br />
                                    <?php echo $entry->getControlByName('Content')->getValue(); ?>
                                    <img src="assets/images/home/icon-arrow.png" alt="Arrow" />
                                </span>
                            </a>
                        </div>
                    </div>    
                    <?php endif; ?>
                <?php $createRow++; endforeach; */ ?>
            <?php else: ?>
            <div class="row">
                <div class="col-lg-1"></div>
                <div class="col-sm-4 work-item-box-padding-right">
                    <a class="work-item-box" href="#">
                        <img src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7" alt="Work Image" class="work-image-box img-responsive setBackground" style="background-image: url(assets/images/work/work-img1.jpg);" />
                        <span class="content-box  fontWeightOpenSansLight slide-right bg-green">
                            <span class="fontWeightOpenSansBold">Island Famous</span> 
                            <br /><br />
                            Galveston restaurant and bar venue needed
                            a cohesive brand to pull their multiple venues together and bring in seawall visitors.
                            <br />
                            <img src="assets/images/home/icon-arrow.png" alt="Arrow" />
                        </span>
                    </a>
                </div>
                <div class="col-sm-3 work-item-box-padding-right work-item-box-padding-left">
                    <a class="work-item-box" href="#">
                        <img src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7" alt="Work Image" class="work-image-box img-responsive setBackground" style="background-image: url(assets/images/work/work-img2.jpg);" />
                        <span class="content-box  fontWeightOpenSansLight slide-left bg-orange">
                            <span class="fontWeightOpenSansBold">Island Famous</span> 
                            <br /><br />
                            Galveston restaurant and bar venue needed
                            a cohesive brand to pull their multiple venues together and bring in seawall visitors.
                            <br />
                            <img src="assets/images/home/icon-arrow.png" alt="Arrow" />
                        </span>
                    </a>
                </div>
                <div class="col-sm-3 work-item-box-padding-left">
                    <a class="work-item-box" href="#">
                        <img src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7" alt="Work Image" class="work-image-box img-responsive setBackground" style="background-image: url(assets/images/work/work-img3.jpg);" />
                        <span class="content-box  fontWeightOpenSansLight slide-top bg-purple">
                            <span class="fontWeightOpenSansBold">Island Famous</span> 
                            <br /><br />
                            Galveston restaurant and bar venue needed
                            a cohesive brand to pull their multiple venues together and bring in seawall visitors.
                            <br />
                            <img src="assets/images/home/icon-arrow.png" alt="Arrow" />
                        </span>
                    </a>
                </div>
                <div class="col-lg-1"></div>
            </div>
            <div class="row">
                <div class="col-lg-1"></div>
                <div class="col-sm-3 work-item-box-padding-right">
                    <a class="work-item-box" href="#">
                        <img src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7" alt="Work Image" class="work-image-box img-responsive setBackground" style="background-image: url(assets/images/work/work-img2.jpg);" />
                        <span class="content-box  fontWeightOpenSansLight slide-top bg-orange">
                            <span class="fontWeightOpenSansBold">Island Famous</span> 
                            <br /><br />
                            Galveston restaurant and bar venue needed
                            a cohesive brand to pull their multiple venues together and bring in seawall visitors.
                            <br />
                            <img src="assets/images/home/icon-arrow.png" alt="Arrow" />
                        </span>
                    </a>
                </div>
                <div class="col-sm-3 work-item-box-padding-left work-item-box-padding-right">
                    <a class="work-item-box" href="#">
                        <img src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7" alt="Work Image" class="work-image-box img-responsive setBackground" style="background-image: url(assets/images/work/work-img3.jpg);" />
                        <span class="content-box  fontWeightOpenSansLight slide-top bg-purple">
                            <span class="fontWeightOpenSansBold">Island Famous</span> 
                            <br /><br />
                            Galveston restaurant and bar venue needed
                            a cohesive brand to pull their multiple venues together and bring in seawall visitors.
                            <br />
                            <img src="assets/images/home/icon-arrow.png" alt="Arrow" />
                        </span>
                    </a>
                </div>
                <div class="col-sm-4 work-item-box-padding-left">
                    <a class="work-item-box" href="#">
                        <img src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7" alt="Work Image" class="work-image-box img-responsive setBackground" style="background-image: url(assets/images/work/work-img1.jpg);" />
                        <span class="content-box  fontWeightOpenSansLight slide-right bg-green">
                            <span class="fontWeightOpenSansBold">Island Famous</span> 
                            <br /><br />
                            Galveston restaurant and bar venue needed
                            a cohesive brand to pull their multiple venues together and bring in seawall visitors.
                            <br />
                            <img src="assets/images/home/icon-arrow.png" alt="Arrow" />
                        </span>
                    </a>
                </div>
                <div class="col-lg-1"></div>
            </div>
            <?php endif; ?>
        </div>
    </section>
    <!-- End of <section class="work-listing-section"> -->
    <?php }) ?>

    <?php AnonEditable::initialize('ContactUs', $pageInstance, function (EditableAbstract $editor){
        $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\InlineEditor("Content"))
            ->setOriginalValue('Does your business need some TLC? <span>WE CAN HELP.</span>');
        $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\Link('ContactUsBtn'))
            ->setCaption('Edit Contact Us Button:')
            ->setLinkCaption('set a meeting')
            ->setURL('#');
        $editor->enableInlineEditor()->refreshPageOnEdit();
    })->renderEditable(function(EditableAbstract $editor){ ?>
    <section class="set-meeting-section">
        <div class="container">
            <div class="text-center">
                <div class="heading fontWeightOpenSansBold">
                    <?php echo $editor->getControlByName("Content")->getValue() ?>
                </div>
                <br />
                <?php
                    $link = $editor->getControlByName('ContactUsBtn');
                    if(!empty($link->getLinkCaption())):
                ?>
                    <?php if($link->isURL()): ?>
                        <a href="<?php echo $link->getURL() ?>" target="<?php echo $link->getTraget() ?>" class="btn hvr-push set-meeting-btn fontWeightOpenSansSemiBold"><?php echo $link->getLinkCaption() ?></a>
                    <?php elseif($link->isAnchor()): ?>
                        <a href="#<?php echo $link->getAnchor() ?>" data-cms-anchor="true" class="btn hvr-push set-meeting-btn fontWeightOpenSansSemiBold"><?php echo $link->getLinkCaption() ?></a>
                    <?php elseif($link->isModal()): ?>
                        <a href="#<?php echo $link->getModal() ?>" data-toggle="modal" class="btn hvr-push set-meeting-btn fontWeightOpenSansSemiBold"><?php echo $link->getLinkCaption() ?></a>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>
    <!-- End of <section class="set-meeting-section"> -->
    <?php }); ?>
    
</div>
<!-- End of <div class="body"> -->
<?php require_once "footer.php"; ?>
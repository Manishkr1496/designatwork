<?php

use MediaTown\Frameworks\FrontendEditor\AnonPage;
use MediaTown\Frameworks\FrontendEditor\AnonEditable;
use MediaTown\Frameworks\FrontendEditor\EditableAbstract;

add_action("wp_head", function(){ ?>
    <link rel="stylesheet" type="text/css" href="assets/css/work.css?<?php echo uniqid('Work_') ?>" />
<?php
});
AnonPage::initialize('SingleWork', 'SingleWork');
$singlePageInstance = AnonPage::get('SingleWork');
$pageName = 'WorkPage-'.$wp_query->get_queried_object_id();
AnonPage::initialize($pageName, $pageName);
$pageInstance = AnonPage::get($pageName);

get_header();
?>
<div class="body">

    <?php AnonEditable::initialize('Hero', $singlePageInstance, function(EditableAbstract $editor){
        $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\ImageUploader("Background"))
            ->setCaption("Edit Background:");
        $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\InlineEditor("Header"))
            ->setOriginalValue('Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer ac egestas nunc. Quisque lectus magna, pellentesque id commodo vel, varius euismod tellus.');
        $editor->enableInlineEditor()->refreshPageOnEdit(true);
    })->renderEditable(function(EditableAbstract $editor){ ?>
    <section class="work-inner-hero-section">
        <div class="work-inner-hero-section-back setBackground"
             style="background-image: url(<?php echo (empty($editor->getControlByName("Background")->getFullImage()) ? "assets/images/work/work-inner-hero-section-back.jpg" : $editor->getControlByName("Background")->getFullImage()) ?>);">
            <div class="container">
                <div class="work-inner-hero-section-content-wrapper">
                    <div class="work-inner-hero-content-box">
                        <div class="desc fontWeightOpenSansLight" style="max-width: 800px; margin: 0 auto;">
                              <?php echo $editor->getControlByName("Header")->getValue(); ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End of <section class="work-inner-hero-section"> -->
    <?php }); ?>

    <?php AnonEditable::initialize("IntroBlock", $pageInstance, function(EditableAbstract $editor){
        $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\InlineEditor("Header"))
            ->setOriginalValue('APE');
        $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\InlineEditor("Content"))
            ->setOriginalValue('
                Maecenas sagittis leo vitae nulla bibendum pharetra. Vivamus eget scelerisque felis. Morbi ut tellus eu felis ullamcorper 
                suscipit. Duis ultricies sem nec arcu bibendum consequat. Sed consequat neque lorem, vel fermentum tortor elementum vitae. 
                Nullam eleifend lectus a dictum mollis. Vestibulum pulvinar ex quis risus viverra, ut finibus enim blandit. Donec in felis 
                consequat, dignissim mauris sit amet, lobortis felis. Nullam vitae purus blandit, malesuada mi vitae, mattis magna.
            ');
        $editor->enableInlineEditor()->refreshPageOnEdit(true);
    })->renderEditable(function(EditableAbstract $editor){ ?>
    <section class="single-column-content-section">
        <div class="container">
            <div style="max-width: 900px; margin: 0 auto;">
                <div class="heading fontWeightOpenSansBold">
                    <?php echo $editor->getControlByName("Header")->getValue(); ?>
                </div>
                <div class="desc fontWeightOpenSansLight">
                    <?php echo $editor->getControlByName("Content")->getValue(); ?>
                </div>
            </div>
        </div>
    </section>
    <!-- End of <section class="single-column-content-section"> -->
    <?php }); ?>

    <?php AnonEditable::initialize("ContentBlock1", $pageInstance, function(EditableAbstract $editor){
        $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\ImageUploader("LeftImage"))
            ->setCaption("Edit Left Image:");
        $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\ImageUploader("RightImage"))
            ->setCaption("Edit Right Image:");
        $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\Textbox("SiteLink"))
            ->setCaption("Edit Site URL: <small>( must start with http:// | https:// )</small>");
        $editor->refreshPageOnEdit(true)->enableInlineEditor();
    })->renderEditable(function(EditableAbstract $editor){ ?>
    <?php 
        if(!$editor->hasControl("LeftImageLinkUrl")){
            $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\Textbox("LeftImageLinkUrl"))
                ->setCaption("Edit Left Image URL: <small>( must start with http:// | https:// )</small>");
            $editor->getPage()->save();  
        }
    ?>
    <section class="two-column-project-image-section">
        <div class="container">
            <div class="row">
                <div class="col-sm-7">
                    <?php if(!empty($editor->getControlByName("LeftImageLinkUrl")->getValue())): ?>
                    <a href="<?php echo $editor->getControlByName("LeftImageLinkUrl")->getValue() ?>">
                        <img alt="Project Image" src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7" class="img-responsive setBackground project-image-box"
                             style="background-image: url(<?php echo (empty($editor->getControlByName("LeftImage")->getFullImage()) ? "assets/images/work/image1.jpg" : $editor->getControlByName("LeftImage")->getFullImage()) ?>);" />
                    </a>
                    <?php else: ?>
                    <img alt="Project Image" src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7" class="img-responsive setBackground project-image-box"
                             style="background-image: url(<?php echo (empty($editor->getControlByName("LeftImage")->getFullImage()) ? "assets/images/work/image1.jpg" : $editor->getControlByName("LeftImage")->getFullImage()) ?>);" />
                    <?php endif; ?>
                    <div class="visible-xs"><br /><br /></div>
                </div>
                <div class="col-sm-5">
                    <?php if(!empty($editor->getControlByName("SiteLink")->getValue())): ?>
                    <a href="<?php echo $editor->getControlByName("SiteLink")->getValue() ?>">
                        <img alt="Project Image" src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7" class="img-responsive setBackground project-image-box"
                         style="background-image: url(<?php echo (empty($editor->getControlByName("RightImage")->getFullImage()) ? "assets/images/work/image2.jpg" : $editor->getControlByName("RightImage")->getFullImage()) ?>);" />
                    </a>
                    <?php else: ?>
                    <div class="project-image-box setBackground"
                         style="background-image: url(<?php echo (empty($editor->getControlByName("RightImage")->getFullImage()) ? "assets/images/work/image2.jpg" : $editor->getControlByName("RightImage")->getFullImage()) ?>);">
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>
    <!-- End of <section class="two-column-project-image-section"> -->
    <?php }); ?>

    <?php AnonEditable::initialize("ContentBlock2", $pageInstance, function(EditableAbstract $editor){
        $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\ColorPicker('BackgroundColor'))
            ->setCaption("Edit Background Color:");
        $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\InlineEditor("Content"))
            ->setOriginalValue('Fusce semper, mauris in scelerisque suscipit, nunc mauris porta est, eget mattis arcu dui id nulla. Aliquam faucibus tortor felis, a mattis nunc ultrices at. Nunc feugiat sem et enim vehicula, vitae elementum leo facilisis. In et dui et purus molestie convallis vitae in augue. Nam mauris leo, porttitor gravida dui in, ullamcorper fermentum tortor. Curabitur id elit non erat posuere euismod at ac massa. Donec suscipit lorem sed felis hendrerit iaculis. Pellentesque quis diam et tortor luctus euismod. Proin suscipit magna neque, nec viverra turpis luctus ut. Ut fringilla blandit felis vitae efficitur.');
        $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\ImageUploader("Image"))
            ->setCaption("Edit Image:");
        $editor->refreshPageOnEdit(true)->enableInlineEditor();
    })->renderEditable(function(EditableAbstract $editor){ ?>
    <?php 
        $backgroundColor = $editor->getControlByName('BackgroundColor')->getValue();
    ?>
    <section class="work-brand-section" style="background-color: <?php echo (empty($backgroundColor) ? "#E6E6E6" : '#'.$backgroundColor) ?>;" >
        <div class="container">
            <div style="max-width: 900px; margin: 0 auto;">
                <div class="col-sm-7">
                    <div class="desc fontWeightOpenSansLight">
                        <?php echo $editor->getControlByName("Content")->getValue(); ?>
                    </div>
                    <div class="visible-xs"><br /><br /></div>
                </div>
                <div class="col-sm-5">
                    <img src="<?php echo (empty($editor->getControlByName("Image")->getFullImage()) ? "assets/images/work/image5.jpg" : $editor->getControlByName("Image")->getFullImage()) ?>" alt="Brand" class="img-responsive" style="margin: 0 auto;" />
                </div>
            </div>
        </div>
    </section>
    <!-- End of <section class="work-brand-section"> -->
    <?php }); ?>

    <?php AnonEditable::initialize('VideoBlock', $pageInstance, function(EditableAbstract $editor){
        $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\ImageUploader("Image"))
            ->setCaption("Edit Image:");
        $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\Textbox("VideoLinkurl"))
            ->setCaption("Video Link Url:");
        $editor->refreshPageOnEdit(true)->enableInlineEditor();
    })->renderEditable(function(EditableAbstract $editor){ ?>
    <section class="single-column-image-section">
        <div class="container">
            <?php 
                $videoLinkUrl = $editor->getControlByName("VideoLinkurl")->getValue(); 
            ?>
            <?php if(!empty($videoLinkUrl)): ?>
            <a href="<?php echo $videoLinkUrl; ?>" style="max-width: 930px; margin: 0 auto; display: block;" data-lightbox-gallery="Video">
                <img src="<?php echo $editor->getControlByName("Image")->getFullImage(); ?>" alt=image" class="img-responsive" />
            </a>
            <?php else: ?>
            <div style="max-width: 930px; margin: 0 auto;">
                <img src="<?php echo (empty($editor->getControlByName("Image")->getFullImage()) ? "assets/images/work/image3.jpg" : $editor->getControlByName("Image")->getFullImage()) ?>" alt=image" class="img-responsive" />
            </div>
            <?php endif; ?>
        </div>
    </section>
    <?php add_action('wp_footer', function(){ ?>
        <script>
            $(document).ready(function(){
                if(($(window).width()) < 768){
                    $('a[data-lightbox-gallery="Video"]').nivoLightbox({
                         effect: 'fade'
                    });
                }else{
                    $('a[data-lightbox-gallery="Video"').colorbox({iframe: true, width: 768, height: 520, href:function(){
                        var videoId = new RegExp('[\\?&]v=([^&#]*)').exec(this.href);
                        if (videoId && videoId[1]) {
                            return 'http://youtube.com/embed/'+videoId[1]+'?rel=0&wmode=transparent';
                        }
                    }});     
                }
            })
        </script>
    <?php }) ?>
    <?php }); ?>
    
    <?php AnonEditable::initialize("OurWorkImageGallery", $pageInstance, function (EditableAbstract $editor){
        $editor->addControl(new \DAW\Editor\Controls\WorkImageGallery\Manager('ImageList'));
    })->renderEditable(function(EditableAbstract $editor){ ?>
    <section class="image-gallery-section">
        <style scoped="">
            .gallery-image-item-box{
                display: block;
                position: relative;
            }
            .click-to-load-btn{
                position: absolute;
                top: 15px;
                left: 20px;
                font-size: 18px;
                color: #666;
                background: #fff;
                padding: 5px;
                display: none;
                transition: all 0.5s;
            }
            .gallery-image-item-box:hover .click-to-load-btn{
                display: block;
            }
            
        </style>
        <div class="container">
            <div class="row">
                 <?php
                    $imageList = $editor->getControlByName('ImageList')->getControls();
                    if(count($imageList) > 0): 
                ?>
                <?php foreach($imageList as $index => $entry): ?>
                    <?php 
                        $containerSize = $entry->getControlByName('ImageContainer')->getValue();
                        if($containerSize == 'small'){
                            $containerSize = "col-sm-5";
                        }elseif($containerSize == 'medium'){
                            $containerSize = "col-sm-7";
                        }else{
                            $containerSize = "col-sm-12";
                        }
                        $imageUrl = ($entry->hasControl("ImageLinkUrl") ? $entry->getControlByName("ImageLinkUrl")->getValue() : "#");
                    ?>
                    <div class="<?php echo $containerSize; ?>">
                        <a class="gallery-image-item-box" href="<?php echo $imageUrl; ?>" data-lightbox-gallery="Images">
                            <span class="click-to-load-btn fa fa-clone"></span>
                            <img src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7" class="img-responsive setBackground gallery-image-box" style="background-image: url(<?php echo $entry->getControlByName('Image')->getFullImage(); ?>);" />
                        </a>
                    </div>
                <?php endforeach; ?>
                <?php else: ?>
                <div class="col-sm-5 padding-0">
                    <a href="assets/images/work/image1.jpg" data-lightbox-gallery="Images">
                        <img src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7" class="img-responsive setBackground gallery-image-box" style="background-image: url(assets/images/work/image1.jpg);" />
                    </a>
                </div>
                <div class="col-sm-7 padding-0">
                    <a href="assets/images/work/image2.jpg" data-lightbox-gallery="Images">
                        <img src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7" class="img-responsive setBackground gallery-image-box" style="background-image: url(assets/images/work/image2.jpg);" />
                    </a>
                </div>
                <br /><br />
                <div class="col-sm-12 padding-0">
                    <a href="assets/images/work/image3.jpg" data-lightbox-gallery="Images">
                        <img src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7" class="img-responsive setBackground gallery-image-box" style="background-image: url(assets/images/work/image3.jpg);" />
                    </a>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
    <?php add_action('wp_footer', function(){ ?>
        <script>
            $(document).ready(function(){
                /*$('a[data-lightbox-gallery="Images"]').nivoLightbox({
                     effect: 'fade'
                });*/
                $('a[data-lightbox-gallery="Images"]').on('click', function(event){
                    event.preventDefault();
                    $('body').css('overflow', 'hidden');
                    $('<div id="_screen" style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; z-index: 5000; background: rgba(0, 0, 0, 0.8); overflow: auto; cursor: pointer;"></div>').appendTo('body');
                    $('#_screen').html(
                        '<div class="container"><br /><br /><img alt="" src="' + $(this).attr('href') + '" class="img-responsive" style="margin: auto;" /><br /><br /></div>' 
                    );
                    $('#_screen').click(function(){ $(this).remove(); $('body').css('overflow', 'auto'); });
                });
            })
        </script>
    <?php }) ?>
    <!-- End of <section class="image-gallery-section"> -->
    <?php }) ?>
    
    <br />

    <section>
        <div class="container">
            <div style="max-width: 930px; margin: 0 auto;">
                <div class="row">
                    <div class="col-xs-3 col-sm-2" style="padding-right: 0;">
                        <?php $plink = get_previous_post_id(get_the_ID()); ?>
                        <?php if($plink !== 0): ?>
                        <a href="<?php echo get_permalink($plink) ?>">
                            <img src="assets/images/work/privious-project-btn.png" alt="previous" class="img-responsive" />
                        </a>
                        <?php endif; ?>
                    </div>
                    <div class="col-xs-6 col-sm-8" style="padding: 0;">
                        <img src="assets/images/work/nav-separator-image.png" alt="previous" class="img-responsive" style="width: 100%; margin-top: 4px;" />
                    </div>
                    <div class="col-xs-3 col-sm-2" style="padding-left: 0;">
                        <?php $nlink = get_next_post_id(get_the_ID()); ?>
                        <?php if($nlink !== 0): ?>
                        <a href="<?php echo get_permalink($nlink) ?>">
                            <img src="assets/images/work/next-project-btn.png" alt="previous" class="img-responsive" />
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <br /><br />
    <!-- End of <section class="single-column-image-section"> -->
    
</div>
<!-- End of <div class="body"> -->
<?php require_once "footer.php"; ?>                                                          
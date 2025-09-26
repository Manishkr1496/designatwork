<?php

/* Template Name: Landing Page */

use MediaTown\Frameworks\FrontendEditor\AnonPage;
use MediaTown\Frameworks\FrontendEditor\AnonEditable;
use MediaTown\Frameworks\FrontendEditor\EditableAbstract;
use MediaTown\Frameworks\FrontendEditor\Controls\Link;

$pageName = "LandingPage-".$wp_query->get_queried_object_id();
AnonPage::initialize($pageName, $pageName);
$pageInstance = AnonPage::get($pageName);

get_header('landing'); 
?>
<style scoped="">
    div.body{
        min-height: inherit;
    }
    #header-container{
        position: static;
    }
    #header-container.stuck{
        position: fixed;
    }
    /*.download-checklist-form-section-back{
        padding-top: 180px;
    }*/
    

</style>
<div class="body">
    <?php AnonEditable::initialize("LandingHero", $pageInstance, function(EditableAbstract $editor){
        $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\InlineEditor("Content"))
            ->setOriginalValue('
                <h1>
                    How to start marketing your company today.
                </h1>
                <h2>
                    we\'re here to help you be successful.?
                </h2>
            ');
        $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\ImageUploader("LeftImage"))
            ->setCaption("Edit Left Image:");
        $editor->addControl(new Link('EditButton'))->setCaption("Edit Button:")
            ->setLinkCaption('download your checklist')
            ->setURL('#');
        $editor->setEditButtonPosition(\MediaTown\Frameworks\FrontendEditor\EditableAbstract::POSITION_BOTTOM_LEFT);
        $editor->refreshPageOnEdit()->enableInlineEditor();
    })->renderEditable(function (EditableAbstract $editor){ ?>
    <section class="landing-hero-section" id="Anchor-<?php echo $editor->getId() ?>" data-anchor="Hero Block" data-block-caption="<?php echo $editor->getCaption() ?>">
        <div class="landing-hero-section-back">
            <div class="container">
                <div class="landing-hero-content-wrapper">
                    <div style="max-width: 850px;">
                        <?php echo $editor->getControlByName("Content")->getValue() ?>
                    </div>
                    <?php
                        $heroBtn = $editor->getControlByName("EditButton");
                        if(!$heroBtn->isEmpty()):
                            if($heroBtn->isURL()):
                    ?>
                    <a href="<?php echo $heroBtn->getURL() ?>" target="<?php echo $heroBtn->getTarget() ?>" class="btn hvr-push download-your-checklist-btn"><?php echo $heroBtn->getLinkCaption() ?></a>
                    <?php   elseif($heroBtn->isAnchor()): ?>
                    <a href="javascript:" onclick="$('html,body').animate({scrollTop: $('<?php echo $heroBtn->getAnchor() ?>').offset().top - 85})" class="btn hvr-push download-your-checklist-btn"><?php echo $heroBtn->getLinkCaption() ?></a>
                    <?php elseif($heroBtn->isModal()): ?>
                    <a href="#<?php echo $heroBtn->getModal() ?>" data-toggle="modal" class="btn hvr-push download-your-checklist-btn"><?php echo $heroBtn->getLinkCaption() ?></a>
                    <?php   endif;
                        endif; 
                    ?>
                    <?php 
                        $leftImage = $editor->getControlByName('LeftImage')->getFullImage();
                        if(empty($leftImage)){
                            $leftImage = "assets/images/landing/hero-image1.png"; 
                        }
                    ?>
                    <img src="<?php echo $leftImage; ?>" alt="img-responsive" class="hero-left-image img-responsive" />
                    
                    <img src="assets/images/landing/hero-image2.png" alt="img-responsive" class="hero-right-image img-responsive" />
                </div>
            </div>
        </div>
    </section>
    <!-- End of <section class="landing-hero-section"> -->
    <?php }); ?>
    
    <?php AnonEditable::initialize("CheckListFormBlock", $pageInstance, function(EditableAbstract $editor){
        $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\InlineEditor("LeftContent"))
            ->setOriginalValue('
                <p>
                    Your business is your baby. Lorem ipsum dolor sit amet, consectetuer adipiscing elit, sed diam nonummy nibh euismod tincidunt ut laoreet dolore magna aliquam erat volutpat. Ut wisi enim ad minim veniam, quis nostrud exerci tation ullamcorper suscipit lobortis nisl ut aliquip ex ea commodo consequat. Duis autem vel eum iriure dolor in hendrerit in vulputate velit esse molestie consequat, vel illum dolore eu feugiat nulla facilisis at vero eros et accumsan et iusto odio dignissim qui blandit praesent luptatum zzril delenit augue duis dolore te feugait nulla facilisi.
                    <br /><br />
                    Vel illum dolore eu feugiat nulla facilisis at vero eros et accumsan et iusto odio dignissim qui blandit praesent luptatum zzril delenit augue duis dolore te feugait nulla facilisi.??
                    <br /><br />
                    <span class="sub-heading">
                        Key Takeaways!??
                    </span>
                    <br /><br />
                    <span>1.</span>  Lorem ipsum dolor sit amet, consectetuer adipiscing elit, sed diam nonummy nibh euismod tincidunt ut laoreet dolore magna aliquam erat volutpat. Ut wisi enim ad minim veniam, quis nostrud exerci tation ullamcorper suscipit obortis nisl ut aliquip ex ea commodo consequat.
                    <br /><br /> 
                    <span>2.</span>  Duis autem vel eum iriure dolor in hendrerit in vulputate velit esse molestie consequat, vel illum dolore eu feugiat nulla facilisis at vero eros et accumsan et iusto odio dignissim qui blandit praesent luptatum zzril delenit augue.
                    <br /><br />
                    <span>3.</span>  Souvlaki ignitus carborundum e pluribus unum.
                </p>
            ');
        
        $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\InlineEditor("FromHeading"))
            ->setOriginalValue('
                <h5 class="title">
                    Download Our Free Check List Now
                </h5>');
        $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\Textbox('ThankYouPageURL'))
            ->setCaption('Thank You Page URL: <small>( must start with http:// | https:// )</small>');
        $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\Textbox('NotificationEmails'))
            ->setCaption('Notification Emails: <small>( multiple emails must be comma separated )</small>');
            
        $editor->refreshPageOnEdit()->enableInlineEditor();
    })->renderEditable(function (EditableAbstract $editor)use($pageName){ global $wp_query; ?>
    <?php
        if(!$editor->hasControl('ThankYouPageURL'))
            $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\Textbox('ThankYouPageURL'))
                ->setCaption('Thank You Page URL: <small>( must start with http:// | https:// )</small>');
        if(!$editor->hasControl('NotificationEmails'))
            $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\Textbox('NotificationEmails'))
                ->setCaption('Notification Emails: <small>( multiple emails must be comma separated )</small>');
        if(!$editor->hasControl('FormButtonText')){
            $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\Textbox('FormButtonText'))
                ->setCaption('Form Button Text:')
                ->setValue('get your checklist now');
                $editor->getPage()->save(); 
        }
    ?>
    <section class="download-checklist-form-section" id="Anchor-<?php echo $editor->getId() ?>" data-anchor="Form Block" data-block-caption="<?php echo $editor->getCaption() ?>">
        <div class="download-checklist-form-section-back">
            <div class="container">
                <div class="row">
                    <div class="col-sm-8">
                        <div class="checklist-details-box">
                            <?php echo $editor->getControlByName("LeftContent")->getValue() ?>
                        </div>
                        <div class="visible-xs"><br /><br /></div>
                    </div>
                    <div class="col-sm-4">
                        <div class="checklist-form-wrapper">
                            <?php echo $editor->getControlByName("FromHeading")->getValue() ?>
                            <div style="max-width: 317px;">
                                <form class="checklistFrm" method="post" onsubmit="doSubmit(this); return false;">
                                    <input type="hidden" name="action" value="ajaxhandler" />
                                    <input type="hidden" name="xaction" value="submitLandingForm" />
                                    <input type="hidden" name="pageName" value="<?php echo $pageName ?>" />
                                    <input type="hidden" name="pageId" value="<?php echo $wp_query->get_queried_object_id() ?>" />
                                    <div class="form-group">
                                        <input type="text" placeholder="First Name*" name="first_name" class="form-control" required="" />
                                    </div>
                                    <div class="form-group">
                                        <input type="text"  name="company" class="form-control" placeholder="Company*" required="" />
                                    </div>
                                    <div class="form-group">
                                        <input type="email" name="email" class="form-control" placeholder="Email*" required=""  /> 
                                    </div>
                                    <div class="form-group">
                                        <input type="tel" placeholder="Phone" name="phone" class="form-control" />
                                    </div>
                                    <div class="form-group">
                                        <input type="text" placeholder="Your Industry*" name="industry" class="form-control" required="" />
                                    </div>
                                    <div class="form-group">
                                        <input type="hidden" name="receive_email" value="0" />
                                        <label class="checkbox checkbox-blue" for="checkbox1" style="color: #fff;">
                                            <input type="checkbox" id="checkbox1" data-toggle="checkbox" name="receive_email" value="1"  />
                                            Yes, I would like to receive email updates from Design At Work                                                                        
                                        </label>
                                    </div>
                                    <div class="form-group">
                                        <button type="submit" data-loading-text="<i class='fa fa-cog f-spin'></i> Please wait..." class="btn download-your-checklist-btn hvr-push"> <?php /*checklist-form-submit-btn*/ ?>
                                            <?php echo $editor->getControlByName("FormButtonText")->getValue() ?>
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <?php }); ?>
    
</div>
<!-- End of <div class="body"> -->

<?php add_action('wp_footer', function() use($pageInstance){ ?>
<script>
    function doSubmit(form){
        $(form).find('button[type="submit"]').button('loading');
        $.post(
            '<?php echo home_url('/wp-admin/admin-ajax.php') ?>',
            $(form).serialize(),
            function(d){
                if(d.error){
                    alert(d.errorMessage);
                }else if(d.success){
                    //alert('Form Submitted!');
                    <?php $tyurl = $pageInstance->getEditableByName('CheckListFormBlock')->getControlByName('ThankYouPageURL')->getValue(); ?>
                    location.href = '<?php echo (empty($tyurl) ? home_url('/') : $tyurl) ?>';
                }
            },
            'json'
        ).always(function(){
            $(form).find('button[type="submit"]').button('reset');
        });        
    }
</script>
<script>
    /*$(document).ready(function(){
        if($(window).width() > 768){
            if($('#<?php echo $pageInstance->getEditableByName('LandingHero')->getId(); ?>').attr('data-is-hidden') == 'true'){
                $('.download-checklist-form-section-back').css('padding-top','180px');
            }
        }
    });*/
</script>
<?php }, 9999); ?>

<?php get_footer(); ?>
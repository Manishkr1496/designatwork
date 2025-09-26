<?php
use MediaTown\Frameworks\FrontendEditor\AnonPage;
use MediaTown\Frameworks\FrontendEditor\AnonEditable;
use MediaTown\Frameworks\FrontendEditor\EditableAbstract;
use MediaTown\Frameworks\FrontendEditor\Controls\Link;

AnonPage::initialize("LandingPage", "LandingPage");
$pageInstance = AnonPage::get("LandingPage"); 
get_header('landing'); 
?>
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
    <section class="landing-hero-section">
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
        
        $editor->refreshPageOnEdit()->enableInlineEditor();
    })->renderEditable(function (EditableAbstract $editor){ ?>
    <section class="download-checklist-form-section">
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
                                <form class="checklistFrm" method="post">
                                    <div class="form-group">
                                        <input type="text" placeholder="First Name*" name="first_name" class="form-control" />
                                    </div>
                                    <div class="form-group">
                                        <input type="text" placeholder="Last Name*" name="last_name" class="form-control" />
                                    </div>
                                    <div class="form-group">
                                        <input type="text"  name="ccompany" class="form-control" placeholder="Company*" />
                                    </div>
                                    <div class="form-group">
                                        <input type="text" name="email_address" class="form-control" placeholder="E-mail*"  /> 
                                    </div>
                                    <div class="form-group">
                                        <input type="text" placeholder="Phone*" name="phone" class="form-control" />
                                    </div>
                                    <div class="form-group">
                                        <input type="text" placeholder="Website Industry*" name="phone" class="form-control" />
                                    </div>
                                    <div class="form-group">
                                        <textarea name="message*" placeholder="Message*" class="form-control" style="height: 154px;"></textarea>
                                    </div>
                                    <div class="form-group">
                                        <label class="radio radio-blue" style="color: #fff;">
                                            <input type="radio" name="optionsRadios1" data-toggle="radio" id="optionsRadios1" value="option1" />
                                            Yes, I would like to receive email updates from Design At Work
                                        </label>
                                    </div>
                                    <div class="form-group">
                                        <button type="submit" class="btn checklist-form-submit-btn hvr-push">
                                            get your checklist now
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
<?php get_footer(); ?>
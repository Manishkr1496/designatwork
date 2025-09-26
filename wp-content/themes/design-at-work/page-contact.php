<?php

use MediaTown\Frameworks\FrontendEditor\AnonPage;
use MediaTown\Frameworks\FrontendEditor\AnonEditable;
use MediaTown\Frameworks\FrontendEditor\EditableAbstract;
use MediaTown\Frameworks\FrontendEditor\Controls\Link;

add_action('wp_head', function(){ ?>
    <link rel="stylesheet" type="text/css" href="assets/css/contact-us.css?<?php echo uniqid('Contactus_') ?>" />
<?php
});
AnonPage::initialize("ContactPage", "ContactPage");
$pageInstance = AnonPage::get("ContactPage");
get_header();
?>
<div class="body">

    <?php AnonEditable::initialize("Hero", $pageInstance, function(EditableAbstract $editor){
        $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\ImageUploader("Background"))
            ->setCaption("Edit Background:");
        $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\InlineEditor("Content"))
            ->setOriginalValue('Ready to Get Started?');
        $editor->refreshPageOnEdit()->enableInlineEditor();
    })->renderEditable(function (EditableAbstract $editor){ ?>
    <section class="contact-hero-section">
        <div class="contact-hero-section-back setBackground"
             style="background-image: url(<?php echo (empty($editor->getControlByName("Background")->getFullImage()) ? "assets/images/contact/contact-hero-section-back.jpg" : $editor->getControlByName("Background")->getFullImage()) ?>);">
            <div class="container">
                <div class="contact-hero-section-content-wrapper">
                    <div class="contact-hero-content-box">
                        <div style="max-width: 970px; margin: 0 auto;">
                            <div class="heading fontWeightOpenSansBold">
                                <?php echo $editor->getControlByName("Content")->getValue() ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End of <section class="contact-hero-section"> -->
    <?php }); ?>

    <?php AnonEditable::initialize("ContentBlock", $pageInstance, function (EditableAbstract $editor){
        $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\InlineEditor("Content1"))
            ->setOriginalValue('
                You\'re just an email or phone call away from giving your company the formula to business 
                success. So, what are you waiting for? It\'s time to let Design At Work help you <strong>grow your baby.</strong>
            ');
        $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\InlineEditor("Content2"))
            ->setOriginalValue('Let\'s Talk!');
        $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\InlineEditor("Content3"))
            ->setOriginalValue('
                <div class="title fontWeightOpenSansBold">New Business</div>
                <div class="desc fontWeightOpenSansLight">
                    John Lowery <br />
                    832.200.8230  <br />
                    <span class="fontWeightOpenSansBold">EMAIL <span class="fa fa-angle-double-right"></span> <a href="">test@test.com</a></span>
                </div>
            ');
        $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\InlineEditor("Content4"))
            ->setOriginalValue('
                <div class="title fontWeightOpenSansBold">Operations </div>
                <div class="desc fontWeightOpenSansLight">
                    832.200.8250
                </div>
            ');
        $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\InlineEditor("Content5"))
            ->setOriginalValue('
                <div class="title fontWeightOpenSansBold">General Inquiries</div>
                <div class="desc fontWeightOpenSansLight">
                    General Inquiries
                </div>
            ');
        $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\InlineEditor("Content6"))
            ->setOriginalValue('
                <div class="title fontWeightOpenSansBold">Location</div>
                <div class="desc fontWeightOpenSansLight">
                    3701 Kirby Drive <br />
                    Suite 1050 <br />
                    Houston, Texas 77098
                </div>
            ');
        $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\Textarea("FormRecipients"))
            ->setCaption("Edit Form Recipients: <small>( Multiple emails must be added per line )</small>");
        $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\Radio("ShowCAPTCHA"))
            ->setOptions([
                'yes' => 'Show CAPTCHA',
                'no' => 'Don\'t Show CAPTCHA'
            ])->setValue("no");
        $editor->enableInlineEditor()->refreshPageOnEdit();
    })->renderEditable(function (EditableAbstract $editor){ ?>
    <section class="contact-details-section">
        <div class="container">
            <div class="row">
                <div class="col-sm-8">
                    <div class="details fontWeightOpenSansLight">
                        <?php echo $editor->getControlByName("Content1")->getValue(); ?>
                    </div>
                    <div class="heading fontWeightOpenSansBold">
                        <?php echo $editor->getControlByName("Content2")->getValue(); ?>
                    </div>
                    <div class="contact-form-wrapper fontWeightOpenSansLight">
                        <form class="contactFrm" method="post" onsubmit="return contactFunc(this)">
                            <input type="hidden" name="action" value="ajaxhandler" />
                            <input type="hidden" name="xaction" value="contact" />
                            <div class="form-group">
                                <input type="text" name="first_name" placeholder="First Name *" required="" class="form-control" />
                            </div>
                            <div class="form-group">
                                <input type="text" name="last_name" placeholder="Last Name *" required="" class="form-control" />
                            </div>
                            <div class="form-group">
                                <input type="text" name="company" placeholder="Company" required="" class="form-control" />
                            </div>
                            <div class="form-group">
                                <input type="text" name="email" placeholder="E-mail *" required="" class="form-control" />
                            </div>
                            <div class="form-group">
                                <input type="text" name="phone" placeholder="Phone *" required="" class="form-control" />
                            </div>
                            <div class="form-group">
                                <input type="text" name="website" placeholder="Website" class="form-control" />
                            </div>
                            <br />
                            <div class="form-group">
                                <input type="text" name="subject" placeholder="Subject *" required="" class="form-control" />
                            </div>
                            <div class="form-group">
                                <textarea name="message" placeholder="Message *" required="" style="width: 100%; height: 150px;" class="form-control"></textarea>
                            </div>
                            <div class="form-group">
                                <label class="checkbox checkbox-blue" for="checkbox1" style="color: #3f2b56;">
                                    <input type="checkbox" value="" id="checkbox1" data-toggle="checkbox" checked="checked" />
                                    Yes, I would like to receive email updates from Design At Work                                                                        
                                </label>
                            </div>
                            <div class="form-group">
                                <button type="submit" data-loading-text="<i class='fa fa-cog fa-spin'></i> Please wait..." class="btn hvr-push contact-form-submit-btn fontWeightOpenSansSemiBold">Submit</button>
                            </div>
                            <div class="form-group fontItalics fontWeightOpenSansLight fsize14" style="color: #3f2b56;">
                                Fields with an (*) are required.
                            </div>
                        </form>
                    </div>
                    <div class="visible-xs"><br /><br /></div>
                </div>
                <div class="col-sm-1"></div>
                <div class="col-sm-3">
                    <address class="contact-details-box">
                        <?php echo $editor->getControlByName("Content3")->getValue(); ?>
                    </address>
                    <address class="contact-details-box">
                        <?php echo $editor->getControlByName("Content4")->getValue(); ?>
                    </address>
                    <address class="contact-details-box">
                        <?php echo $editor->getControlByName("Content5")->getValue(); ?>
                    </address>
                    <address class="contact-details-box">
                        <?php echo $editor->getControlByName("Content6")->getValue(); ?>
                    </address>
                </div>
            </div>
        </div>
    </section>
    <!-- End of <section class="contact-detais-section"> -->
    <?php add_action('wp_footer', function(){ ?>
        <script src="bower_components/bootstrap3-dialog/dist/js/bootstrap-dialog.min.js"></script>
        <script>
            function contactFunc(form){
                $.ajax({
                    url: '<?php echo home_url("/wp-admin/admin-ajax.php") ?>',
                    type: 'post',
                    dataType: 'json',
                    data: $(form).serialize(),
                    beforeSend: function(){
                        $(form).find('button[type=submit]').button('loading');
                    },
                    complete: function(){
                        $(form).find('button[type=submit]').button('reset');
                    },
                    success: function(d){
                        if(d.error){
                            BootstrapDialog.show({
                                type: BootstrapDialog.TYPE_WARNING,
                                title: '<i class="fa fa-exclamation-triangle"></i> Error',
                                message: d.errorMessage
                            });
                        }else if(d.success){
                            BootstrapDialog.show({
                                type: BootstrapDialog.TYPE_SUCCESS,
                                title: '<i class="fa fa-check"></i> Success',
                                message: 'Form submitted successfully.',
                                onhidden: function(){
                                    $(form).find('input[type=text], textarea').val('');
                                } 
                            });
                        }
                    } 
                });
                return false;
            }
        </script>
    <?php }); ?>
    <?php }); ?>

    <?php AnonEditable::initialize("MapBlock", $pageInstance, function(EditableAbstract $editor){
        $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\ImageUploader("MapImage"))
            ->setCaption("Edit Map Image:");
        $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\Textbox("MapLink"))
            ->setCaption("Edit Map Link:");
        $editor->refreshPageOnEdit()->enableInlineEditor();
    })->renderEditable(function (EditableAbstract $editor){ ?>
    <?php 
        if(!$editor->hasControl("MapInfo")){
            $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\InlineEditor("MapInfo"))
                ->setOriginalValue('3701 Kirby Drive, Suite 1050 Houston, Texas 77098');
            $editor->getPage()->save();
        }
        if(!$editor->hasControl("DownloadLink")){
    		$editor->addControl(new Link('DownloadLink'))->setCaption("DownloadLink")
                ->setLinkCaption('DOWNLOAD MAP')
                ->setURL('#');
            $editor->getPage()->save();
        }
    ?>
    <style scoped="">
        .map-info-box{
            width: 280px;
            position: absolute;
            left: 53%;
            bottom: 50%;
            padding: 15px 15px 10px 15px;
            background-color: #C7BE71;
            font-size: 18px;
            color: #fff;
            z-index: 800;
            margin: 0 auto;
        }
        .download-anything-btn{
            width: 180px;
            height: 40px;
            background-color: #59507F;
            font-size: 16px;
            color: #fff;
            text-transform: uppercase;
            border-radius: 0;
            padding-top: 8px;
            margin-top: 10px;
        }
        .download-anything-btn:hover,
        .download-anything-btn:active,
        .download-anything-btn:focus{
            color: #fff;
        }
        @media(max-width: 767px){
            .map-info-box{
                left: 5%;
                right: 5%; 
                bottom: 65%;
            }    
        }
        @media(min-width: 768px) and (max-width: 990px){ 
            
        }
    </style>
    <section class="contact-us-map-section" style="position: relative;">
        <div class="map-info-box fontWeightOpenSansNormal">
            <?php echo $editor->getControlByName("MapInfo")->getValue(); ?>
            <?php
                $downloadLinkBtn = $editor->getControlByName("DownloadLink");
                if(!$downloadLinkBtn->isEmpty()):
                    if($downloadLinkBtn->isURL()):
            ?>
            <a  href="<?php echo $downloadLinkBtn->getURL() ?>" target="<?php echo $downloadLinkBtn->getTarget() ?>" class="btn hvr-push download-anything-btn"><?php echo $downloadLinkBtn->getLinkCaption() ?></a>
            <?php   elseif($downloadLinkBtn->isAnchor()): ?>
            <a  href="javascript:" onclick="$('html,body').animate({scrollTop: $('<?php echo $downloadLinkBtn->getAnchor() ?>').offset().top - 85})" class="btn hvr-push download-anything-btn"><?php echo $downloadLinkBtn->getLinkCaption() ?></a>
            <?php elseif($downloadLinkBtn->isModal()): ?>
            <a href="#<?php echo $downloadLinkBtn->getModal() ?>" data-toggle="modal" class="btn hvr-push download-anything-btn"><?php echo $downloadLinkBtn->getLinkCaption() ?></a>
            <?php   endif;
                endif; 
            ?>
        </div>
        <?php /*
        <div class="setBackground contact-us-map-section-back"
             style="background-image: url(<?php echo (empty($editor->getControlByName("MapImage")->getFullImage()) ? "assets/images/contact/contact-us-map.jpg" : $editor->getControlByName("MapImage")->getFullImage()) ?>);">
            <a href="<?php echo $editor->getControlByName("MapLink")->getValue() ?>" style="display: block; width: 100%; height: 577px;"></a>
        </div> */ ?>
        <div id="map1" style="width: 100%; height: 600px;"></div>
    </section>
    <!-- End of <section class="contact-us-map-section"> -->
    <?php }); ?>
    
</div>
<!-- End of <div class="body"> -->

<?php add_action('wp_footer', function(){ ?>
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCF4mDvIwGsFQMLYD20tKjkXF7t2B3IQNA"></script>
<script>
    $(document).ready(function() {
        var map1 = new google.maps.Map($("#map1").get(0), {
            center: {lat: 29.7331919, lng: -95.41808000000003},
            "zoom":16,
            "map_type_id":"ROADMAP",
            "draggable":true,
            "scroll_wheel": false,
            "pan_control":true,
            "zoom_control":true,
            "map_type_control":true,
            "scale_control":true,
            "street_view_control":true,
            "overview_map_control":true,
            "pan_control_position":null,
            "zoom_control_position":null,
            "zoom_control_style":null,
            "map_type_control_position":null,
            "map_type_control_style":null,
            "street_view_control_position":null,
        });
        var marker = new google.maps.Marker({
          position: {lat: 29.7331919, lng: -95.41808000000003},
          map: map1,
          icon: '<?php echo (get_template_directory_uri() . '/assets/images/kirby-map-icon.png') ?>'
        });
    }); 
</script>
<?php }); ?>

<?php require_once "footer.php"; ?>
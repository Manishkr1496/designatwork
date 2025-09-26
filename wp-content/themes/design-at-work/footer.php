<?php
use \MediaTown\Frameworks\FrontendEditor\AnonPage;
use \MediaTown\Frameworks\FrontendEditor\AnonEditable;

$pageInstance = \MediaTown\Frameworks\FrontendEditor\AnonPage::get("SitePage");
$pageFooter = \MediaTown\Frameworks\FrontendEditor\AnonEditable::initialize('PageFooter', $pageInstance, function(\MediaTown\Frameworks\FrontendEditor\EditableAbstract $editor){
    $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\Textarea("Code"))
        ->setCaption('Edit Page Footer Code: <small>( Renders just before closing &lt;/body&gt; )</small>');
    $editor->setEditButtonCaption('Edit Footer Code');
    $editor->refreshPageOnEdit(true);
});
$pageFooter->renderSilent();

?>
    <?php 
        AnonEditable::initialize("FooterContainer", $pageInstance, function($editor){
            //Adding controls
            $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\InlineEditor("FooterBlock1"))
                ->setOriginalValue('
                    <div class="heading fontWeightOpenSansBold">
                        Office
                    </div>
                    <div class="content fontWeightOpenSansNormal">
                        3701 Kirby Drive, Suite 1050 <br />
                        Houston, Texas 77098 <br />
                        832.200.8200
                    </div>
                ');
            
            $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\InlineEditor("FooterBlock2"))
                ->setOriginalValue('
                    <div class="heading fontWeightOpenSansBold">
                        NEW BUSINESS
                    </div>
                    <div class="content fontWeightOpenSansNormal">
                        John Lowery <br />
                        832.200.8230 <br />
                        EMAIL <span class="fa fa-angle-double-right"></span>
                    </div>
                ');
            
            $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\InlineEditor("FooterBlock3"))
                ->setOriginalValue('
                    <div class="heading fontWeightOpenSansBold">
                        GET CONNECTED
                    </div>
                ');
            $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\InlineEditor("FoooteBottomText"))
                ->setOriginalValue('
                    <ul class="footer-menu-list-box fontWeightOpenSansNormal">
                        <li>
                            &copy; 2017 Design At Work. All Rights Reserved.
                        </li>
                        <li>|</li>
                        <li style="color: #dcd087;">
                             832.200.8200
                        </li>
                        <li>|</li>
                        <li style="color: #dcd087;">
                            info@designatwork.com
                        </li>
                        <li>|</li>
                        <li>
                            <a href="#">Privacy Policy</a>
                        </li>
                        <li>|</li>
                        <li>
                            <a href="#">Sitemap </a>
                        </li>
                        <li>|</li>
                        <li>
                            3701 Kirby Drive, Suite 1050, Houston, Texas 77098
                        </li>
                    </ul>
                ');
                
                $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\Textbox('FacebookLinkUrl'))
                    ->setCaption('<h4>Update Social Links: </h4> <i class="fa fa-facebook-square"></i> Facebook Link URL: <span class="label label-default"><small>Must start with http:// | https://</small></span>');
            	
                $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\Textbox('TwitterLinkUrl'))
                    ->setCaption('<i class="fa fa-twitter-square"></i> Twitter Link URL: <span class="label label-default"><small>Must start with http:// | https://</small></span>');
            
                $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\Textbox('LinkedInLinkUrl'))
                    ->setCaption('<i class="fa fa-linkedin-square"></i> LinkedIn Link URL: <span class="label label-default"><small>Must start with http:// | https://</small></span>');
            	
            	$editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\Textbox('InstagramLinkUrl'))
                    ->setCaption('<i class="fa fa-instagram"></i> Instagram Link URL: <span class="label label-default"><small>Must start with http:// | https://</small></span>');
            
            $editor->enableInlineEditor()->refreshPageOnEdit(true);
        })->renderEditable(function($editor){ 
            
       if(!$editor->hasControl("YoutubeLinkUrl")){
            $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\Textbox("YoutubeLinkUrl"))
                ->setCaption('<i class="fa fa-youtube"></i> Youtube Link URL: <span class="label label-default"><small>Must start with http:// | https://</small></span>');
            $editor->getPage()->save();
        }
    ?>
    <footer id="footer-container">
        <div class="footer-top-container">
            <div class="container">
                <div class="row">
                    <div class="col-sm-4">
                        <?php echo $editor->getControlByName('FooterBlock1')->getValue(); ?>
                        <div class="visible-xs"><br /><br /></div>
                    </div>
                    <div class="col-sm-4">
                        <?php echo $editor->getControlByName('FooterBlock2')->getValue(); ?>
                        <div class="visible-xs"><br /><br /></div>
                    </div>
                    <div class="col-sm-4">
                        <?php echo $editor->getControlByName('FooterBlock3')->getValue(); ?>
                        <div class="subscriber-form-wrapper">
                            <form class="subscribeFrm" method="post">
                                <div class="input-group">
                                    <input type="text" class="form-control" placeholder="Sign up for our eNewsletter!" aria-describedby="basic-addon2" />
                                    <span class="input-group-addon" id="basic-addon2" style="background: #00929f!important; border-color: #00929f!important;">Subscribe</span>
                                </div>
                            </form>
                        </div>
                        <?php 
                            $facebookLinkUrl = $editor->getControlByName('FacebookLinkUrl')->getValue();
                            $twitterLinkUrl = $editor->getControlByName('TwitterLinkUrl')->getValue();
                            $linkedLinkUrl = $editor->getControlByName('LinkedInLinkUrl')->getValue();
                            $instagramLinkUrl = $editor->getControlByName('InstagramLinkUrl')->getValue();
                            $youtubeLinkUrl = $editor->getControlByName('YoutubeLinkUrl')->getValue();
                        ?>
                        <ul class="footer-social-list-box">
                            <?php if(!empty($facebookLinkUrl)): ?>
                            <li>
                                <a href="<?php echo $facebookLinkUrl; ?>" target="_blank"><span class="fa fa-facebook"></span></a>
                            </li>
                            <?php endif; ?>
                            <?php if(!empty($twitterLinkUrl)): ?>
                            <li>
                                <a href="<?php echo $twitterLinkUrl; ?>" target="_blank"><span class="fa fa-twitter"></span></a>
                            </li>
                            <?php endif; ?>
                            <?php if(!empty($linkedLinkUrl)): ?>
                            <li>
                                <a href="<?php echo $linkedLinkUrl; ?>" target="_blank"><span class="fa fa-linkedin"></span></a>
                            </li>
                            <?php endif; ?>
                            <?php if(!empty($instagramLinkUrl)): ?>
                            <li>
                                <a href="<?php echo $instagramLinkUrl; ?>" target="_blank"><span class="fa fa-instagram"></span></a>
                            </li>
                            <?php endif; ?>
                            <?php if(!empty($youtubeLinkUrl)): ?>
                            <li>
                                <!--
                                <a href="<?php echo $youtubeLinkUrl; ?>" target="_blank"><span class="fa fa-youtube"></span></a>
                                -->
                                <a href="<?php echo $youtubeLinkUrl; ?>" target="_blank"><img style="width: 25px;" src="assets/images/common/youtube.png" alt="Youtube Icon" /></a>
                            </li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer-bottom-container">
            <div class="container">
                <?php echo $editor->getControlByName('FoooteBottomText')->getValue(); ?>
                
            </div>
        </div>
    </footer>
    <!-- End of <footer id="footer-container"> -->
    <?php }) ?>

    <script src="bower_components/jquery/dist/jquery.min.js"></script>
    <script src="bower_components/jquery-ui/jquery-ui.min.js"></script>
    <script src="bower_components/bootstrap/dist/js/bootstrap.min.js" type="text/javascript"></script>
    <script src="bower_components/parallax.js/parallax.min.js"></script>
    <script src="bower_components/nivo-lightbox/nivo-lightbox.min.js"></script>
    <script src="assets/js/jquery.mobile.custom.min.js"></script>
    <script src="bower_components/jquery-colorbox/jquery.colorbox.js"></script>
    
    <?php if(!\MediaTown\Frameworks\FrontendEditor\Engine::getInstance()->isEditorEnabled()): ?>
    <script src="bower_components/waypoints/lib/jquery.waypoints.min.js"></script>
    <?php endif; ?>
    <script src="assets/js/mtmslider.js"></script>

    <?php add_action('wp_footer', function(){ ?>
    <!-- Header JS  -->
    <script src="bower_components/waypoints/lib/shortcuts/sticky.min.js"></script>
    <script>
        //Header JS
        $(document).ready(function(){
            new Waypoint.Sticky({
                element: $('#header-container').get(0),
                offset: -15,
                handler: function(direction){
                    if(direction == "down"){
                        $('#header-container').addClass('animated fadeInDown');
                    }else{
                        $('#header-container').removeClass('animated fadeInDown');
                    }
                }
            });
        });

    </script>
    
    <script src="assets/js/gsdk-checkbox.js"></script>
    <script src="assets/js/gsdk-radio.js"></script>
    
    <!-- GSDK Pro functions -->
    <script src="assets/js/get-shit-done.js"></script>

    <script type="text/javascript">
        $().ready(function(){
            $(window).on('scroll', gsdk.checkScrollForTransparentNavbar);
        });
    </script>
    <?php }, 1000); ?>

    
    <?php
        MediaTown\Frameworks\FrontendEditor\Editables\PagePreview::getInstance($pageInstance)->renderSilent();
        wp_footer();
        echo $pageFooter->getControlByName('Code')->getValue();
    ?>


</body>

</html>



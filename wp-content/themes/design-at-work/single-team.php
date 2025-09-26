<?php

use MediaTown\Frameworks\FrontendEditor\AnonEditable;
use MediaTown\Frameworks\FrontendEditor\AnonPage;
use MediaTown\Frameworks\FrontendEditor\Controls\InlineEditor;
use MediaTown\Frameworks\FrontendEditor\Controls\Textbox;
use MediaTown\Frameworks\FrontendEditor\EditableAbstract;

add_action('wp_head', function(){ ?>
    <link rel="stylesheet" type="text/css" href="assets/css/team.css?<?php echo uniqid('Team_') ?>" />
<?php
});

AnonPage::initialize('SingleTeam', 'SingleTeam');
$singlePageInstance = AnonPage::get('SingleTeam');
$pageName = 'TeamMember-'.$wp_query->get_queried_object_id();
AnonPage::initialize($pageName, $pageName);
$pageInstance = AnonPage::get($pageName);

get_header();
the_post();
?>
<div class="body">

<?php AnonEditable::initialize('Hero', $singlePageInstance, function(EditableAbstract $editor){
    $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\ImageUploader('BackgroundImage'))
        ->setCaption('Edit background Image:');
    $editor->addControl(new InlineEditor('Header'))
        ->setOriginalValue('MEET YOUR TEAM');
    $editor->enableInlineEditor()->refreshPageOnEdit();
})->renderEditable(function(EditableAbstract $editor){ ?>
    <section class="team-hero-section">
        <div class="team-hero-section-back setBackground"
             style="background-image: url(<?php echo (empty($editor->getControlByName('BackgroundImage')->getFullImage()) ? "assets/images/team/team-hero-section-back.jpg" : $editor->getControlByName('BackgroundImage')->getFullImage()) ?> );">
            <div class="container">
                <div class="team-hero-section-content-wrapper">
                    <div class="team-hero-content-box">
                        <div style="max-width: 970px; margin: 0 auto;">
                            <div class="heading fontWeightOpenSansBold">
                                <?php echo $editor->getControlByName('Header')->getValue() ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End of <section class="team-hero-section"> -->
<?php }); ?>

<?php AnonEditable::initialize('MemberDetails', $pageInstance, function(EditableAbstract $editor){
    $editor->addControl(new InlineEditor('IntroContent'))
        ->SetOriginalValue('
            Since 1990, Design At Work has relied on the talent and creativity of some of the best writers, designers and developers in the
            business to wow our clients and make us one of the top marketing firms in Houston. Our people are our biggest asset and
            this eclectic group of Baby Einsteins loves nothing more than creating the best and most intelligent work to help you grow your
            business.
        ');
    $editor->addControl(new InlineEditor('MemberInfo'))
        ->setOriginalValue('
            <div class="name fontWeightOpenSansBold">
                JOHN LOWERY
            </div>
            <div class="degination fontWeightOpenSansNormal">
                FOUNDER AND CEO
            </div>    
        ');
    $editor->addControl(new InlineEditor('MemberDetails'))
        ->setOriginalValue('
            <p>
                Renaissance Man. That\'s how we describe John Lowery, Design At Work founder and president. And like many Renaissance men before him, John is always up for breaking the mold. Advancing the cause. Finding a better way. That\'s where Design At Work comes in - a great-minds solution for small to midsize companies to market and grow their business.
            </p>
            <p>
                Prior to founding Design At Work in 1990, John worked as an art director for both Jay Advertising and Space Industries, Inc. Channeling his inner da Vinci, John began his career as an illustrator for NASA, where he was published both nationally and internationally. His universal experiences in all facets of the marketing industry have given him the ability to create impressive marketing campaigns in many industries. John has developed Design At Work to be a successful business based on great work ethic and sound business savvy.
            </p>
            <p>
                John\'s jack-of-all-trades mentality doesn\'t stop with Design At Work. He is also involved in many non-profit organizations, including Devereux Texas, a nationwide network of behavioral healthcare facilities specializing in the treatment of children, adolescents and adults, where he serves on the local and national board. He is a member of Deacons of Deadwood, a motorcycle club committed to raising money for local children\'s charities. In addition, John is an active member in many networking groups, and is a member of Vistage, a top-tier executive training program.
            </p>
            <p>
                Embracing any opportunity to experience new things, John enjoys exploring the great outdoors via Airstream, keeping the beat for Kirby &amp; the Kruisers, and hitting the greens to work on his golf swing. You see, where there\'s a will, there\'s a John Lowery - opening the door to a world of marketing and advertising possibilities for your business.
            </p>
        ');
    $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\ImageUploader('MemberAdultImage'))
        ->setCaption('Edit Member Adult Photo:');
    $editor->addControl(new Textbox("FacebookLink"))
        ->setCaption('Edit Facebook Profile Link: <small>( Must start with http:// | https:// )</small>');
    $editor->addControl(new Textbox("TwitterLink"))
        ->setCaption('Edit Twitter Profile Link: <small>( Must start with http:// | https:// )</small>');
    $editor->addControl(new Textbox("LinkedInLink"))
        ->setCaption('Edit LinkedIn Profile Link: <small>( Must start with http:// | https:// )</small>');
})->renderEditable(function (EditableAbstract $editor) use($wp_query) { $postId = $wp_query->get_queried_object_id(); ?>
    <section class="our-team-list-section">
        <div class="container">
            <div style="max-width: 900px; margin: 0 auto;">
                <div class="content fontWeightOpenSansLight">
                    <?php echo $editor->getControlByName('IntroContent')->getValue() ?>
                </div>
            </div>
            <br /><br /><br />
            <div class="member-details-container member-details-box0">
                <div class="row">
                    <div class="col-sm-4 col-md-3">
                        <div class="member-image-box">
                            <?php 
                                $adultImage = $editor->getControlByName('MemberAdultImage')->getFullImage();
                            ?>
                            <?php if(!empty($adultImage)): ?>
                                <img src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7" class="img-responsive setBackground member-image" style="background-image: url(<?php echo $adultImage; ?>);" />
                            <?php else: ?>
                            <img src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7" class="img-responsive setBackground member-image" style="background-color: #eee;" />
                            <?php endif; ?>
                        </div>
                        <ul class="member-social-list-box">
                            <?php
                                $facebookLink = $editor->getControlByName('FacebookLink')->getValue();
                                $twitterLink = $editor->getControlByName('TwitterLink')->getValue();
                                $linkedInLink = $editor->getControlByName('LinkedInLink')->getValue();
                                if(!empty($facebookLink)):
                            ?>
                            <li>
                                <a href="<?php echo $facebookLink ?>" target="_blank">
                                    <img src="assets/images/team/icon-facebook.png" alt="Social Icon" class="img-responsive" />
                                </a>
                            </li>
                            <?php endif; ?>
                            <?php if(!empty($twitterLink)): ?>
                            <li>
                                <a href="<?php echo $twitterLink ?>" target="_blank">
                                    <img src="assets/images/team/icon-twitter.png" alt="Social Icon" class="img-responsive" />
                                </a>
                            </li>
                            <?php endif; ?>
                            <?php if(!empty($linkedInLink)): ?>
                            <li>
                                <a href="<?php echo $linkedInLink ?>" target="_blank">
                                    <img src="assets/images/team/icon-linkedin.png" alt="Social Icon" class="img-responsive" />
                                </a>
                            </li>
                            <?php endif; ?>
                        </ul>
                        <div class="visible-xs"><br /><br /></div>
                    </div>
                    <div class="col-sm-8 col-md-9">
                        <div class="row">
                            <div class="col-sm-6">
                                <?php echo $editor->getControlByName('MemberInfo')->getValue(); ?>
                            </div>
                            <div class="col-sm-6">
                                <div class="text-right">
                                    <ul class="member-nav-control-box fontWeightOpenSansNormal">
                                        <?php /* 
                                        <?php
                                            $previousLink = null;
                                            $nextLink = null;
                                            $members = get_posts([
                                                'post_status' => 'publish',
                                                'post_type' => 'team',
                                                'posts_per_page' => -1,
                                                'fields' => 'ids'
                                            ]);
                                            foreach($members as $memberID){
                                                if($memberID == $postId){
                                                    $nextID = next($members);
                                                    if($nextID !== false)
                                                        $nextLink = get_permalink($nextID);
                                                    break;
                                                }
                                                $previousLink = get_permalink($memberID);
                                            }
                                        ?>
                                        <?php if($previousLink !== null): ?>
                                         <li>
                                            <a style="color: #fff;" href="<?php echo $previousLink ?>" class="member-control">
                                                <img src="assets/images/team/member-back.png"  alt="Left" /> Back
                                            </a>
                                         </li>
                                         <?php endif; ?>
                                         <?php if($nextLink !== null): ?>
                                         <li>
                                            <a style="color: #fff;" href="<?php echo $nextLink ?>" class="member-control">
                                                Next <img src="assets/images/team/member-next.png"  alt="Left" /> 
                                            </a>
                                         </li>
                                         <?php endif; ?>
                                         
                                          */ ?>
                                         <?php 
                                            $pLink = get_previous_post_id(get_the_ID());
                                            $nLink = get_next_post_id(get_the_ID());
                                        ?>
                                         <?php if($pLink !== 0): ?>
                                         <li>
                                            <a style="color: #fff;" href="<?php echo get_permalink($pLink) ?>" class="member-control">
                                                <img src="assets/images/team/member-back.png"  alt="Left" /> Back
                                            </a>
                                         </li>
                                         <?php endif; ?>
                                         <?php if($nLink !== 0): ?>
                                         <li>
                                            <a style="color: #fff;" href="<?php echo get_permalink($nLink) ?>" class="member-control">
                                                Next <img src="assets/images/team/member-next.png"  alt="Left" /> 
                                            </a>
                                         </li>
                                         <?php endif; ?>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <br /><br />
                        <div class="details fontWeightOpenSansNormal">
                            <?php if(\MediaTown\Frameworks\FrontendEditor\Engine::getInstance()->isEditorEnabled()): ?>
                                <?php echo $editor->getControlByName('MemberDetails')->getValue(); ?>
                            <?php else: ?>
                                <?php echo apply_filters('the_content', $editor->getControlByName('MemberDetails')->getValue()); ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <!-- <div class="member-details-container"> -->
        </div>
    </section>
<?php }); ?>

    <section>
        <div class="container">
            <br /><br />
            <div style="max-width: 970px; margin: 0 auto;">
                <ul class="team-member-list-box">
                    <?php
                        $members = get_posts([
                            'post_status' => 'publish',
                            'post_type' => 'team',
                            'posts_per_page' => -1
                        ]);
                        foreach($members as $member):
                    ?>
                    <li>
                        <div class="team-member-item-box setBackground"
                             data-member-href="<?php echo get_permalink($member->ID) ?>"
                             <?php if(has_post_thumbnail($member->ID)): ?>
                                 style="background-image: url(<?php echo wp_get_attachment_image_url(get_post_thumbnail_id($member->ID), 'full') ?>);"
                             <?php else: ?>
                                 style="background-image: url(assets/images/team/team-member1.jpg);"
                             <?php endif; ?>
                        >
                            <div class="overlay-box"></div>
                            <div class="member-name fontWeightOpenSansNormal">
                                <?php echo get_post_field('post_title', $member->ID) ?>
                            </div>
                        </div>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </section>
    <!-- End of <section class="our-team-list-section"> -->
    
    <section class="lets-connect-section">
        <div class="container">
            <div class="text-center">
                <div class="heading fontWeightOpenSansBold">
                    Like what you see? <span>Let's Connect.</span>
                </div>
                <br />
                <a href="#" class="btn hvr-push contact-us-btn fontWeightOpenSansSemiBold">contact us</a>
            </div>
        </div>
    </section>
    <!-- End of <section class="lets-connect-section"> -->
    
</div>
<!-- End of <div class="body"> -->

<?php add_action('wp_footer', function(){ ?>
<script>
    $('[data-member-href]').on('click', function(){
       location.href = $(this).attr('data-member-href');
    });
</script>
<?php }); ?>

<?php get_footer(); ?>
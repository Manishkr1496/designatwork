<?php

use MediaTown\Frameworks\FrontendEditor\AnonEditable;
use MediaTown\Frameworks\FrontendEditor\AnonPage;
use MediaTown\Frameworks\FrontendEditor\EditableAbstract;

add_action('wp_head', function(){ ?>
    <link rel="stylesheet" href="assets/css/team.css?<?php echo uniqid('Team_') ?>" />
<?php
});
AnonPage::initialize('TeamPage', 'TeamPage');
$pageInstance = AnonPage::get('TeamPage');
get_header();
?>
<div class="body">

    <?php AnonEditable::initialize('Hero', $pageInstance, function(EditableAbstract $editor){
        $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\ImageUploader('Background'))
            ->setCaption('Edit Background:');
        $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\InlineEditor('Header'))
            ->setOriginalValue('MEET YOUR TEAM');
        $editor->enableInlineEditor()->refreshPageOnEdit();
    })->renderEditable(function (EditableAbstract $editor){ ?>
    <section class="team-hero-section">
        <div class="team-hero-section-back setBackground"
             style="background-image: url(<?php echo (empty($editor->getControlByName('Background')->getFullImage()) ? "assets/images/team/team-hero-section-back.jpg" : $editor->getControlByName('Background')->getFullImage()) ?> );">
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

    <?php AnonEditable::initialize('TeamList', $pageInstance, function (EditableAbstract $editor){
        $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\InlineEditor("HeaderContent"))
            ->setOriginalValue('
                Since 1990, Design At Work has relied on the talent and creativity of some of the best writers, designers and developers in the business 
                to wow our clients and make us one of the top marketing firms in Houston. Our people are our biggest asset and this eclectic group of 
                Baby Einsteins loves nothing more than creating the best and most intelligent work to help you grow your business.
            ');
        $editor->enableInlineEditor()->refreshPageOnEdit();
    })->renderEditable(function(EditableAbstract $editor){ ?>
    <section class="our-team-list-section">
        <div class="container">
            <div style="max-width: 900px; margin: 0 auto;">
                <div class="content fontWeightOpenSansLight">
                    <?php echo $editor->getControlByName('HeaderContent')->getValue(); ?>
                </div>
            </div>
            <br /><br />
            <div style="max-width: 970px; margin: 0 auto;">
                <ul class="team-member-list-box">
                    <?php
                        $teamMembers = get_posts([
                            'post_status' => 'publish',
                            'post_type' => 'team',
                            'posts_per_page' => -1
                        ]);
                        foreach($teamMembers as $member):
                    ?>
                    <li>
                        <div class="team-member-item-box setBackground"
                             data-member-href="<?php echo get_permalink($member->ID) ?>"
                             style="background-image: url(<?php echo (has_post_thumbnail($member->ID) ? wp_get_attachment_image_url(get_post_thumbnail_id($member->ID), 'full') : "assets/images/team/team-member1.jpg") ?>);">
                            <div class="overlay-box"></div>
                            <div class="member-name fontWeightOpenSansNormal">
                                <?php echo $member->post_title ?>
                            </div>
                        </div>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </section>
    <!-- End of <section class="our-team-list-section"> -->
    <?php }); ?>

    <?php AnonEditable::initialize('ContactUs', $pageInstance, function (EditableAbstract $editor){
        $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\InlineEditor("Content"))
            ->setOriginalValue('Like what you see? <span>Let\'s Connect.</span>');
        $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\Link('ContactUsBtn'))
            ->setCaption('Edit Contact Us Button:')
            ->setLinkCaption('contact us')
            ->setURL('#');
        $editor->enableInlineEditor()->refreshPageOnEdit();
    })->renderEditable(function(EditableAbstract $editor){ ?>
    <section class="lets-connect-section">
        <div class="container">
            <div class="text-center">
                <div class="heading fontWeightOpenSansBold">
                    <?php echo $editor->getControlByName('Content')->getValue(); ?>
                </div>
                <br />
                <?php
                    $link = $editor->getControlByName('ContactUsBtn');
                    if(!empty($link->getLinkCaption())):
                ?>
                    <?php if($link->isURL()): ?>
                        <a href="<?php echo $link->getURL() ?>" target="<?php echo $link->getTraget() ?>" class="btn hvr-push contact-us-btn fontWeightOpenSansSemiBold"><?php echo $link->getLinkCaption() ?></a>
                    <?php elseif($link->isAnchor()): ?>
                        <a href="#<?php echo $link->getAnchor() ?>" data-cms-anchor="true" class="btn hvr-push contact-us-btn fontWeightOpenSansSemiBold"><?php echo $link->getLinkCaption() ?></a>
                    <?php elseif($link->isModal()): ?>
                        <a href="#<?php echo $link->getModal() ?>" data-toggle="modal" class="btn hvr-push contact-us-btn fontWeightOpenSansSemiBold"><?php echo $link->getLinkCaption() ?></a>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>
    <!-- End of <section class="lets-connect-section"> -->
    <?php }); ?>
    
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
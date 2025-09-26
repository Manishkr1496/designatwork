<?php
/**
 * Template Name: Generic Editor Page
 **/

use \MediaTown\Frameworks\FrontendEditor\AnonPage;
use \MediaTown\Frameworks\FrontendEditor\PageCreator;

add_action('wp_head', function(){
?>
    <style>
        #bannerCarousel .item{
            background-size: cover;
            height: 975px;
            background-position: center bottom;
            background-repeat: no-repeat;
        }
        .home-hero-section-back{
            height: 975px;
            margin: auto;
            position: relative;
        }
        .hero-content-box-wrapper{
            position: absolute;
            left: 0;
            bottom: 0;
            width: 100%;
        }
        #babyHeadContainer{
            position: absolute;
            right: 5%;
            bottom: 125px;
        }
        .grow-your-bady-box{
            margin-left: 5%;
            bottom: 10%;
        }
        .hero-content-box{
            margin-left: 5%;
            max-width: 480px;
            color: #fff;
            bottom: 50%;
        }
        @media(max-width: 767px){
            #bannerCarousel .item,
            .home-hero-section-back{
                height: 600px;
                font-size: 80% !important;

            }
            .grow-your-bady-box{
                width: 100%;
                text-align: center;
                margin-left: 0;
            }
            #babyHeadContainer{
                left: 0;
                bottom: 30%;
                width: 100%;
                text-align: center;
            }
            #babyHead{
                max-width: 125px;
            }
            .hero-content-box{
                bottom: 55%;
            }
        }
        @media(min-width: 768px) and (max-width: 960px){
            .grow-your-bady-box{
                width: 100%;
                text-align: center;
                margin-left: 0;
            }
            #babyHeadContainer{
                bottom: 40%;
            }
            #babyHead{
                height: 400px;
            }
            .hero-content-box{
                max-width: 300px;
                bottom: 40%;
            }
        }
        @media(min-width: 961px) and (max-width: 1024px){
            .grow-your-bady-box{
                width: 100%;
                text-align: center;
                margin-left: 0;
            }
            #babyHeadContainer{
                bottom: 35%;
            }
            #babyHead{
                height: 400px;
            }
        }
        @media(min-width: 1169px) and (max-width: 1699px){
            .grow-your-bady-box{
                width: 561px;
            }
        }
        @media(min-width: 1700px){
            #babyHeadContainer{
                right: 15%;
            }
            .grow-your-bady-box{
                margin-left: 15%;
                bottom: 15%;
                width: 561px;
            }
            .hero-content-box{
                margin-left: 15%;
            }
        }
    </style>
<?php
});

$pageId = $wp_query->get_queried_object_id(); 
$pageName = "NewGenericPage-".$pageId;
AnonPage::initialize($pageName, $pageName);
$pageInstance = AnonPage::get($pageName);
    
$pageCreator = \MediaTown\Frameworks\FrontendEditor\PageCreator::getInstance($pageInstance, function(\MediaTown\Frameworks\FrontendEditor\PageCreator $pc, $isFirstLoad){
    $pc->addCategories([
        ['caption' => 'Hero', 'id' => 'hero'],
        ['caption' => 'Content', 'id' => 'content'],
        ['caption' => 'CTA', 'id' => 'cta']
    ]);
    
    //From: Home Page
    $pc->registerEditable(\DAW\Editor\Editables\Home\Block1::class, 'Hero Block', '', 'assets/templates/hometemplates/block1.jpg', 'hero');
    $pc->registerEditable(\DAW\Editor\Editables\Home\Block2::class, 'Content Block', 'Content with 2 columns', 'assets/templates/hometemplates/block2.jpg', 'content');
    $pc->registerEditable(\DAW\Editor\Editables\Home\Block3::class, 'CTA Block', '', 'assets/templates/hometemplates/block3.jpg', 'cta');
    $pc->registerEditable(\DAW\Editor\Editables\Home\Block4::class, 'Content Block', '', 'assets/templates/hometemplates/block4.jpg', 'content');
    $pc->registerEditable(\DAW\Editor\Editables\Home\Block5::class, 'Content Block', '', 'assets/templates/hometemplates/block5.jpg', 'content');
    $pc->registerEditable(\DAW\Editor\Editables\Home\Block6::class, 'Content Block', '', 'assets/templates/hometemplates/block6.jpg', 'content');
    $pc->registerEditable(\DAW\Editor\Editables\Home\Block7::class, 'Content Block', '', 'assets/templates/hometemplates/block7.jpg', 'content');
    $pc->registerEditable(\DAW\Editor\Editables\Home\Block8::class, 'Content Block', '', 'assets/templates/hometemplates/block8.jpg', 'content');
    
    //From: Contact Page
    $pc->registerEditable(\DAW\Editor\Editables\Careers\Block1::class, 'Hero Block', '', 'assets/templates/careerstemplates/block1.jpg', 'hero');
    $pc->registerEditable(\DAW\Editor\Editables\Careers\Block2::class, 'Content Block', '', 'assets/templates/careerstemplates/block2.jpg', 'content');
    $pc->registerEditable(\DAW\Editor\Editables\Careers\Block3::class, 'Content Block', '', 'assets/templates/careerstemplates/block3.jpg', 'content');
    $pc->registerEditable(\DAW\Editor\Editables\Careers\Block4::class, 'Content Block', '', 'assets/templates/careerstemplates/block4.jpg', 'content');
    $pc->registerEditable(\DAW\Editor\Editables\Careers\Block5::class, 'Content Block', '', 'assets/templates/careerstemplates/block5.jpg', 'content');
    
    //From: About Us Page
    $pc->registerEditable(\DAW\Editor\Editables\About\Block1::class, 'Hero Block', '', 'assets/templates/abouttemplates/block1.jpg', 'hero');
    $pc->registerEditable(\DAW\Editor\Editables\About\Block2::class, 'Content Block', '', 'assets/templates/abouttemplates/block2.jpg', 'content');
    $pc->registerEditable(\DAW\Editor\Editables\About\Block3::class, 'Content Block', '', 'assets/templates/abouttemplates/block3.jpg', 'content');
    $pc->registerEditable(\DAW\Editor\Editables\About\Block4::class, 'Content Block', '', 'assets/templates/abouttemplates/block4.jpg', 'content');
    
    //Form: Service Template
    $pc->registerEditable(\DAW\Editor\Editables\Service\Block1::class, 'Hero Block', '', 'assets/templates/servicetemplates/block1.jpg', 'hero');
    $pc->registerEditable(\DAW\Editor\Editables\Service\Block2::class, 'Content Block', '', 'assets/templates/servicetemplates/block2.jpg', 'content');
    $pc->registerEditable(\DAW\Editor\Editables\Service\Block3::class, 'Content Block', '', 'assets/templates/servicetemplates/block3.jpg', 'content');
    $pc->registerEditable(\DAW\Editor\Editables\Service\Block4::class, 'Content Block', '', 'assets/templates/servicetemplates/block4.jpg', 'content');
    
    //Form: Landing Template
    $pc->registerEditable(\DAW\Editor\Editables\Landing\Block1::class, 'Content Block', '', 'assets/templates/landingtemplates/block1.jpg', 'content');
    $pc->registerEditable(\DAW\Editor\Editables\Landing\Block2::class, 'Content Block', '', 'assets/templates/landingtemplates/block2.jpg', 'content');
    $pc->registerEditable(\DAW\Editor\Editables\Landing\Block3::class, 'Content Block', '', 'assets/templates/landingtemplates/block3.jpg', 'content');
    $pc->registerEditable(\DAW\Editor\Editables\Landing\Block4::class, 'Content Block', '', 'assets/templates/landingtemplates/block4.jpg', 'content');
    $pc->registerEditable(\DAW\Editor\Editables\Landing\Block5::class, 'Content Block', '', 'assets/templates/landingtemplates/block5.jpg', 'content');
    $pc->registerEditable(\DAW\Editor\Editables\Landing\Block6::class, 'Content Block', '', 'assets/templates/landingtemplates/block6.jpg', 'content');
    $pc->registerEditable(\DAW\Editor\Editables\Landing\Block7::class, 'Content Block', '', 'assets/templates/landingtemplates/block7.jpg', 'content');
    
});
get_header();
?>
<div class="body home-page how-we-do-it-page page-services  culture-page  contact-page">
    
    <?php
        require get_template_directory() . '/classes/DAW/Editor/Editables/Home/views/BlocksRenderer.phtml';
        require get_template_directory() . '/classes/DAW/Editor/Editables/Careers/views/BlocksRenderer.phtml';
        include get_template_directory() . '/classes/DAW/Editor/Editables/About/views/BlocksRenderer.phtml';
        include get_template_directory() . "/classes/DAW/Editor/Editables/Service/views/BlocksRenderer.phtml";
        include get_template_directory() . "/classes/DAW/Editor/Editables/Landing/views/BlocksRenderer.phtml";
        $pageCreator->layout();
    ?>
        
</div>
<!-- End of <div class="body"> -->
<?php add_action('wp_footer', function(){ ?>
<script>
    $('#bannerCarousel').on('slide.bs.carousel', function(event){
        var slide = event.relatedTarget;
        var babyHeadImage = $(slide).attr('data-baby-head');
        var downArrowImage = $(slide).attr('data-down-arrow');
        $('#babyHead').fadeOut(function () {
            $('#babyHead').attr('src', babyHeadImage);
            $('#babyHead').fadeIn();
        });
        $('#downArrow').fadeOut(function(){
            $('#downArrow').attr('src', downArrowImage);
            $('#downArrow').fadeIn();
        });
    });

</script>
<?php }); ?>
<?php get_footer(); ?>
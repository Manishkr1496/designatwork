<?php
use MediaTown\Frameworks\FrontendEditor\AnonPage;
    
AnonPage::initialize("HowWeDoPage", "HowWeDoPage");
$pageInstance = AnonPage::get("HowWeDoPage");

$pageCreator = \MediaTown\Frameworks\FrontendEditor\PageCreator::getInstance($pageInstance, function(\MediaTown\Frameworks\FrontendEditor\PageCreator $pc, $isFirstLoad){
    $pc->addCategories([
        ['caption' => 'Hero', 'id' => 'hero'],
        ['caption' => 'Content', 'id' => 'content'],
        ['caption' => 'CTA', 'id' => 'cta']
    ]);
    
    $pc->registerEditable(\DAW\Editor\Editables\HowWeDo\Block1::class, 'Hero Block', '', 'assets/templates/howwedotemplates/block1.jpg', 'hero');
    $pc->registerEditable(\DAW\Editor\Editables\HowWeDo\Block2::class, 'Content Block', '', 'assets/templates/howwedotemplates/block2.jpg', 'content');
    $pc->registerEditable(\DAW\Editor\Editables\HowWeDo\Block3::class, 'Content Block', '', 'assets/templates/howwedotemplates/block3.jpg', 'content');
    $pc->registerEditable(\DAW\Editor\Editables\HowWeDo\Block4::class, 'Content Block', '', 'assets/templates/howwedotemplates/block4.jpg', 'content');

    if($isFirstLoad){
        $pc->initializeEditables([
            \DAW\Editor\Editables\HowWeDo\Block1::class => 'Hero Block',
            \DAW\Editor\Editables\HowWeDo\Block2::class => 'Content Block',
            \DAW\Editor\Editables\HowWeDo\Block3::class => 'Content Block',
            \DAW\Editor\Editables\HowWeDo\Block4::class => 'Content Block'
        ]);
    }
});

get_header();
?>
<div class="body home-page how-we-do-it-page page-services  culture-page  contact-page">
    
    <?php
        require get_template_directory() . '/classes/DAW/Editor/Editables/HowWeDo/views/BlocksRenderer.phtml';
        $pageCreator->layout();
    ?>
        
</div>
<!-- End of <div class="body"> -->
<?php get_footer(); ?>
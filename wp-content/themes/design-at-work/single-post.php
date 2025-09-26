<?php
use \MediaTown\Frameworks\FrontendEditor\Engine;
use \MediaTown\Frameworks\FrontendEditor\AnonPage;
use \MediaTown\Frameworks\FrontendEditor\AnonEditable;
use \MediaTown\Frameworks\FrontendEditor\EditableAbstract;
add_action('wp_head', function(){
?>
<link rel="stylesheet" type="text/css" href="assets/css/blog.css?<?php echo uniqid('Blog_') ?>" />
<?php 
});
$pageName = "BlogPage";
AnonPage::initialize($pageName, $pageName);
$pageInstance = AnonPage::get($pageName); 
get_header(); 
the_post();
?>

<div class="body">
    <?php AnonEditable::initialize("Hero", $pageInstance, function(EditableAbstract $editor){
        $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\ImageUploader("BackgroundImage"))
            ->setCaption("Background Image:")
            ->registerExtension(new \MediaTown\Frameworks\FrontendEditor\Controls\Extensions\BackgroundParallax("Parallax"));
        $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\InlineEditor("Header"))
            ->setOriginalValue("BLOG");
        
        $editor->refreshPageOnEdit(true)->enableInlineEditor();
    })->renderEditable(function(EditableAbstract $editor){ ?>
    <section class="blog-hero-section">
        <?php $backgroundImage = $editor->getControlByName("BackgroundImage")->getFullImage() ?>
        <?php if(empty($backgroundImage)): ?>
            <div class="blog-hero-section-back setBackground" style="background-image: url(assets/images/blog/blog-hero-section-back.jpg);">
        <?php else: ?>
            <?php if($editor->getControlByName("BackgroundImage")->getExtension("Parallax")->isEnabled()): ?>
            <div class="blog-hero-section-back setBackground" <?php echo $editor->getControlByName("BackgroundImage")->getExtension("Parallax")->getData(); ?>>
            <?php else: ?>
            <div class="blog-hero-section-back setBackground" style="background-image: url(<?php echo $backgroundImage ?>);">
            <?php endif; ?>
        <?php endif; ?>
            <div class="container">
                <div class="blog-hero-section-content-wrapper">
                    <div class="blog-hero-content-box">
                        <div style="max-width: 970px; margin: 0 auto;">
                            <div class="heading fontWeightOpenSansBold">
                                <?php echo $editor->getControlByName("Header")->getValue() ?>                        
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End of <section class="blog-hero-section"> -->
    <?php }) ?>
    
    <section class="blog-and-category-section">
        <div class="container">
            <div class="row">
                <div class="col-sm-8">
                    <div class="blog-details-container fontWeightOpenSansLight">
                        <h1 class="blog-title fontWeightOpenSansBold">
                            <?php the_title(); ?>
                        </h1>
                        <!--
                        <div class="row">
                            <div class="col-sm-8">                            
                                Companies in virtually every industry are scrambling to find a fool-proof way to earn Millennials' business, or at the very least, gain their attention. From viral video trends to "hip" slang in marketing copy, there are plenty of <span class="fontWeightOpenSansBold"  style="color: #00929f;">ways your Millennial-targeted marketing can go very wrong.</span> There is a fine line between relating to your young audience and promoting stereotypes that are way off-base.
                                <br /><br />
                                Millennials are not an indecipherable cohort looking to <span class="fontWeightOpenSansBold"  style="color: #00929f;">dismantle consumer culture</span>. Rather, they are educated, tech-savvy customers who know what they want and 
                                <br /><br />
                                Below are a few tips for marketing efforts that will help you connect with Generation Y:
                            </div>
                            <div class="col-sm-4">
                                <img src="assets/images/blog/blog-image1.jpg" alt="Blog Image" class="img-responsive"  />
                            </div>
                        </div>
                        -->
                        <br />
                        <?php if(has_post_thumbnail(get_the_ID())){ ?>
                        <img src="<?php echo wp_get_attachment_image_url(get_post_thumbnail_id(get_the_ID()), 'full'); ?>" alt="Blog Image" class="img-responsive" style="float: right; margin-left: 15px; margin-bottom: 15px;"  />
                        <?php } ?>
                        <?php the_content(); ?> 
                    </div>
                    <br /><br />
                    <div class="post-in-list-box fontWeightOpenSansSemiBold">
                        <?php $postTerms =  get_the_terms( get_the_ID(), 'category' ); ?>
                        Posted in 
                        <?php if(count($postTerms) > 0): $counter = 0; ?>
                        <?php foreach($postTerms as $term): ?>
                        <a href="<?php echo get_term_link($term, 'category') ?>"><?php if($counter != 0): ?>, <?php endif; ?><?php echo $term->name; ?></a>
                        <?php $counter++; endforeach; ?>
                        <?php endif; ?>
                    </div>
                    <img src="assets/images/blog/social-img.jpg" alt="Social" class="img-responsive" />
                    <div class="visible-xs"><br /><br /></div>
                </div>
                <div class="col-sm-4">
                    <div class="search-frm-container">
                        <form class="search-frm" method="get" action="<?php echo home_url('/') ?>">
                            <div class="search-btn-box"><span class="fa fa-search"></span></div>
                            <input class="form-control search-control" name="s" placeholder="Search..." type="text"  />
                        </form>
                    </div>
                    <br />
                    <div class="category-list-container">
                        <div class="heading fontWeightOpenSansBold">
                            Categories
                        </div>
                        <br />
                        <ul class="category-list-box fontWeightOpenSansNormal">
                            <?php $categories = get_terms('category', array('exclude' => get_term_by('name', 'Uncategorized', 'category')->term_id));?>
                            <?php if(count($categories) > 0): ?>
                                <?php foreach($categories as $cat):  ?>
                                    <li ><a href="<?php echo get_term_link($cat, 'category') ?>"><?php echo $cat->name ?></a></li>
                                <?php endforeach; ?>
                            <?php else: ?>
                            <li>
                                <a href="#">25th Anniversary</a>
                            </li>
                            <li>
                                <a href="#">3D/Packaging/Environmental</a>
                            </li>
                            <li>
                                <a href="#">Advertising</a>
                            </li>
                            <li>
                                <a href="#">Blogging</a>
                            </li>
                            <li>
                                <a href="#">Brand Development</a>
                            </li>
                            <li>
                                <a href="#">Brand Messaging</a>
                            </li>
                            <li>
                                <a href="#">Clients</a>
                            </li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End of <section class="blog-and-category-section"> -->
    
    
</div>
<!-- End of <div class="body"> -->
<?php get_footer(); ?>
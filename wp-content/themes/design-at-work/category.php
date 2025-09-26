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
?>

<div class="body">
    <?php AnonEditable::initialize("Hero", $pageInstance, function(EditableAbstract $editor){
        $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\ImageUploader("BackgroundImage"))
            ->setCaption("Background Image:")
            ->registerExtension(new \MediaTown\Frameworks\FrontendEditor\Controls\Extensions\BackgroundParallax("Parallax"));
        $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\InlineEditor("Header"))
            ->setOriginalValue("BLOG");
        $editor->setEditButtonPosition(\MediaTown\Frameworks\FrontendEditor\EditableAbstract::POSITION_BOTTOM_LEFT);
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
                    <ul class="blog-list-container">
                        <?php 
                            $pageSize = 4;
                            $posts = get_posts(array(
                                'post_type' => 'post',
                                'post_status' => 'publish',
                                'posts_per_page' => -1,
                                'fields' => 'ids',
                                'tax_query' => array(
                                    array(
                                        'taxonomy' => 'category',
                                        'field' => 'term_id',
                                        'terms' => $wp_query->get_queried_object_id()
                                    )
                                )
                            ));
                            $totalPages  = ceil(count($posts) / $pageSize);
                            $posts = get_posts(array(
                                'post_type' => 'post',
                                'post_status' => 'publish',
                                'posts_per_page' => $pageSize,
                                'fields' => 'ids',
                                'tax_query' => array(
                                    array(
                                        'taxonomy' => 'category',
                                        'field' => 'term_id',
                                        'terms' => $wp_query->get_queried_object_id()
                                    )
                                )
                            ));
                            if(count($posts) > 0):
                        ?>
                        <?php foreach($posts as $index => $pid): ?>
                        <li>
                            <div class="blog-item-box">
                                <div class="row">
                                    <div class="col-sm-5">
                                        <?php if(has_post_thumbnail($pid)): ?>
                                        <a href="<?php echo get_post_permalink($pid); ?>">
                                            <img src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7" alt="Blog Image" class="img-responsive setBackground blog-image" style="background-image: url(<?php echo wp_get_attachment_image_url(get_post_thumbnail_id($pid), 'full'); ?>);" />
                                        </a>
                                        <?php else: ?>
                                        <a href="<?php echo get_post_permalink($pid); ?>">
                                            <div class="blog-image" style="background-color: #ccc;"></div>
                                        </a>
                                        <?php endif; ?>
                                    </div>
                                    <div class="col-sm-7">
                                        <a href="<?php echo get_post_permalink($pid); ?>" class="title fontWeightOpenSansBold">
                                            <?php echo get_post_field('post_title', $pid) ?>
                                        </a>
                                        <div class="desc fontWeightOpenSansLight">
                                            <?php
                                                $content = strip_tags(get_post_field('post_content', $pid));
                                                $content = (strlen($content) > 370 ? substr($content, 0, 370).'...' : $content);
                                                echo $content;
                                            ?>
                                        </div>
                                        <a href="<?php echo get_post_permalink($pid); ?>" class="read-more-link fontWeightOpenSansBold">READ MORE <img src="assets/images/team/member-next.png" alt="Arrow" /></a>
                                    </div>
                                </div>
                            </div>
                        </li>
                        <?php endforeach; ?>
                        <?php else: ?>
                        <li>
                            <div class="blog-item-box">
                                <div class="row">
                                    <div class="col-sm-5">
                                        <a href="#">
                                            <img src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7" alt="Blog Image" class="img-responsive setBackground blog-image" style="background-image: url(assets/images/blog/blog-image1.jpg);" />
                                        </a>
                                    </div>
                                    <div class="col-sm-7">
                                        <a href="#" class="title fontWeightOpenSansBold">
                                            What Millenials Wish You Knew About Marketing to Them
                                        </a>
                                        <div class="desc fontWeightOpenSansLight">
                                            Companies in virtually every industry are scrambling to find a fool-proof way to earn Millennials' business, or at the very least, gain their attention. From viral video trends to "hip" slang in marketing copy, there are plenty of ways your Millennial-targeted marketing can go very wrong.
                                        </div>
                                        <a href="#" class="read-more-link fontWeightOpenSansBold">READ MORE <img src="assets/images/team/member-next.png" alt="Arrow" /></a>
                                    </div>
                                </div>
                            </div>
                        </li>
                        <li>
                            <div class="blog-item-box">
                                <div class="row">
                                    <div class="col-sm-5">
                                        <a href="#">
                                            <img src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7" alt="Blog Image" class="img-responsive setBackground blog-image" style="background-image: url(assets/images/blog/blog-image2.jpg);" />
                                        </a>
                                    </div>
                                    <div class="col-sm-7">
                                        <a href="#" class="title fontWeightOpenSansBold">
                                            Marketing Your Retail Business: Why a Responsive Website is Worth the Work
                                        </a>
                                        <div class="desc fontWeightOpenSansLight">
                                            Modern technology is a miraculous thing. It places the power of the internet in the palm of the hand, keeps people constantly connected and provides retailers direct access to their target customers. At the same time, such advances require retail businesses to rethink and retool certain marketing approaches. 
                                        </div>
                                        <a href="#" class="read-more-link fontWeightOpenSansBold">READ MORE <img src="assets/images/team/member-next.png" alt="Arrow" /></a>
                                    </div>
                                </div>
                            </div>
                        </li>
                        <li>
                            <div class="blog-item-box">
                                <div class="row">
                                    <div class="col-sm-5">
                                        <a href="#">
                                            <img src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7" alt="Blog Image" class="img-responsive setBackground blog-image" style="background-image: url(assets/images/blog/blog-image3.jpg);" />
                                        </a>
                                    </div>
                                    <div class="col-sm-7">
                                        <a href="#" class="title fontWeightOpenSansBold">
                                            Rebranding in the Healthcare Industry
                                        </a>
                                        <div class="desc fontWeightOpenSansLight">
                                            The healthcare industry is constantly evolving. With the inception of the Affordable Care Act (ACA), the consumer base has not only grown, but it has become more educated regarding medical decisions. Because more choices are available when it comes to treatments, medications and physicians, healthcare brands need to seize the opportunity to market benefits and and features in a way that sets them apart from the competition.
                                        </div>
                                        <a href="#" class="read-more-link fontWeightOpenSansBold">READ MORE <img src="assets/images/team/member-next.png" alt="Arrow" /></a>
                                    </div>
                                </div>
                            </div>
                        </li>
                        <li>
                            <div class="blog-item-box">
                                <div class="row">
                                    <div class="col-sm-5">
                                        <a href="#">
                                            <img src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7" alt="Blog Image" class="img-responsive setBackground blog-image" style="background-image: url(assets/images/blog/blog-image4.jpg);" />
                                        </a>
                                    </div>
                                    <div class="col-sm-7">
                                        <a href="#" class="title fontWeightOpenSansBold">
                                            The Science Behind Email Campaigns
                                        </a>
                                        <div class="desc fontWeightOpenSansLight">
                                            So, you put together an amazing email campaign. It has great content your audience will find intriguing and relevant. There are captivating images to draw people in. You thought of a killer call to action that is sure to motivate people to take action. But will anyone read or see what you've sent?
                                        </div>
                                        <a href="#" class="read-more-link fontWeightOpenSansBold">READ MORE <img src="assets/images/team/member-next.png" alt="Arrow" /></a>
                                    </div>
                                </div>
                            </div>
                        </li>
                        <?php endif; ?>
                    </ul>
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
                                    <li ><a <?php if($cat->term_id == $wp_query->get_queried_object_id()): ?>style="text-decoration: underline; font-weight: 600;"<?php endif; ?> href="<?php echo get_term_link($cat, 'category') ?>"><?php echo $cat->name ?></a></li>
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
            <br /><br />
            <div class="text-center">
                <a href="javascript:void(0)" data-loading-text="<i class='fa fa-cog fa-spin'></i> Loading..."  onclick="loadMoreCategoryPosts(this);" class="btn hvr-push see-older-post fontWeightOpenSansBold">see older posts</a>
            </div>
        </div>
    </section>
    <!-- End of <section class="blog-and-category-section"> -->
    <?php $term_id = $wp_query->get_queried_object_id(); ?>
    <?php add_action('wp_footer', function(){ global $totalPages; global $term_id; ?>
        <script src="bower_components/bootstrap3-dialog/dist/js/bootstrap-dialog.min.js"></script>
        <script>
            var totalPages = <?php echo $totalPages ?>;
            var termId = <?php echo $term_id ?>;
            var currentPage = 1;
            function loadMoreCategoryPosts(el){
                if(totalPages == currentPage){
                    BootstrapDialog.alert("It looks like there are no posts here.");
                    return;
                }
                $.ajax({
                    url: '<?php echo home_url('/wp-admin/admin-ajax.php') ?>',
                    type: 'get',
                    dataType: 'json',
                    data: {action : 'ajaxhandler', xaction: 'loadmorecategoryposts', page_no : (currentPage + 1), term_id: termId},
                    beforeSend: function(){
                        $(el).button('loading');  
                    },
                    complete: function(){
                        $(el).button('reset');
                    },
                    success: function(d){
                        if(d.success){
                            $('.blog-list-container').append(d.posts);
                            totalPages = d.totalPages;
                            currentPage++;
                        }
                    },
                    error: function(){
                        BootstrapDialog.alert("Something went wrong. Please re-try again.");
                    }
                });
                
            }
        </script>
    <?php })?>    
    
</div>
<!-- End of <div class="body"> -->
<?php get_footer(); ?>
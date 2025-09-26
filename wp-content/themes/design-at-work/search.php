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
            <?php 
                $pageSize = 10;
                $postSearchResults = get_posts(array(
                    'post_type' => 'post',
                    'post_status' => 'publish',
                    'posts_per_page' => -1,
                    's' => $_REQUEST['s'],
                    'fields' => 'ids',
                ));
                $totalPages  = ceil(count($postSearchResults) / $pageSize);
                $postSearchResults = get_posts(array(
                    'post_type' => 'post',
                    'post_status' => 'publish',
                    'posts_per_page' => $pageSize,
                    's' => $_REQUEST['s'],
                    'fields' => 'ids',
                ));
            ?>
            <h2>Found <?php echo $totalPages; ?> Result(s) for "<?php echo $_REQUEST['s'] ?>"</h2> 
            <br />
            <ul class="blog-list-container">
            <?php if(count($postSearchResults) > 0): ?>
            <?php foreach($postSearchResults as $index => $pid): ?>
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
            <?php endif; ?>
            </ul>
            <br />
            <div class="text-center">
                <a href="javascript:void(0)" data-loading-text="<i class='fa fa-cog fa-spin'></i> Loading..."  onclick="loadMoreResult(this);" class="btn hvr-push see-older-post fontWeightOpenSansBold">See More Result</a>
            </div>
        </div>
    </section>
    <!-- End of <section class="blog-and-category-section"> -->
    <?php $keyword =  $_REQUEST['s']; ?>
    <?php add_action('wp_footer', function(){ global $keyword, $totalPages; ?>
        <script src="bower_components/bootstrap3-dialog/dist/js/bootstrap-dialog.min.js"></script>
        <script>
            var totalPages = <?php echo $totalPages ?>;
            var currentPage = 1;
            var keyword = "<?php echo $keyword; ?>";
            function loadMoreResult(el){
                if(totalPages == currentPage){
                    BootstrapDialog.alert("It looks like there are no result here.");
                    return;
                }
                $.ajax({
                    url: '<?php echo home_url('/wp-admin/admin-ajax.php') ?>',
                    type: 'get',
                    dataType: 'json',
                    data: {action : 'ajaxhandler', xaction: 'loadmoreresult', page_no : (currentPage + 1), keyword:keyword},
                    beforeSend: function(){
                        $(el).button('loading');  
                    },
                    complete: function(){
                        $(el).button('reset');
                    },
                    success: function(d){
                        if(d.success){
                            $('.blog-list-container').append(d.blogResult);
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
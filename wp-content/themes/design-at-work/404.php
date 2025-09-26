<?php 
add_action('wp_head', function(){
?>
<link rel="stylesheet" type="text/css" href="assets/css/page.css?<?php echo uniqid('Page_') ?>" />
<?php 
});
get_header(); ?>
<div class="body">
    <section class="page-details-section four-hundred-four-page">
        <div class="container">
            <br /><br />
            <div class="sectionHeading">
                <h1 class="fontWeightOpenSansSemiBold color333">
                    404! Error Encountered
                </h1>
            </div>
            <br />
            <p>
                Oh Snap! The resource you are looking for is temporarily unavailable or is gone forever.
                <span class="visible-xs"><br /><br /></span>
                <a href="<?php echo home_url('/') ?>" class="btn btn-primary hvr-push" style="background: #fff; border-color: #00919e; color: #00919e; border-radius: 0;"><i class="fa fa-angle-double-left"></i> Go To Home</a>
            </p>
            <span class="hidden-xs"><br /></span>
            <hr />
            <br />
            <div class="sectionHeading">
                    <h2 class="fontWeightMontserratRegular">
                        Check out latest articles
                    </h2>
                </div>
                <br />
                <?php 
                    $posts = get_posts(array(
                        'post_type' => 'post',
                        'post_status' => 'publish',
                        'posts_per_page' => 3,
                        'fields' => 'ids',
                    ));
                    if(count($posts) > 0):
                ?>
                <div class="row">
                    <?php foreach($posts as $index => $pid): ?>
                    <div class="col-sm-4">
                        <div class="blog-item-box">
                            <div>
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
                            <br />
                            <div>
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
                        <div class="visible-xs"><br /><br /></div>
                    </div>
                    <?php endforeach;; ?>
                </div>
                <?php endif; ?>
            </div>        
        </div>
    </section>
    <!-- End of <section class="page-details-section"> -->
    
</div>
<!-- End of <div class="body"> -->
<?php get_footer(); ?>
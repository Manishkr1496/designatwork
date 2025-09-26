<?php 
add_action('wp_head', function(){
?>
<link rel="stylesheet" type="text/css" href="assets/css/page.css?<?php echo uniqid('Page_') ?>" />
<?php 
});
get_header(); 
the_post();
?>
<div class="body">
    <section class="page-details-section">
        <div class="container">
            <br /><br /><br />
            <div class="sectionHeading">
                <h1 class="fontWeightOpenSansSemiBold color333">
                    <?php the_title() ?>         
                </h1>
            </div>  
            <br />
            <div class="page-detials-container fontWeightOpenSansLight">
                <?php the_content(); ?>
            </div>
        </div>
    </section>
    <!-- End of <section class="page-details-section"> -->
    
</div>
<!-- End of <div class="body"> -->
<?php get_footer(); ?>
        <footer id="footer-container">
            <div class="footer-top-container">
                <div class="container">
                    <div class="row">
                        <div class="col-sm-4">
                            <div class="heading fontWeightOpenSansBold">
                                Office
                            </div>
                            <div class="content fontWeightOpenSansNormal">
                                3701 Kirby Drive, Suite 1050 <br />
                                Houston, Texas 77098 <br />
                                832.200.8200
                            </div>
                            <div class="visible-xs"><br /><br /></div>        
                        </div>
                        <div class="col-sm-4">
                            <div class="heading fontWeightOpenSansBold">
                                NEW BUSINESS
                            </div>
                            <div class="content fontWeightOpenSansNormal">
                                John Lowery <br /> 
                                832.200.8230 <br />
                                EMAIL <span class="fa fa-angle-double-right"></span>
                            </div>
                            <div class="visible-xs"><br /><br /></div>
                        </div>
                        <div class="col-sm-4">
                            <div class="heading fontWeightOpenSansBold">
                                GET CONNECTED                                
                            </div>
                            <div class="subscriber-form-wrapper">
                                <form class="subscribeFrm" method="post">
                                    <div class="input-group">
                                        <input type="text" class="form-control" placeholder="Sign up for our eNewsletter!" aria-describedby="basic-addon2" />
                                        <span class="input-group-addon" id="basic-addon2" style="background: #00929f!important; border-color: #00929f!important;">Subscribe</span>
                                    </div>
                                </form>
                            </div>
                            <ul class="footer-social-list-box">
                                <li>
                                    <a href="#"><span class="fa fa-facebook"></span></a>
                                </li>
                                <li>
                                    <a href="#"><span class="fa fa-twitter"></span></a>
                                </li>
                                <li>
                                    <a href="#"><span class="fa fa-linkedin"></span></a>
                                </li>
                                <li>
                                    <a href="#"><span class="fa fa-instagram"></span></a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="footer-bottom-container">
                <div class="container">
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
                </div>
            </div>
        </footer>
        <!-- End of <footer id="footer-container"> -->
        
        <script src="bower_components/jquery/dist/jquery.min.js"></script>
        <!--
        <script src="bower_components/jquery-ui/jquery-ui.min.js"></script>
        -->
        <script src="bower_components/bootstrap/dist/js/bootstrap.min.js" type="text/javascript"></script>
        <script src="bower_components/parallax.js/parallax.min.js"></script>
        <script src="bower_components/nivo-lightbox/nivo-lightbox.min.js"></script>    
        <script src="assets/js/jquery.mobile.custom.min.js"></script>
        <script src="bower_components/waypoints/lib/jquery.waypoints.min.js"></script>
        <script src="assets/js/mtmslider.js"></script>
        
        <!-- Header JS  -->
        <script src="bower_components/waypoints/lib/shortcuts/sticky.min.js"></script>
        <script>
            //Header JS
            $(document).ready(function(){
                new Waypoint.Sticky({
                    element: $('#header-container').get(0),
                    offset: -15,
                });
            });
            
        </script>
        
        <script>
            //Team Page
            function getMemberDetails(mid){
                //$('body,html').animate({scrollTop: ($('.member-details-box'+mid).offset().top - 100)}, 400);
            }
        
        </script>
        
        <script src="assets/js/gsdk-checkbox.js"></script>
        
        <!-- GSDK Pro functions -->
        <script src="assets/js/get-shit-done.js"></script>
        
        <script type="text/javascript">
            $().ready(function(){
                $(window).on('scroll', gsdk.checkScrollForTransparentNavbar);
            });       
        </script>
        
        <?php wp_footer(); ?>
        
    </body>
</html>



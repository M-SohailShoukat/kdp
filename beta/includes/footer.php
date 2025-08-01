<!-- Start of Zendesk Widget script -->
<script id="ze-snippet" src="https://static.zdassets.com/ekr/snippet.js?key=c4f2e7ee-ad51-4d99-8960-049c86c2dda7"> </script>
<!-- End of Zendesk Widget script -->
<footer class="footer">
    <img src="images/footer_top_layer.png" class="img-fluid footer_layer" alt="img">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-sm-12 col-md-11 col-lg-11 col-xl-11 col-xxl-11">
                <div class="footerlist">
                    <ul>
                        <li><a href="https://crazyillustrations.com/">Home</a></li>
                         <li><a href="portfolio.php">Portfolio</a></li>
                          <li><a href="about.php">About Us</a></li>
                           <li><a href="contact.php">Contact Us </a></li>
                            <!--<li><a href="blog.php">Blog</a></li>-->
                    </ul>
                </div>
                <div class="socailicon pt-5">
                    <ul>
                        <li><a href="#"><i class="fa-brands fa-instagram"></i></a></li>
                        <li><a href="#"><i class="fa-brands fa-facebook-f"></i></a></li>
                        <li><a href="#"><i class="fa-brands fa-twitter"></i></a></li>
                        <li><a href="#"><i class="fa-brands fa-linkedin"></i></a></li>
                        <li><a href="#"><i class="fa-brands fa-youtube"></i></a></li>
                    </ul>
                </div>
                <div class="copytext pt-5">
                    <p>◆&nbsp;&nbsp;&nbsp;&nbsp;  (862) 270-5437 &nbsp;&nbsp;&nbsp;&nbsp;◆ </p>
                </div>
                 <div class="copytext pt-5">
                    <p>All Rights Reserved 2023 KDP Illustrations</p>
                </div>
            </div>
        </div>
    </div>
</footer>
</div>
</div>
    <script src="js/jquery-3.6.0.min.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/slick.js"></script>
    <script src="js/slick.min.js"></script>
    <script src="js/owl.carousel.min.js"></script>
    <script src="js/owl-custom.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="https://s3-us-west-2.amazonaws.com/s.cdpn.io/3/jquery.inputmask.bundle.js"></script>
    <script src="https://unpkg.com/tilt.js@1.1.21/dest/tilt.jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/parallax/3.1.0/parallax.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/1.20.2/TweenMax.min.js"></script>
    <script src="js/gsap.js"></script>
    <script src="js/ScrollSmoother.js"></script>
     <script src="js/ScrollToPlugin.min.js"></script>
     <script src="js/ScrollTrigger.min.js"></script>
      <script src="js/CustomEase.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@4.0/dist/fancybox.umd.js"></script>
    <script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Swiper/7.0.1/swiper-bundle.min.js"></script>
    <script src="js/custom.js"></script>

   <script>
        jQuery(function($) {
            var startDatePicker = $('#datepicker1').datepicker({
                multidate: true,
                autoclose: false,
                minDate: 0,
            }).datepicker('show');
            // Get the selected value from the select element with id 'boardingPkg'
            
        });
    </script>

    <script>
          $('.js-tilt').tilt({
        scale: 1.0
    })
    </script>

    <script>
        $(".portfoliolist ul li a").click(function(){
         var target = $(this).attr('data-target');

         $(".portfoliolist ul li a").removeClass('active');
         $(this).addClass("active");

         $("#"+target).fadeIn('slow').siblings(".tabbox").hide();
          return false;
        })
    </script>
    
    
<script>
      jQuery(document).ready(function($) {
    window.onload = setTimeout(function() {
        $(".bts-popup").addClass('is-visible');
    }, 8000);

    //open popup
    $('.bts-popup-trigger').on('click', function(event) {
        event.preventDefault();
        $('.bts-popup').addClass('is-visible');
    });

    //close popup
    $('.bts-popup').on('click', function(event) {
        if ($(event.target).is('.bts-popup-close') || $(event.target).is('.bts-popup')) {
            event.preventDefault();
            $(this).removeClass('is-visible');
        }
    });
    //close popup when clicking the esc keyboard button
    $(document).keyup(function(event) {
        if (event.which == '27') {
            $('.bts-popup').removeClass('is-visible');
        }
    });
});
    </script>
  </body>
</html>
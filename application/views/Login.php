        <!--syte-main start-->
        <div class="site-main">
            <!--contact-intro-section-start-->
            <section class="ttm-row contact-details-section clearfix">
                <div class="container">
                    <!-- row -->
                  
                </div>
            </section>
            <!--contact-intro-section-end-->
            <section class="ttm-row contact-form-section2 bg-layer break-991-colum clearfix">
                <div class="container">
                   <div class="row res-1199-mlr-15">
                        <div class="col-md-4 col-lg-4">
                            <!-- col-bg-img-three -->
                            <div class="col-bg-img-three ttm-col-bgimage-yes ttm-bg">
                                <div class="ttm-col-wrapper-bg-layer ttm-bg-layer"></div>
                                <div class="layer-content"></div>
                            </div><!-- col-bg-img-three end-->
                            <img src="<?php echo base_url()?>images/bg-image/col-bgimage-3.jpg" class="ttm-equal-height-image" alt="bg-image">
                        </div>
                        <div class="col-md-8 col-lg-8">
                            <div class="padding-12 box-shadow">
                                <!-- section title -->
                                <div class="section-title clearfix mb-30">
                                    <h3 class="title">Login </h3>
                                </div><!-- section title end -->
                                <p style="color:red"><?php echo $err ?></p>
                                    
                                <form id="err" id="contactform" class="row contactform wrap-form clearfix" method="post" action="<?php echo site_url()?>/logincontroller/chklogin/" novalidate="novalidate">
                                    <label class="col-md-6">
                                        <i class="ti ti-email"></i>
                                        <span class="ttm-form-control"><input  class="text-input" name="email" type="text" value="" placeholder="Your email-id:" required="required"></span>
                                    </label>
                                    
                                    <label class="col-md-6" >
                                        <span class="ttm-form-control"></span>
                                    </label>
                        
                                     <label class="col-md-6">
                                        <i class="ti ti-location-pin"></i>
                                        <span class="ttm-form-control"><input class="text-input" name="password" type="password" value="" placeholder="Your Password" required="required"></span>
                                    </label>
                                   
                                    <label class="col-md-6" >
                                        <span class="ttm-form-control"></span>
                                    </label>
                        


                                    <input name="submit" type="submit" value="Login" class="ttm-btn ttm-btn-size-md ttm-btn-shape-round ttm-btn-style-fill ttm-btn-color-skincolor mt-20" id="submit" title="Make a Reservation">
                                  </form>
                            <br>
                                  <a href="<?php echo site_url()?>/homecontroller/reg/">Don't Have Account Click Here</a>
                
                                </div>
                
                          </div>
                
                         </div> 
                </div>
                                
            </section>
            <!--map-start-->
            <!--map-end-->
            <!--CTA-section-start-->
            
            <!--CTA-section-END-->
           
        </div><!-- site-main end --> 

        <!-- <script>
    function geterr()
    {
     $("#err").hide();
    }
    </script> -->

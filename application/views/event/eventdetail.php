 <!--page-title start-->
 <div class="ttm-page-title-row text-center">
        <div class="section-overlay"></div>
            <div class="title-box text-center">
                <div class="container">
                    <div class="page-title-heading">
                        <h1 class="title">BEST KIDS’ BIRTHDAY PARTY IDEAS</h1>
                    </div>
                    <div class="breadcrumb-wrapper">
                        <div class="container">
                            <span><a title="Homepage" href="index.html"><i class="fa fa-home"></i>&nbsp;&nbsp;Home</a></span>
                            <span class="ttm-bread-sep ttm-textcolor-white"> &nbsp; ⁄ &nbsp;</span>
                            <span><a title="" href="blog.html">&nbsp;&nbsp;Blog</a></span>
                            <span class="ttm-bread-sep ttm-textcolor-white"> &nbsp; ⁄ &nbsp;</span>
                            <span class="ttm-textcolor-white"> Best Kids’ Birthday Party Ideas</span>
                        </div>
                    </div>
                </div>  
            </div>
        </div>
        <!--page-title start-->
        <!--site-main-->

        <section class="ttm-row event-section clearfix">
                <div class="container">
                    <div class="row text-center">
                        <div class="col-lg-12">
                            <div class=" section-title clearfix">
                                <h4>LATEST</h4>
                                <h2 class="title">Our Events</h2>
                                <div class="title-img"><img src="<?php echo base_url() ?>images/ds-1.png" alt="underline-img"></div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="event-slide owl-carousel" data-item="2" data-nav="true" data-dots="false" data-auto="false" data-center="true">
                                <!-- featured-imagebox-->
                                
                            <?php

                           
                            $this->db->where('event_id',$eventdetail->event_id);
                            $img2=$this->db->get('eventimages')->result();
                            foreach( $img2 as $img)
                            {
                            ?>    
                                
                                
                                
                                <div class="featured-imagebox featured-imagebox-event ttm-box-view-top-image mb-120 position-relative res-767-mlr-15">
                                    <div class="featured-thumbnail">
                                        <img class="img-fluid" style="width: 450px; height: 600px;" src="<?php echo base_url() ?>/Demo/images/<?php echo $img->event_img ?>" alt="">
                                    </div>
                                    <div class="ttm-box-post-date">
                                        <span class="ttm-entry-date">
                                            <time class="entry-date" datetime="2019-01-16T07:07:55+00:00">12<span class="entry-month entry-year">aug</span></time>
                                        </span>
                                    </div>
                                    <div class="featured-content featured-content-event">
                                        <div class="featured-title">
                                            <h5><a href="eventdetails"><?php echo $eventdetail->event_name; ?></a></h5>
                                            <span class="ttm-textcolor-skincolor">₹<?php echo $eventdetail->event_photopackage; ?></span>
                                        </div>
                                        
                                    </div>
                                </div>
                                <!-- featured-imagebox END -->
                           
                            <?php
                            }
                            ?>

                            </div>
                        </div><!-- row end -->
                    </div>
                </div>
            </section>
            <!--event-section end-->
                                
                               
                                    </div>


                                <div class="ttm-blog-classic-box-comment">
                                <div id="comments" class="comments-area">
                                    <!--syte-main start-->
        <div class="site-main">
            <!--contact-intro-section-start-->
         
            <!--contact-intro-section-end-->
            <section class="ttm-row contact-form-section2 bg-layer break-991-colum clearfix">
                <div class="container">
                   <div class="row res-1199-mlr-15">
                 
                        <div class="col-md-12 col-lg-12">
                            <div class="padding-12 box-shadow">
                                <h2>Details</h2>
                            <p><?php echo $eventdetail->event_description?></p>
                               
                                <!-- section title -->
                               <center>
                                <input name="submit"  onclick="msg()" type="submit" value="View Contact" class="ttm-btn ttm-btn-size-md ttm-btn-shape-round ttm-btn-style-fill ttm-btn-color-skincolor mt-20" id="submit" title="Make a Reservation" style="background-color: rgb(45 94 48);border-radius:25px">
                                <input name="submit" onclick="call()" type="submit" value="Send Message" class="ttm-btn ttm-btn-size-md ttm-btn-shape-round ttm-btn-style-fill ttm-btn-color-skincolor mt-20" id="submit" title="Make a Reservation">
                                </center>


                                <div id="msg">


                                <div class="section-title clearfix mb-30">
                                    <br>
                                    <h3 class="title">Hi <?php echo $eventdetail->event_name; ?> </h3>
                                </div><!-- section title end -->
                                <form id="contactform" class="row contactform wrap-form clearfix" method="post" action="<?php echo site_url()?>/eventbookcontroller/eventbook/<?php echo $eventdetail->event_id; ?>" novalidate="novalidate">
                                    
                                    <label class="col-md-6">
                                        <i class="ti ti-user"></i>
                                        <span class="ttm-form-control"><input class="text-input" name="name" type="text" value="" placeholder="Your Name:*" required="required"></span>
                                    </label>
                                    
                                    <label class="col-md-6">
                                        <i class="ti ti-mobile"></i>
                                        <span class="ttm-form-control"><input class="text-input" name="phone" type="number" value="" placeholder="Your Number:*" required="required"></span>
                                    </label>


                                    <label class="col-md-6">
                                        <i class="ti ti-email"></i>
                                        <span class="ttm-form-control"><input class="text-input" name="email" type="eamil" value="" placeholder="Your email-id:*" required="required"></span>
                                    </label>


                                    <label class="col-md-6">
                                        <i class="ti ti-email"></i>
                                        <span class="ttm-form-control"><input class="text-input" name="date" type="date" value="" placeholder="Function date:*" required="required"></span>
                                    </label>


                                     <label class="col-md-6">
                                        <i class="ti ti-location-pin"></i>
                                        <span class="ttm-form-control"><input class="text-input" name="gust" type="text" value="" placeholder="Details about my Wedding*" required="required"></span>
                                    </label>                                

                                    <label for="">
                                        
                                    </label>
                                    <input name="submit" type="submit" value="Check Availability & Prices" class="ttm-btn ttm-btn-size-md ttm-btn-shape-round ttm-btn-style-fill ttm-btn-color-skincolor mt-20" id="submit" title="Make a Reservation">
                               </form>

                                </div>

                <div id="call" style="display:none">


                <div class="section-title clearfix mb-30">
                    <br>
                    <h3 class="title">Verify your mobile to contact the vendor</h3>
                </div><!-- section title end -->
                <form id="contactform" class="row contactform wrap-form clearfix" method="post" action="<?php echo site_url()?>/eventbookcontroller/eventbook1/<?php echo $eventdetail->event_id; ?>" novalidate="novalidate">
                    
                    <label class="col-md-6">
                        <i class="ti ti-user"></i>
                        <span class="ttm-form-control"><input class="text-input" name="name" type="text" value="" placeholder="Your Name:*" required="required"></span>
                    </label>
                    
                    <label class="col-md-6">
                        <i class="ti ti-mobile"></i>
                        <span class="ttm-form-control"><input class="text-input" name="phone" type="number" value="" placeholder="Your Number:*" required="required"></span>
                    </label>

                    <input name="submit" type="submit" value="Check Availability & Prices" class="ttm-btn ttm-btn-size-md ttm-btn-shape-round ttm-btn-style-fill ttm-btn-color-skincolor mt-20" id="submit" title="Make a Reservation">
                </form>

                </div>



                <script>
                function msg()
                {
                    $("#call").show()
                    $("#msg").hide()
                }

                function call()
                {
                    $("#call").hide()
                    $("#msg").show()
                }
                </script>



                
        </section>
           
        </div><!-- site-main end --> 

                                       
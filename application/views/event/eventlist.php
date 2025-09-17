<!--page-title start-->
<div class="ttm-page-title-row text-center">
            <div class="section-overlay"></div>
            <div class="title-box text-center">
                <div class="container">
                    <div class="page-title-heading">
                        <h1 class="title">OUR UPCOMING EVENTS</h1>
                    </div>
                    <div class="breadcrumb-wrapper">
                        <div class="container">
                            <span><a title="Homepage" href="index.html"><i class="fa fa-home"></i>&nbsp;&nbsp;Home</a></span>
                            <span class="ttm-bread-sep ttm-textcolor-white"> &nbsp; ⁄ &nbsp;</span>
                            <span class="ttm-textcolor-white">Our Events</span>
                        </div>
                    </div>  
                </div>
            </div>
        </div>
        <!--page-title end-->

        <!--site-main-->
        <div class="site-main">

           <section class="ttm-row upcoming-event-section">
               <div class="container">
                   <div class="row">
                      
                   
                   
                   
                     <?php

                    foreach($event as $row)
                    {
                        $this->db->where('event_id',$row->event_id);
                        $img=$this->db->get('eventimages')->row(); 
                       
                     ?>
                   
                        <div class="col-md-6 col-lg-4 mb-30">
                            <!-- featured-imagebox -->
                            <div class="featured-imagebox ttm-box-view-top-image featured-imagebox-post-details">
                                <div class="featured-thumbnail">
                                    <img class="img-fluid" style="width: 700px; height: 350px;" src="<?php echo base_url() ?>/demo/images/<?php  echo $img->event_img ?>" alt="img" >
                                </div>
                                <div class="featured-bottom-content text-left position-relative">
                                    
                                    <?php
                                     if( $row->event_photopackage!="0")
                                       { 
                                    ?>
                                    <div class="ttm-box-post-date shape-rounded ttm-bgcolor-skincolor">
                                        <span class="ttm-entry-date">
                                            <time class="entry-date" datetime="2019-01-16T07:07:55+00:00">₹<span class="entry-month entry-year"><?php echo $row->event_photopackage ?></span></time>
                                        </span>
                                    </div>
                                    <?php
                                       }
                                    ?>
                                    
                                    <div class="featured-title">
                                        <h5><a href="event-details.html"><?php echo $row->event_name ?></a></h5>
                                    </div>
                                    <div class="featured-desc">
                                        <p><?php echo substr($row->event_description,0,78) ?>...</p>
                                    </div>
                                    <div class="post-meta">
                                        <span class="ttm-meta-line">
                                            
                                        </span>
                                    </div>
                                    <div class="post-desc-footer">
                                        <a class="ttm-btn btn-inline ttm-icon-btn-right ttm-btncolor-black" href="<?php echo site_url()?>/eventdetailcontroller/eventdetail/<?php echo $row->event_id?>">See Details<i class="ti ti-arrow-right"></i></a>
                                    </div>
                                </div>
                            </div><!-- featured-imagebox -->
                        </div>

                    <?php
                    }  
                    ?>
                      
                    </div>
               </div>
           </section>
           
        </div><!-- site-main end -->
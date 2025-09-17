 <!--header end-->
        
        <!--page-title start-->
        <div class="ttm-page-title-row text-center">
            <div class="section-overlay"></div>
            <div class="title-box text-center">
                <div class="container">
                    <div class="page-title-heading">
                        <h1 class="title">GALLERY</h1>
                    </div>
                    <div class="breadcrumb-wrapper">
                        <div class="container">
                            <span><a title="Homepage" href="index.html"><i class="fa fa-home"></i>&nbsp;&nbsp;Home</a></span>
                            <span class="ttm-bread-sep ttm-textcolor-white"> &nbsp; ⁄ &nbsp;</span>
                            <span class="ttm-textcolor-white">Gallery</span>
                        </div>
                    </div>
                </div> 
            </div>
        </div>
        <!--page-title end-->

        <!--site-main-->
        <div class="site-main">

            <section class="ttm-row gallery-page-section">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="ttm-tabs style2" data-effect="fadeIn">
                                <div class="content-tab">
                                    <!-- content-inner -->
                                    <div class="content-inner active">
                                    
                                    
                                    
                                        <div class="row pt-10  multi-columns-row ttm-boxes-spacing-0px  ">
                                        
                                        <?php
                                    foreach($blog as $row)
                                    {
                                    ?>
                                    
                                        <div class="ttm-box-col-wrapper col-lg-4 col-md-6">
                                                <!-- featured-imagebox -->
                                                <div class="featured-imagebox featured-imagebox-portfolio">
                                                    <!-- featured-thumbnail-->
                                                    <div class="featured-thumbnail">
                                                        <a href="#"><img class="img-fluid"  style="width: 500px; height: 400px;" src="<?php echo base_url() ?>/demo/images/<?php  echo $row->service_img ?>" alt="image"></a>
                                                    </div><!-- featured-thumbnail END-->
                                                    <!-- ttm-box-view-overlay -->
                                                    <div class="ttm-box-view-overlay">
                                                        <div class="ttm-media-link">
                                                            <a class="ttm_prettyphoto ttm_image" data-gal="prettyPhoto[gallery1]" title="Autue Art Gallery Opening" href="<?php echo base_url() ?>/demo/images/<?php  echo $row->service_img ?>" data-rel="prettyPhoto">
                                                                <i class="ti ti-search"></i>
                                                            </a>
                                                        </div>
                                                        <div class="featured-content featured-content-portfolio">
                                                            <div class="featured-title">
                                                                <h5><a href="portfolio-details-02.html"><?php echo $row->service_title ?></a></h5>
                                                            </div>
                                                            
                                                        </div>
                                                    </div><!-- ttm-box-view-overlay end-->
                                                </div><!-- featured-item -->
                                            </div>

                                            <?php
                                    }
                                    ?>
                                    
                                        </div>
                                 
                                    
                                    </div><!-- content-inner end-->
                                     <!-- content-inner -->
                                    <div class="content-inner">
                                        <div class="row pt-10  multi-columns-row ttm-boxes-spacing-0px  ">
                                            <div class="ttm-box-col-wrapper col-lg-4 col-md-6">
                                                <!-- featured-imagebox -->
                                                <div class="featured-imagebox featured-imagebox-portfolio">
                                                    <!-- featured-thumbnail-->
                                                    <div class="featured-thumbnail">
                                                        <a href="#"><img class="img-fluid"  style="width: 500px; height: 400px;" src="images/gallery/gallery-1.jpg" alt="image"></a>
                                                    </div><!-- featured-thumbnail END-->
                                                    <!-- ttm-box-view-overlay -->
                                                    <div class="ttm-box-view-overlay">
                                                        <div class="ttm-media-link">
                                                            <a class="ttm_prettyphoto ttm_image" data-gal="prettyPhoto[gallery1]" title="Autue Art Gallery Opening" href="images/gallery/gallery-1.jpg" data-rel="prettyPhoto">
                                                                <i class="ti ti-search"></i>
                                                            </a>
                                                        </div>
                                                        <div class="featured-content featured-content-portfolio">
                                                            <div class="featured-title">
                                                                <h5><a href="portfolio-details-02.html">Autue Art Gallery Opening</a></h5>
                                                            </div>
                                                            <span class="category">
                                                                <a href="private-party.html">Private Party</a>
                                                            </span>
                                                        </div>
                                                    </div><!-- ttm-box-view-overlay end-->
                                                </div><!-- featured-item -->
                                            </div>
                                            <div class="ttm-box-col-wrapper col-lg-4 col-md-6">
                                                <!-- featured-imagebox -->
                                                <div class="featured-imagebox featured-imagebox-portfolio">
                                                    <!-- featured-thumbnail-->
                                                    <div class="featured-thumbnail">
                                                        <a href="#"><img class="img-fluid" style="width: 500px; height: 400px;" src="images/gallery/gallery-4.jpg" alt="image"></a>
                                                    </div><!-- featured-thumbnail END-->
                                                    <!-- ttm-box-view-overlay -->
                                                    <div class="ttm-box-view-overlay">
                                                        <div class="ttm-media-link">
                                                            <a class="ttm_prettyphoto ttm_image" data-gal="prettyPhoto[gallery1]" title="Helen Birthday Party" href="images/gallery/gallery-4.jpg" data-rel="prettyPhoto">
                                                                <i class="ti ti-search"></i>
                                                            </a>
                                                        </div>
                                                        <div class="featured-content featured-content-portfolio">
                                                            <div class="featured-title">
                                                                <h5><a href="portfolio-details-02.html">Helen Birthday Party</a></h5>
                                                            </div>
                                                            <span class="category">
                                                                <a href="private-party.html">Private Party</a>
                                                            </span>
                                                        </div>
                                                    </div><!-- ttm-box-view-overlay end-->
                                                </div><!-- featured-item -->
                                            </div>
                                            <div class="ttm-box-col-wrapper col-lg-4 col-md-6">
                                                <!-- featured-imagebox -->
                                                <div class="featured-imagebox featured-imagebox-portfolio">
                                                    <!-- featured-thumbnail-->
                                                    <div class="featured-thumbnail">
                                                        <a href="#"> <img class="img-fluid" style="width: 500px; height: 400px;" src="images/gallery/gallery-7.jpg" alt="image"></a>
                                                    </div><!-- featured-thumbnail END-->
                                                    <!-- ttm-box-view-overlay -->
                                                    <div class="ttm-box-view-overlay">
                                                        <div class="ttm-media-link">
                                                            <a class="ttm_prettyphoto ttm_image" data-gal="prettyPhoto[gallery1]" title="Halloween Party" href="images/gallery/gallery-7.jpg" data-rel="prettyPhoto">
                                                                <i class="ti ti-search"></i>
                                                            </a>
                                                        </div>
                                                        <div class="featured-content featured-content-portfolio">
                                                            <div class="featured-title">
                                                                <h5><a href="portfolio-details-02.html">Halloween Party</a></h5>
                                                            </div>
                                                            <span class="category">
                                                                <a href="private-party.html">Private Party</a>
                                                            </span>
                                                        </div>
                                                    </div><!-- ttm-box-view-overlay end-->
                                                </div><!-- featured-item -->
                                            </div>
                                            <div class="ttm-box-col-wrapper col-lg-4 col-md-6">
                                                <!-- featured-imagebox -->
                                                <div class="featured-imagebox featured-imagebox-portfolio">
                                                    <!-- featured-thumbnail-->
                                                    <div class="featured-thumbnail">
                                                        <a href="#"> <img class="img-fluid" style="width: 500px; height: 400px;" src="images/gallery/gallery-8.jpg" alt="image"></a>
                                                    </div><!-- featured-thumbnail END-->
                                                    <!-- ttm-box-view-overlay -->
                                                    <div class="ttm-box-view-overlay">
                                                        <div class="ttm-media-link">
                                                            <a class="ttm_prettyphoto ttm_image" data-gal="prettyPhoto[gallery1]" title="Bowmi Proposal Events" href="images/gallery/gallery-8.jpg" data-rel="prettyPhoto">
                                                                <i class="ti ti-search"></i>
                                                            </a>
                                                        </div>
                                                        <div class="featured-content featured-content-portfolio">
                                                            <div class="featured-title">
                                                                <h5><a href="portfolio-details-02.html">Bowmi Proposal Events</a></h5>
                                                            </div>
                                                            <span class="category">
                                                                <a href="private-party.html">Private Party</a>,
                                                                <a href="private-party.html">corporate</a>
                                                            </span>
                                                        </div>
                                                    </div><!-- ttm-box-view-overlay end-->
                                                </div><!-- featured-item -->
                                            </div>
                                        </div>
                                    </div><!-- content-inner end-->
                                    <!-- content-inner -->
                                    <div class="content-inner">
                                        <div class="row pt-10  multi-columns-row ttm-boxes-spacing-0px  ">
                                            <div class="ttm-box-col-wrapper col-lg-4 col-md-6">
                                                <!-- featured-imagebox -->
                                                <div class="featured-imagebox featured-imagebox-portfolio">
                                                    <!-- featured-thumbnail-->
                                                    <div class="featured-thumbnail">
                                                        <a href="#"> <img class="img-fluid" style="width: 500px; height: 400px;" src="images/gallery/gallery-6.jpg" alt="image"></a>
                                                    </div><!-- featured-thumbnail END-->
                                                    <!-- ttm-box-view-overlay -->
                                                    <div class="ttm-box-view-overlay">
                                                        <div class="ttm-media-link">
                                                            <a class="ttm_prettyphoto ttm_image" data-gal="prettyPhoto[gallery1]" title="LightFox Night Party" href="images/gallery/gallery-6.jpg" data-rel="prettyPhoto">
                                                                <i class="ti ti-search"></i>
                                                            </a>
                                                        </div>
                                                        <div class="featured-content featured-content-portfolio">
                                                            <div class="featured-title">
                                                                <h5><a href="portfolio-details-02.html">LightFox Night Party</a></h5>
                                                            </div>
                                                            <span class="category">
                                                                <a href="private-party.html">Birth day</a>
                                                            </span>
                                                        </div>
                                                    </div><!-- ttm-box-view-overlay end-->
                                                </div><!-- featured-item -->
                                            </div>
                                            <div class="ttm-box-col-wrapper col-lg-4 col-md-6">
                                                <!-- featured-imagebox -->
                                                <div class="featured-imagebox featured-imagebox-portfolio">
                                                    <!-- featured-thumbnail-->
                                                    <div class="featured-thumbnail">
                                                        <a href="#"> <img class="img-fluid" style="width: 500px; height: 400px;" src="images/gallery/gallery-2.jpg" alt="image"></a>
                                                    </div><!-- featured-thumbnail END-->
                                                    <!-- ttm-box-view-overlay -->
                                                    <div class="ttm-box-view-overlay">
                                                        <div class="ttm-media-link">
                                                            <a class="ttm_prettyphoto ttm_image" data-gal="prettyPhoto[gallery1]" title="Grand Despa Events" href="images/gallery/gallery-2.jpg" data-rel="prettyPhoto">
                                                                <i class="ti ti-search"></i>
                                                            </a>
                                                        </div>
                                                        <div class="featured-content featured-content-portfolio">
                                                            <div class="featured-title">
                                                                <h5><a href="portfolio-details-02.html">Grand Despa Events</a></h5>
                                                            </div>
                                                            <span class="category">
                                                                <a href="private-party.html">Birthdays Party</a>
                                                            </span>
                                                        </div>
                                                    </div><!-- ttm-box-view-overlay end-->
                                                </div><!-- featured-item -->
                                            </div>
                                        </div>
                                    </div><!-- content-inner end-->
                                    <!-- content-inner -->
                                    <div class="content-inner">
                                        <div class="row pt-10  multi-columns-row ttm-boxes-spacing-0px  ">
                                            <div class="ttm-box-col-wrapper col-lg-4 col-md-6">
                                                <!-- featured-imagebox -->
                                                <div class="featured-imagebox featured-imagebox-portfolio">
                                                    <!-- featured-thumbnail-->
                                                    <div class="featured-thumbnail">
                                                        <a href="#"> <img class="img-fluid" style="width: 500px; height: 400px;" src="images/gallery/gallery-3.jpg" alt="image"></a>
                                                    </div><!-- featured-thumbnail END-->
                                                    <!-- ttm-box-view-overlay -->
                                                    <div class="ttm-box-view-overlay">
                                                        <div class="ttm-media-link">
                                                            <a class="ttm_prettyphoto ttm_image" data-gal="prettyPhoto[gallery1]" title="Divqi Holiday Party" href="images/gallery/gallery-3.jpg" data-rel="prettyPhoto">
                                                                <i class="ti ti-search"></i>
                                                            </a>
                                                        </div>
                                                        <div class="featured-content featured-content-portfolio">
                                                            <div class="featured-title">
                                                                <h5><a href="portfolio-details-02.html">Divqi Holiday Party</a></h5>
                                                            </div>
                                                            <span class="category">
                                                                <a href="private-party.html">Corporate</a>
                                                            </span>
                                                        </div>
                                                    </div><!-- ttm-box-view-overlay end-->
                                                </div><!-- featured-item -->
                                            </div>
                                            <div class="ttm-box-col-wrapper col-lg-4 col-md-6">
                                                <!-- featured-imagebox -->
                                                <div class="featured-imagebox featured-imagebox-portfolio">
                                                    <!-- featured-thumbnail-->
                                                    <div class="featured-thumbnail">
                                                        <a href="#"><img class="img-fluid" style="width: 500px; height: 400px;" src="images/gallery/gallery-8.jpg" alt="image"></a>
                                                    </div><!-- featured-thumbnail END-->
                                                    <!-- ttm-box-view-overlay -->
                                                    <div class="ttm-box-view-overlay">
                                                        <div class="ttm-media-link">
                                                            <a class="ttm_prettyphoto ttm_image" data-gal="prettyPhoto[gallery1]" title="Bowmi Proposal Events" href="images/gallery/gallery-8.jpg" data-rel="prettyPhoto">
                                                                <i class="ti ti-search"></i>
                                                            </a>
                                                        </div>
                                                        <div class="featured-content featured-content-portfolio">
                                                            <div class="featured-title">
                                                                <h5><a href="portfolio-details-02.html">Bowmi Proposal Events</a></h5>
                                                            </div>
                                                            <span class="category">
                                                                <a href="private-party.html">Private Party</a>,
                                                                <a href="private-party.html">corporate</a>
                                                            </span>
                                                        </div>
                                                    </div><!-- ttm-box-view-overlay end-->
                                                </div><!-- featured-item -->
                                            </div>
                                            <div class="ttm-box-col-wrapper col-lg-4 col-md-6">
                                                <!-- featured-imagebox -->
                                                <div class="featured-imagebox featured-imagebox-portfolio">
                                                    <!-- featured-thumbnail-->
                                                    <div class="featured-thumbnail">
                                                        <a href="#"> <img class="img-fluid" style="width: 500px; height: 400px;" src="images/gallery/gallery-9.jpg" alt="image"></a>
                                                    </div><!-- featured-thumbnail END-->
                                                    <!-- ttm-box-view-overlay -->
                                                    <div class="ttm-box-view-overlay">
                                                        <div class="ttm-media-link">
                                                            <a class="ttm_prettyphoto ttm_image" data-gal="prettyPhoto[gallery1]" title="Kids Birthday Party" href="images/gallery/gallery-9.jpg" data-rel="prettyPhoto">
                                                                <i class="ti ti-search"></i>
                                                            </a>
                                                        </div>
                                                        <div class="featured-content featured-content-portfolio">
                                                            <div class="featured-title">
                                                                <h5><a href="portfolio-details-02.html">Kids Birthday Party</a></h5>
                                                            </div>
                                                            <span class="category">
                                                                <a href="private-party.html">Corporate</a>
                                                            </span>
                                                        </div>
                                                    </div><!-- ttm-box-view-overlay end-->
                                                </div><!-- featured-item -->
                                            </div>
                                        </div>
                                    </div><!-- content-inner end-->
                                    <!-- content-inner -->
                                    <!-- content-inner -->
                                    <div class="content-inner">
                                        <div class="row pt-10  multi-columns-row ttm-boxes-spacing-0px  ">
                                            <div class="ttm-box-col-wrapper col-lg-4 col-md-6">
                                                <!-- featured-imagebox -->
                                                <div class="featured-imagebox featured-imagebox-portfolio">
                                                    <!-- featured-thumbnail-->
                                                    <div class="featured-thumbnail">
                                                        <a href="#"> <img class="img-fluid" style="width: 500px; height: 400px;" src="images/gallery/gallery-5.jpg" alt="image"></a>
                                                    </div><!-- featured-thumbnail END-->
                                                    <!-- ttm-box-view-overlay -->
                                                    <div class="ttm-box-view-overlay">
                                                        <div class="ttm-media-link">
                                                            <a class="ttm_prettyphoto ttm_image" data-gal="prettyPhoto[gallery1]" title="Steven and Sofia Wedding" href="images/gallery/gallery-5.jpg" data-rel="prettyPhoto">
                                                                <i class="ti ti-search"></i>
                                                            </a>
                                                        </div>
                                                        <div class="featured-content featured-content-portfolio">
                                                            <div class="featured-title">
                                                                <h5><a href="portfolio-details-03.html">Steven and Sofia Wedding</a></h5>
                                                            </div>
                                                            <span class="category">
                                                                <a href="private-party.html">Engagement</a>,
                                                                <a href="private-party.html">Weddings</a>
                                                            </span>
                                                        </div>
                                                    </div><!-- ttm-box-view-overlay end-->
                                                </div><!-- featured-item -->
                                            </div>
                                        </div>
                                    </div><!-- content-inner end-->
                                     <!-- content-inner -->
                                    <div class="content-inner">
                                        <div class="row pt-10  multi-columns-row ttm-boxes-spacing-0px  ">
                                           <div class="ttm-box-col-wrapper col-lg-4 col-md-6">
                                                <!-- featured-imagebox -->
                                                <div class="featured-imagebox featured-imagebox-portfolio">
                                                    <!-- featured-thumbnail-->
                                                    <div class="featured-thumbnail">
                                                        <a href="#"> <img class="img-fluid" style="width: 500px; height: 400px;" src="images/gallery/gallery-5.jpg" alt="image"></a>
                                                    </div><!-- featured-thumbnail END-->
                                                    <!-- ttm-box-view-overlay -->
                                                    <div class="ttm-box-view-overlay">
                                                        <div class="ttm-media-link">
                                                            <a class="ttm_prettyphoto ttm_image" data-gal="prettyPhoto[gallery1]" title="Steven and Sofia Wedding" href="images/gallery/gallery-5.jpg" data-rel="prettyPhoto">
                                                                <i class="ti ti-search"></i>
                                                            </a>
                                                        </div>
                                                        <div class="featured-content featured-content-portfolio">
                                                            <div class="featured-title">
                                                                <h5><a href="portfolio-details-03.html">Steven and Sofia Wedding</a></h5>
                                                            </div>
                                                            <span class="category">
                                                                <a href="private-party.html">Engagement</a>,
                                                                <a href="private-party.html">Weddings</a>
                                                            </span>
                                                        </div>
                                                    </div><!-- ttm-box-view-overlay end-->
                                                </div><!-- featured-item -->
                                            </div>
                                        </div>
                                    </div><!-- content-inner end-->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
           
        </div><!-- site-main end --> 
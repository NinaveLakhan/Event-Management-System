<div class="ttm-page-title-row text-center">
            <div class="section-overlay"></div>
            <div class="title-box text-center">
                <div class="container">
                    <div class="page-title-heading">
                        <h1 class="title">Wedding Card </h1>
                    </div>
                    <div class="breadcrumb-wrapper">
                        <div class="container">
                            <span><a title="Homepage" href="index.html"><i class="fa fa-home"></i>&nbsp;&nbsp;Home</a></span>
                            <span class="ttm-bread-sep ttm-textcolor-white"> &nbsp; ⁄ &nbsp;</span>
                            <span class="ttm-textcolor-white">Cards View</span>
                        </div>
                    </div>
                </div>  
            </div>
        </div>

        <!--site-main -->
        <div class="site-main">

        <section class="ttm-row grid-blog-section ttm-bgcolor-dark-grey clearfix">
               <div class="container">
                   <div class="row">
        <?php
        
        foreach($einvite as $row)
        {

        
        ?>

           
                        <div class="col-lg-3 col-md-8 col-sm-8 col-xs-12">
                            <div class="featured-imagebox featured-imagebox-post box-shadow1 ttm-bgcolor-white ttm-box-view-top-image mb-30">
                                <div class="featured-thumbnail">
                                    <a href="single-blog.html"><img class="img-fluid" style="width: 700px; height: 500px;" src="<?php echo base_url() ?>/Demo/images/<?php echo $row->stories_img ?>" alt="image"></a>
                                </div>
                                <div class="featured-content featured-content-post position-relative">
                                    <!-- <div class="ttm-box-post-date">
                                        <span class="ttm-entry-date">
                                            <time class="entry-date" datetime="2019-01-16T07:07:55+00:00">1<span class="entry-month entry-year">NOV</span></time>
                                        </span>
                                    </div> -->
                                    <div class="featured-title ml-70">
                                        <h5><a href="single-blog.html"><?php echo $row->stories_title ?></a></h5>
                                    </div>
                                    <!-- <div class="featured-desc">
                                        <p>Lorem Ipsum is simply dummy text of the printing and typendard nknown printet to make a type specimen book.</p>
                                    </div> -->
                                    <!-- <a class="ttm-btn ttm-btn-size-sm ttm-btn-shape-round ttm-btn-style-fill ttm-btn-color-black mt-10 mb-15" href="single-blog.html" title="">Read More</a> -->
                                </div>
                            </div>
                        </div>
                      
                <?php
                
                }
                ?>        
                        
                   </div>
               </div>
           </section>
           
        </div><!-- site-main end --> 

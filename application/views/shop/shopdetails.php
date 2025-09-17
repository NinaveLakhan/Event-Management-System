 <div class="ttm-page-title-row text-center">
            <div class="section-overlay"></div>
            <div class="title-box text-center">
                <div class="container">
                    <div class="page-title-heading">
                        <h1 class="title">PRODUCT DETAILS</h1>
                    </div>
                    <div class="breadcrumb-wrapper">
                        <div class="container">
                            <span><a title="Homepage" href="index.html"><i class="fa fa-home"></i>&nbsp;&nbsp;Home</a></span>
                            <span class="ttm-bread-sep ttm-textcolor-white"> &nbsp; ⁄ &nbsp;</span>
                            <span class="ttm-textcolor-white">Product Details</span>
                        </div>
                    </div>
                </div> 
            </div>
        </div>
        <!--page-title end-->
        <!--site-main-->
        <div class="site-main">

            <section class="ttm-sidebar clearfix ttm-sidebar-section product-details-section ttm-bgcolor-dark-grey">
                <div class="container">
                    <!-- row -->
                    <div class="row ttm-sidebar-right">
                        <div class="col-lg-12 col-md-12 content-area">
                            <div class="ttm-single-product-details product box-shadow1">
                                <div class="ttm-single-product-info clearfix">
                                    <div class="product-gallery images">
                                        <figure class="ttm-product-gallery__wrapper">
                                            <div class="product-gallery__image">
                                                <img class="img-fluid" id="mainimg"  src="<?php echo base_url()?>/Demo/images/<?php echo $detail->pimg1?>" alt="product-img">
                                            </div>
                                            <br>
                                            <div class="product-gallery__image">
                                            <img class="img-fluid" onclick="chgimg1('<?php echo base_url()?>/Demo/images/<?php echo $detail->pimg2 ?>')" src="<?php echo base_url()?>/Demo/images/<?php echo $detail->pimg2?>" alt="product-img">
                                            </div>
                                            &nbsp;
                                            <div class="product-gallery__image">
                                            <img class="img-fluid" onclick="chgimg1('<?php echo base_url()?>/Demo/images/<?php echo $detail->pimg3?>')" src="<?php echo base_url()?>/Demo/images/<?php echo $detail->pimg3?>" alt="product-img">
                                            </div>
                                           
                                        </figure>
                                        <script>
                                            function chgimg1(img)
                                            {
                                                $("#mainimg").attr("src",img);
                                             }
                                            </script>
                                    </div>
                                    <div class="summary entry-summary">
                                        <h3 class="product_title entry-title"><?php echo $detail->pname ?></h3>
                                        <div class="product-rating clearfix">
                                            <ul class="star-rating clearfix">
                                                <li><i class="fa fa-star"></i></li>
                                                <li><i class="fa fa-star"></i></li>
                                                <li><i class="fa fa-star"></i></li>
                                                <li><i class="fa fa-star"></i></li>
                                                <li><i class="fa fa-star"></i></li>
                                            </ul>
                                            <a href="#reviews" class="review-link" rel="nofollow">(<span class="count"></span> customer review)</a>
                                        </div>
                                        <p class="price">
                                            <span class="Price-amount amount">
                                                <span class="Price-currencySymbol">&#8377;</span><?php echo $detail->pprice?>
                                            </span>
                                        </p>
                                        <div class="product-details__short-description">
                                            <p><?php echo $detail->pdescription?></p>
                                        </div>
                                        <form class="cart" action="<?php echo site_url() ?>/homecontroller/atc/<?php echo $detail->p_id ?>" method="post" enctype="multipart/form-data">
                                            <div class="quantity"><label class="screen-reader-text">Quantity</label>
                                                <input type="number" id="quantity_5c357ca137d75" class="input-text qty text" step="1" min="1" max="50" name="quantity" value="1" title="Qty" size="4">
                                            </div>
                                            <button  id="submit" name="add-to-cart" type="submit" class="cart_button ttm-btn ttm-btn-size-md ttm-btn-shape-round ttm-btn-style-fill ttm-btn-color-black" title="Submit now">Add to cart</button>
                                        </form>
                                    
                                        <a href="<?php echo site_url() ?>/whislistcontroller/atw/<?php echo $detail->p_id ?>"><i class="ti ti-heart"></i> Add to Wishlist</a>
                                        <div class="add-to-wishlist yith-wcwl-add-to-wishlist">
                                        </div>
                                                    
                                    </div>
                                </div>
                                <div class="ttm-tabs tabs-for-single-products" data-effect="fadeIn">
                                    <ul class="tabs clearfix">
                                        <li class="tab active"><a href="#">Description</a></li>
                                        <!--
                                        <li class="tab"><a href="#">Additional information</a></li>
                                            -->  
                                        <li class="tab"><a href="#">Reviews</a></li>
                                    </ul>
                                    <div class="content-tab ttm-bgcolor-white">
                                        <!-- content-inner -->
                                        <div class="content-inner">
                                            <h2>Description</h2>
                                            <p><?php echo $detail->pdescription?></p>
                                        </div><!-- content-inner end-->
                                       
                                          <!--      
                                        <div class="content-inner">
                                        <h2>Additional information</h2>
                                        <table class="shop_attributes">
                                            <tbody><tr><th>color</th><td><p>Blue</p></td></tr></tbody>
                                        </table>
                                        </div>
                                            -->
                                       
                                        <!-- content-inner -->
                                        <div class="content-inner">
                                            <div id="reviews" class="woocommerce-Reviews">
                                                
                                                <div id="review_form_wrapper">
                                                    <div class="comment-respond">
                                                        
                                                    <form action="<?php echo site_url()?>/homecontroller/addreview/" method="post" id="commentform" class="comment-form" novalidate="">
                                                           
                                                          
                                                            <p class="comment-form-author">
                                                                <label for="author">Customer Name&nbsp;<span class="required">*</span></label>
                                                                <input id="author" name="author" type="text" value="" required="">
                                                            </p>

                                                            <p class="comment-form-email">
                                                                <label for="email">Customer ratings&nbsp;<span class="required">*</span></label>
                                                                <input id="email" name="rating" type="text" value="" required="">
                                                            </p>

                                                            <p class="comment-form-comment">
                                                                <label for="comment">Description&nbsp;<span class="required">*</span></label>
                                                                <textarea id="comment" name="comment" cols="45" rows="8" required=""></textarea>
                                                            </p>
                                                            
                                                            <p class="form-submit">
                                                                <input name="submit" type="submit" class="submit ttm-btn ttm-btn-size-md ttm-btn-shape-round ttm-btn-style-fill ttm-btn-color-black" value="Submit">
                                                            </p>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="related products">
                                <h2>Related products</h2>
                                <ul class="products row">
                                    
                                <?php
                                foreach($related as $row)
                                {
                                ?>
                                
                                    <!-- product -->
                                    <li class="product col-md-4 col-sm-6 col-xs-12 has-submenu col-lg-4">
                                        <div class="ttm-product-box">
                                            <!-- ttm-product-box-inner -->
                                            <div class="ttm-product-box-inner">
                                                <div class="ttm-shop-icon">
                                                    <div class="product-btn cart-btn"><a href="#" class="add-to-cart-btn">Add to Cart</a>
                                                    </div>
                                                    <div class="product-btn show-btn"><a href="#" class="search-btn"><i class="ti ti-eye"></i></a>
                                                    </div>
                                                    <div class="product-btn fav-btn"><a href="#" class="wishlist-btn"><i class="ti ti-heart"></i></a>
                                                    </div>
                                                </div>
                                                <div class="ttm-product-image-box text-center">
                                                    <img class="img-fluid" src="<?php echo base_url() ?>Demo/images/<?php echo $row->pimg1?>" alt="">
                                                </div>
                                            </div><!-- ttm-product-box-inner end -->
                                            <div class="ttm-product-content">
                                                <h3><a href="<?php echo site_url()?>/homecontroller/shopdetail/<?php echo $row->p_id ?>"><?php echo $row->pname ?></a></h3>
                                                <div class="star-ratings">
                                                    <ul class="rating sub-menu">
                                                        <li><i class="fa fa-star"></i></li>
                                                        <li><i class="fa fa-star"></i></li>
                                                        <li><i class="fa fa-star"></i></li>
                                                        <li><i class="fa fa-star"></i></li>
                                                        <li><i class="fa fa-star"></i></li>
                                                    </ul>
                                                </div>
                                                <span class="price"><span class="product-Price-amount">
                                                    <span class="product-Price-currencySymbol">&#8377;</span><?php echo $detail->pprice ?></span>
                                                </span>
                                            </div>
                                        </div>
                                    </li><!-- product end-->
                                    <!-- product -->
                                   
                                   <?php
                                   }
                                   ?>
                                
                                    <!-- product end-->
                                </ul>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-12 sidebar sidebar-right product-sidebar-right widget-area">
                            <aside class="widget widget-search">
                                <form role="search" method="get" class="search-form  box-shadow" action="#">
                                </form>
                            </aside>
                            
                        
                        </div>
                    </div><!-- row end -->
                </div>
            </section>

           
        </div><!-- site-main end --> 

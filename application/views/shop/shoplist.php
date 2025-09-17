  <!--site-main-->
  <div class="site-main">
            <!-- intro-section -->
            <section class="ttm-sidebar ttm-bgcolor-grey clearfix shop-intro-section">
                <div class="container">
                    <!-- row -->
                    <div class="row ttm-sidebar-right">
                        <div class="col-lg-12 col-md-12 product-area">
                            <p class="products-result-count">Showing 1–9 of 9 results</p>
                            <form class="products-ordering" method="get">
                                <div class="orderby">
                                    <select name="orderby" class="select2-hidden-accessible">
                                        <option value="menu_order" selected="selected">Default sorting</option>
                                        <option value="popularity">Sort by popularity</option>
                                        <option value="rating">Sort by average rating</option>
                                        <option value="date">Sort by newness</option>
                                        <option value="price">Sort by price: low to high</option>
                                        <option value="price-desc">Sort by price: high to low</option>
                                    </select>
                                </div>
                            </form>
                            <ul class="products row">
                                <!-- product -->
                                <?php
                                foreach($prd as $row)
                                {
 
                                ?>

                                <li class="product col-md-3 col-sm-6 col-xs-12">
                                    <div class="ttm-product-box">
                                        <!-- ttm-product-box-inner -->
                                        <div class="ttm-product-box-inner">
                                            <div class="ttm-shop-icon">
                                                <div class="product-btn cart-btn"><a href="#" class="add-to-cart-btn">Add to Cart</a>
                                                </div>
                                                <div class="product-btn show-btn"><a href="#" class="search-btn"><i class="ti ti-eye"></i></a>
                                                </div>
                                                <div class="product-btn fav-btn"><a onclick="addwish(<?php echo $row->p_id?>)" class="wishlist-btn"><i class="ti ti-heart"></i></a>
                                                </div>
                                            </div>
                                            <div class="ttm-product-image-box text-center">
                                                <img class="img-fluid" style="height:350px" src="<?php echo base_url() ?>/Demo/images/<?php echo $row->pimg1  ?>" alt="">
                                            </div>
                                        </div><!-- ttm-product-box-inner end -->
                                        <div class="ttm-product-content">
                                            <h3><a href="<?php echo site_url() ?>/homecontroller/shopdetail/<?php echo $row->p_id ?>"><?php echo $row->pname ?></a></h3>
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
                                                <span class="product-Price-currencySymbol">&#8377;</span><?php echo $row->pprice ?></span>
                                            </span>
                                        </div>
                                    </div>
                                </li>
                                <!-- product end-->
                              
                                <!-- product end-->
                                <!-- product -->
                               <?php
                                }
                               ?>
                              
                                 
                              
                               
                               
                            </ul>
                    
                        </div>
                  
                    </div><!-- row end -->
                </div>
            </section>
            <!-- intro-section end -->
        </div><!-- site-main end --> 
        <script>
            function addwish(id)
            {
                // alert(id)
                $.ajax({
                    url:"<?php echo site_url()?>/whislistcontroller/addwhislist/"+id,
                    method:"post",
                    success:function(res)
                    {
                        
                    }
                })
            }
        </script>
<div class="ttm-page-title-row text-center">
            <div class="section-overlay"></div>
            <div class="title-box text-center">
                <div class="container">
                    <div class="page-title-heading">
                        <h1 class="title">Wishlist</h1>
                    </div>
                    <div class="breadcrumb-wrapper">
                        <div class="container">
                            <span><a title="Homepage" href="index.html"><i class="fa fa-home"></i>&nbsp;&nbsp;Home</a></span>
                            <span class="ttm-bread-sep ttm-textcolor-white"> &nbsp; ⁄ &nbsp;</span>
                            <span><a title="" href="shop.html">&nbsp;&nbsp;Shop</a></span>
                            <span class="ttm-bread-sep ttm-textcolor-white"> &nbsp; ⁄ &nbsp;</span>
                            <span class="ttm-textcolor-white">Wishlist</span>
                        </div>
                    </div>
                </div> 
            </div>
        </div>


        <!--site-main-->
        <div class="site-main">

            <!-- cart-section -->
            <section class="ttm-row cart-section ttm-bgcolor-dark-grey break-991-colum clearfix">
                <div class="container">
                    <!-- row -->
                    <div class="row">
                        <div class="col-lg-12">
                            <!-- ttm-cart-form -->
                            <form class="ttm-cart-form" action="#" method="post">
                                <table class="shop_table shop_table_responsive">
                                    <thead>
                                        <tr>
                                            <th class="product-remove">&nbsp;</th>
                                            <th class="product-thumbnail">&nbsp;</th>
                                            <th class="product-name">Product</th>
                                            <th class="product-price">Price</th>
                                          
                                        </tr>
                                    </thead>
                                    <tbody>

                                        <?php
                                        $total=0;
                                        foreach($wishlist as $row)
                                        {
                                                $this->db->where('p_id',$row->p_id);
                                                $prdrow=$this->db->get('product')->row();

                                        ?>


                                        <tr class="cart_item">
                                            <td class="product-remove">
                                                <a href="<?php echo site_url() ?>/homecontroller/deletew/<?php echo $row->wi_id  ?>" class="remove">×</a>
                                            </td>
                                            <td class="product-thumbnail">
                                                <a href="product-details.html">
                                                    <img class="img-fluid" style="height:100px;width:80px" src="<?php echo base_url() ?>/Demo/images/<?php echo $prdrow->pimg1 ?>" alt="product-img">
                                                </a>
                                            </td>
                                            <td class="product-name" data-title="Product">
                                                <a href="product-details.html">
                                                    <?php
                                                    echo $prdrow->pname
                                                    ?>
                                                </a>
                                            </td>
                                            <td class="product-price" data-title="Price">
                                                <span class="Price-amount">
                                                    <span class="Price-currencySymbol">&#8377;</span>
                                                    <?php
                                                    echo $prdrow->pprice
                                                    ?>
                                                </span>
                                            </td>
                                           
                                        
                                        </tr>
                                    
                                        <?php
                                         } 
                                        ?>



                                    </tbody>
                                </table>
                            </form><!-- ttm-cart-form end -->
                            <!-- cart-collaterals -->
                            <div class="cart-collaterals">
                                <div class="cart_totals ">
                                    <h3>Cart totals</h3>
                                    <table class="shop_table shop_table_responsive">
                                        <tbody>
                                            <tr class="order-total">
                                                <th>Total</th>
                                                <td data-title="Total">
                                                    <strong><span class="Price-amount">
                                                     </strong>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                    <div class="proceed-to-checkout">
                                        <a href="<?php echo site_url() ?>/homecontroller/checkout" class="checkout-button button shape-round">Proceed to checkout</a>
                                    </div>
                                </div>
                            </div><!-- cart-collaterals end-->
                        </div>
                    </div>
                </div>
            </section>
            <!-- cart-section end-->
        
        </div><!--site-main end-->

        <script>
            function getprice(qty,aid,price)
            {
                if(qty < 0)
                {
                    $("#qty"+aid).val(1)
                }
                else if(qty == 0 )
                {
                    $("#qty"+aid).val(1)
                }

                else
                {
               var tamt=price*qty;   
                
                $.ajax({
                    url:"<?php echo site_url() ?>/homecontroller/cartupdate/"+qty+"/"+tamt+"/"+aid,
                    method:"post",
                    success:function(res)
                    {
                        $("#finaltotal").html("₹"+res)
                       $("#totalamt"+aid).html(tamt)
                    }
                });
                }
            }

            


                
            </script>
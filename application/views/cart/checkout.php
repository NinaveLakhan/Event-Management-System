  <!--page-title start-->
        <div class="ttm-page-title-row text-center">
            <div class="section-overlay"></div>
            <div class="title-box text-center">
                <div class="container">
                    <div class="page-title-heading">
                        <h1 class="title">CHECKOUT</h1>
                    </div>
                    <div class="breadcrumb-wrapper">
                        <div class="container">
                            <span><a title="Homepage" href="index.html"><i class="fa fa-home"></i>&nbsp;&nbsp;Home</a></span>
                            <span class="ttm-bread-sep ttm-textcolor-white"> &nbsp; ⁄ &nbsp;</span>
                            <span><a title="Homepage" href="shop.html">&nbsp;&nbsp;Shop</a></span>
                            <span class="ttm-bread-sep ttm-textcolor-white"> &nbsp; ⁄ &nbsp;</span>
                            <span class="ttm-textcolor-white">Checkout</span>
                        </div>
                    </div>
                </div>  
            </div>
        </div>
        <!--page-title END-->
        
        <!--site-main-->
        <div class="site-main">

            <!-- checkout-section -->
            <section class="ttm-row checkout-section ttm-bgcolor-grey break-991-colum clearfix">
                <div class="container">
                    <!-- row -->
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="coupon_toggle">
                                <div class="coupon_code">
                                    Have a coupon? <a href="checkout.html">Click here to enter your code</a>
                                </div>
                            </div>
                            <form name="checkout" method="post" class="checkout row box-shadow1" action="<?php echo site_url() ?>/checkoutcontroller/order/">
                                <div class="col-lg-6">
                                    <div class="billing-fields">
                                        <h3>Billing details</h3>
                                       
                                        <p class="checkout-form">
                                            <label>Customer name&nbsp;<abbr class="required" title="required">*</abbr></label>
                                            <input type="text" class="input-tex" name="name" placeholder="" value="" required>
                                        </p>
                                       
                                        <p class="checkout-form">
                                            <label>Customer Email&nbsp;<abbr class="required" title="required">*</abbr></label>
                                            <input type="email" class="input-text " name="email" placeholder="" value="" required>
                                        </p>
                                       
                                        
                                       
                                        <p class="checkout-form">
                                            <label>Mobile No&nbsp;<abbr class="required" title="required">*</abbr></label>
                                            <input type="number" class="input-text " name="number" placeholder="" value="" required>
                                        </p>
                                        
                                        
                                        <p class="checkout-form">
                                            <label>Address&nbsp;<abbr class="required" title="required">*</abbr></label>
                                            <input type="text" class="input-text" name="add" placeholder="House number and street name" value="" required>
                                        </p>
                                       

                                        <p class="checkout-form">
                                            <label>Pincode&nbsp;<abbr class="required" title="required">*</abbr></label>
                                            <input type="number" class="input-text " name="pin" placeholder="" value="" required>
                                        </p>


                                       


                                        <p class="checkout-form">
                                            <label>Payment Type&nbsp;<abbr class="required" title="required">*</abbr></label>
                                            <select name="payment" onchange="razorpay(this.value)" id="billing_order" class="state_select select2-hidden-accessible">
                                                <option value="">Select Type</option>
                                                <option  value="1">Cash</option>
                                                <option  value="2">online</option>
                                            </select>
                                        </p>

                                    </div>
                                </div>
                               
                                </div>
                                <div class="col-lg-12">
                                    <h3 id="order_review_heading">Your order</h3>
                                    <div id="order_review" class="checkout-review-order">
                                        <table class="shop_table checkout-review-order-table">
                                            <thead>
                                                <tr>
                                                    <th class="product-name">Product</th>
                                                    <th class="product-total">Total</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                            
                                            <?php
                                            $total=0;
                                            foreach($cart as $row)
                                            {
                                                $this->db->where('p_id',$row->p_id);
                                                $prdrow=$this->db->get('product')->row();
                                            ?>

                                            <tr class="cart_item">
                                                    <td class="product-name"><?php echo $prdrow->pname?>&nbsp;
                                                        <strong class="product-quantity">× <?php echo $row->qty ?></strong>
                                                    </td>
                                                    <td class="product-total">
                                                        <span class="Price-amount">
                                                            <span class="Price-currencySymbol">&#8377;</span><?php echo $row->qty*$prdrow->pprice?>
                                                        </span>    
                                                    </td>
                                                </tr>
                                               
                                                <?php
                                            $total=$total+$row->totalamt;    
                                        }
                                                ?>
                                            
                                                <!-- <tr class="cart_item">
                                                    <td class="product-name">Cack-Candals&nbsp;
                                                        <strong class="product-quantity">× 1</strong>
                                                    </td>
                                                    <td class="product-total">
                                                        <span class="Price-amount amount">
                                                            <span class="Price-currencySymbol">$</span>20.00
                                                        </span>
                                                    </td>
                                                </tr>
                                                <tr class="cart_item">
                                                    <td class="product-name">Red Roses&nbsp;
                                                        <strong class="product-quantity">× 1</strong>
                                                    </td>
                                                    <td class="product-total">
                                                        <span class="Price-amount">
                                                            <span class="Price-currencySymbol">$</span>90.00
                                                        </span>
                                                    </td>
                                                </tr> -->
                                            </tbody>
                                            <tfoot>
                                                <tr class="cart-subtotal">
                                                    
                                                </tr>
                                                <tr class="order-total">
                                                    <th>Total</th>
                                                    <td><strong><span class="woocommerce-Price-amount amount"><span class="woocommerce-Price-currencySymbol">&#8377;</span><?php echo $total ?></span></strong> </td>
                                                <input type="hidden" id="amt" value="<?php echo $total; ?>">
                                                </tr>
                                                
                                            </tfoot>
                                        </table>
                                        <div id="payment" class="checkout-payment">
                                            <!-- <ul class="payment_methods">
                                                <li class="payment_method_ppec_paypal">
                                                    <label>
                                                        PayPal <img src="images/paypal.png" alt="PayPal">
                                                    </label>
                                                    <div class="payment_box">
                                                        <p>Pay via PayPal; you can pay with your credit card if you don’t have a PayPal account.</p>
                                                    </div>
                                                </li>
                                            </ul> -->
                                            <div class="checkout-form place-order">
                                                <p class="payment_policy">Your personal data will be used to process your order, support your experience throughout this website, and for other purposes described in our <a href="#">Privecy policy</a> </p>
                                                <button type="submit"  class="button shape-round" name="checkout_place_order" id="place_order" value="Place order" data-value="Place order">Continue to payment</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </section>
            <!-- checkout-section end -->
        
        </div><!--site-main end-->
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
        <script>
    function razorpay(val)
    {
        if(val=="2")
        {
       var amt=$('#amt').val();
       var options = {
            "key": "rzp_live_ypZYt67LQeDBAA", // Enter the Key ID generated from the Dashboard
            "amount": amt*100, // Amount is in currency subunits. Default currency is INR. Hence, 50000 refers to 50000 paise
            "currency": "INR",
            "name": "Planway",
            "description": "Live Transaction",
            "image": "http://localhost/codeigniter/images/logo-img.png",
           // "order_id": "order_Ef80WJDPBmAeNt", //Pass the `id` obtained in the previous step
            //"account_id": "acc_Ef7ArAsdU5t0XL",
            "handler": function (response){
                   }
        };
        var rzp1 = new Razorpay(options);
    //    document.getElementById('rzp-button1').onclick = function(e){
            rzp1.open();
         //   e.preventDefault();
//}  
        }
    }   
</script>

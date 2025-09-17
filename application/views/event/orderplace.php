<style>
 
.card{
    margin: auto;
    width: 38%;
    max-width:600px;
    padding: 4vh 0;
    box-shadow: 0 6px 20px 0 rgba(0, 0, 0, 0.19);
    border-top: 3px solid rgb(252, 103, 49);
    border-bottom: 3px solid rgb(252, 103, 49);
    border-left: none;
    border-right: none;
}
@media(max-width:768px){
    .card{
        width: 90%;
    }
}
.title{
    color: rgb(252, 103, 49);
    font-weight: 600;
    margin-bottom: 2vh;
    padding: 0 8%;
    font-size: initial;
}
#details{
    font-weight: 400;
}
.info{
    padding: 5% 8%;
}
.info .col-5{
    padding: 0;
}
#heading{
    color: grey;
    line-height: 6vh;
}
.pricing{
    background-color: #ddd3;
    padding: 2vh 8%;
    font-weight: 400;
    line-height: 2.5;
}
.pricing .col-3{
    padding: 0;
}
.total{
    padding: 2vh 8%;
    color: rgb(252, 103, 49);
    font-weight: bold;
}
.total .col-3{
    padding: 0;
}
.footer{
    padding: 0 8%;
    font-size: x-small;
    color: black;
}
.footer img{
    height: 5vh;
    opacity: 0.2;
}
.footer a{
    color: rgb(252, 103, 49);
}
.footer .col-10, .col-2{
    display: flex;
    padding: 3vh 0 0;
    align-items: center;
}
.footer .row{
    margin: 0;
}
#progressbar {
    margin-bottom: 3vh;
    overflow: hidden;
    color: rgb(252, 103, 49);
    padding-left: 0px;
    margin-top: 3vh
}

#progressbar li {
    list-style-type: none;
    font-size: x-small;
    width: 25%;
    float: left;
    position: relative;
    font-weight: 400;
    color: rgb(160, 159, 159);
}

#progressbar #step1:before {
    content: "";
    color: rgb(252, 103, 49);
    width: 5px;
    height: 5px;
    margin-left: 0px !important;
    /* padding-left: 11px !important */
}

#progressbar #step2:before {
    content: "";
    color: #fff;
    width: 5px;
    height: 5px;
    margin-left: 32%;
}

#progressbar #step3:before {
    content: "";
    color: #fff;
    width: 5px;
    height: 5px;
    margin-right: 32% ; 
    /* padding-right: 11px !important */
}

#progressbar #step4:before {
    content: "";
    color: #fff;
    width: 5px;
    height: 5px;
    margin-right: 0px !important;
    /* padding-right: 11px !important */
}

#progressbar li:before {
    line-height: 29px;
    display: block;
    font-size: 12px;
    background: #ddd;
    border-radius: 50%;
    margin: auto;
    z-index: -1;
    margin-bottom: 1vh;
}

#progressbar li:after {
    content: '';
    height: 2px;
    background: #ddd;
    position: absolute;
    left: 0%;
    right: 0%;
    margin-bottom: 2vh;
    top: 1px;
    z-index: 1;
}
.progress-track{
    padding: 0 8%;
}
#progressbar li:nth-child(2):after {
    margin-right: auto;
}

#progressbar li:nth-child(1):after {
    margin: auto;
}

#progressbar li:nth-child(3):after {
    float: left;
    width: 68%;
}
#progressbar li:nth-child(4):after {
    margin-left: auto;
    width: 132%;
}

#progressbar  li.active{
    color: black;
}

#progressbar li.active:before,
#progressbar li.active:after {
    background: rgb(252, 103, 49);
}
    </style>
<section class="error-404 ttm-bgimage-yes bg-img10 ttm-bg ttm-bgimage-yes">
            <div class="container">
                <div class="row">
                    <div class="col-md-18 text-center">
                    <div class="ttm-big-icon">
                            <i class="fa fa-thumbs-o-up"></i>
                        </div>
                        <header class="page-header"><h1 class="page-title">ORDER PLACE SUCCESSFULLY..</h1></header>
                        <div class="page-content">
                           
                        </div>
                            
                            <input name="submit"  type="submit" value="View history" onclick="getdata()" class="ttm-btn ttm-btn-size-md ttm-btn-shape-round ttm-btn-style-fill ttm-btn-color-skincolor mt-20" id="submit" title="Make a Reservation" style="background-color: rgb(45 94 48);border-radius:25px">
                            
                            <input  name="submit"  type="submit" value="Track order" onclick="gethistory()" class="ttm-btn ttm-btn-size-md ttm-btn-shape-round ttm-btn-style-fill ttm-btn-color-skincolor mt-20" id="submit" title="Make a Reservation">

                                <br><br>

                                <table id="display" style="display:none" class="shop_table shop_table_responsive">
                                    <thead>
                                        <tr>
                                           
                                            <th class="product-price">Product name</th>
                                            <th class="product-quantity">Quantity</th>
                                            <th class="product-subtotal">Total</th>
                                            <th class="product-name">orderno</th>

                                        </tr>
                                    </thead>
                                    <tbody>
                                    
                                    <?php 
                                       $this->db->where('user_id',$this->session->userdata('userid'));
                                       $storedata=$this->db->get('store_cart')->result();
                                        foreach($storedata as $row) {

                                            $this->db->where('p_id',$row->p_id);
                                            $prd=$this->db->get('product')->row();


                                            
                                        ?>

                                    
                                        <tr class="cart_item"> 
                                                                               
                                      

                                            <td class="product-name" data-title="Product">
                                                <a href="product-details.html"><?php echo $prd->pname ?></a>
                                            </td>

                                            <td class="product-name" data-title="Product">
                                                <a href="product-details.html"><?php echo $row->qty ?></a>
                                            </td>

                                            <td class="product-name" data-title="Product">
                                                <a href="product-details.html">₹<?php echo $row->totalamt ?></a>
                                            </td>

                                            <td class="product-name" data-title="Product">
                                                <a href="product-details.html"><?php echo $row->order_no ?></a>
                                            </td>

                                           
                                        </tr>
                                       
                                        <?php
                                        
                                        }
                                        ?>

                                    </tbody>
                                </table>
                



            <div class="card" id="track">
            <div class="title">Purchase Reciept</div>
           
           <!--
            <div class="info">
                <div class="row">
                    <div class="col-7">
                        <span id="heading">Date</span><br>
                        <span id="details">10 October 2018</span>
                    </div>
                    <div class="col-5 pull-right">
                        <span id="heading">Order No.</span><br>
                        <span id="details">012j1gvs356c</span>
                    </div>
                </div>      
            </div>      
            <div class="pricing">
                <div class="row">
                    <div class="col-9">
                        <span id="name">BEATS Solo 3 Wireless Headphones</span>  
                    </div>
                    <div class="col-3">
                        <span id="price">&pound;299.99</span>
                    </div>
                </div>
                <div class="row">
                    <div class="col-9">
                        <span id="name">Shipping</span>
                    </div>
                    <div class="col-3">
                        <span id="price">&pound;33.00</span>
                    </div>
                </div>
            </div>
            <div class="total">
                <div class="row">
                    <div class="col-9"></div>
                    <div class="col-3"><big>&pound;262.99</big></div>
                </div>
            </div>
            <div class="tracking">
                <div class="title">Tracking Order</div>
            </div>
                                    -->                                
            <div class="progress-track">
               
                <input type="text" id="orderid" placeholder="Enter Order No">
                <input type="submit" onclick="getorderid()" class="ttm-btn ttm-btn-size-md ttm-btn-shape-round ttm-btn-style-fill ttm-btn-color-skincolor mt-20">                            
                
                <div id="p1" style="display:none">                        

                <ul id="progressbar">
                    <li class="step0 active " id="step1">Ordered</li>
                    <li class="step0 text-center" id="step2">Shipped</li>
                    <li class="step0 text-right" id="step3">On the way</li>
                    <li class="step0 text-right" id="step4">Delivered</li>
                </ul>
                
                </div>                        

                <div id="p2" style="display:none">
                <ul id="progressbar">
                    <li class="step0 active " id="step1">Ordered</li>
                    <li class="step0 active text-center" id="step2">Shipped</li>
                    <li class="step0  text-right" id="step3">On the way</li>
                    <li class="step0 text-right" id="step4">Delivered</li>
                </ul>
                </div>


                <div id="p3" style="display:none">
                <ul id="progressbar">
                    <li class="step0 active " id="step1">Ordered</li>
                    <li class="step0 active text-center" id="step2">Shipped</li>
                    <li class="step0 active text-right" id="step3">On the way</li>
                    <li class="step0 text-right" id="step4">Delivered</li>
                </ul>
                </div>


                <div id="p4" style="display:none">
                <ul id="progressbar">
                    <li class="step0 active " id="step1">Ordered</li>
                    <li class="step0 active text-center" id="step2">Shipped</li>
                    <li class="step0 active text-right" id="step3">On the way</li>
                    <li class="step0 active text-right" id="step4">Delivered</li>
                </ul>
                </div>
            
            
            </div>
            

         </div>
                        

                        
                    </div>
                </div>
            </div>
        </section>
        
        <script>
                function getorderid()
                {
                    orderid=$("#orderid").val()
                    $.ajax({
                            url:"<?php echo site_url() ?>/checkoutcontroller/getstatus/"+orderid,
                            method:"post",
                            success:function(res)
                            {
                                if(res=="pending")
                                {
                                    $("#p1").show()
                                    $("#p2").hide()
                                    $("#p3").hide()
                                    $("#p4").hide()
                                    
                                }
                                else if(res=="confirmed")
                                {
                                    $("#p1").hide()
                                    $("#p2").show()
                                    $("#p3").hide()
                                    $("#p4").hide()
                                    
                                }
                                else if(res=="dispatched")
                                {
                                    $("#p1").hide()
                                    $("#p2").hide()
                                    $("#p3").show()
                                    $("#p4").hide()
                                }
                                else if(res=="delivered")
                                {
                                    $("#p1").hide()
                                    $("#p2").hide()
                                    $("#p3").hide()
                                    $("#p4").show()
                                }
                            }
                    });
                }
                function getdata()
                {
                    $("#track").hide()
                    $("#display").show();
                }

                function gethistory()
                {
                    $("#track").show()
                    $("#display").hide();
                }
        </script>
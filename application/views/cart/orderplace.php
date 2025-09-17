<section class="error-404 ttm-bgimage-yes bg-img10 ttm-bg ttm-bgimage-yes">
            <div class="container">
                <div class="row">
                    <div class="col-md-18 text-center">
                        <div class="ttm-big-icon">
                            <i class="fa fa-thumbs-o-down"></i>
                        </div>
                        <header class="page-header"><h1 class="page-title">ORDER PLACE SUCCESSFULLY..</h1></header>
                        <div class="page-content">
                           
                        </div>
                            
                            <input name="submit"  type="submit" value="View history" onclick="getdata()" class="ttm-btn ttm-btn-size-md ttm-btn-shape-round ttm-btn-style-fill ttm-btn-color-skincolor mt-20" id="submit" title="Make a Reservation" style="background-color: rgb(45 94 48);border-radius:25px">
                            
                            <input style="display:none" name="submit"  type="submit" value="Track order" onclick="gethistory()" class="ttm-btn ttm-btn-size-md ttm-btn-shape-round ttm-btn-style-fill ttm-btn-color-skincolor mt-20" id="submit" title="Make a Reservation">

                                <br><br>

                                <table id="display" style="display:none" class="shop_table shop_table_responsive">
                                    <thead>
                                        <tr>
                                           
                                            <th class="product-name">user_name</th>
                                            <th class="product-price">Product name</th>
                                            <th class="product-quantity">Quantity</th>
                                            <th class="product-subtotal">Total</th>
                                            <th class="product-name">orderno</th>

                                        </tr>
                                    </thead>
                                    <tbody>
                                    
                                    <?php 
                                    foreach($storedata as $row)
                                    {
                                    ?>
                                        <tr class="cart_item">                                    
                                        <td class="product-name" data-title="Product">
                                                <a href="product-details.html">Cake Candles</a>
                                            </td>

                                            <td class="product-name" data-title="Product">
                                                <a href="product-details.html">Cake Candles</a>
                                            </td>

                                            <td class="product-name" data-title="Product">
                                                <a href="product-details.html">Cake Candles</a>
                                            </td>

                                            <td class="product-name" data-title="Product">
                                                <a href="product-details.html">Cake Candles</a>
                                            </td>

                                            <td class="product-name" data-title="Product">
                                                <a href="product-details.html">Cake Candles</a>
                                            </td>

                                           
                                        </tr>
                                       
                                        <?php
                                        
                                        }
                                        ?>

                                    </tbody>
                                </table>
                
                        

                        
                    </div>
                </div>
            </div>
        </section>
        
        <script>

                function getdata()
                {
                    $("#display").show();
                }
        </script>
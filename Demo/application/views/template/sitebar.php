<div id="controls">
            <aside id="leftmenu">
                <div id="leftmenu-wrap">
                    <div class="panel-group slim-scroll" role="tablist">
                        <div class="panel panel-default">
                            <div id="leftmenuNav" class="panel-collapse collapse in" role="tabpanel">
                                <div class="panel-body">
                                    <!--  NAVIGATION Content -->
                                    <ul id="navigation">
                                        <li class="active open">
                                            <a href="<?php echo site_url()?>/Logincontroller/deshboard/">
                                                <i class="fa fa-dashboard"></i>
                                                <span>Dashboard</span>
                                            </a>
                                        </li>
                                        <li>
                                            <a role="button" tabindex="0">
                                                <i class="fa  fa-navicon (alias)"></i>
                                                <span>Category</span>
                                            </a>
                                            <ul>                                              
                                                <li>
                                                    <a href="<?php echo site_url() ?>/showcontroller/addcategory">
                                                        <i class="fa  fa-caret-right"></i> Add Category</a>
                                                </li>
                                                <li>
                                                    <a href="<?php echo site_url() ?>/showcontroller/">
                                                        <i class="fa  fa-caret-right"></i>Show Category</a>
                                                </li>
                                            </ul>
                                        </li>
                                        <li>
                                            <a role="button" tabindex="0">
                                                <i class="fa fa-list"></i>
                                                <span>Sub-Category</span>
                                            </a>
                                            <ul>
                                                <li>
                                                    <a href="<?php echo site_url() ?>/showsubcategory_controller/addsub_cat">
                                                        <i class="fa fa-angle-right"></i>Add SubCategory </a>
                                                </li>
                                                <li>
                                                    <a href="<?php echo site_url() ?>/showsubcategory_controller">
                                                        <i class="fa fa-angle-right"></i>Show SubCategory</a>
                                                </li>                                                 
                                            </ul>
                                        </li>
                                        <li>
                                            <a role="button" tabindex="0">
                                                <i class="fa fa-home"></i>
                                                <span>Sub Category-Type</span>
                                            </a>
                                            <ul>
                                                <li>
                                                    <a href="<?php echo site_url()?>/subcategoryType_controller/addsubcattype">
                                                        <i class="fa fa-angle-right"></i>Add SubCategory-Type </a>
                                                </li>
                                                <li>
                                                    <a href="<?php echo site_url() ?>/subcategoryType_controller">
                                                        <i class="fa fa-angle-right"></i>Show SubCategory-Type</a>
                                                </li>
                                                
                                            </ul>
                                        </li>
                                        <li>
                                            <a role="button" tabindex="0">
                                                <i class="fa fa-delicious"></i>
                                                <span>Events</span>
                                            </a>
                                            <ul>
                                                <li>
                                                    <a href="<?php echo site_url()?>/eventcontroller/addevent/">
                                                        <i class="fa fa-angle-right"></i>Add Events</a>
                                                </li>
                                                <li>
                                                    <a href="<?php echo site_url() ?>/eventcontroller">
                                                        <i class="fa fa-angle-right"></i>Show Events                                                       
                                                    </a>
                                                </li>
                                            </ul>
                                        </li>
                                        <li>
                                            <a role="button" tabindex="0">
                                                <i class="fa fa-table"></i>
                                                <span>Events images</span>
                                            </a>
                                            <ul>
                                                <li>
                                                    <a href="<?php echo site_url()?>/eventimgcontroller/addeventimg/">
                                                        <i class="fa fa-angle-right"></i>Add Events-img</a>
                                                </li>
                                                <li>
                                                    <a href="<?php echo site_url() ?>/eventimgcontroller">
                                                        <i class="fa fa-angle-right"></i>Show Events-img</a>
                                                </li>
                                                
                                            </ul>
                                        </li>
                                        <li>
                                            <a role="button" tabindex="0">
                                                <i class="fa fa-map-o"></i>
                                                <span>Events reviews</span>
                                            </a>
                                            <ul>
                                                <li>
                                                    <a href="<?php echo site_url() ?>/eventreviewscontroller/">
                                                        <i class="fa fa-angle-right"></i>Show reviews</a>
                                                </li>
                                            </ul>
                                        </li>
                                        <li>
                                            <a role="button" tabindex="0">
                                                <i class="fa fa-lock"></i>
                                                <span>Event-booking</span>
                                            </a>
                                            <ul>
                                                <li>
                                                    <a href="<?php echo site_url() ?>/eventbookcontroller/">
                                                        <i class="fa fa-angle-right"></i>Show Event-booking</a>
                                                </li>
                                            </ul>
                                        </li>
                                        <li>
                                            <a role="button" tabindex="0">
                                                <i class="fa fa-desktop"></i>
                                                <span>Country</span>
                                            </a>
                                            <ul>
                                                <li>
                                                    <a href="<?php echo site_url()?>/countrycontroller/addcountry/">
                                                        <i class="fa fa-angle-right"></i>Add Country</a>
                                                </li>
                                                <li>
                                                    <a href="<?php echo site_url() ?>/countrycontroller">
                                                        <i class="fa fa-angle-right"></i>Show Country</a>
                                                </li>                                            
                                            </ul>
                                        </li>
                                        <li>
                                            <a role="button" tabindex="0">
                                                <i class="fa fa-desktop"></i>
                                                <span>State</span>
                                            </a>
                                            <ul>
                                                <li>
                                                    <a href="<?php echo site_url()?>/statecontroller/addstate/">
                                                        <i class="fa fa-angle-right"></i>Add State</a>
                                                </li>
                                                <li>
                                                    <a href="<?php echo site_url() ?>/statecontroller">
                                                        <i class="fa fa-angle-right"></i>Show State</a>
                                                </li>                                            
                                            </ul>
                                        </li>
                                        <li>
                                            <a role="button" tabindex="0">
                                                <i class="fa fa-desktop"></i>
                                                <span>City</span>
                                            </a>
                                            <ul>
                                                <li>
                                                    <a href="<?php echo site_url() ?>/citycontroller/addcity">
                                                        <i class="fa fa-angle-right"></i>Add City</a>
                                                </li>
                                                <li>
                                                    <a href="<?php echo site_url() ?>/citycontroller">
                                                        <i class="fa fa-angle-right"></i>Show City</a>
                                                </li>                                            
                                            </ul>
                                        </li>
                                        <li>
                                            <a role="button" tabindex="0">
                                                <i class="fa fa-desktop"></i>
                                                <span>Shop-Category</span>
                                            </a>
                                            <ul>
                                                <li>
                                                    <a href="<?php echo site_url()?>/shopcategorycontroller/addshopcat">
                                                        <i class="fa fa-angle-right"></i>Add Shop-Category</a>
                                                </li>
                                                <li>
                                                    <a href="<?php echo site_url() ?>/shopcategorycontroller">
                                                        <i class="fa fa-angle-right"></i>Show Shop-Category</a>
                                                </li>                                            
                                            </ul>
                                        </li>
                                        <li>
                                            <a role="button" tabindex="0">
                                                <i class="fa fa-desktop"></i>
                                                <span>Shop-SubCategory</span>
                                            </a>
                                            <ul>
                                                <li>
                                                    <a href="<?php echo site_url()?>/shopsubcategorycontroller/addshopsubcat/">
                                                        <i class="fa fa-angle-right"></i>Add Shop-SubCategory</a>
                                                </li>
                                                <li>
                                                    <a href="<?php echo site_url() ?>/shopsubcategorycontroller">
                                                        <i class="fa fa-angle-right"></i>Show Shop-SubCategory</a>
                                                </li>                                            
                                            </ul>
                                        </li>
                                        <li>
                                            <a role="button" tabindex="0">
                                                <i class="fa fa-desktop"></i>
                                                <span>Product</span>
                                            </a>
                                            <ul>
                                                <li>
                                                    <a href="<?php echo site_url()?>/productcontroller/addpro/">
                                                        <i class="fa fa-angle-right"></i>Add Product</a>
                                                </li>
                                                <li>
                                                    <a href="<?php echo site_url() ?>/productcontroller">
                                                        <i class="fa fa-angle-right"></i>Show Product</a>
                                                </li>                                            
                                            </ul>
                                        </li>
                                        <li>
                                            <a role="button" tabindex="0">
                                                <i class="fa fa-desktop"></i>
                                                <span>Add to cart</span>
                                            </a>
                                            <ul> 
                                                <li>
                                                    <a href="<?php echo site_url() ?>/addtocartcontroller">
                                                        <i class="fa fa-angle-right"></i>Show Add-to-cart</a>
                                                </li>                                            
                                            </ul>
                                        </li>
                                        <li>
                                            <a role="button" tabindex="0">
                                                <i class="fa fa-desktop"></i>
                                                <span>Whislist</span>
                                            </a>
                                            <ul>
                                                <li>
                                                    <a href="<?php echo site_url() ?>/whislistcontroller">
                                                        <i class="fa fa-angle-right"></i>Show Whislist</a>
                                                </li>                                            
                                            </ul>
                                        </li>
                                        <li>
                                            <a role="button" tabindex="0">
                                                <i class="fa fa-users"></i>
                                                <span>Users</span>
                                            </a>
                                            <ul>
                                                <li>
                                                    <a href="<?php echo site_url()?>/userscontroller/addusers/">
                                                        <i class="fa fa-angle-right"></i>Add Users</a>
                                                </li>
                                                <li>
                                                    <a href="<?php echo site_url() ?>/userscontroller">
                                                        <i class="fa fa-angle-right"></i>Show Users</a>
                                                </li>                                            
                                            </ul>
                                        </li>
                                        <li>
                                            <a role="button" tabindex="0">
                                                <i class="fa fa-desktop"></i>
                                                <span>Orders</span>
                                            </a>
                                            <ul>
                                                <li>
                                                    <a href="<?php echo site_url()?>/orderscontroller/addorder/">
                                                        <i class="fa fa-angle-right"></i>Add Orders</a>
                                                </li>
                                                <li>
                                                    <a href="<?php echo site_url() ?>/orderscontroller">
                                                        <i class="fa fa-angle-right"></i>Show Orders</a>
                                                </li>                                            
                                            </ul>
                                        </li>
                                        <li>    
                                            <a role="button" tabindex="0">
                                                <i class="fa fa-desktop"></i>
                                                <span>Store-Cart</span>
                                            </a>
                                            <ul>
                                                <!-- <li>
                                                    <a href="<?php echo site_url()?>/storecartcontroller/addstorecart/">
                                                        <i class="fa fa-angle-right"></i>Add Store-Cart</a>
                                                </li> -->
                                                <li>
                                                    <a href="<?php echo site_url() ?>/storecartcontroller">
                                                        <i class="fa fa-angle-right"></i>Show Store-Cart</a>
                                                </li>                                            
                                            </ul>
                                        </li>
                                        <li>
                                            <a role="button" tabindex="0">
                                                <i class="fa fa-desktop"></i>
                                                <span>Services</span>
                                            </a>
                                            <ul>
                                                <li>
                                                    <a href="<?php echo site_url()?>/servicescontroller/addservice/">
                                                        <i class="fa fa-angle-right"></i>Add Services</a>
                                                </li>
                                                <li>
                                                    <a href="<?php echo site_url() ?>/servicescontroller">
                                                        <i class="fa fa-angle-right"></i>Show Services</a>
                                                </li>                                            
                                            </ul>
                                        </li>
                                        <li>
                                            <a role="button" tabindex="0">
                                                <i class="fa fa-desktop"></i>
                                                <span>Stories</span>
                                            </a>
                                            <ul>
                                                <li>
                                                    <a href="<?php echo site_url()?>/storiescontroller/addstories/">
                                                        <i class="fa fa-angle-right"></i>Add Stories</a>
                                                </li>
                                                <li>
                                                    <a href="<?php echo site_url()?>/storiescontroller">
                                                        <i class="fa fa-angle-right"></i>Show Stories</a>
                                                </li>                                            
                                            </ul>
                                        </li>
                                    
                
                    
                           
                       
                        </div>
                    </div>
                </div>
            </aside>
        </div>
 <!-- CONTENT -->
 <section id="content">
            <div class="page dashboard-page">
                <!-- bradcome -->
                <div class="b-b mb-20">
                    <div class="row">
                        <div class="col-sm-6 col-xs-12">
                            <h1 class="h3 m-0">Dashboard</h1>
                            <small class="text-muted">Welcome to Admin panel</small>
                        </div>
                    </div>
                </div>
                <div class="row clearfix">
                    <div class="col-lg-3 col-sm-6 col-md-6 col-xs-12">
                        <div class="boxs top_report_chart l-blue">
                            <div class="boxs-body">
                                <h3 class="mt-0"><a href="<?php echo site_url() ?>/showcontroller/">Category</a></h3>
                                <p> Total records : <?php echo count($this->db->get('category')->result());?></p>
                            </div>  
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6 col-md-6 col-xs-12">
                        <div class="boxs top_report_chart l-parpl">
                            <div class="boxs-body">
                                <h3 class="mt-0"><a href="<?php echo site_url() ?>/showsubcategory_controller/">Subcategory</a></h3>
                                <p>Total records : <?php echo count($this->db->get('subcategory')->result());?></p>
                            </div>                           
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6 col-md-6 col-xs-12">
                        <div class="boxs top_report_chart l-seagreen">
                            <div class="boxs-body">
                                <h3 class="mt-0"><a href="<?php echo site_url() ?>/subcategoryType_controller/">Subcategory-Type</a></h3>
                                <p>Total records : <?php echo count($this->db->get('subcat_type')->result());?></p>
                            </div>                     
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6 col-md-6 col-xs-12">
                        <div class="boxs top_report_chart l-amber">
                            <div class="boxs-body">
                                <h3 class="mt-0"><a href="<?php echo site_url() ?>/eventcontroller/">Events</a></h3>
                                <p>Total records : <?php echo count($this->db->get('events')->result());?></p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row clearfix">
                    <div class="col-lg-3 col-sm-6 col-md-6 col-xs-12">
                        <div class="boxs top_report_chart l-blue">
                            <div class="boxs-body">
                                <h3 class="mt-0"><a href="<?php echo site_url() ?>/eventimgcontroller/">Event-images</a></h3>
                                <p> Total records : <?php echo count($this->db->get('eventimages')->result());?></p>
                            </div>  
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6 col-md-6 col-xs-12">
                        <div class="boxs top_report_chart l-parpl">
                            <div class="boxs-body">
                                <h3 class="mt-0"><a href="<?php echo site_url() ?>/eventreviewscontroller/">Event-reviews</a></h3>
                                <p>Total records : <?php echo count($this->db->get('event_reviewes')->result());?></p>
                            </div>                           
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6 col-md-6 col-xs-12">
                        <div class="boxs top_report_chart l-seagreen">
                            <div class="boxs-body">
                                <h3 class="mt-0"><a href="<?php echo site_url() ?>/eventbookcontroller/">Event-book</a></h3>
                                <p>Total records : <?php echo count($this->db->get('eventbooknow')->result());?></p>
                            </div>                     
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6 col-md-6 col-xs-12">
                        <div class="boxs top_report_chart l-amber">
                            <div class="boxs-body">
                                <h3 class="mt-0"><a href="<?php echo site_url() ?>/countrycontroller/">Country</a></h3>
                                <p>Total records : <?php echo count($this->db->get('country')->result());?></p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row clearfix">
                    <div class="col-lg-3 col-sm-6 col-md-6 col-xs-12">
                        <div class="boxs top_report_chart l-blue">
                            <div class="boxs-body">
                                <h3 class="mt-0"><a href="<?php echo site_url() ?>/statecontroller/">State</a></h3>
                                <p> Total records : <?php echo count($this->db->get('state')->result());?></p>
                            </div>  
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6 col-md-6 col-xs-12">
                        <div class="boxs top_report_chart l-parpl">
                            <div class="boxs-body">
                                <h3 class="mt-0"><a href="<?php echo site_url() ?>/citycontroller/">City</a></h3>
                                <p>Total records : <?php echo count($this->db->get('city')->result());?></p>
                            </div>                           
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6 col-md-6 col-xs-12">
                        <div class="boxs top_report_chart l-seagreen">
                            <div class="boxs-body">
                                <h3 class="mt-0"><a href="<?php echo site_url() ?>/shopcategorycontroller/">Shop-category</a></h3>
                                <p>Total records : <?php echo count($this->db->get('shop_category')->result());?></p>
                            </div>                     
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6 col-md-6 col-xs-12">
                        <div class="boxs top_report_chart l-amber">
                            <div class="boxs-body">
                                <h3 class="mt-0"><a href="<?php echo site_url() ?>/shopsubcategorycontroller/">Shop-Subcategory</a></h3>
                                <p>Total records : <?php echo count($this->db->get('shop_subcategory')->result());?></p>
                            </div>
                        </div>
                    </div>
                </div>
               
               

                <div class="row clearfix">
                    <div class="col-lg-3 col-sm-6 col-md-6 col-xs-12">
                        <div class="boxs top_report_chart l-blue">
                            <div class="boxs-body">
                                <h3 class="mt-0"><a href="<?php echo site_url() ?>/productcontroller/">Product</a></h3>
                                <p> Total records : <?php echo count($this->db->get('product')->result());?></p>
                            </div>  
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6 col-md-6 col-xs-12">
                        <div class="boxs top_report_chart l-parpl">
                            <div class="boxs-body">
                                <h3 class="mt-0"><a href="<?php echo site_url() ?>/addtocartcontroller/">Add-To-Cart</a></h3>
                                <p>Total records : <?php echo count($this->db->get('addtocart')->result());?></p>
                            </div>                           
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6 col-md-6 col-xs-12">
                        <div class="boxs top_report_chart l-seagreen">
                            <div class="boxs-body">
                                <h3 class="mt-0"><a href="<?php echo site_url() ?>/whislistcontroller/">wishlist</a></h3>
                                <p>Total records : <?php echo count($this->db->get('wishlist')->result());?></p>
                            </div>                     
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6 col-md-6 col-xs-12">
                        <div class="boxs top_report_chart l-amber">
                            <div class="boxs-body">
                                <h3 class="mt-0"><a href="<?php echo site_url() ?>/userscontroller/">Users</a></h3>
                                <p>Total records : <?php echo count($this->db->get('user')->result());?></p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row clearfix">
                    <div class="col-lg-3 col-sm-6 col-md-6 col-xs-12">
                        <div class="boxs top_report_chart l-blue">
                            <div class="boxs-body">
                                <h3 class="mt-0"><a href="<?php echo site_url() ?>/orderscontroller/">Orders</a></h3>
                                <p> Total records : <?php echo count($this->db->get('order')->result());?></p>
                            </div>  
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6 col-md-6 col-xs-12">
                        <div class="boxs top_report_chart l-parpl">
                            <div class="boxs-body">
                                <h3 class="mt-0"><a href="<?php echo site_url() ?>/storecartcontroller/">Store-Cart</a></h3>
                                <p>Total records : <?php echo count($this->db->get('store_cart')->result());?></p>
                            </div>                           
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6 col-md-6 col-xs-12">
                        <div class="boxs top_report_chart l-seagreen">
                            <div class="boxs-body">
                                <h3 class="mt-0"><a href="<?php echo site_url() ?>/servicescontroller/">Services</a></h3>
                                <p>Total records : <?php echo count($this->db->get('services')->result());?></p>
                            </div>                     
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6 col-md-6 col-xs-12">
                        <div class="boxs top_report_chart l-amber">
                            <div class="boxs-body">
                                <h3 class="mt-0"><a href="<?php echo site_url() ?>/storiescontroller/">Stories</a></h3>
                                <p>Total records : <?php echo count($this->db->get('stories')->result());?></p>
                            </div>
                        </div>
                    </div>
                </div>
                
            </div>
        </section>
    </div>
    <!-- Vendor JavaScripts -->
    <script src="<?php echo base_url()?>assets/bundles/libscripts.bundle.js"></script>
    <script src="<?php echo base_url()?>assets/bundles/vendorscripts.bundle.js"></script>

    <!--/ vendor javascripts -->
    <script src="<?php echo base_url()?>assets/bundles/flotscripts.bundle.js"></script>    
    <script src="<?php echo base_url()?>assets/bundles/d3cripts.bundle.js"></script>
    <script src="<?php echo base_url()?>assets/bundles/sparkline.bundle.js"></script>
    <script src="<?php echo base_url()?>assets/bundles/raphael.bundle.js"></script>
    <script src="<?php echo base_url()?>assets/bundles/morris.bundle.js"></script>
    <script src="<?php echo base_url()?>assets/bundles/loadercripts.bundle.js"></script>

    <!-- page Js -->
    <script src="<?php echo base_url()?>assets/bundles/mainscripts.bundle.js"></script>
    <script src="<?php echo base_url()?>assets/js/page/index.js"></script>     
</body>

<!-- Mirrored from thememakker.com/templates/falcon/html/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Mon, 30 Dec 2019 06:44:03 GMT -->
</html>
<!DOCTYPE html>
<html lang="en">

<!-- Mirrored from themetechmount.com/html/planwey/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Tue, 09 Jan 2024 06:11:44 GMT -->
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="keywords" content="HTML5 Template" />
<meta name="keywords" content= "Planwey - Event Planner & Celebrations Management HTML Template, Presentup - Event Planner & Celebrations Management WordPress Theme, themes & template, html5 template, WordPress theme, unlimited colors available, ui/ux, ui/ux design, best html template, html template, html, JavaScript, best css theme,css3, elementor theme, latest premium themes 2023, latest premium templates 2023, Preyan Technosys Pvt.Ltd, cymol themes, themetech mount, Web 3.0, multi-theme, website theme and template, woocommerce, bootstrap template, web templates, responsive theme, services, web design and development, business, anniversary, birthday, conference, decorator, engagement, event agency, event management, event planner, exhibition, expo, festival, seminar, services, speakers, wedding planner, management business">
<meta name="description" content="Planwey &#8211; Event planner &amp; celebration html Template" />
<meta name="author" content="https://www.themetechmount.com/" />
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Planwey &#8211; Event planner &amp; celebration html Template</title>

<!-- favicon icon -->
<link rel="shortcut icon" href="<?php echo base_url() ?>images/favicon.png" media="all"/>

<!--header css-->

<link rel="stylesheet" type="text/css" href="<?php echo base_url() ?>css/header.css" media="all"/>


<!-- bootstrap -->
<link rel="stylesheet" type="text/css" href="<?php echo base_url() ?>css/bootstrap.min.css" media="all"/>

<!-- animate -->
<link rel="stylesheet" type="text/css" href="<?php echo base_url() ?>css/animate.css" media="all" />

<!-- owl-carousel -->
<link rel="stylesheet" type="text/css" href="<?php echo base_url() ?>css/owl.carousel.css" media="all" />

<!-- fontawesome -->
<link rel="stylesheet" type="text/css" href="<?php echo base_url() ?>css/font-awesome.css" media="all"/>

<!-- themify -->
<link rel="stylesheet" type="text/css" href="<?php echo base_url() ?>css/themify-icons.css" media="all"/>

<!-- flaticon -->
<link rel="stylesheet" type="text/css" href="<?php echo base_url() ?>css/flaticon.css" media="all"/>

<!-- REVOLUTION LAYERS STYLES -->

    <link rel="stylesheet" type="text/css" href="<?php echo base_url() ?>revolution/css/layers.css" media="all"/>

    <link rel="stylesheet" type="text/css" href="<?php echo base_url() ?>revolution/css/settings.css" media="all"/>

<!-- prettyphoto -->
<link rel="stylesheet" type="text/css" href="<?php echo base_url() ?>css/prettyPhoto.css" media="all"/>

<!-- shortcodes -->
<link rel="stylesheet" type="text/css" href="<?php echo base_url() ?>css/shortcodes.css" media="all"/>

<!-- main -->
<link rel="stylesheet" type="text/css" href="<?php echo base_url() ?>css/main.css" media="all"/>

<!-- responsive -->
<link rel="stylesheet" type="text/css" href="<?php echo base_url() ?>css/responsive.css" media="all"/>

</head>

<body>

    <!--page start-->
    <div class="page">

        <!-- preloader start -->
        <div id="preloader">
          <div id="status">&nbsp;</div>
        </div>
        <!-- preloader end -->

        <!--header start-->
        <header id="masthead" class="header ttm-header-style-classic-overlay">
            <!-- ttm-header-wrap -->
            <div class="ttm-header-wrap">
                <!-- ttm-stickable-header-w -->
                <div id="ttm-stickable-header-w" class="ttm-stickable-header-w clearfix">
                    <div  id="site-header-menu" class="site-header-menu">
                        <div class="site-header-menu-inner ttm-stickable-header">
                            <div  class="container">
                                <!-- site-branding -->
                                <div  class="site-branding">
                                    <a style="margin-left:-150px;color:#000" class="home-link" href="<?php echo site_url() ?>/homecontroller" title="Planwey" rel="home">
                                        <img id="logo-img" class="img-center" src="<?php echo base_url() ?>images/logo-img.png" alt="logo-img">
                                    </a>
                                </div><!-- site-branding end -->
                                <!-- header-icins -->
                                
                                <div class="ttm-header-icons">
                                <div class="ttm-header-icon ttm-header-search-link">
                                        <a href="#" class="open"><i class="ti ti-search"></i></a>
                                        <div class="ttm-search-overlay">
                                            <div class="container">
                                                <div class="row">
                                                    <form method="post" class="ttm-site-searchform" action="<?php echo site_url() ?>/homecontroller/searchlist/">
                                                        <div class="w-search-form-h">
                                                            <div class="w-search-form-row">
                                                                <div class="w-search-input">
                                                                    <input type="search" class="field searchform-s" name="s" placeholder="Type Word Then Enter...">
                                                                    <button type="submit">
                                                                        <i class="ti ti-search"></i>
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </form>
                                                    <div class="ttm-search-close"><i class="fa fa-close"></i></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <?php if($this->session->userdata('userid')!=""){?>

                                    <span class="ttm-header-icon ttm-header-cart-link">
                                        <a href="<?php echo site_url() ?>/homecontroller/cart/"><i class="fa fa-shopping-cart"></i>
                                        <?php
                                         $this->db->where('user_id',$this->session->userdata('userid'));
                                         $cart=$this->db->get('addtocart')->result();
                                 
                                        ?>
                                        <span class="number-cart"><?php echo count($cart) ?></span>
                                        </a>
                                    </span>
                                   
                                    <div class="ttm-header-icons">
                                    <span class="ttm-header-icon ttm-header-cart-link">
                                        <a href="<?php echo site_url() ?>/homecontroller/wishlist/"><i class="fa fa-heart" aria-hidden="true"></i>
                                        </a>
                                    </span>
                                
                                    </div>
                                <?php }?>
                                </div><!-- header-icons end -->
                                <!--site-navigation -->
                                <div id="site-navigation" class="site-navigation">
                                    <div class="ttm-menu-toggle">
                                        <input type="checkbox" id="menu-toggle-form" />
                                        <label for="menu-toggle-form" class="ttm-menu-toggle-block">
                                            <span class="toggle-block toggle-blocks-1"></span>
                                            <span class="toggle-block toggle-blocks-2"></span>
                                            <span class="toggle-block toggle-blocks-3"></span>
                                        </label>
                                    </div>
                                    <nav id="menu" class="menu">
                                        <ul  class="dropdown">

                                            
                                            
                                            <?php
                                            $this->db->where('cat_status','unblock');
                                            $cat= $this->db->get('category')->result();
                                            foreach($cat as $catrow)
                                            {
                                                $this->db->where('cat_id',$catrow->cat_id);
                                                $subcat=$this->db->get('subcategory')->result();

                                                
                                            
                                            ?>
                                                
                                                    <li tyle="color:#000" class="active"><a href="<?php echo base_url() ?>"><?php echo $catrow->cat_name ?> </a>
                                                   
                                                        <ul>
                                                            <?php

                                                            foreach($subcat as $subcatrow)
                                                            {
                                                                $this->db->where('subcat_id',$subcatrow->subcat_id);
                                                                $subcatrow2=$this->db->get('subcat_type')->result();
                                                            
                                                            ?>
                                                            <li><a href="<?php echo base_url() ?>#"><?php echo $subcatrow->subcat_name ?></a>
                                                            
                                                           <ul>
                                                           
                                                           <?php
                                                           
                                                           foreach($subcatrow2 as $subcattyperow)
                                                           {

                                                                if($catrow->cat_name=="Gallery")
                                                                {   
                                                           ?>
                                                            <li><a  href="<?php echo site_url() ?>/homecontroller/eventlistblog/<?php echo $subcattyperow->subcattype_name ?>"><?php echo $subcattyperow->subcattype_name ?></a></li>
                                                          <?php
                                                                }
                                                                else if($catrow->cat_name=="EInvites")
                                                                {
                                                            ?>
                                                            <li><a  href="<?php echo site_url() ?>/homecontroller/eventlistEinvites/<?php echo $subcattyperow->subcattype_name ?>"><?php echo $subcattyperow->subcattype_name ?></a></li>
                                                            
                                                            <?php
                                                                }
                                                                else
                                                                {
                                                            ?>
                                                              <li><a  href="<?php echo site_url() ?>/homecontroller/eventlist/<?php echo $subcattyperow->subcattype_id ?>"><?php echo $subcattyperow->subcattype_name ?></a></li>
                                                            <?php
                                                                }
                                                           }
                                                          ?>
                                                        
                                                        </ul>
                                                        </li>
                                                        <?php 
                                                        }
                                                        ?>
                                                        </ul>
                                                    </li>
                                                    
                                            </li>
                                            <?php
                                            }
                                            ?>
                                             <li class="active"> <a href="#">Shop</a>
                                                <ul>
                                                <?php
                                                    $this->db->where('scat_status','unblock');
                                                    $shopcat=$this->db->get('shop_category')->result();
                                                    foreach($shopcat as $shoprow)
                                                    {
                                                ?>
                                                
                                                <li class="active"><a href="#"><?php echo $shoprow->scat_name ?></a>
                                                        <ul>
                                                            <?php
                                                            $this->db->where('ssubcat_status','unblock');
                                                            $this->db->where('scat_id',$shoprow->scat_id);
                                                            
                                                            $shopcattype=$this->db->get('shop_subcategory')->result();
                                                            foreach($shopcattype as $shoprowtype)
                                                            {
                                                
                                                            ?>

                                                            <li><a href="<?php echo site_url() ?>/homecontroller/shoplist/<?php echo $shoprowtype->ssubcat_id ?>">
                                                                <?php echo $shoprowtype->ssubcat_name ?></a></li>
                                                            <?php
                                                            }  
                                                            ?>
                                                        </ul>
                                                    </li>
                                                <?php
                                                    }
                                                ?>
                                                
                                                
                                                </ul>
                                            </li>
                                           
                                              <?php
                                              if($this->session->userdata('userid')!="")
                                               {         
                                              ?>
                                            <li class="active"><a href="#">Welcome</a>
                                                <ul>
                                                    <li><a href="blog.html"> 
                                                        <?php
                                                        echo $this->session->userdata('userlogin')
                                                        ?>
                                                    </a></li>
                                                    <li><a href="<?php echo site_url() ?>/logincontroller/logout">Logout</a></li>
                                                
                                                </ul>
                                            </li>
                                             <?php
                                               }
                                               else
                                               {
                                             ?>
                                            <li>
                                                        <a href="<?php echo site_url() ?>/logincontroller/">Login</a>
                                           </li>
                                           <?php
                                               }  
                                           ?>
                                           
                                           



                                        </ul>  
                                    </nav>
                                </div><!-- site-navigation end-->
                            </div>
                        </div>
                        
                    </div>
                </div>
            </div>
            <!--ttm-header-wrap end -->
            <!--rev-slider -->
            
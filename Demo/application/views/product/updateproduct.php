<!-- CONTENT -->
<section id="content">
			<div class="page page-forms-validate">
				<!-- bradcome -->
				<div class="bg-light lter b-b wrapper-md mb-10">
					<div class="row">
						<div class="col-sm-6 col-xs-12">
							<h1 class="h3 m-0">Validation Form</h1>
							<small class="text-muted">Welcome to Falcon application</small>
						</div>
					</div>
				</div>
				
				<div class="row">
					<div class="col-md-12">
						<section class="boxs">
							<div class="boxs-header">
								<h3 class="custom-font hb-blush">
									<strong>Type</strong> Validations</h3>
							</div>

							<div class="boxs-body">
								<form action="<?php echo site_url() ?>/productcontroller/update/<?php echo $edit->p_id ?>"  enctype="multipart/form-data" method="post" class="form-horizontal" >
									<div class="form-group">
										<label class="col-sm-3 control-label">Enter Shop-category</label>
										<div class="col-sm-9">
                                        <select class="form-control" name="shopsub" id="" onchange="getshopcat(this.value)">
                                                <option value="">Select Shop-Subcategory</option>
                                                <?php
                                                    foreach($data1 as $row)
                                                    {
                                                        if($edit->scat_id==$row->scat_id)
                                                        {
                                                            ?>
                                                            <option selected value="<?php echo $row->scat_id?>"><?php echo $row->scat_name ?></option>
                                                            <?php
                                                        }
                                                        else
                                                        {
                                                            ?>
                                                            <option value="<?php echo $row->scat_id?>"><?php echo $row->scat_name ?></option>
                                                            <?php
                                                ?>
                                                    
                                                <?php
                                                    }
                                                }
                                                ?>
                                            </select>
										</div>
									</div>


									<hr class="line-dashed full-witdh-line" />
									<div class="form-group">
										<label class="col-sm-3 control-label">Enter Shop-Subcategory</label>
										<div class="col-sm-9">
											<select class="form-control" name="shopsubcat" id="shopsubcat" onchange="getshopsubcat(this.value)">
                                                <option value="">Select Shop-Subcategory</option>
                                                <?php
                                                    foreach($data2 as $row)
                                                    {
                                                        if($edit->ssubcat_id==$row->ssubcat_id)
                                                        {
                                                            ?>
                                                            <option selected value="<?php echo $row->ssubcat_id?>"><?php echo $row->ssubcat_name ?></option>
                                                            <?php
                                                        }
                                                        else
                                                        {
                                                            ?>
                                                            <option value="<?php echo $row->ssubcat_id?>"><?php echo $row->ssubcat_name ?></option>
                                                            <?php
                                                        
                                                ?>
                                                    
                                                <?php
                                                    }
                                                }
                                                ?>
                                            </select>
										</div>
									</div>


									<hr class="line-dashed full-witdh-line" />
									<div class="form-group">
										<label class="col-sm-3 control-label">Product-name</label>
										<div class="col-sm-9">
											<input type="text" value="<?php echo $edit->pname ?>" name="pname" class="form-control" placeholder="Enter Product" required>
										</div>
									</div>


									<hr class="line-dashed full-witdh-line" />
									<div class="form-group">
										<label class="col-sm-3 control-label">Product-price</label>
										<div class="col-sm-9">
											<input type="text" value="<?php echo $edit->pprice ?>" name="pprice" class="form-control" placeholder="Enter Product-price"  required>
										</div>
									</div>


									<hr class="line-dashed full-witdh-line" />
									<div class="form-group">
										<label class="col-sm-3 control-label">Product-description</label>
										<div class="col-sm-9">
											<input type="text" value="<?php echo $edit->pdescription ?>" name="pdesc" class="form-control" placeholder="Enter Product-description"  required>
										</div>
									</div>


									<hr class="line-dashed full-witdh-line" />
									<div class="form-group">
										<label class="col-sm-3 control-label">Productimg-1</label>
										<div class="col-sm-9">
										<span class="btn btn-raised btn-success fileinput-button ">
											<i class="glyphicon glyphicon-plus"></i>
											<span>Add Files...</span>
											<input type="file" name="pimg1" multiple>
										</span>
										</div>
									</div>


									<hr class="line-dashed full-witdh-line" />
									<div class="form-group">
										<label class="col-sm-3 control-label">Productimg-2</label>
										<div class="col-sm-9">
										<span class="btn btn-raised btn-success fileinput-button ">
											<i class="glyphicon glyphicon-plus"></i>
											<span>Add Files...</span>
											<input type="file"  name="pimg2" multiple>
										</span>
										</div>
									</div>


									<hr class="line-dashed full-witdh-line" />
									<div class="form-group">
										<label class="col-sm-3 control-label">Productimg-3</label>
										<div class="col-sm-9">
										<span class="btn btn-raised btn-success fileinput-button ">
											<i class="glyphicon glyphicon-plus"></i>
											<span>Add Files...</span>
											<input type="file"   name="pimg3" multiple>
										</span>	
										</div>
									</div>


									<hr class="line-dashed full-witdh-line" />
									<div class="form-group">
										<label class="col-sm-3 control-label">Color</label>
										<div class="col-sm-9">
											<div class="row">
												<div class="col-md-6">
													<input type="text" value="<?php echo $edit->color ?>" name="color" class="form-control" placeholder="Enter color" required>
												</div>
											</div>
										</div>
									</div>


                                    <hr class="line-dashed full-witdh-line" />
									<div class="form-group">
										<label class="col-sm-3 control-label">Size</label>
										<div class="col-sm-9">
											<input type="text" value="<?php echo $edit->size ?>" name="size" class="form-control" placeholder="Enter Size" required>
										</div>
									</div>
							</div>

							<div class="boxs-footer text-center bg-tr-black lter dvd dvd-top">
								<button type="submit" class="btn btn-raised btn-success" id="form4Submit">update</button>
							</div>
						</section>
                        </form>
					</div>
				</div>
			</div>
		</section>
		<!--/ CONTENT -->
	</div>
	<!--/ Application Content -->

	<script>
        function getshopcat(id)
        {
            $.ajax({
			url:"<?php echo site_url()?>/productcontroller/getshopcat/"+id,
			method:"post",
            function:success(res)
            {
                $('#shopsubcat').html("<option>Select Shopsubcategory</option>")
                $('#shopsubcat').append(res);
            }
		});
        } 
	</script>

	<!-- Vendor JavaScripts -->
	<script src="<?php echo base_url() ?>assets/bundles/libscripts.bundle.js"></script>
	<script src="<?php echo base_url() ?>assets/bundles/vendorscripts.bundle.js"></script>

	<script src="<?php echo base_url() ?>assets/js/vendor/parsley/parsley.min.js"></script>
	<!--/ vendor javascripts -->

	<!-- Custom JavaScripts  -->
	<script src="<?php echo base_url() ?>assets/bundles/mainscripts.bundle.js"></script> <!-- Custom Js --> 
	<!--/ custom javascripts -->

	<!-- Page Specific Scripts  -->
	<script >
		$(window).load(function () {
			$('#form1').parsley().subscribe('parsley:field:validate', function () {
				if ($('#form1').parsley().isValid()) {
					$('#form1Submit').prop('disabled', false);
				} else {
					$('#form1Submit').prop('disabled', true);
				}
			});

			$('#form1Submit').on('click', function () {
				$('#form1').submit();
			});

			$('#form2Submit').on('click', function () {
				$('#form2').submit();
			});

			$('#form3Submit').on('click', function () {
				$('#form3').submit();
			});

			$('#form4Submit').on('click', function () {
				$('#form4').submit();
			});
		});
	</script>
	<!--/ Page Specific Scripts -->
</body>

<!-- Mirrored from thememakker.com/templates/falcon/html/form-validate.html by HTTrack Website Copier/3.x [XR&CO'2014], Mon, 30 Dec 2019 06:44:26 GMT -->
</html>
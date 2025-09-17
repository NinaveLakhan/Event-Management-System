		<!-- CONTENT -->
		<section id="content">
			<div class="page page-forms-validate">
				
				<div class="row">
					<div class="col-md-12">
						<section class="boxs">
							<div class="boxs-header">
							<h2 class="custom-font hb-cyan">
									<style>
										strong:hover {
											color: red;
											transition: color 1.0s;
										}
									</style>
									<strong>Edit Sub-Category</h2> </strong>
							</div>
							<div class="boxs-body">
								<form action="<?php echo site_url()?>/subcategoryType_controller/update/<?php echo $edit->subcattype_id ?>" method="post">
									<div class="form-group">
										<label class="col-sm-3 control-label">Category</label>
										<div class="col-sm-9">
										<select name="catname" id=""class="form-control">
                                            <option value="">Select Category</option>
                                            <?php
                                            foreach($cat as $rowsubcat)
                                            {
												if($edit->cat_id==$rowsubcat->cat_id)
                                                {
													?>
                                                <option value="<?php echo $rowsubcat->cat_id ?>" selected><?php echo $rowsubcat->cat_name?></option>

													<?php
												}
                                                else
                                                {
												?>
                                                <option value="<?php echo $rowsubcat->cat_id ?>"><?php echo $rowsubcat->cat_name?></option>
                                           
                                            <?php
                                            }
                                        }
                                            ?>
                                        </select>
										</div>
									</div>

                                    <div class="form-group">
										<label class="col-sm-3 control-label">Sub Category</label>
										<div class="col-sm-9">
										<select name="subcat" id=""class="form-control">
                                            <option value="">Select Sub-Category</option>
                                            <?php
                                            foreach($subcat as $rowsubcat)
                                            {
												if($edit->subcat_id==$rowsubcat->subcat_id)
                                                {
													?>
                                                <option value="<?php echo $rowsubcat->subcat_id ?>" selected><?php echo $rowsubcat->subcat_name?></option>

													<?php
												}
                                                else
                                                {

                                                
												?>
                                                <option value="<?php echo $rowsubcat->subcat_id ?>"><?php echo $rowsubcat->subcat_name?></option>
                                           
                                            	<?php
                                          		}
                                        	}
                                            	?>
                                        </select>
										</div>
									</div>


									<hr class="line-dashed full-witdh-line" />
									<div class="form-group">
										<label class="col-sm-3 control-label">SubCategory-Type</label>
										<div class="col-sm-9">
											<input type="text" name="subcattype" value="<?php echo $edit->subcattype_name ?>" class="form-control" placeholder="Edit Subcategory-Type"  required>
										</div>
									</div>
									<hr class="line-dashed full-witdh-line" />
									
										</div>
									</div>
								
							</div>
							<div class="boxs-footer text-center bg-tr-black lter dvd dvd-top">
								<button type="submit" class="btn btn-raised btn-success" id="form4Submit" onclick="">Submit</button>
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

	<!-- Vendor JavaScripts -->
	<script src="<?php echo base_url()?>assets/bundles/libscripts.bundle.js"></script>
	<script src="<?php echo base_url()?>assets/bundles/vendorscripts.bundle.js"></script>

	<script src="<?php echo base_url()?>assets/js/vendor/parsley/parsley.min.js"></script>
	<!--/ vendor javascripts -->

	<!-- Custom JavaScripts  -->
	<script src="<?php echo base_url()?>assets/bundles/mainscripts.bundle.js"></script> <!-- Custom Js --> 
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
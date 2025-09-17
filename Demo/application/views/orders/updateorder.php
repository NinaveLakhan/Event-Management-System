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
									<strong>Update Order</h2> </strong>
							</div>

							<div class="boxs-body">
								<form action="<?php echo site_url() ?>/orderscontroller/update/<?php echo $edit->o_id ?>" method="post" class="form-horizontal" name="form4" role="form" id="form4" data-parsley-validate>
                                
                                    <hr class="line-dashed full-witdh-line" />
                                        <div class="form-group">
                                            <label class="col-sm-3 control-label">Customer-name</label>
                                            <div class="col-sm-9">
                                                <input type="text" value="<?php echo $edit->cust_name ?>" name="cname" class="form-control" placeholder="Enter Cust_name" required>
                                            </div>
                                        </div>
                                        
                                    <hr class="line-dashed full-witdh-line" />
                                    <div class="form-group">
                                        <label class="col-sm-3 control-label">Customer-Email</label>
                                        <div class="col-sm-9">
                                            <input type="text" value="<?php echo $edit->cust_email ?>" name="cemail" class="form-control" placeholder="Enter cust_email" required>
                                        </div>
                                    </div>


									<hr class="line-dashed full-witdh-line" />
									<div class="form-group">
										<label class="col-sm-3 control-label">Customer-password</label>
										<div class="col-sm-9">
											<input type="text" value="<?php echo $edit->cust_password ?>" name="cpass" class="form-control" placeholder="Enter cust_password" required>
										</div>
									</div>


									<hr class="line-dashed full-witdh-line" />
									<div class="form-group">
										<label class="col-sm-3 control-label">Customer-mobile</label>
										<div class="col-sm-9">
											<input type="number" value="<?php echo $edit->cust_mobile ?>" name="cmob" class="form-control" placeholder="Enter cust_mobile"  required>
										</div>
									</div>


									<hr class="line-dashed full-witdh-line" />
									<div class="form-group">
										<label class="col-sm-3 control-label">Customer-address</label>
										<div class="col-sm-9">
											<input type="text" value="<?php echo $edit->cust_address ?>" name="cadd" class="form-control" placeholder="Enter cust_address"  required>
										</div>
									</div>


									<hr class="line-dashed full-witdh-line" />
									<div class="form-group">
										<label class="col-sm-3 control-label">Customer-pincode</label>
										<div class="col-sm-9">
											<input type="text" value="<?php echo $edit->cust_pincode ?>" name="cpin" class="form-control" placeholder="Enter cust_pincode" required>
										</div>
									</div>


									<hr class="line-dashed full-witdh-line" />
									<div class="form-group">
										<label class="col-sm-3 control-label">order_no</label>
										<div class="col-sm-9">
											<input type="text" value="<?php echo $edit->order_no ?>" name="corder" class="form-control" placeholder="Enter order_no" required>
										</div>
									</div>


									<hr class="line-dashed full-witdh-line" />
									<div class="form-group">
										<label class="col-sm-3 control-label">order_type</label>
										<div class="col-sm-9">
											<input type="text" value="<?php echo $edit->order_type ?>" name="cordertype" class="form-control" placeholder="Enter order_type" required>
										</div>
									</div>


									<hr class="line-dashed full-witdh-line" />
									<div class="form-group">
										<label class="col-sm-3 control-label">payment_type</label>
										<div class="col-sm-9">
											<div class="row">
												<div class="col-md-6">
													<input type="text" value="<?php echo $edit->payment_type ?>" name="cpaymenttype" class="form-control" placeholder="Enter payment_type" required>
												</div>
											</div>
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
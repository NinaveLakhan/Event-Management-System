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
									<strong>Update Add-to-Cart</h2> </strong>
							</div>

							<div class="boxs-body">
								<form method="post" action="<?php echo site_url()?>/addtocartcontroller/update/<?php echo $edit->atc_id ?>" class="form-horizontal" name="form4" role="form" id="form4" data-parsley-validate>
									<div class="form-group">
										<label class="col-sm-3 control-label">Enter Country</label>
										<div class="col-sm-9">
                                            <select name="user"  class="form-control" onchange="getcity(this.value)">
                                                    <option>Select users</option>
                                                     <?php
                                                     foreach($user as $row)
                                                     {
														if($edit->user_id==$row->user_id)
														{
															?>
															<option selected value="<?php echo $row->user_id ?>"> <?php echo $row->u_name ?></option>
															<?php
														}
														else
														{
															?>
															<option value="<?php echo $row->user_id ?>"> <?php echo $row->u_name ?></option>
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
										<label class="col-sm-3 control-label">Enter product</label>
										<div class="col-sm-9">
											<select id="txtstate" name="product"  class="form-control">
                                                    <option>Select product</option>
                                                     <?php
                                                     foreach($pro as $row)
                                                     {
														if($edit->p_id==$row->p_id)
														{
															?>
															<option selected value="<?php echo $row->p_id ?>"> <?php echo $row->pname ?></option>
															<?php
														}
														else
														{
															?>
															<option value="<?php echo $row->p_id ?>"> <?php echo $row->pname ?></option>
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
										<label class="col-sm-3 control-label">Quantity</label>
										<div class="col-sm-9">
											<input type="text" value="<?php echo $edit->qty ?>" name="qty" class="form-control"  required>
										</div>
									</div>

                                    <hr class="line-dashed full-witdh-line" />
									<div class="form-group">
										<label class="col-sm-3 control-label">Totalment</label>
										<div class="col-sm-9">
											<input type="text"  value="<?php echo $edit->totalamt ?>" name="total" class="form-control" required>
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
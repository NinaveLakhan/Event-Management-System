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
									<strong>Edit whislist</h2> </strong>
							</div>
							<div class="boxs-body">
								<form action="<?php echo site_url()?>/whislistcontroller/update/<?php echo $edit->wi_id ?>" method="post">
									<div class="form-group">
										<label class="col-sm-3 control-label">User</label>
										<div class="col-sm-9">
										<select name="user" id=""class="form-control">
                                            <option value="">Select Users</option>
                                            <?php
                                            foreach($user as $rowuser)
                                            {
												if($edit->user_id==$rowuser->user_id)
                                                {
													?>
                                                <option selected value="<?php echo $rowuser->user_id ?>" selected><?php echo $rowuser->u_name?></option>

													<?php
												}
                                                else
                                                {
												?>
                                                <option value="<?php echo $rowuser->user_id ?>"><?php echo $rowuser->u_name?></option>
                                           
                                            <?php
                                            }
                                        }
                                            ?>
                                        </select>
										</div>
									</div>

                                    <div class="form-group">
										<label class="col-sm-3 control-label">Product</label>
										<div class="col-sm-9">
										<select name="pro" id=""class="form-control">
                                            <option value="">Select Product</option>
                                            <?php
                                            foreach($pro as $rowpro)
                                            {
												if($edit->p_id==$rowpro->p_id)
                                                {
													?>
                                                <option selected value="<?php echo $rowpro->p_id ?>" selected><?php echo $rowpro->pname?></option>

													<?php
												}
                                                else
                                                {

                                                
												?>
                                                <option value="<?php echo $rowpro->p_id ?>"><?php echo $rowpro->pname?></option>
                                           
                                            	<?php
                                          		}
                                        	}
                                            	?>
                                        </select>
										</div>
									</div>


									
									
										</div>
									</div>
								
							</div>
							<div class="boxs-footer text-center bg-tr-black lter dvd dvd-top">
								<button type="submit" class="btn btn-raised btn-success" id="form4Submit" onclick="">update</button>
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
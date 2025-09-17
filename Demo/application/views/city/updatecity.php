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
									<strong>Update City</h2> </strong>
							</div>

							<div class="boxs-body">
								<form method="post" action="<?php echo site_url()?>/citycontroller/update/<?php echo $edit->city_id ?>" class="form-horizontal" >
									<div class="form-group">
										<label class="col-sm-3 control-label">Enter Country</label>
										<div class="col-sm-9">
                                            <select name="country"  class="form-control" onchange="getcity(this.value)">
                                                    <option>Select country</option>
                                                     <?php
                                                     foreach($country as $row)
                                                     {
														if($edit->country_id==$row->country_id)
														{
															?>
															 <option selected value="<?php echo $row->country_id ?>"> <?php echo $row->country_name ?></option>
															<?php
														}
														else
														
                                                        ?>
                                                       
                                                        <?php
                                                     }
                                                     ?>   
                                            </select>
                                  		</div>
									</div>


									<hr class="line-dashed full-witdh-line" />
									<div class="form-group">
										<label class="col-sm-3 control-label">Enter State</label>
										<div class="col-sm-9">
											<select id="txtstate" name="state"  class="form-control">
                                                    <option>Select State</option>
                                                     <?php
                                                     foreach($state as $row)
                                                     {
														if($edit->state_id==$row->state_id)
														{
															?>
															<option selected value="<?php echo $row->state_id ?>"> <?php echo $row->state_name ?></option>
															<?php
														}
														else
														{
															?>
																<option value="<?php echo $row->state_id ?>"> <?php echo $row->state_name ?></option>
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
										<label class="col-sm-3 control-label">City</label>
										<div class="col-sm-9">
											<input type="text" name="city" class="form-control"  required>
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
		function getcity(id)
		{
			$.ajax({
				url:"<?php echo site_url()?>/citycontroller/getcity/"+id,
				method:"post",
				success:function(res)
				{
					$('#txtstate').html("<option>Select State</option>")
					$('#txtstate').append(res);
				}
				
			})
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
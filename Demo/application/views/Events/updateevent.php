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
									<strong>Update Events</h2> </strong>
							</div>
							<div class="boxs-body">
								<form action="<?php echo site_url()?>/eventcontroller/update/<?php echo $edit->event_id?>" method="post" class="form-horizontal">
									<div class="form-group">
										<label class="col-sm-3 control-label">Enter Category</label>
										<div class="col-sm-9">
											<select class="form-control" name="catname"  onchange="getsubcat(this.value)">
                                                <option value="">Select Category</option>
                                                <?php
                                                    foreach($data as $row)
                                                    {
										
														if($row->cat_id==$edit->cat_id)
														{
															?>
															<option selected value="<?php echo $row->cat_id?>"><?php echo $row->cat_name ?></option>
															<?php
														}
														else
														{
															?>
															<option value="<?php echo $row->cat_id?>"><?php echo $row->cat_name ?></option>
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
										<label class="col-sm-3 control-label">Enter Sub-Category</label>
										<div class="col-sm-9">
											<select class="form-control" name="subcatname" id="subcatname" onchange="getsubcattype(this.value)">
                                                <option>Select Sub-Category</option>
                                                <?php
                                                    foreach($data1 as $row)
                                                    {
														if($row->subcat_id==$edit->subcat_id)
														{
															?>
																<option selected value="<?php echo $row->subcat_id?>"><?php echo $row->subcat_name ?></option>
															<?php
														}
														else
														{
															?>
																<option value="<?php echo $row->subcat_id?>"><?php echo $row->subcat_name ?></option>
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
										<label class="col-sm-3 control-label">Enter Subcategory-Type</label>
										<div class="col-sm-9">
											<select class="form-control" name="txtsubcategorytype" id="subcattype">
												<option value="">Select Sub-Category_Type</option>
												<?php
												foreach($data2 as $row)
												{
													if($row->subcattype_id==$edit->subcattype_id)
													{
														?>
															<option selected value="<?php echo $row->subcattype_id?>"><?php echo $row->subcattype_name ?></option>
														<?php
													}
													else
													{
														?>
															<option value="<?php echo $row->subcattype_id?>"><?php echo $row->subcattype_name ?></option>
														<?php
													}
												?>
													
												<?php
												}
											
												?>
											</select>
										</div>
									</div>
									
									
									<hr class="line-dashed full-witdh-line" />
									<div class="form-group">
										<label class="col-sm-3 control-label">Event_name</label>
										<div class="col-sm-9">
											<div class="row">
												<div class="col-md-6">
													<input type="text" value="<?php echo $edit->event_name ?>"  name="name" class="form-control" required>
												</div>
											</div>
										</div>
									</div>
							
							<div class="form-group">
										<label class="col-sm-3 control-label">Event_description</label>
										<div class="col-sm-9">
											<div class="row">
												<div class="col-md-6">
													<input type="text" name="desc" value="<?php  echo $edit->event_description ?>" class="form-control" required>
												</div>
											</div>
										</div>
									
							</div>
							<div class="form-group">
										<label class="col-sm-3 control-label">Event_photopackage</label>
										<div class="col-sm-9">
											<div class="row">
												<div class="col-md-6">
													<input type="text" name="photo" value="<?php  echo $edit->event_photopackage ?>" class="form-control" required>
												</div>
											</div>
										</div>
									</div>
							
							<div class="form-group">
										<label class="col-sm-3 control-label">Event_video</label>
										<div class="col-sm-9">
											<div class="row">
												<div class="col-md-6">
												<textarea type="text" name="video" class="form-control" data-parsley-trigger="change" required><?php  echo $edit->event_video ?></textarea>
												</div>
											</div>
										</div>
									</div>
											</div>

							<div class="boxs-footer text-center bg-tr-black lter dvd dvd-top">
								<button type="submit" class="btn btn-raised btn-success" id="form4Submit">Update</button>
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
		function getsubcat(id)
		{
			$.ajax({
				url:"<?php echo site_url()?>/eventcontroller/getsubcat/"+id,
				method:"post",
				success:function(res)
				{

					$('#subcatname').html("<option>Select Subcategory</option>")
					$('#subcatname').append(res);
				}
			});
		}

		function getsubcattype(id)
		{
			$.ajax({
				url:"<?php echo site_url()?>/eventcontroller/getsubcattype/"+id,
				method:"post",
				success:function(res)
				{
					$("#subcattype").html("<option>Select Succategory-Type</option>")
					$("#subcattype").append(res);
				}
			})
		}
	</script>
											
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
		<header>
			<div class="container-fluid">
				<div class="row ">
					<div class="col-md-3"><img class="img-fluid p-2" style="max-height:100px;" src="../img/nimbus-logo.png"/></div>
					<div class="col-md-3 offset-md-6 align-self-center"><h3 class="inline-block text-right">Vlogger Records</h3></div>
				</div>
				<div class="row">
					<div class="col-md-12">
						<nav class="navbar navbar-expand-lg navbar-light bg-light">
							<button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
								<span class="navbar-toggler-icon"></span>
							</button>
							<div class="collapse navbar-collapse" id="navbarSupportedContent">
								<ul class="navbar-nav mr-auto">
								  <li class="nav-item active">
									<a class="nav-link" href="./">Voice Files <span class="sr-only">(current)</span></a>
								  </li>
								  <li class="nav-item">
									<a class="nav-link" href="download_multiple.php">Download Multiple</a>
								  </li>
								  <li class="nav-item">
									<a class="nav-link" href="../">Back to Reports Menu</a>
								  </li>
								  <li class="nav-item">
									<a class="nav-link" href="../logout.php">Logout</a>
								  </li>
								  
								</ul>
								<form action="" class="form-inline my-2 my-lg-0">
									<div class="row">
										<div class="col-md-10">
											<?php 
											if(isset($_GET['search_field']))
								{	extract($_GET);
									$temp_i=count($search_field);
									if($temp_i>=1){
										for($i=0;$i<$temp_i;$i++)
										{
											if($search_field[$i]!=''){
											?>
											<div class="row">
												<div class="col-md-1">
													<button type="button" style="border-radius:50%; height:30px;  width:30px; padding:0px; font-size:19px;font-weight: 800;" class="btn btn-warning" onclick="$(this).parent('div').parent('div.row').remove();"> - &nbsp;&nbsp;&nbsp;</button>
												</div>
												<div class="col-md-3">
													<select class="form-control" style="width:100%" name="search_field[]">
														<option <?php if($search_field[$i]=='')echo 'selected';?> value="">Select</option>
														<option <?php if($search_field[$i]=='start_date')echo 'selected';?> value="start_date">Date</option>
														<option <?php if($search_field[$i]=='time')echo 'selected';?> value="time">Time</option>
														<option <?php if($search_field[$i]=='source')echo 'selected';?> value="source">Source</option>
														<option <?php if($search_field[$i]=='destination')echo 'selected';?> value="destination">Destination</option>
														<option <?php if($search_field[$i]=='duration')echo 'selected';?> value="duration">duration</option>
													</select>
												</div>
												
												<div class="col-md-2">
													<select class="form-control" style="width:100%" name="search_type[]">
														<option <?php if($search_type[$i]=='like')echo 'selected';?> value="like">like</option>
														<option <?php if($search_type[$i]=='=')echo 'selected';?> value="=">=</option>
														<option <?php if($search_type[$i]=='>')echo 'selected';?> value=">">></option>
														<option <?php if($search_type[$i]=='<')echo 'selected';?> value="<"><</option>
													</select>
												</div>
												<div class="col-md-4">
												<input class="form-control" name="search_term[]" value="<?=@$search_term[$i];?>" type="search" placeholder="Search" aria-label="Search">
												<!--<input class="form-control" name="search_q" type="search" placeholder="Search" aria-label="Search">-->
												</div>
											</div>
											<?php 
											}
										}
									}
								}
								?>
											<div class="row">
												<div class="col-md-1">
													<label>Search By </label>
												</div>
												<div class="col-md-3">
													<select class="form-control" style="width:100%" name="search_field[]">
														<option value="">Select</option>
														<option value="start_date">Date</option>
														<option value="time">Time</option>
														<option value="source">Source</option>
														<option value="destination">Destination</option>
														<option value="duration">duration</option>
													</select>
												</div>
												
												<div class="col-md-2">
													<select class="form-control" style="width:100%" name="search_type[]">
														<option value="like">like</option>
														<option value="=">=</option>
														<option value=">">></option>
														<option value=">"><</option>
													</select>
												</div>
												<div class="col-md-4">
												<input class="form-control" name="search_term[]" type="search" placeholder="Search" aria-label="Search">
												<!--<input class="form-control" name="search_q" type="search" placeholder="Search" aria-label="Search">-->
												</div>
											</div>
										</div>
										<div class="col-md-2">
											<button class="btn btn-outline-success" type="submit">Search</button>
										</div>
									</div>
								</form>
							</div>
						</nav>
					</div>
				</div>
			</div>
		</header>
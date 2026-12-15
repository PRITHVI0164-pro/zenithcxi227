<?php 
ini_set('memory_limit',-1);
ini_set('MAX_EXECUTION_TIME', '-1');
ini_set('display_errors','1');
session_start(); if(!isset($_SESSION['admin_nim_id'])){ header('location:../login.php');}
include('../dbc.php');
$auth_user=$_SESSION['PHP_AUTH_USER'];
$user_group='';
$user_group='';
$user_group_sql=mysql_query("SELECT user_group FROM vicidial_users where user='$auth_user'");
if(mysql_num_rows($user_group_sql))
{
	while($user_group_data=mysql_fetch_array($user_group_sql))
	{
		$user_group=$user_group_data['user_group'];
	}
}
// echo $user_group;
if($user_group!='')
{
	$user_campaign_sql=mysql_query("SELECT allowed_campaigns FROM vicidial_user_groups where user_group='$user_group'");
	if(mysql_num_rows($user_campaign_sql))
	{
		while($user_campaign_data=mysql_fetch_array($user_campaign_sql))
		{
			$user_campaign_arr=explode(' ',$user_campaign_data['allowed_campaigns']);
		}
	}
}
// var_dump($user_campaign);
$campaign_lists_arr=array();
foreach($user_campaign_arr as $user_campaign)
{
	if($user_campaign!='' and $user_campaign!='-')
	{
		$campaign_lists_sql=mysql_query("SELECT list_id FROM vicidial_lists where campaign_id='$user_campaign'");
		if(mysql_num_rows($campaign_lists_sql))
		{
			while($campaign_lists_data=mysql_fetch_array($campaign_lists_sql))
			{
				$campaign_lists_arr[]=$campaign_lists_data['list_id'];
			}
		}
	}
}
// var_dump($campaign_lists_arr);
$lead_id_arr=array();
foreach($campaign_lists_arr as $campaign_lists)
{
	$campaign_lists;
	$campaign_lead_sql=mysql_query("SELECT lead_id FROM vicidial_list where list_id='$campaign_lists'");
	if(mysql_num_rows($campaign_lead_sql))
	{
		while($campaign_lead_data=mysql_fetch_array($campaign_lead_sql))
		{
			$lead_id_arr[]=$campaign_lead_data['lead_id'];
		}
	}
}
// var_dump($lead_id_arr);
if(count($lead_id_arr))
{
	if(count($lead_id_arr)==1)
	{
		$lead_id_str="'".implode(',',$lead_id_arr)."'";
	}
	else
	{
		$lead_id_str="".implode(',',$lead_id_arr)."";
	}
}


?>
<?php include('../paging.class.php'); ?>
<!Doctype html>
<html>
	<head>
		<meta charset="utf-8"/>
		<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no"/>
		<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
		<script src="http://cdnjs.cloudflare.com/ajax/libs/jquery/2.1.4/jquery.js"></script> 
		<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js" integrity="sha384-Tc5IQib027qvyjSMfHjOMaLkfuWVxZxUPnCJA7l2mCWNIpG9mGCD8wGNIcPD7Txa" crossorigin="anonymous"></script>
		<style>
			#main_data { padding-bottom:5em; }
		</style>
		
		<link rel="stylesheet" type="text/css" href="../DataTables/datatables.min.css"/>
		<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/1.5.1/css/buttons.dataTables.min.css"/>
		<link rel="stylesheet" type="text/css" href="https://fengyuanchen.github.io/datepicker/css/datepicker.css"/>		
		
		<script type="text/javascript" src="../DataTables/datatables.min.js"></script>
		<!-- DataTables -->
		<script type="text/javascript" src="../button/dataTables.buttons.min.js"></script>
		<script type="text/javascript" src="../button/buttons.flash.min.js"></script>
		<script type="text/javascript" src="../button/jszip.min.js"></script>
		<script type="text/javascript" src="../button/pdfmake.min.js"></script>
		<script type="text/javascript" src="../button/vfs_fonts.js"></script>
		<script type="text/javascript" src="../button/buttons.html5.min.js"></script>
		<script type="text/javascript" src="../button/buttons.print.min.js"></script>
		<script type="text/javascript" src="../button/buttons.colVis.min.js"></script>
		<script language="JavaScript" type="text/javascript" src="date-picker.js"></script>
		<script>
		//var $mytabledata=jQuery.noConflict();
		$(document).ready( function () {
		 $('.myTable').DataTable({
				"paging": false,
				dom: 'Bfrtip',
				"lengthMenu": [10, 25, 50, "All"],
				buttons: [
					 'colvis',
					 { extend: 'print',exportOptions: {columns: ':visible'}},
					 { extend: 'copy',exportOptions: {columns: ':visible'}},
					 { extend: 'excel',exportOptions: {columns: ':visible'}},
					 { extend: 'csv',exportOptions: {columns: ':visible'}},
					 { extend: 'pdf',exportOptions: {columns: ':visible'}}
					],
				
				 "order": [[ 0, "asc" ]]
				
			});
		});
		</script>
		
	</head>
	<body>
		<?php include('vlogger_header.php');?>
		<section id="main_data">
			<div class="container-fluid">
				<div class="row">
					<div class="col-md-12">
						<table class="table table-bordered table-striped myTable">
							<thead class="thead-dark">
								<tr>
									<th scope="col">Date</th>
									<th scope="col">Time</th>
									<th scope="col">Source</th>
									<th scope="col">Destination</th>
									<th scope="col">Duration</th>
									<th scope="col">Play</th>
									<th scope="col">Download</th>
								</tr>
							</thead>
							<tbody>
							<?php 
								$where_arr=array();
								$where_str='';
								// if(count($lead_id_arr))
								// {
									// $where_arr[]" lead_id in ('$lead_id_str') "
								// }
								
								$count=1;
								$per_page=100;
								$user_call_data_arr=array();
								$user_call_sql=mysql_query("SELECT * FROM recording_log where start_time >= '2019-03-08 0:00:01' and !(end_time='NULL') order by start_time desc limit 10000");
								if(isset($_GET['search_field']))
								{	extract($_GET);
									$temp_i=count($search_field);
									if($temp_i>=1){
										for($i=0;$i<$temp_i;$i++)
										{
											if($search_field[$i]!=''){
												if($search_type[$i]=='like')
												{
													if($search_field[$i]=='start_date'){
														$where_arr[]=" start_time ".$search_type[$i]." '%".$search_term[$i]."%' ";
													}
													if($search_field[$i]=='time'){
														$where_arr[]=" start_time ".$search_type[$i]." '% ".$search_term[$i]."%' ";
													}
													if($search_field[$i]=='source'){
														$where_arr[]=" filename ".$search_type[$i]." '%".$search_term[$i]."%' ";
													}
													if($search_field[$i]=='destination'){
														$where_arr[]=" user ".$search_type[$i]." '%".$search_term[$i]."%' ";
													}
													if($search_field[$i]=='duration'){
														$where_arr[]=" length_in_sec ".$search_type[$i]." '%".$search_term[$i]."%' ";
													}
													else{
														// $where_arr[]="'".$search_field[$i]."' ".$search_type[$i].' '.$search_term[$i];
													}
												}
												if($search_type[$i]=='=')
												{
													if($search_field[$i]=='start_date'){
														$where_arr[]=" start_time like '".$search_term[$i]."%' ";
													}
													if($search_field[$i]=='time'){
														$where_arr[]=" start_time like '% ".$search_term[$i]."%' ";
													}
													if($search_field[$i]=='source'){
														$where_arr[]=" filename like '%_".$search_term[$i]."_%' ";
													}
													if($search_field[$i]=='destination'){
														$where_arr[]=" user ".$search_type[$i]." '".$search_term[$i]."' ";
													}
													if($search_field[$i]=='duration'){
														$where_arr[]=" length_in_sec ".$search_type[$i]." '".$search_term[$i]."' ";
													}
													else{
														// $where_arr[]="'".$search_field[$i]."' ".$search_type[$i].' '.$search_term[$i];
													}
												}
												if($search_type[$i]=='>')
												{
													if($search_field[$i]=='start_date'){
														$where_arr[]=" start_time ".$search_type[$i]." '".$search_term[$i]." 00:00:00' ";
													}
													if($search_field[$i]=='time'){
														$where_arr[]=" start_time ".$search_type[$i]." '".$search_term[$i]."' ";
													}
													if($search_field[$i]=='source'){
														//$where_arr[]=" filename ".$search_type[$i]." '%".$search_term[$i]."%' ";
													}
													if($search_field[$i]=='destination'){
														//$where_arr[]=" user ".$search_type[$i]." '".$search_term[$i]."' ";
													}
													if($search_field[$i]=='duration'){
														$where_arr[]=" length_in_sec ".$search_type[$i]." '".$search_term[$i]."' ";
													}
													else{
														// $where_arr[]="'".$search_field[$i]."' ".$search_type[$i].' '.$search_term[$i];
													}
												}
												if($search_type[$i]=='<')
												{
													if($search_field[$i]=='start_date'){
														$where_arr[]=" start_time ".$search_type[$i]." '".$search_term[$i]." 23:59:59' ";
													}
													if($search_field[$i]=='time'){
														$where_arr[]=" start_time ".$search_type[$i]." '".$search_term[$i]."' ";
													}
													if($search_field[$i]=='source'){
														//$where_arr[]=" filename ".$search_type[$i]." '%".$search_term[$i]."%' ";
													}
													if($search_field[$i]=='destination'){
														//$where_arr[]=" user ".$search_type[$i]." '".$search_term[$i]."' ";
													}
													if($search_field[$i]=='duration'){
														$where_arr[]=" length_in_sec ".$search_type[$i]." '".$search_term[$i]."' ";
													}
													else{
														// $where_arr[]="'".$search_field[$i]."' ".$search_type[$i].' '.$search_term[$i];
													}
												}
											}
										}
										$where_str=implode(' and ',$where_arr);
										// echo $where_str;
										// echo count($where_arr);
										if(count($where_arr)){
											$x_query="SELECT * FROM recording_log where ".$where_str." order by start_time desc limit 10000";
											$user_call_sql=mysql_query($x_query);
										}
									}
								}
								if(isset($_GET['search_q'])){
									$temp_q=$_GET['search_q'];
									$user_call_sql=mysql_query("SELECT * FROM recording_log where recording_id ='$temp_q' or start_time like '%$temp_q%' or end_time like '%$temp_q%' or user like '%$temp_q%' or filename like '%$temp_q%' order by start_time desc limit 10000");
									
								}
								if(mysql_num_rows($user_call_sql)){ 
									//echo mysql_num_rows($user_call_sql); 
									while($user_call_sql_data=mysql_fetch_array($user_call_sql)){
										$user_call_data_arr[]=$user_call_sql_data;
									}
								}
								
								foreach($user_call_data_arr as $user_call_data)
								{
									if(in_array($user_call_data['lead_id'],$lead_id_arr))
									{
										$user_call_data_final_arr[]=$user_call_data;
									}
								}
								
								if(count($user_call_data_final_arr))
								{
									$pagination = new pagination($user_call_data_final_arr, (isset($_GET['p']) ? $_GET['p'] : 1), $per_page);
									$pagination->setShowFirstAndLast(true);
									$productPages = $pagination->getResults();
									if (count($productPages) != 0) {
									$pageNumbers = '<ul class="pagination justify-content-center">'.$pagination->getLinks($_GET).'</ul>';
									foreach ($productPages as $user_call_data_final){
										$x_data=explode('_',$user_call_data_final['filename']);
										$datetime1 = new DateTime($user_call_data_final['start_time']);
										$datetime2 = new DateTime($user_call_data_final['end_time']);
										$interval = $datetime1->diff($datetime2);
										$elapsed = $interval->format('%h : %i : %s');
										// echo $elapsed;
							?>
								<tr>
									<td scope="col"><?=date('Y-m-d',strtotime($user_call_data_final['start_time']));?></td>
									<td scope="col"><?=date('h:i:s',strtotime($user_call_data_final['start_time']));?></td>
									<td scope="col"><?=$x_data[1];?></td>
									<td scope="col"><?=$user_call_data_final['user'];?></td>
									<td scope="col"><?=$elapsed;?></td>
									<td scope="col">
										<audio controls>
<?php //echo $_SERVER['HTTP_HOST'];
												if($_SERVER['HTTP_HOST']!='10.0.10.154')
												{
													$user_call_data_final['location']=str_replace('10.0.10.154',$_SERVER['HTTP_HOST'],$user_call_data_final['location']);
												}
											?>
											<source src="<?=$user_call_data_final['location'];?>"/>
										</audio>
									</td>
									<td><a target="_blank" href="download_one.php?rec_id=<?=$user_call_data_final['recording_id'];?>"><b>&darr;</b></a></td>
								</tr>
								<?php 
									}
								}
								}
								?>
							</tbody>
						</table>
						<?=$pageNumbers;?>

					</div>
				</div>
			</div>
		</section>
	</body>
</html>
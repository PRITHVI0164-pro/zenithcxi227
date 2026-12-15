<?php 
session_start(); if(!isset($_SESSION['admin_nim_id'])){ header('location:../login.php');}
include('../dbc.php');
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
function zipFilesAndDownload($file_names,$archive_file_name,$file_path,$orderno)
{
	$zip = new ZipArchive();
	create the file and throw the error if unsuccessful
	if ($zip->open($archive_file_name, ZIPARCHIVE::CREATE )!==TRUE)
	{
		exit("cannot open  the file\n");
	}
	//add each files of $file_name array to archive
	foreach($file_names as $files)
	{
		// $zip->addFile("/srv/www/htdocs/vicidial/reports/vlogger/index.php","index.php");
		// echo 'Created a new root directory';
		// $zip->addFile($file_path.$files,$files);
		$zip->addFile($file_path.$files,$files);
		// echo '<br>';
		// echo $files;
		// copy($file_path.$files,$archive_file_name.$files);

	}
	exit();
	$zip->close();
	//then send the headers to foce download the zip file
	$file='zip/'.$orderno;
	// header('location:'.$file);
}


if(isset($_POST['download_data']))
{
	$sdate=$_POST['sdate'];
	$edate=$_POST['edate'];	
	$file_path='/var/spool/asterisk/monitorDONE/MP3/';
	// $download_query="SELECT * FROM recording_log where (start_time between '".$sdate." 15:00:01'  and '".$edate." 23:59:59') and (end_time!='') and filename!='' and location!='' order by start_time desc limit 10000";
	// $download_query="SELECT * FROM `recording_log` WHERE `user`='8001' or `user`='8002' or `user`='8003' or `user`='8004' or `user`='8005' or `user`='8006' or `user`='8007' or `user`='8008' or `user`='8009' or `user`='8010' or `user`='8011' or `user`='8012' or `user`='8013' or `user`='8014' limit 4";
	
	
	
	$user_call_sql=mysql_query($download_query);
	while($row=mysql_fetch_array($user_call_sql))
	{
		$location=$row['location'];
		$tmp_arr=explode('.',$location);
		$ext_name=$tmp_arr[count($tmp_arr)-1];
		$file_name=$tmp_arr[count($tmp_arr)-2];
		$tmp_filename_arr=explode('/',$location);
		$file_name=$tmp_filename_arr[count($tmp_filename_arr)-1];
		if(file_exists($file_path.$file_name)){
			$files_to_zip[]=$file_name;
		}
	}
	$data=$files_to_zip;
	$orderno=$sdate.'-'.$edate.'.zip';
	// $zipname='/srv/www/htdocs/vicidial/reports/vlogger/zip/'.$sdate.'-'.$edate.'.zip';
	$zipname='/srv/www/htdocs/vicidial/reports/vlogger/zip/';
	$result=zipFilesAndDownload($data,$zipname,$file_path,$orderno);
	
}
//echo $_SERVER['SERVER_NAME'];
?>
<?php include('../paging.class.php'); ?>
<!Doctype html>
<html>
	<head>
		<meta charset="utf-8"/>
		<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no"/>
		<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
		<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
		<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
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
		<script language="JavaScript" type="text/javascript" src="../nimbus-report/date-picker.js"></script>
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
					<div class="col-md-4 offset-md-4">
						<div class="card" >
						  <div class="card-body">
							<h5 class="card-title">Select Date Range</h5>
							<h6 class="card-subtitle mb-2 text-muted">Files will be downloaded as Zipped folder</h6>
							<p class="card-text">
								<form action="download_multiple.php" method="post">
									<label class="form-label">Start Date</label>
									<input class="form-control" type="date" name="sdate"/>
									<br>
									<label class="form-label">End Date</label>
									<input class="form-control" type="date" name="edate"/>
									<br>
									
									<button class="btn btn-primary" type="submit" value="1" name="download_data">Download</button>
									
								</form>
							</p>	
						  </div>
						</div>
						<?php @$t=$_REQUEST['value']; 
							if($t=='0')	
							{?>
							<label class="space"> No Record Found !</label>
							<?php }
							
							if($t=='1')								
							{?>
							<label class="space"> Successfully Created !      </label>
							<a href="download.php?f=Voicefiles.zip"><input type="button" name="submit" value="DOWNLOAD FILE"  style="margin-left:20px;width:120px;padding: 5px;border: 3px  #999;border-radius: 20px;box-shadow: 0px 0px 2px purple;cursor:pointer;">
</a>
							
							<?php }
							?>
					</div>
				</div>
			</div>
		</section>
	</body>
</html>
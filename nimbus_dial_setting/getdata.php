<?php
include "../dbconnect_mysqli.php";

$Cid=$_POST['cid'];
$q="SELECT * FROM nimbus_sub_dispo WHERE campaign_id='$Cid' ORDER BY id DESC";
$query=mysqli_query($link,$q);
if(mysqli_num_rows($query)>0){
	$i=1;
	while($data=mysqli_fetch_assoc($query)){
		?>
		<tr>

			<td class="id"><?php echo $i ?></td>
			<td class="id"><?php echo $data['campaign_id'] ?></td>
			<td class="id"><?php echo $data['main_dispo'] ?></td>
			<td class="id"><?php echo $data['sub_dispo'] ?></td>
			<td class="id"><?php echo $data['sub_dispo_name'] ?></td>
			<td id="delete"> <button  class="btn btn-danger"  data-id="<?php echo $data['id'] ?>" data-sub_d="<?php echo $data['sub_dispo_name'] ?>" >Delete</button> </td>
			<?php $i=$i+1; ?>
		</tr>
		<?php
	}
	
}else{
	echo "<tr><td colspan='6' class='text-center'>No Data Found</td></tr>";
}

?>

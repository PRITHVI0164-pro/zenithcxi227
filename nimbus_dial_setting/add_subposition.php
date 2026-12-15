<?php 
  include "../dbconnect_mysqli.php";
  mysqli_select_db($link,'asterisk');
  $query="select * from vicidial_campaigns";
  $result=mysqli_query($link,$query);
  //$row=mysqli_fetch_array($result);
?>
<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="bootstrap/css/bootstrap.css">
<link rel="stylesheet" type="text/css" href="stylesheet/style.css">
</head>
<body>
  <h3 class="bg-primary text-white" id="heading" >Sub Disposition Panel  </h1>
  <div class="container">
    <form  id="myform">
      <div class="row">
        <div class="col-lg-3 col-md-3">
          <div class="form-group">
            <label class="req">Select campaign_id</label>
                <select class="form-control" id="selectDevice1"   name="c_id" onChange="">
                  <option>Select</option>
                  <?php while($row1 = mysqli_fetch_array($result)){?>
                  <option  value="<?php echo $row1['campaign_id'];?>"><?php echo $row1['campaign_id'];?></option>
                  <?php }?> 
                </select>
            </div>
        </div>
        <div class="col-lg-3 col-md-3">
          <div class="form-group">
            <label class="req">Select Status</label>
            <select class="form-control" id="selectDevice" name="main_dispo" onChange="">
              <?php 
              $query1="SELECT status, status_name FROM vicidial_statuses WHERE selectable='Y' UNION SELECT status, status_name FROM vicidial_campaign_statuses WHERE selectable='Y' ";
              $result1=mysqli_query($link,$query1);?>
              <option>Select</option>
              <?php
              while($row2 = mysqli_fetch_array($result1)){?>
                <option  value="<?php echo $row2['status']?>"><?php echo $row2['status']." - ".$row2['status_name'];?></option>
              <?php }?>
            </select>
          </div>
        </div>
        <div class="col-lg-3 col-md-3">
          <div class="form-group">
              <label for="">Sub Dispo</label>
              <input type="text" class="form-control" placeholder="Enter Sub Dispo" maxlength="10" id="sub_dispo" name="name"  required>
          </div>
        </div>       
        <div class="col-lg-3 col-md-3">
          <div class="form-group">
            <label for="">Sub Dispo Name</label>
            <input type="text" class="form-control" placeholder="Enter Sub Dispo Name" id="sub_dispo_name" name="name2" required>
          </div>
        </div> 
      </div>
      <div class="form-group">
        <button type="submit" class="btn btn-success"   id="submit">Submit</button>
      </div>
    </form>
  </div>
  <div class="container">
    <table class="table table-striped">
      <thead>
        <tr>
          <th>SN</th>
          <th>Campaign Id</th>
          <th>Main Dispo</th>
          <th>Sub Dispo</th>
          <th>Sub Dispo Name</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody id="getdata">  
      <tr><td colspan='6' class='text-center'>No Data Found</td></tr>       
      </tbody>
    </table>
  </div>
 <script type="text/javascript" src="jquery/jq.js"></script>
 <script type="text/javascript" src="bootstrap/js/bootstrap.js"></script>
 <script type="text/javascript" src="server.js"></script>
 </body>
 </html>
$(document).ready(function(){
	//on window load the show function is call for display the data...
$("#submit").on('click',function()
{ 	
	var campaign_id = $("#selectDevice1").val();
	$.ajax
	({
		type:"POST",
		url: "new.php",//
		data:$('#myform').serialize()+"&action=insert",
		success:function(response)
		{
			if(response=='fill all the required data')
			{
				alert("Fill all the required Field");
			}
			else
			{
				$('#sub_dispo').val('');
				$('#sub_dispo_name').val('');
				 show(campaign_id);
			}
		}
	});
	return false;
});
$(document).on('click','.table .btn-danger', function() //this .table .btn-danger select the button which is in table class we can't use btn-danger class bkz its is created by database
{
	var campaign_id = $("#selectDevice1").val();
	var sid=$(this).data("id");
	var sid2=$(this).data("sub_d");
	var r = confirm("Sure! want to delete data whose Sub Dispo Name is "+sid2);
  	if (r == true) {    
	$.ajax
	({
		url:"new.php",
		type:"POST",
		data:{id:sid,action:"delete"},

		success : function(data)
		{
			show(campaign_id);
		}
	});
  	} 
});


function show(campaign_id){
	$.ajax({
		type:'POST',
		url: 'getdata.php',
		data: {cid: campaign_id},
		success:function(response)
		{
			$("#getdata").html(response);
		}
	});
}
});

$("#selectDevice1").change(function(){
var c_id = $(this).children("option:selected").val(); 
	$.ajax({
		type:'POST',
		data: {cid:c_id},
		url: 'getdata.php',
		success:function(response)
		{
			$("#getdata").html(response);
		}
	});   
});
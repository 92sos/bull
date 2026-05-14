<?php
include_once 'inc/head.php';
?>

 <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.0/jquery.min.js"></script>  
           <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css" />  
           <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script> 


    <!-- [ Main Content ] start -->
    <div class="app-content">
        <div class="pcoded-wrapper">
            <div class="pcoded-content">
                <div class="pcoded-inner-content">
                    <!-- [ breadcrumb ] start -->
  <!--[ Recent Users ] start-->
  <div class="col-xl-12 col-md-12">
                                    <div class="card Recent-Users">
                                        <div class="card-header">
                                            <h5>General Trading Logs by users</h5>
                                        </div>
                                        <div class="card-block px-0 py-6">
                                             <input type="text" name="search" placeholder="Search" id="search" style="
    height: 30px; width: 200px; text-align: right; ">
                                            <div class="table-responsive">
                                                <table id="employee_table" class="table table-hover display">
                                                <thead>
                                                    <tr>
                                                        <th></th>
                                                        <th>Username and Email</th>
                                                        
                                                        <th>Amount Traded </th>
                                                        <th>Option Type/Execution</th>
                                                        <th>Rate Trade </th>
                                                         <!-- <th>Position ID </th>
                                                        <th>Created Date</th> -->
                                                       
                                                        <th class="text-right">Status</th>
                                                    </tr>
                                                </thead>   
                                                
                                                <tbody>
                                                       
                                                    
<?php
$ret=mysqli_query($db,"SELECT * FROM invests  ORDER BY id DESC 
LIMIT 5000");
$num=mysqli_num_rows($ret);
	if($num>0)
	{
while ($row=mysqli_fetch_array($ret)) {

?>
 <tr class="unread">
      <td>  </td>
            <td>
                <h6 class="mb-1"><?php echo $row['username']; ?></h6>
                <p class="m-0"><?php echo $row['email']; ?></p>
            </td>
            <td>
                <p class="m-0"> $ <?php echo $row['amount']; ?></p>
            </td>
            <td>
                <p class="m-0"><?php echo $row['title']; ?></p>
            </td>
            
             <td>
                <p class="m-0"> <?php echo $row['trx']; ?></p>
            </td>
            

              
            <td>
                <p class="m-0"> <?php echo $row['status']; ?></p>
            </td>
             
          
        </tr>



<?php } } else{ ?>

  <tr>
 <td colspan="3" align="center"><div class="alert alert-info">No transactions found</div></td>
</tr>
<tr><td colspan="3">&nbsp;</td>

</tr>



<?php } ?>


                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!--[ Recent Users ] end-->



                                <?php
                                    include_once 'inc/footer.php';
                                    ?>
                                                         <script>  
      $(document).ready(function(){  
           $('#search').keyup(function(){  
                search_table($(this).val());  
           });  
           function search_table(value){  
                $('#employee_table tr').each(function(){  
                     var found = 'false';  
                     $(this).each(function(){  
                          if($(this).text().toLowerCase().indexOf(value.toLowerCase()) >= 0)  
                          {  
                               found = 'true';  
                          }  
                     });  
                     if(found == 'true')  
                     {  
                          $(this).show();  
                     }  
                     else  
                     {  
                          $(this).hide();  
                     }  
                });  
           }  
      });  
 </script>  

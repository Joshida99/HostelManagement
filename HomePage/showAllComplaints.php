  <?php
     include("../Storage/Middlewares/Middleware.php");
            if(isset($_SESSION['AName'])){
                include("../Storage/Navbars/navbarAuthority.php");
            }
            elseif(isset($_SESSION['staffName'])){
                include("../Storage/Navbars/navbarHome.php");
            }
  ?>
<head>
    <title>showAllStudents.php</title>
    <link rel="stylesheet" href="/KDAJ-PHP/Hostel_Management/Storage/css/bootstrap.min.css">
   <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
   <script src="../Storage/js/formSub.js" ></script>  
   <script>
         $(document).ready(function(){
              $("#myInput").on("keyup", function(){
                  var value = $(this).val().toLowerCase();
                  $("#myTable tr").filter(function(){
                     $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
                  });
              });
         });

         $(document).ready(function(){
            $("#myInput").on("keyup", function() {
                var value = $(this).val().toLowerCase();
                $("#myTable tr").filter(function() {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
                });
            });
            });
   </script>
</head>


    
    <div class="external col-10 offset-1 mt-5">

        <div class="search"> <h4 style="margin-top:8px; text-align: center">   Search the Student   </h4>         
            <input id="myInput" type="text" placeholder=" Search..." style=" width: 80rem; margin-top:8px; height:39px; border-radius:9px;" >
            <br><br>
        </div>

        <?php
        if(isset($_POST['showC'])){
            
            $con = connect();
                
                    $query2 = "select * from complaint_data  order by cId desc";
                    $result2 = $con->query($query2);

                if($result2->num_rows > 0){
                    echo " <table class='table table-hover table-bordered text-center '>
                            <tr>
                                <th> Sr. No.</th> 
                                <th> Student Id </th> 
                                <th> Student Name </th> 
                                <th> Student Course </th> 
                                <th> Student Year </th> 
                                <th> Date </th>
                                <th> Time </th>
                                <th> View </th>
                            </tr>";  
                    echo '<tbody id="myTable">';      
                            while( $res2 =  $result2->fetch_assoc()){

                                 $sid = $res2['sId'];

                                 $query1 = "Select * from student_data where sId = ".$sid;
                                 $result1 = $con->query($query1);

                                 $res = $result1->fetch_assoc();

                                    echo "<tr><td>", $res2['cId'],"</td>";
                                    echo "<td>", $res['sId'],"</td>";
                                    echo "<td>", $res['sName'],"</td>";
                                    echo "<td>", $res['sCourse'],"</td>";
                                    echo "<td>", $res['sCYear'],"</td>";                       
                                    echo "<td>",$res2['cDate'],"</td>";
                                    echo "<td>",$res2['cTime'],"</td>";
                                
                                    echo "<td> <form action='../HomePage/viewComplaint.php' method='post'> 
                                                <button name='viewC' value=",$res2['cId'],">view Complaint</button>
                                            </form> 
                                        </td>";

                            } 
                    echo '</tbody>';  
                echo" </table>"; 

                }           
        
        }else{
            echo "Error";
        }
    

    ?>
   </div> 
   
   

</html>


<?php
    include("../Storage/Footer/Footer1.html");
    ?>

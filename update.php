<?php  include('db.php');

if(isset($_GET['id'])){
   $id=$_GET['id'];

   $query = "SELECT * FROM membership WHERE id='$id'";

   $result = mysqli_query($conn,$query);

   if($row = mysqli_fetch_assoc($result)){
    $Name=$row['Name'];
    $Member_id=$row['Member_id'];
    $Plantype=$row['Plantype'];
    $Phone_number=$row['Phone_number'];
    $joing_date=$row['joing_date'];
   }
}


if(isset($_POST['editbtn'])){
    $Name=$_POST['Name'];
    $Member_id=$_POST['Member_id'];
    $Plantype=$_POST['Plantype'];
    $Phone_number=$_POST['Phone_number'];
    $joing_date=$_POST['joing_date'];

    $sqlquery = "UPDATE membership SET Name='$Name',Member_id='$Member_id',Plantype='$Plantype',Phone_number='$Phone_number',joing_date='$joing_date' WHERE id='$id' ";

    $result= mysqli_query($conn,$sqlquery);
    
    if($result){
        header("location:Gymhome.php");
        exit();
    }
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link href="gym.css" rel="stylesheet">
    <style>
        body{
            background-color:#1e1e1e;
            color:white;
        }
        .title{
         text-align:center;
         margin-top:10px;
        }
        .editbtn{
        background-color:#ff3b30;
        color:white;
        border:none;
        border-radius:5px;
        padding:10px;
        text-align:center;
        font-size:18px;
        }
        .back{
             background-color:#ff3b30;
        color:white;
        border:none;
        border-radius:5px;
        padding:10px;
        text-align:center;
        font-size:18px;

        }
        
    </style>
</head>
<body>
    
<h2 class="title">Members Update Form</h2>

<form method="POST">
    <div class="container">
           <div class="form-group">
   <label>Name:</label>
   <input type="text" name="Name" value="<?php echo $row['Name']; ?>"> 
   </div>

    <div class="form-group">
   <label>Membership Id:</label>
  <input type="text" name="Member_id" value="<?php echo $row['Member_id'];?>">
   </div>
    <div class="form-group">
   <label>Plan Type:</label>
   <input type="text"name="Plantype" value="<?php echo $row['Plantype'];?>">
   </div>

    <div class="form-group">
   <label>Mobile:</label>
   <input type="number" name="Phone_number" value="<?php echo $row['Phone_number'];?>">
   </div>

    <div class="form-group">
   <label>Joining Date:</label>
   <input type="date" name="joing_date" value="<?php echo $row['joing_date'];?>">
   </div>

   <button type="submit" class="editbtn" name="editbtn">Update</button>
   <a href="Gymhome.php"><button class="back">Back</button></a>
   
    </div>
</form>
</body>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>

</html>
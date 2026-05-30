<?php include('db.php');


if(isset($_POST['addbtn'])){
     $Name=$_POST['Name'];
     $Member_id=$_POST['Member_id'];
     $Plantype=$_POST ['Plantype'];
     $Phone_number=$_POST['Phone_number'];
     $joing_date=$_POST['joing_date'];

$conn = mysqli_connect("localhost","root","","gym");

$sql ="INSERT INTO membership(Name,Member_id,Plantype,Phone_number,joing_date) VALUES('$Name','$Member_id','$Plantype','$Phone_number','$joing_date')";

$result = mysqli_query($conn,$sql);

if($result){
header("Location:Gymhome.php");
exit();

}

}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gym Membership Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link href="gym.css" rel="stylesheet">
</head>
<body>

<div class="gymposter">

 <nav>
    <h2>GymFit</h2>

    <ul class="nav">
        <li><a href="#Gymhome.php">Home</a></li>
        <li><a href="#plan.php">Plans</a></li>
        <li><a href="#member.php">Mebers</a></li>
        <li><a href="#contact.php">contact</a></li>
    </ul>
 </nav>

    <img src="img/2.jpg" alt="">
    <div class="content">
        <h2>GYMFIT FITNESS CENTER</h2>
        <h5>Wake Up! <span>GET FIT DON'T QUIT </span> </h5>
        <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. 
        Lorem Ipsum has been the industry's standard dummy </p>
   
            <button class="btn">Join Now</button>
   
    </div>
</div>

<section class="Membershipplans">

  <div class="card">
  <div class="card-body">
    <h2 class="card-title">Monthly</h5>
    <h6 class="card-subtitle mb-2 text-body-secondary">$500</h6>
   <button>choose</button>
  </div>
</div>

  <div class="card">
  <div class="card-body">
    <h2 class="card-title"> 6 Monthly</h5>
    <h6 class="card-subtitle mb-2 text-body-secondary">$2500</h6>
   <button>choose</button>
  </div>
</div>

  <div class="card">
  <div class="card-body">
    <h2 class="card-title">yearly</h5>
    <h6 class="card-subtitle mb-2 text-body-secondary">$5000</h6>
   <button>choose</button>
  </div>
</div>

</section>

<div class="AddMember">
    <h2>Add Member Form</h2>
<form action="" method="POST">
   <div class="form-group">
   <label>Name:</label>
   <input type="text" name="Name"> 
   </div>

    <div class="form-group">
   <label>Membership Id:</label>
  <input type="text" name="Member_id">
   </div>
    <div class="form-group">
   <label>Plan Type:</label>
   <input type="text"name="Plantype">
   </div>

    <div class="form-group">
   <label>Mobile:</label>
   <input type="number" name="Phone_number">
   </div>

    <div class="form-group">
   <label>Joining Date:</label>
   <input type="date" name="joing_date">
   </div>

   <button type="submit" class="addbtn" name="addbtn">Add Member</button>
  </form>
</div>
  
<div class="Table">
    <h2 class="mt-3">Members Table</h2>
 <table class="table table-dark table-striped mt-4">

    <tr>
        <th>Name</th>
        <th>Member_Id</th>
        <th>Plantype</th>
        <th>Phone</th>
        <th>JoingDate</th>
        <th>Edit</th>
        <th>Delete</th>
    </tr>

   <?php
    $query = "SELECT * FROM membership";

    $result=mysqli_query($conn,$query);

    if(!$result){
        die("query failed".mysqli_error());
    }else {
    while($row=mysqli_fetch_assoc($result)){
   ?>
 
 <tr>
      <td><?php echo $row['Name'];?></td>
      <td><?php echo $row['Member_id'];?></td>
      <td><?php echo $row['Plantype'];?></td>
      <td><?php echo $row['Phone_number'];?></td>      
      <td><?php echo $row['joing_date'];?></td>
      <td><a href="update.php?id=<?php echo $row['id'];?>" class="btn btn-primary">Edit</a></td>
      <td><a href="delete.php?id=<?php echo $row['id'];?>" class="btn btn-danger">Delete </a></td>
      <?php
      }
      }
      ?>
    </tr>


 </table>
</div>

<footer>
    <p class="footer">@2026 GymFit Fitness center</p>
</footer>
</body>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>

</html>
<?php include('db.php');

if(isset($_GET['id'])){
    $id=$_GET['id'];

    $query= "DELETE FROM membership WHERE id='$id'";

    $result = mysqli_query($conn,$query);

    if($result){
        header('location:Gymhome.php');
        exit();
    }else{
       echo"Delete failed";
    }
}

?>
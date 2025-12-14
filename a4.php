<?php
if(isset($_GET['submit'])){
    
    $name=$_GET['Name'];
    $email=$_GET['Email'];
    $address=$_GET['Message'];


    $conn=mysqli_connect("localhost","root","","gym");
    $query="insert into gym values('$name','$number','$email')";

    mysqli_query($conn,$query);

    


?>
<script>
    alert("registration Done succesfully");
</script>
<?php
 
}

?>







<?php session_start();
include 'connection.php';

if(!isset($_SESSION['id']))
{
    echo "<script>

window.location.href='login.php';
</script>"; 

}

else
{
    $id = $_SESSION['id'];

    $qS ="SELECT * FROM registerdetail WHERE cid =$id";
    $rs = mysqli_query($cn,$qS);
    $row = mysqli_fetch_array($rs);
   //var_dump($row);
}
?>

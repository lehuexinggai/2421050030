<?php
    include('connect.php');
    $id = $_GET['id'];
    $sql ="DELETE FROM `phim` where id = '$id'";
    mysqli_query($conn, $sql);
    header("location: trangchu.php?trang=phim");
?>
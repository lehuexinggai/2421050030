<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đây là trang phim</title>
     <style>
        table{
            width: 100%;
        }
        tr,th,td{
            border: 1px solid black;
        }
    </style>
</head>
<body>
    <a href = "trangchu.php?trang=themphimmoi">Thêm mới</a>
    <h1>Danh sách phim</h1>
    <table>
        <tr>
            <th>id</th>
            <th>Tên phim</th>
            <th>Thời Lượng</th>
            <th>Năm sản xuất</th>
            <th>Giới thiệu</th>
            <th>Chức năng</th>
        </tr>
        <?php
         include('connect.php');
            $sql = "select * from phim";
            $ketQua = mysqli_query($conn, $sql);
            while($row = mysqli_fetch_assoc($ketQua)){         
        ?>
        <tr>
            <td><?php echo $row['id'] ?></td>
            <td><?php echo $row['ten_phim'] ?></td>
            <td><?php echo $row['thoi_luong'] ?></td>
            <td><?php echo $row['nam'] ?></td>
            <td><?php echo $row['gioi_thieu'] ?></td>
            <td>
                <a class="xoa" href="trangchu.php?trang=capnhatphim&id=<?php echo $row['id'] ?>">Cập nhật</a>
                <a class="xoa" href="trangchu.php?trang=xoaphim&id=<?php echo $row['id'] ?>">Xóa</a>
            </td>
        </tr>
        <?php 
             }
             
        ?>
    </table>
</body>
</html>
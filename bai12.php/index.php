<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        //Code php viết ở đây

        //In ra màn hình
        echo "Hello World! <br>";

        //Biến $
        $hoTen = "Le Hue";
        $tuoi = 20;

        //Nối chuỗi
        echo $hoTen . " " . $tuoi . " tuổi <br>";

        $soThuNhat = 10;
        $soThuHai = 5;
        // + - * / %
        $ketQua = $soThuNhat + $soThuHai;
        echo $ketQua . "<br>";

        // += -= /= %= *=
        $soThuNhat+=$soThuHai;
        echo $soThuNhat . "<br>";

        //Câu điều kiện
        $diem = 4;
        if($diem<4){
            echo "F";
        }
        elseif($diem >= 4 && $diem<5){
            echo "D";
        }
        else{
            echo "A";
        }
        echo "<br>";

        //switch case
        $color = "blue";
        switch($color){
            case "red":
                echo "<br>";
                echo "Is Red";
                break;
            case "blue":
                echo "<br>";
                echo "Is Blue";
                break;
            case "pink":
                echo "<br>";
                echo "Is Pink";
                break;
            default:
                echo "<br>";
                echo "No Color";
                break;
        }
                echo "<br>";
        for($i = 0; $i < 100; $i++){
            echo $i . "<br>";
        }
    ?>
</body>
</html>
<?php include ("condb.php");?><?php include ("condb.php");?>
 
 <!DOCTYPE html>
 <html lang="en">
 <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="icon" type="image/x-icon" href="./img/logo2.png">
    <link rel="stylesheet" href="bootstrap/css/bootstrap.rtl.min.css" >
 </head>
 <body>
    <div class="container">
    <div class=" h4 text-center alert alert-success nb-4 mt-4 " role="alert"> แสดงข้อมูลสมาชิก </div>

    <a href="fr_member.php" class="btn btn-success mb-4">ADD</a>

 <table class="table table-striped">
        <tr>
            <th>รหัส</th>
            <th>ชื่อ</th>
            <th>นามสกุล</th>
            <th>เบอร์โรศัพท์</th>
            <th>Edit</th>
            <th>Delete</th>
        </tr>

        <?php 
        
        $sql = "SELECT * FROM member";
        $result=mysqli_query($conn,$sql);
        while($row=mysqli_fetch_array($result)){
        ?>

        <tr>
            <td><?=$row["id"]?></td>
            <td><?=$row["name"]?></td>
            <td><?=$row["sumname"]?></td>
            <td><?=$row["telephone"]?></td>
            <td><a href="edit_member.php?id=<?=$row["id"]?>" class="btn btn-warning mb-4">Edit</a></td>
            <td><a href="delete_member.php?id=<?=$row["id"]?>" class="btn btn-danger" onclick="Del(this.href);return false;"> Delete</a></td>
        </tr>
<?php } mysqli_close($conn)?>
    </table>
    </div>
 </body>
 </html>

 <script language="javaScript">
    function Del(mypage){
        var agree=confirm("คุณต้องการลบข้อมูลหรรือไม่");
        if(agree){
            window.location=mypage;
        }
    }

 </script>
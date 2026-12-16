<?php
include_once("connection.php");
if(!isset($_SESSION['username'])){
    header('location:login.php');
    exit;
}
$sql="select * from users";
$getusers=$conn->prepare($sql);
$getusers->execute();
$users=$getusers->fetchAll();
?>

<?php include_once("header.php");?>

<nav class="navbar navbar-dark bg-dark p-3">
    <a href="dashboard.php" class="navbar-brand">welcome,<?php $_SESSION['username']; ?></a>
    <a href="logout.php"class="text-white">log out</a>
</nav>

<div class="container-fluid">
    <div class="row">
        <div class="col-m-2 bg-light">
        <ul class="nav flex-colum">
            <li>
                <a href="dashboard.php" class="nav-link">dashboard</a>
            </li>
            <li>
                <a href="index.php" class="nav-link">Add user</a>
            </li>
        </ul>
        </div>
    </div>
    
    <div class="col-md-10 p-3">
        h2>users<h2>
    <table>
        <tr>
            <th>id<th>
                <th>username<th>
                    <th>password<th>
            
           
        </tr>
       <?php 
        foreach($users as $user){?>

            <tr>
            <td><?php $user["id"];?> </td>
            <td><?php $user["username"]?> </td>
            <td>
                <a href="edit.php?id=<?php echo $user['id'];?> class="btn btn-primary">uptade</a>;
            


            echo"</tr>";
        }

        
    </table>
<br>
<a href="index.html">add users</a>

    </div>
</div>


</body>
</html>
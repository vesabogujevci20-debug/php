<?php
include('header.php');?>

<div class="d-flex justify-content-center align-items-center vh-100 bg-lightblue">
    <form action="register.php" method="post" class="w-25">
        <h1 class="h3 mb-3 fw-normal">please sign up</h1>
            
   
    <label for="inputusername">username:</label>
    <input type="text" id="inputusername" name="username" class="form-control mb-3" placeholder="username">
    <label for="inputpassword">password:</label>
    <input type="password" id="inputpassword" name="password" class="form-control mb-3" placeholder="password">

    <button type="submit" class="btn btn-primary btn-lg" name="submit">sign up</button>

    <small> already have a account?<a href="login.php">log in</a></small>




    </form>




</div>
<?php
include('footer.php');?>
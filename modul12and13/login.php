<?php
include('header.php');?>

<div class="d-flex justify-content-center align-items-center vh-100 bg-lightblue">
    <form action="loginLogic.php" method="post"class="w-25">
        <h1 class="h3 mb-3 fw-normal">please log in</h1>
            
   
    <label for="inputusername">username:</label>
    <input type="text" id="inputusername" name="inputusername" class="form-control mb-3" placeholder="username">
    <label for="inputpassword">password:</label>
    <input type="password" id="inputpassword" name="inputpassword" class="form-control mb-3" placeholder="password">

    <button type="submit" class="btn btn-primary btn-lg" name="submit">sign up</button>

    <small> don't have a account?<a href="signup.php">sign up</a></small>




    </form>




</div>
<?php
include('footer.php');?>
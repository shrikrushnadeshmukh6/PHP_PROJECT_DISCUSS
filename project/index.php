
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Disscus project</title>
  <?php  include './client/commonsFiles.php'; ?>
   
</head>
<body>
   <?php 
   session_start();
       include './client/header.php';

       $isUserLoggedIn=isset($_SESSION['user']) && isset($_SESSION['user']['username']);

       
       if(isset($_GET['signup']) &&   !$isUserLoggedIn){
        include './client/signup.php';
       }
      else if(isset($_GET['login']) && !$isUserLoggedIn){
        include './client/login.php';
      } 
       else if(isset($_GET['ask'])){
        include './client/ask.php';

       }
       else if(isset($_GET['q-id'])){
        $qid=$_GET['q-id'];
        include './client/questionDetail.php';

       }
       else if(isset($_GET['c-id'])){
        echo $cid=$_GET['c-id'];
        include './client/questions.php';
       }
       else if(isset($_GET['u-id'])){
        $uid=$_GET['u-id'];
        include './client/questions.php';

       }else if(isset($_GET['latest'])){
        include './client/questions.php';

       }else if(isset($_GET['search'])){
        $search =$_GET['search'];
              include './client/questions.php';

       }
       else{
              include './client/questions.php';

       }
       
   ?>
</body>
</html>
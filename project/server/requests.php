<?php 
session_start();

include '../common/db.php';

if (isset($_POST['signup'])) {
    $username = $_POST['username'];
    $email    = $_POST['email'];
    $password = $_POST['password'];
    $address  = $_POST['address'];


    $user = $conn->prepare("INSERT INTO `users`
        (`id`,`username`,`email`,`password`,`address`)   
        VALUES (NULL,'$username','$email','$password','$address')");

    $result = $user->execute();
      echo $conn->insert_id;
    if ($result) {
        $_SESSION["user"] = ["username" => $username, "email" => $email,];
        header("location:/project/index.php");
        exit;
    } else {
        echo "failed to register user";
    }
}

else if (isset($_POST['login'])) {
 
    $email =$_POST['email'];
    $password =$_POST['password'];
    $username ="";
     $user_id=0;
    $query ="select * from users where email= '$email'and password ='$password'";
  $result= $conn->query($query);
  if($result->num_rows==1) {

      foreach($result as $row){
        $username= $row['email'];
        $user_id =$row['id'];
      }
        $_SESSION["user"] = ["username" => $username, "email" => $email,"user_id"=>$user_id];
         header("location:/project/index.php");
        exit;
    } else {
        echo "failed to register user";
    }
}
else if (isset($_GET['logout'])) {
         session_unset();
         header("location: /project");
    
   
}
else if(isset($_POST['ask'])){
   
    $title = $_POST['title'];
    $user_id  =$_SESSION['user']['user_id'];
    $description  = $_POST['description'];
    $category_id = $_POST['category'];
   
   

    $question = $conn->prepare("INSERT INTO `questions`
        (`id`,`title`,`description`,`category_id`,`user_id`)   
        VALUES (NULL,'$title','$description','$category_id',' $user_id')");

    $result = $question->execute();

      echo $conn->insert_id;
    if ($result) {
     
        header("location:/project/index.php");
        exit;
    } else {
        echo "Question Not added";
    }
}else if(isset($_POST['answer'])){

if(!isset($_SESSION['user']['user_id'])){
    die("User Not Loggerd in");
}
    $answer = $_POST['answer'];
   
    $user_id  =$_SESSION['user']['user_id'];
    $question_id  = $_POST['question_id'];
    
   
   

    $query= $conn->prepare("INSERT INTO answer (`id`,`answer`,`question_id`,`user_id`)    VALUES (NULL,' $answer','$question_id ',' $user_id');");

   if(! $query){
    die("prepare Failed".$conn->error);//show the real err
   }


    $result = $query->execute();

      echo $conn->insert_id;
    if ($result) {
     
        header("location:/project/?q-id=$question_id");
        exit;
    } else {
        echo "Answer is not Submmited";
    }
}else if(isset($_GET['delete'])){
     echo $qid=intval($_GET['delete']);
      $query = $conn->prepare("delete from questions where id= $qid");
   $result=  $query->execute();

     if($result){
       header("location:/project/index.php");
     }else{
        echo "question not deleted".$conn->error;
     }
} 
?>

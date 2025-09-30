

    <div class="container">
        <div class="row">
           <div class="col-8">
            <h1 class="text-center">Questions</h1>
            <?php 

    include './common/db.php';
    $uid = null;
    if(isset($_GET['c-id'])){
        
  $query="select * from questions where category_id =$cid";
    }
else if(isset($_GET['u-id'])){
         $uid = intval($_GET['u-id']);
        $query ="select * from questions where user_id = $uid";
        

    }
    else if(isset($_GET['latest']))
    {
   $query ="select * from questions ORDER BY id DESC";
    }
    else if(isset($_GET['search'])){
        $query = "select * from questions where title like '%$search%' ";
    }
    else{
    $query ="select * from questions";
    }
    $result = $conn->query($query);

    foreach($result as $row){
        $title=  $row['title'];
        $id=$row['id'];
        echo "<div class=' question-list border border-primary rounded m-2 p-2'>
        <h4 class='my-questions'><a href='?q-id=$id' class='text-decoration-none '>$title?</a>";
       echo $uid?"<a href='./server/requests.php?delete=$id'>Delete</a>":NULL;  
        echo" </h4><br></div>";

    }
    
    
    ?> 
           </div>

<div class="col-4">
    <?php 
    include('categorylists.php'); 
    ?>
</div>

</div>
</div>

<div class="container text-center mt-3">
    <div class="row">
        <div class="col-md-8">

            <h1 class="text-center">Question</h1>
            <?php
            include './common/db.php';

            $query = "select * from questions where id =$qid";
            $result = $conn->query($query);
            $row = $result->fetch_assoc();
            $cid=$row['category_id'];
            //   print_r($row);
            echo "<h4 class='text-primary mt-5 ' > Question: <br>" . $row['title'] . "<h4/> <br> <p>" . $row['description'] . "</p> ";
              include './client/answers.php';
              
            ?>
            <form action="server/requests.php" method="post">

                <input type="hidden" name="question_id" value="<?php  echo $qid;?>">
                <textarea name="answer" placeholder="TYPE YOUR ANSWER" class="form-control" id=""></textarea>
                <button class="btn btn-primary mt-3">Write ANSWER</button>
            </form>
        </div>
        <div class="col-4">
       
        <?php 

        $category="select name from category where id=$cid";
        $Category_result = $conn->query($category);
        $categoryRows = $Category_result->fetch_assoc(); 
        echo "<h1>".ucfirst($categoryRows['name'])."</h1>";   
       $cid;
       $query ="select * from questions where category_id = $cid and id !=$qid";
          $result=$conn->query($query);
               
        foreach($result as $row){
        $title=$row['title'];
        $id=$row['id'];
           echo "<div class='container border border-primary rounded m-3 p-3'>
        <h4>
            <a class='text-decoration-none' href='?q-id=$id'>$title</a>
        </h4>
      </div><br>";


       }
         

        ?>



        </div>
    </div>
</div>


<div>
    <h1>Categories</h1>
    <?php 
    include './common/db.php';

    $query ="select * from category";
    $result = $conn->query($query);
    foreach($result as $row){
        $name=ucfirst($row['name']);
        $id=$row['id'];
        echo "<div class='border border-primary rounded m-2 p-2'>
        <a href='?c-id=$id'>$name</a> 
        </div>";
    }
    ?>
</div>
<div class="container">
    <h1 class="text-center">Ask a Question</h1>
<form method="post" action="/project/server/requests.php">
  <div class="col-6 offset-sm-3 mb-5 ">
    <label for="title" class="form-label">Title</label>
    <input type="text" class="form-control" id="title" placeholder="Enter Question"  name="title"  >
    <div id="emailHelp" class="form-text"></div>
  </div>
 <div class="col-6 offset-sm-3 mb-5">
    <label for="category" class="form-label">Category</label>
    <?php  include('category.php');?>
    <div id="emailHelp" class="form-text"></div>
  </div>
  <div class="col-6 offset-sm-3 mb-5">
    <label for="description" class="form-label">Description</label>
    <input type="text" class="form-control" id="description" name="description" aria-describedby="emailHelp">
    <div id="emailHelp" class="form-text"></div>
  </div>
  <button type="submit" name="ask" class="btn btn-primary mt-1 offset-sm-3" >Submit</button>
</form>
</div>
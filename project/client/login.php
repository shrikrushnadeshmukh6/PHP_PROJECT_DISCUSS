<div class="container">
    <h1 class="text-center">Login</h1>
<form action="server/requests.php" method="post">

 <div class="col-6 offset-sm-3 mb-5">
    <label for="email" class="form-label">user Email</label>
    <input type="email" class="form-control" name="email" id="email" aria-describedby="emailHelp">
    <div id="emailHelp" class="form-text"></div>
  </div>
 <div class="col-6 offset-sm-3 mb-5">
    <label for="password" class="form-label">password</label>
    <input type="password" name="password" class="form-control" id="password" >
    <div id="emailHelp" class="form-text"></div>
  </div>

 
  <button type="submit"  name="login" class="btn btn-primary mt-5 offset-sm-3" >Login</button>
</form>
</div>
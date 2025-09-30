<div class="container">
    <h1 class="text-center">Signup</h1>
<form method="post" action="/project/server/requests.php">
  <div class="col-6 offset-sm-3 mb-5 ">
    <label for="user-name" class="form-label">user name</label>
    <input type="text" class="form-control" id="user-name"  name="username"  >
    <div id="emailHelp" class="form-text"></div>
  </div>
 <div class="col-6 offset-sm-3 mb-5">
    <label for="email" class="form-label">user Email</label>
    <input type="email" class="form-control" id="email" name="email" aria-describedby="emailHelp">
    <div id="emailHelp" class="form-text"></div>
  </div>
 <div class="col-6 offset-sm-3 mb-5">
    <label for="password" class="form-label">password</label>
    <input type="password" class="form-control" id="password" name="password" aria-describedby="emailHelp">
    <div id="emailHelp" class="form-text"></div>
  </div>

  <div class="col-6 offset-sm-3 mb-5">
    <label for="address" class="form-label">address</label>
    <input type="text" class="form-control" id="address" name="address" aria-describedby="emailHelp">
    <div id="emailHelp" class="form-text"></div>
  </div>
  <button type="submit" name="signup" class="btn btn-primary mt-5 offset-sm-3" >Signup</button>
</form>
</div>
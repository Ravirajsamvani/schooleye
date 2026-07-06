<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Principal Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    body {
      background-color: #e6f0ff;
      display: flex;
      align-items: center;
      justify-content: center;
      height: 100vh;
    }
    .login-box {
      background-color: #ffffff;
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
      max-width: 420px;
      width: 100%;
    }
    .login-box h2 {
      font-weight: 700;
      margin-bottom: 25px;
      color: #0d47a1;
      text-align: center;
    }
  </style>
</head>
<body>
  <div class="login-box">
    <h2>Principal Login</h2>
    <form action="#" method="post">
      <div class="mb-3">
        <label for="principalID" class="form-label">Principal ID</label>
        <input type="text" class="form-control" id="principalID" name="principalID" required />
      </div>
      <div class="mb-3">
        <label for="principalPassword" class="form-label">Password</label>
        <input type="password" class="form-control" id="principalPassword" name="password" required />
      </div>
      <div class="d-grid gap-2">
        <button type="submit" class="btn btn-primary">Login</button>
      </div>
      <div class="mt-3 text-center">
        <a href="#">Forgot Password?</a>
      </div>
    </form>
  </div>
</body>
</html>

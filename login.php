<!DOCTYPE html>
<html>
<head>
<title>Login Kasir</title>

<style>
body {
  margin: 0;
  font-family: Arial, sans-serif;
  background: linear-gradient(135deg, #4f46e5, #6366f1);
}

/* TOPBAR */
.topbar {
  color: white;
  text-align: center;
  padding: 15px;
  font-weight: bold;
  background: rgba(0,0,0,0.2);
}

/* CONTAINER */
.container {
  display: flex;
  justify-content: center;
  align-items: center;
  height: 90vh;
}

/* CARD */
.card {
  background: white;
  padding: 30px;
  border-radius: 12px;
  width: 350px;
  box-shadow: 0 10px 25px rgba(0,0,0,0.2);
  text-align: center;
}

/* FORM */
.form-group {
  text-align: left;
  margin-bottom: 15px;
}

.form-group label {
  font-weight: bold;
  display: block;
  margin-bottom: 5px;
}

.form-group input {
  width: 100%;
  padding: 10px;
  border-radius: 6px;
  border: 1px solid #ccc;
}

.form-group input:focus {
  border-color: #4f46e5;
  outline: none;
}

/* PASSWORD */
.password-box {
  position: relative;
}

.password-box span {
  position: absolute;
  right: 10px;
  top: 50%;
  transform: translateY(-50%);
  cursor: pointer;
}

/* BUTTON */
button {
  width: 100%;
  padding: 10px;
  background: #4f46e5;
  color: white;
  border: none;
  border-radius: 6px;
  cursor: pointer;
}

button:hover {
  background: #4338ca;
}

/* ALERT */
.alert {
  padding: 10px;
  border-radius: 6px;
  margin-bottom: 15px;
  font-size: 14px;
}

.alert-error {
  background: #fee2e2;
  color: #b91c1c;
}

.alert-success {
  background: #dcfce7;
  color: #166534;
}

/* FOOTER */
.footer {
  margin-top: 10px;
  font-size: 13px;
  color: gray;
}
</style>

</head>

<body>

<div class="topbar">
  🧾 Aplikasi Kasir Mini
</div>

<div class="container">

  <div class="card">

    <h2>Login</h2>
    <p style="color:gray;">Silakan masuk ke akun Anda</p>

    <?php if(isset($_GET['err'])){ ?>
      <div class="alert alert-error">Username atau Password salah!</div>
    <?php } ?>

    <?php if(isset($_GET['status']) && $_GET['status']=='logout'){ ?>
      <div class="alert alert-success">Berhasil logout</div>
    <?php } ?>

    <form method="POST" action="proses_login.php">

      <div class="form-group">
        <label>Username</label>
        <input type="text" name="username" placeholder="Masukkan username" required>
      </div>

      <div class="form-group">
        <label>Password</label>
        <div class="password-box">
          <input type="password" id="password" name="password" placeholder="Masukkan password" required>
          <span onclick="togglePassword()">👁️</span>
        </div>
      </div>

      <button type="submit">Masuk</button>

    </form>

    <div class="footer">
      © 2026 Mini Kasir
    </div>

  </div>

</div>

<script>
function togglePassword(){
  var pass = document.getElementById("password");
  if(pass.type === "password"){
    pass.type = "text";
  } else {
    pass.type = "password";
  }
}
</script>

</body>
</html>
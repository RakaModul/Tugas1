<!DOCTYPE html>
<html>
<head>
<title>Login SPK Beasiswa</title>
<style>
body { font-family: Arial; background:#f4f6f8; }
.card {
  width:350px; margin:100px auto;
  padding:20px; background:white;
  border-radius:8px;
}
input, select {
  width:100%; padding:10px; margin:8px 0;
}
button {
  width:100%; padding:10px;
  background:#0d6efd; color:white;
  border:none;
}
</style>
</head>
<body>
<div class="card">
  <h3>Login Sistem Beasiswa</h3>
  <form method="POST" action="/login">
    <input type="email" name="email" placeholder="Email">
    <input type="password" name="password" placeholder="Password">
    <select name="role">
      <option>PMB</option>
      <option>LKM</option>
      <option>KAPRODI</option>
    </select>
    <button>Login</button>
  </form>
</div>
</body>
</html>

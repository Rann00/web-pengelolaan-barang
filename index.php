<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Sistem Informasi peminjaman Barang</title>
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <link rel="stylesheet" href="assets/bower_components/bootstrap/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="assets/bower_components/font-awesome/css/font-awesome.min.css">
  <link rel="stylesheet" href="assets/bower_components/Ionicons/css/ionicons.min.css">
  <link rel="stylesheet" href="assets/dist/css/AdminLTE.min.css">
  <link rel="stylesheet" href="assets/plugins/iCheck/square/blue.css">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
</head>
<body class=" bg-primary">
  <div class="container">

    <div class="login-box">

      <center>



        <br/>

        <?php 
        if(isset($_GET['alert'])){
          if($_GET['alert'] == "gagal"){
            echo "<div class='alert alert-danger'>Login gagal! username dan password salah!</div>";
          }else if($_GET['alert'] == "logout"){
            echo "<div class='alert alert-success'>Anda telah berhasil logout</div>";
          }else if($_GET['alert'] == "belum_login"){
            echo "<div class='alert alert-warning'>Anda harus login untuk mengakses halaman admin</div>";
          }
        }
        ?>
      </center>

      <div class="login-box-body">
        <div class="row">
          <div class="col-md-12">
          <center class="login-box-msg text-bold">DINAS PENGENDALIAN PENDUDUK DAN KELUARGA BERENCANA (PPKB) LAMPUNG UTARA</center>
        
          </div>
          <br>          
          <br>          
          <br>          
          <br>          
        </div>

        <form action="periksa_login.php" method="POST">


          <div class="row">
            <div class="col-md-8">

              <div class="form-group has-feedback">
                <input type="text" class="form-control" placeholder="Username" name="username" required="required" autocomplete="off">
                <span class="glyphicon glyphicon-envelope form-control-feedback"></span>
              </div>
              <div class="form-group has-feedback">
                <input type="password" class="form-control" placeholder="Password" name="password" required="required" autocomplete="off">
                <span class="glyphicon glyphicon-lock form-control-feedback"></span>
                <a href="lupa_password.php">Lupa Password ?</a>
              </div>            

            </div>
            <div class="col-md-4">
              <center>
                <img src="" class="img-responsive" style="width: 150px">
              </center>
            </div>
            <br>
            <br>
            <br>
            <br>
            <br>
            <br>
            <div class="col-md-12">
              <center>
                <button type="submit" class="btn btn-primary btn-block btn-flat">LOGIN</button>
                <a href="index.php" class="btn btn-danger btn-block btn-flat">KEMBALI</a>
              </center>
            </div>
          </div>


        </form>




      </div>
    </div>
  </div>


  <script src="assets/bower_components/jquery/dist/jquery.min.js"></script>
  <script src="assets/bower_components/bootstrap/dist/js/bootstrap.min.js"></script>

</body>
</html>

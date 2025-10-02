<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Sistem Informasi Aset Dan Iventaris Barang</title>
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
            <center class="login-box-msg text-bold">Dinas Kependudukan Dan Catatan Sipil Sistem Informasi Iventaris Aset Barang</center>
          </div>
          <br>          
          <br>          
          <br>          
          <br>          
        </div>

        <form action="lupa_password_act.php" method="POST">


          <div class="row">
            <div class="col-md-12">

              <div class="form-group has-feedback">                
                <input type="email" class="form-control" placeholder="email" name="email1" required="required" autocomplete="off">
                <span class="glyphicon glyphicon-envelope form-control-feedback"></span>
              </div>
               <div class="form-group has-feedback">                
                <input type="email" class="form-control" placeholder="Konfirmasi email" name="email2" required="required" autocomplete="off">
                <span class="glyphicon glyphicon-envelope form-control-feedback"></span>
              </div>             


            </div>
           
            <br>
            <br>
            <div class="col-md-12">
              <center>
                <button type="submit" class="btn btn-primary btn-block btn-flat">Lupa Password</button>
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

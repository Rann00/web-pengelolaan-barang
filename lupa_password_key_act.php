<?php 
  include 'koneksi.php';
  $email = $_POST['email'];
  $key = $_POST['key'];

  $cek = mysqli_query($koneksi,"select * from user where user_email='$email' and user_key='$key'");
  if(mysqli_num_rows($cek)>0){
    $c = mysqli_fetch_assoc($cek);
    $id = $c['user_id'];
    header("location:form_ganti_password.php?user=$id");
  }else{
    header("location:lupa_password_key.php?email=$email");   
  }
 ?>
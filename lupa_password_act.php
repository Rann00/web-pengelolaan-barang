<?php 
include 'koneksi.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;


require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

$mail = new PHPMailer(true);


$email1 = htmlspecialchars($_POST['email1']);
$email2 = htmlspecialchars($_POST['email2']);





if($email1==$email2){
	$cek = mysqli_query($koneksi,"select * from user where user_email='$email1'");
	if(mysqli_num_rows($cek)>0){
		$c = mysqli_fetch_assoc($cek);
		$id = $c['user_id'];
		$nama = $c['user_nama'];
		$digits = 4;
		$key =  rand(pow(10, $digits-1), pow(10, $digits)-1);
		mysqli_query($koneksi,"update user set user_key='$key' where user_id='$id'");

		$email =$email1;
		$judul = "Ganti Password";
		$pesan = "Hallo ".$nama."<br>"."Kode Autentikasi Anda adalah :".$key;


		try {                       
			$mail->SMTPDebug = 2;  
			$mail->isSMTP();
			$mail->Host       = 'smtp.gmail.com';
			$mail->SMTPAuth   = true;
    // email aktif yang sebelumnya di setting
			$mail->Username   = 'scodeidn@gmail.com';
    // password yang sebelumnya di simpan
			$mail->Password   = 'hwma honl hznh ddok';
			$mail->SMTPSecure = 'tls';
			$mail->Port       = 587;  

			$mail->setFrom('mail@gmail.com', 'Lupa Password');
			$mail->addAddress($email); 
			$mail->isHTML(true);
			$mail->Subject = $judul;    
			$mail->Body = $pesan;
			$mail->send();
			header("location:lupa_password_key.php?email=$email1");

		}catch (Exception $e) {
			header("location:lupa_password.php?alert=gagal_kirim"); 
		}


	}else{
		header("location:lupa_password.php?alert=gagal_email");
	}
}else{	
	header("location:lupa_password.php?alert=tidak_cocok");
}


?>
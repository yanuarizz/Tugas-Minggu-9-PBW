<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Login | Daily Journal</title>

    
    <link rel="icon" href="img/logobaru.avif" type="logo"/>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
      crossorigin="anonymous"
    />
  </head>
  <body class="bg-primary-subtle">
    <div class="container mt-5 pt-5">
        <div class="row">
            <div class="col-12 col-sm-8 col-ms-6 m-auto">
                <div class="card border-0 shadow rounded-5">
                    <div class="card-body">
                        <div class="text-center mb-3">
                            <i class="bi bi-person-circle h1 display-4"></i>
                            <p>Daily Journal</p>
                            <hr />
                        </div>
                        <form action="" method="POST" id="loginform">
                            <input type="text" name="user" id="user" class="form-control my-4 py-2 rounded-4" placeholder="Username">
                            <input type="password" name="pass" id="pass" class="form-control my-4 py-2 rounded-4" placeholder="Password">
                            <div class="text-center my-3 d-grid">
                                <button class="btn btn-danger rounded-4">Login</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>  

    <?php
        // set variabel username dan password dummy
        $username = "admin";
        $password = "admin123";

        // cek apakah ada request POST


        if($_SERVER['REQUEST_METHOD'] == 'POST'){
            // ambil nilai input
            $userInput = $_POST['user'];
            $passInput = $_POST['pass'];

            // cek username
            if($userInput === ''){
                echo "Username tidak boleh kosong";
                exit; // hentikan proses
            }

            // cek password
            if($passInput === ''){
                echo "Password tidak boleh kosong";
                exit; // hentikan proses
            }

            // jika username dan password sesuai
            foreach($_POST as $key => $val){
                echo $key . " : " . $val . "<br>";
            }
            if($userInput === $username && $passInput === $password){
                echo "Login berhasil!";
            } else {
                echo "Username atau password salah!";
            }
        }
    ?>
    <script>
        document.getElementById("loginform").addEventListener("submit", function(event){
            const user = document.getElementById("user").value.trim();
            const pass = document.getElementById("pass").value.trim();


            // cek username kosong
            if(user === ""){
                alert("Username tidak boleh kosong");
                event.preventDefault(); // mencegah form submit
                return;
            }

            // cek password kosong
            if(pass === ""){
                alert("Password tidak boleh kosong");
                event.preventDefault(); // mencegah form submit
                return;
            }

            // jika terpenuhi semua form bisa disubmit
        });
    </script>

    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
      crossorigin="anonymous"
    ></script>
  </body>
</html> 
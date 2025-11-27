<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Login</title>
    <meta content='width=device-width, initial-scale=1.0, shrink-to-fit=no' name='viewport' />
    <link rel="icon" href="/assets/img/logo.png" type="image/x-icon" />

    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="/assets/js/plugin/sweetalert2/sweetalert2.min.css">
    <!-- Fonts and icons -->
    <script src="/assets/js/plugin/webfont/webfont.min.js"></script>
    <script>
        WebFont.load({
            google: {
                "families": ["Open+Sans:300,400,600,700"]
            },
            custom: {
                "families": ["Flaticon", "Font Awesome 5 Solid", "Font Awesome 5 Regular", "Font Awesome 5 Brands"],
                urls: ['/assets/css/fonts.css']
            },
            active: function() {
                sessionStorage.fonts = true;
            }
        });
    </script>

    <!-- CSS Files -->
    <link rel="stylesheet" href="/assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="/assets/css/azzara.min.css">
</head>

<body class="login">
    <div class="wrapper wrapper-login">
        <div class="container container-login animated fadeIn">
            <div align="center">
                <span>
                    <img src="/assets/img/bpjs.png" alt="Trulli" width="250" height="90">
                </span>
            </div>
            <br>
            <center>
                <h2 class="mb-1"><b>LOGIN KINERJA P-PROJECT</b></h2>
            </center>
            <hr />
            <div class="login-form">
                <form id="login_form" action="">
                    <div class="form-group">
                        <label for="username" class="placeholder"><b>Username</b></label>
                        <input id="username" name="username" type="text" class="form-control" placeholder="Username" required>
                    </div>
                    <div class="form-group">
                        <label for="password" class="placeholder"><b>Password</b></label>
                        <div class="position-relative">
                            <input id="password" name="password" type="password" class="form-control" placeholder="Password" required>
                            <div class=" show-password">
                                <i class="flaticon-interface"></i>
                            </div>
                        </div>
                    </div>
                    <div class="form-action mb-3">
                        <button id="#simpan" class="btn btn-primary btn-rounded btn-login">Login</button>
                    </div>
                    <div class="login-account">
                        <span class="msg">Register akun Perisai ?</span>
                        <a href="<?= base_url('auth/register'); ?>" class="link">Register</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script src="/assets/js/core/jquery.3.2.1.min.js"></script>
    <script src="/assets/js/plugin/jquery-ui-1.12.1.custom/jquery-ui.min.js"></script>
    <script src="/assets/js/core/popper.min.js"></script>
    <script src="/assets/js/core/bootstrap.min.js"></script>
    <script src="/assets/js/ready.js"></script>
    <!-- SweetAlert2 -->
    <script src="/assets/js/plugin/sweetalert2/sweetalert2.min.js"></script>
    <script src="/assets/js/custom.js"></script>
    <script>
        $('#login_form').on('submit', function(e) {
            e.preventDefault();
            start_loading('submit')
            var form = $('#login_form')[0];
            var formData = new FormData(form);
            $.ajax({
                url: '/login',
                type: 'POST',
                data: formData,
                dataType: 'json',
                success: function(data) {
                    window.location.href = "/home";
                },
                error: function(er) {
                    Swal.fire({
                        title: 'Gagal login!',
                        text: er.responseText,
                        icon: 'error',
                        confirmButtonText: 'Oke'
                    })
                    console.log(er)
                },
                complete: function() {
                    end_loading('submit')
                },
                cache: false,
                contentType: false,
                processData: false
            });
        })
    </script>
</body>

</html>
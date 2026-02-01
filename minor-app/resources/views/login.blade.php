<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="Login.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
        integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css"
        integrity="sha512-dPXYcDub/aeb08c63jRq/k6GaKccl256JQy/AnOq7CAnEZ9FzSL9wSbcZkMp4R26vBsMLFYH4kQ67/bbV8XaCQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
</head>

<body>
    <div class="box">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <form class="mt-5" action="/login_user" method="POST">
                        @csrf
                        <h3 class="text-center fw-bold text-light">Login Now!!</h3>
                        <div class="input-group mb-3 mt-5">
                            <span class="input-group-text text-dark" id="basic-addon1"><i
                                    class="bi bi-person-fill"></i></span>
                            <input type="text" class="form-control" name="username" placeholder="Username"
                                aria-label="Username" aria-describedby="basic-addon1" required>
                        </div>
                        <div class="input-group mb-3 mt-4">
                            <span class="input-group-text text-dark" id="basic-addon1"><i
                                    class="bi bi-person-fill-lock"></i></span>
                            <input type="password" class="form-control" name="password" id="password"
                                placeholder="Password" aria-label="Password" aria-describedby="basic-addon1" required>
                            <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>

                        <div class="d-grid gap-2 mt-5">
                          <button class="btn btn-outline-light" type="submit" id="submitButton">Log In</button>
                      </div>
                    </form>
                    <div class="text-center">
                        <a id="a1" href="#" class="text-light mt-2">Forget Password?</a>
                    </div>
                    <div class="text-center fs-2 mt-3 text-light">
                        <i class="bi bi-instagram me-4"></i>
                        <i class="bi bi-snapchat me-4"></i>
                        <i class="bi bi-whatsapp"></i>
                    </div>
                    <p class="text-center text-light mt-1">Don't Have an account? <a href="/register">Register
                            Now...</a> </p>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>

    <script>
        document.getElementById('togglePassword').addEventListener('click', function() {
            const passwordInput = document.getElementById('password');
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            this.querySelector('i').classList.toggle('bi-eye');
            this.querySelector('i').classList.toggle('bi-eye-slash');
        });

        const submitButton = document.getElementById('submitButton');
    
    document.querySelector('form').addEventListener('submit', function() {
        submitButton.innerHTML = 'Logging In...';
        submitButton.disabled = true;
    });

        // Check if error session variable exists and trigger SweetAlert
        @if (session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Authentication Failed',
                text: '{{ session('error') }}',
            });
        @endif
    </script>
</body>

</html>

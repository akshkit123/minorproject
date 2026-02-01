<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="Registration.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css" integrity="sha512-dPXYcDub/aeb08c63jRq/k6GaKccl256JQy/AnOq7CAnEZ9FzSL9wSbcZkMp4R26vBsMLFYH4kQ67/bbV8XaCQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
</head>
<body>
    <div class="box">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <form class="mt-5" method="POST" action="/register_user">
                        @csrf
                        <h3 class="text-center fw-bold text-white">Registration...</h3>

                        <div class="input-group mb-3 mt-3">
                            <span class="input-group-text" id="basic-addon1"><i class="bi bi-person-fill"></i></span>
                            <input type="text" name="fullname" value="{{ old('fullname') }}" class="form-control" placeholder="Fullname" aria-label="Fullname" aria-describedby="basic-addon1" required>
                        </div>
                        <span class="text-success">
                            @error('fullname')
                            <div>{{$message}}</div>
                            @enderror
                        </span>

                        <textarea name="address" class="form-control" placeholder="Address" required>{{ old('address') }}</textarea>
                        <span class="text-success">
                            @error('address')
                            <div>{{$message}}</div>
                            @enderror
                        </span>

                        <div class="input-group mb-3 mt-3">
                            <span class="input-group-text" id="basic-addon1"><i class="bi bi-person-fill"></i></span>
                            <input type="text" name="username" value="{{ old('username') }}" class="form-control" placeholder="Username" aria-label="Username" aria-describedby="basic-addon1" required>
                        </div>
                        <span class="text-success">
                            @error('username')
                            <div>{{$message}}</div>
                            @enderror
                        </span>

                        <div class="input-group mb-3">
                            <span class="input-group-text" id="basic-addon1"><i class="fa-solid fa-lock"></i></span>
                            <input type="password" name="password" class="form-control" placeholder="Password" aria-label="Password" aria-describedby="basic-addon1" required>
                        </div>
                        <span class="text-success">
                            @error('password')
                            <div>{{$message}}</div>
                            @enderror
                        </span>

                        <div class="input-group mb-3">
                            <span class="input-group-text" id="basic-addon1"><i class="fa-solid fa-unlock"></i></span>
                            <input type="password" name="con_password" class="form-control" placeholder="Confirm Password" aria-label="Confirm Password" aria-describedby="basic-addon1" required>
                        </div>
                        <span class="text-success">
                            @error('con_password')
                            <div>{{$message}}</div>
                            @enderror
                        </span>

                        <div class="input-group mb-3">
                            <span class="input-group-text" id="basic-addon1"><i class="fa-solid fa-envelope"></i></span>
                            <input type="email" name="email" value="{{ old('email') }}" class="form-control" placeholder="Email" aria-label="Email" aria-describedby="basic-addon1" required>
                        </div>
                        <span class="text-success">
                            @error('email')
                            <div>{{$message}}</div>
                            @enderror
                        </span>

                        <div class="input-group mb-3">
                            <span class="input-group-text" id="basic-addon1"><i class="fa-solid fa-phone"></i></span>
                            <input type="text" name="mobileno" value="{{ old('mobileno') }}" class="form-control" placeholder="Mobile Number" aria-label="Mobile Number" aria-describedby="basic-addon1" required>
                        </div>
                        <span class="text-success">
                            @error('mobileno')
                            <div>{{$message}}</div>
                            @enderror
                        </span>

                        <div class="d-grid gap-2 mt-4">
                            <button class="btn btn-outline-light" type="submit">Register</button>
                        </div>
                    </form>

                    <div class="text-center fs-2 text-white mt-4">
                        <i class="fa-brands fa-square-instagram"></i>
                        <i class="fa-brands fa-square-facebook ms-2 me-2"></i>
                        <i class="fa-brands fa-square-x-twitter"></i>
                    </div>
                    <div>
                        <p class="text-center text-white">Don't Have an account? Register Now..</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

    <script>
      // Check if success session variable exists and trigger SweetAlert
      @if(session('success'))
          Swal.fire({
              title: 'Success!',
              text: '{{ session('success') }}',
              icon: 'success',
              confirmButtonText: 'Okay',
              willClose: () => {
                  // Redirect to home after closing the alert
                  window.location.href = '/'; // Adjust this path based on your app's routing
              }
          });
      @endif
  </script>
</body>
</html>

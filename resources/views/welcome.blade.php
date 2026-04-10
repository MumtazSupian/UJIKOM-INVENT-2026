<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory Management of SMK Wikrama</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #ffffff;
            color: #333;
        }
        .navbar {
            padding: 1.5rem 0;
        }
        .btn-login {
            background-color: #399cff;
            border: none;
            color: #ffffff !important;
            padding: 10px 35px;
            font-size: 1rem;
            font-weight: 400;
            border-radius: 4px;
            transition: background-color 0.3s;
        }
        .btn-login:hover {
            background-color: #2b84e3;
        }
        .hero-section {
            padding-top: 4rem;
            padding-bottom: 2rem;
        }
        .hero-title {
            font-weight: 800;
            font-size: 3rem;
            color: #111;
            line-height: 1.2;
        }
        .hero-subtitle {
            color: #6c757d;
            font-size: 1.05rem;
            margin-top: 1rem;
        }
        .illustration-container {
            margin-top: 3rem;
            text-align: center;
        }
        .illustration-container img {
            max-width: 100%;
            height: auto;
        }
        .footer {
            background-color: #ffffff;
            padding: 5rem 0;
            margin-top: 0;
        }
        .footer h5 {
            font-weight: 600;
            color: #111;
            margin-bottom: 1.5rem;
            font-size: 1.25rem;
        }
        .footer p, 
        .footer a {
            color: #6c757d;
            text-decoration: none;
            font-size: 1rem;
            margin-bottom: 0.5rem;
            display: block;
        }
        .footer p {
            margin-bottom: 0.25rem;
        }
        .footer a:hover {
            color: #2b9aff;
        }
        .footer .text-danger {
            color: #c95151 !important; 
        }
        .footer-logo {
            margin-bottom: 1.5rem;
        }
        
        .social-icon {
            border: none !important;      
            background: none !important;  
            padding: 0;                   
            width: auto;                  
            height: auto;                 
            display: inline-block;        
            color: #555;                  
            font-size: 20px;              
            text-decoration: none;
        }

        .social-icon:hover {
            color: #007bff;              
        }

        .modal-content {
            border: none;
            border-radius: 8px; 
            padding: 2.5rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .modal-title {
            font-weight: 700;
            font-size: 1.75rem;
            text-align: center;
            width: 100%;
            margin-bottom: 2rem;
            color: #111;
        }
        .form-label {
            font-weight: 500;
            color: #333;
            margin-bottom: 0.5rem;
            font-size: 0.95rem;
        }
        .form-control {
            background-color: #f8f9fc;
            border: 1px solid #f1f3f5;
            padding: 0.8rem 1rem;
            border-radius: 4px;
            font-size: 0.95rem;
        }
        .form-control:focus {
            background-color: #fff;
            border-color: #399cff;
            box-shadow: 0 0 0 0.25rem rgba(57, 156, 255, 0.25);
        }
        .btn-close-modal {
            background-color: #ff764c;
            border: none;
            color: white;
            padding: 0.6rem 1.5rem;
            font-weight: 500;
            border-radius: 4px;
            transition: all 0.3s ease;
        }
        .btn-close-modal:hover {
            background-color: #e66842;
            color: white;
        }
        .btn-submit {
            background-color: #52d8a6;
            border: none;
            color: white;
            padding: 0.6rem 1.5rem;
            font-weight: 500;
            border-radius: 4px;
            transition: all 0.3s ease;
        }
        .btn-submit:hover {
            background-color: #4abf93;
            color: white;
        }
        .modal-error-banner {
            background-color: #ffeaea;
            color: #dc3545;
            padding: 1rem;
            border-radius: 4px;
            font-size: 0.9rem;
            margin-bottom: 1.5rem;
        }
        .modal-error-banner ul {
            margin-bottom: 0;
            padding-left: 1.5rem;
        }
        .invalid-feedback {
            font-size: 0.85rem;
            color: #dc3545;
        }
        
        .system-flow-section {
            padding: 5rem 0;
            background-color: #ffffff;
            border-top: 1px solid #f1f3f5; 
        }
        .section-title {
            font-size: 2.5rem;
            font-weight: 700;
            color: #111;
            margin-bottom: 0.5rem;
        }
        .section-subtitle {
            font-size: 1.15rem;
            color: #6c757d;
            margin-bottom: 4rem;
        }
        .flow-img-wrapper {
            height: 280px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.5rem;
        }
        .flow-img-wrapper img {
            max-height: 180px;
            max-width: 80%;
            object-fit: contain;
        }
        .flow-title {
            font-weight: 600;
            font-size: 1.15rem;
            color: #111;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="#">
                <img src="{{ asset('images/logo.png') }}" alt="Logo" height="60">
            </a>
            <div class="d-flex ms-auto">
                <button type="button" class="btn btn-login" data-bs-toggle="modal" data-bs-target="#loginModal">Login</button>
            </div>
        </div>
    </nav>

    <section class="hero-section">
        <div class="container text-center">
            <div class="row justify-content-center">
                <div class="col-lg-10 col-xl-8">
                    <h1 class="hero-title">Inventory Management of<br>SMK Wikrama</h1>
                    <p class="hero-subtitle">Management of incoming and outgoing items at SMK Wikrama Bogor.</p>
                </div>
            </div>
            <div class="illustration-container">
                <img src="{{ asset('images/landing.jpg') }}" alt="Inventory Management Illustration">
            </div>
        </div>
    </section>

    <section class="system-flow-section">
        <div class="container">
            <div class="text-center">
                <h2 class="section-title">Our system flow</h2>
                <p class="section-subtitle">Our inventory system workflow</p>
            </div>
            
            <div class="row g-4 text-center">
                <div class="col-lg-3 col-md-6">
                    <div class="flow-card">
                        <div class="flow-img-wrapper" style="background-color: #040723;">
                            <img src="{{ asset('images/landing1.png') }}" alt="Items Data">
                        </div>
                        <h6 class="flow-title">Items Data</h6>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="flow-card">
                        <div class="flow-img-wrapper" style="background-color: #fbb006;">
                            <img src="{{ asset('images/landing2.png') }}" alt="Management Technician">
                        </div>
                        <h6 class="flow-title">Management Technician</h6>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="flow-card">
                        <div class="flow-img-wrapper" style="background-color: #b9b3e6;">
                            <img src="{{ asset('images/landing3.png') }}" alt="Managed Lending">
                        </div>
                        <h6 class="flow-title">Managed Lending</h6>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="flow-card">
                        <div class="flow-img-wrapper" style="background-color: #65ceaa;">
                            <img src="{{ asset('images/landing4.png') }}" alt="All Can Borrow">
                        </div>
                        <h6 class="flow-title">All Can Borrow</h6>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="footer">
        <div class="container">
            <div class="row justify-content-around">
                <div class="col-lg-3 col-md-4 mb-4 mb-lg-0">
                    <div class="footer-logo">
                        <img src="{{ asset('images/logo.png') }}" alt="Logo" height="60">
                    </div>
                    <p>smkwikrama@sch.id</p>
                    <p>001-7876-2876</p>
                </div>
                
                <div class="col-lg-3 col-md-4 mb-4 mb-lg-0">
                    <h5>Our Guidelines</h5>
                    <ul class="list-unstyled">
                        <li class="mb-3"><a href="#">Terms</a></li>
                        <li class="mb-3"><a href="#" class="text-danger">Privacy policy</a></li>
                        <li class="mb-3"><a href="#">Cookie Policy</a></li>
                        <li><a href="#">Discover</a></li>
                    </ul>
                </div>
                
                <div class="col-lg-3 col-md-4">
                    <h5>Our address</h5>
                    <p>Jalan Wangun Tengah</p>
                    <p>Sindangsari</p>
                    <p class="mb-4">Jawa Barat</p>
                    
                    <div class="d-flex gap-3 mt-4">
                        <a href="#" class="social-icon">
                            <i class="fab fa-facebook"></i>
                        </a>
                        <a href="#" class="social-icon">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="social-icon">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="social-icon">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <style>
        .custom-error-banner {
            background-color: #ffcccc;
            color: #d9534f;
            padding: 15px 20px;
            border-radius: 4px;
            margin-bottom: 20px;
            font-size: 0.9rem;
            font-weight: 500;
        }
        .custom-error-banner ul {
            margin: 0;
            padding: 0;
            list-style: none;
        }
        .custom-error-banner li::before {
            content: "\2022";
            color: #d9534f;
            font-weight: bold;
            display: inline-block; 
            width: 1em;
            margin-left: -1em;
        }
        .custom-error-banner li {
            position: relative;
            padding-left: 1rem;
        }
    </style>

    <div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body p-0">
                    <h5 class="modal-title" id="loginModalLabel">Login</h5>
                    
                    @if ($errors->any())
                        <div class="custom-error-banner">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}">
                        @csrf
                        <div class="mb-4">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" placeholder="Email" autofocus>
                            @error('email')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="mb-4 position-relative">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" placeholder="Password">
                            @error('password')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="d-flex gap-2 mt-4 mt-2">
                            <button type="button" class="btn btn-close-modal" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-submit">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    @if(session('showLoginModal') || $errors->any())
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var myModal = new bootstrap.Modal(document.getElementById('loginModal'));
            myModal.show();
        });
    </script>
    @endif
</body>
</html>

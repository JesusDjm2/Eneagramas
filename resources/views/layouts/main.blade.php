<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Constelaciones & Eneagrama</title>
    <link rel="icon" type="image/png" href="{{ asset('img/favicon.png') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">

</head>

<body>
    {{-- <header class="w-full lg:max-w-4xl max-w-[335px] text-sm mb-6 not-has-[nav]:hidden">
            
        </header> --}}

    <div class="container-fluid d-none d-lg-block border-bottom">
        <div class="row align-items-center py-3 px-xl-5">
            <div class="col-lg-4 text-center">
                <div class="d-inline-flex align-items-center">
                    <i class="fa fa-map-marker-alt text-primary mr-3"></i>
                    <div class="text-left">
                        {{-- <h6 class="font-weight-semi-bold mb-1">Ubicación </h6> --}}
                        <small>Pasaje Esmeralda 200, Cusco, Perú</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 text-center">
                <div class="d-inline-flex align-items-center">
                    <i class="fa fa-envelope text-primary mr-3"></i>
                    <div class="text-left">
                        {{-- <h6 class="font-weight-semi-bold mb-1">Email</h6> --}}
                        <small>info@constelacionesyeneagrama.com</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 text-center">
                <div class="d-inline-flex align-items-center">
                    <i class="fa fa-phone text-primary mr-3"></i>
                    <div class="text-left">
                        {{-- <h6 class="font-weight-semi-bold mb-1">Llámanos</h6> --}}
                        <small>+51 986 606 091</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Topbar End -->

    <!-- Navbar Start -->
    <div class="container mt-3">
        <div class="row">
            <div class="col-lg-3 d-none d-lg-block">
                <a href="{{ route('index') }}">
                    <img src="{{ asset('img/logo-eneagrama.png') }}" alt="Logo Talleres Eneagramas" loading="lazy"
                        width="180px">
                </a>
            </div>
            <div class="col-lg-9">
                <nav class="navbar navbar-expand-lg bg-light navbar-light py-3 py-lg-0 px-0">
                    <a href="" class="text-decoration-none d-block d-lg-none">
                        {{-- <h1 class="m-0"><span class="text-primary">E</span>COURSES</h1> --}}
                        <img src="{{ asset('img/logo-eneagrama.png') }}" alt="Logo Talleres Eneagramas" loading="lazy"
                            width="180px">
                    </a>
                    <button type="button" class="navbar-toggler" data-toggle="collapse" data-target="#navbarCollapse">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse justify-content-between" id="navbarCollapse">
                        <div class="navbar-nav py-0">
                            <a href="{{ route('index') }}" class="nav-item nav-link active">Inicio</a>
                            <a href="{{ route('talleres') }}" class="nav-item nav-link">Nuestros talleres</a>
                            <a href="{{ route('nosotros') }}" class="nav-item nav-link">Nosotros</a>
                            <a href="{{ route('contacto') }}" class="nav-item nav-link">Contáctenos</a>
                            <a href="{{ route('testimonios') }}" class="nav-item nav-link">Testimonios</a>
                            {{-- <div class="nav-item dropdown">
                                <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">Blog</a>
                                <div class="dropdown-menu rounded-0 m-0">
                                    <a href="blog.html" class="dropdown-item">Blog List</a>
                                    <a href="single.html" class="dropdown-item">Blog Detail</a>
                                </div>
                            </div> --}}

                        </div>
                        <a class="btn btn-primary py-2 px-4 ml-auto d-none d-lg-block" href="https://wa.me/51986606091"
                            target="_blank">Escríbenos</a>
                    </div>
                </nav>
            </div>
        </div>
    </div>

    @yield('content')
    <!-- Footer Start -->
    <div class="container-fluid bg-dark text-white py-5 px-sm-3 px-lg-5"">
        <div class="container">
            <div class="row pt-5">
                <div class="col-lg-9 col-md-12">
                    <div class="row">
                        <div class="col-md-6 mb-5">
                            <h5 class="text-primary text-uppercase mb-4" style="letter-spacing: 5px;">Contáctanos</h5>
                            <p><i class="fa fa-map-marker-alt mr-2"></i>Pasaje Esmeralda 200, Cusco, Perú</p>
                            <p><i class="fa fa-phone-alt mr-2"></i> +51 986 606 091</p>
                            <p><i class="fa fa-envelope mr-2"></i>info@constelacionesyeneagrama.com</p>

                        </div>
                        <div class="col-md-6 mb-5">
                            <h5 class="text-primary text-uppercase mb-4" style="letter-spacing: 5px;">Nuestros
                                Talleres</h5>
                            <div class="d-flex flex-column justify-content-start">
                                <a class="text-white mb-2" href="#"><i class="fa fa-angle-right mr-2"></i>
                                    Constelaciones Familiares Grupales
                                </a>
                                <a class="text-white mb-2" href="#"><i class="fa fa-angle-right mr-2"></i>
                                    Reconciliación Biográfica y Eneagrama</a>
                                <a class="text-white mb-2" href="#"><i class="fa fa-angle-right mr-2"></i>
                                    Los ciclos de vida en Septenios</a>
                                <a class="text-white mb-2" href="#"><i class="fa fa-angle-right mr-2"></i>
                                    Antroposofía</a>
                                <a class="text-white" href="#"><i class="fa fa-angle-right mr-2"></i>
                                    Diálogo de saberes</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-12 mb-5">
                    <h5 class="text-primary text-uppercase mb-4" style="letter-spacing: 5px;">Redes</h5>
                    <div class="d-flex justify-content-start mt-4">
                        <a class="btn btn-outline-light btn-square mr-2" target="_blank"
                            href="https://www.facebook.com/constelacionesyeneagrama">
                            <i class="fab fa-facebook-f"></i></a>

                        <a class="btn btn-outline-light btn-square"
                            href="https://www.instagram.com/constelaciones_eneagrama/" target="_blank">
                            <i class="fab fa-instagram"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid bg-dark text-white border-top py-4 px-sm-3 px-md-5"
        style="border-color: rgba(256, 256, 256, .1) !important;">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center text-md-left mb-3 mb-md-0">
                    <p class="m-0 text-white text-center"> Constelaciones & Eneagramas | &copy; Todos los Derechos
                        Reservados. | Diseñado por
                        <a href="#">DJM2</a>
                    </p>
                </div>
                {{-- <div class="col-lg-6 text-center text-md-right">
                <ul class="nav d-inline-flex">
                    <li class="nav-item">
                        <a class="nav-link text-white py-0" href="#">Privacy</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white py-0" href="#">Terms</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white py-0" href="#">FAQs</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white py-0" href="#">Help</a>
                    </li>
                </ul>
            </div> --}}
            </div>
        </div>
    </div>

    <!----Boton wasaa--->
    <!-- Botón flotante de WhatsApp -->
    <a href="https://wa.me/51986606091" class="whatsapp-float" target="_blank" rel="noopener noreferrer"
        title="Chatea con nosotros por WhatsApp">
        <i class="fab fa-whatsapp"></i>
    </a>

    <!-- Footer End -->

    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i
            class="fa fa-angle-double-up"></i></a>


    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="{{ asset('js/main.js') }}"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>
</body>

</html>

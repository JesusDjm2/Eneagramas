@extends('layouts.main')
@section('content')
    <!-- Header Start -->
    <div class="container-fluid page-header" style="margin-bottom: 20px;">
        <div class="container">
            <div class="d-flex flex-column justify-content-center" style="min-height: 300px">
                <h3 class="display-4 text-white text-uppercase">TESTIMONIOS</h3>
                <div class="d-inline-flex text-white">
                    <p class="m-0 text-uppercase"><a class="text-white" href="{{ route('index') }}">Inicio</a></p>
                    <i class="fa fa-angle-double-right pt-1 px-3"></i>
                    <p class="m-0 text-uppercase">Nuestros Talleres</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Team Start -->
    <div class="container-fluid py-5">
        <div class="container pb-3">
            <div class="text-center mb-5">
                <h5 class="text-primary text-uppercase mb-3" style="letter-spacing: 5px;">Talleres</h5>
                <h1>Testimonios</h1>
            </div>
            <div class="container my-5">
                <div class="row align-items-center mb-5">
                    <div class="col-md-4 p-2">
                        <iframe width="100%" height="800" src="https://www.youtube.com/embed/vFUwNhl9A14"
                            title="Testimonio Nely | Constelaciones &amp; Eneagramas" frameborder="0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                            referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                    </div>
                    <div class="col-md-4 p-2">
                        <iframe width="100%" height="800" src="https://www.youtube.com/embed/mpSmCY2klDg"
                            title="Testimonio Andrea | Constelaciones &amp; Eneagramas" frameborder="0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                            referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                    </div>
                    <div class="col-md-4 p-2">
                        <iframe width="100%" height="800" src="https://www.youtube.com/embed/6KD4appRp7s"
                            title="Testimonios Carmen | Taller Constelaciones y Enagrama" frameborder="0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                            referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                    </div>
                </div>
            </div>
            <div class="container my-5">
                <div class="row align-items-center mb-5">
                    <div class="col-md-4 p-2">
                        <iframe width="100%" height="800" src="https://www.youtube.com/embed/oSpq8clMxik"
                            title="Testimonio Naira Tinoco | Testimonio Talleres" frameborder="0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                            referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                    </div>
                    <div class="col-md-4 p-2">
                        <iframe width="100%" height="800" src="https://www.youtube.com/embed/uTvYhQXfRQo"
                            title="Testimonio Raúl | Talleres Constelaciones y Eneagramas" frameborder="0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                            referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                    </div>
                    <div class="col-md-4 p-2">
                        <iframe width="100%" height="800" src="https://www.youtube.com/embed/nsr9EYwmIcY"
                            title="Testimonio Damner | Testimonio Taller Constelaciones y Eneagrama" frameborder="0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                            referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Team End -->

    <div class="container my-5 py-5 px-4 rounded" style="background-color: #f8f4f6; border-left: 6px solid #84004B;">
        <div class="row">
            <div class="col-md-8 mb-4">
                <h3 class="text-uppercase text-primary">Comunícate con nosotros...</h3>
                <p class="mb-2">...o conoce lo que hacemos, participando de nuestros talleres.</p>
                <p>Escríbenos para saber de ti y ampliar la información de tu interés.</p>
            </div>
            <div class="col-md-4">
                <h5 class="text-uppercase text-primary mb-4">Constelaciones y Eneagrama</h5>
                <p class="mb-1"><i class="fas fa-map-marker-alt mr-2"></i>Pasaje Esmeralda 200, Cusco, Perú</p>
                <p class="mb-1">
                    <i class="fab fa-whatsapp mr-2"></i>
                    <a href="https://wa.me/51986606091" target="_blank" style="color: #84004B; text-decoration: none;">
                        +51 986 606 091
                    </a>
                </p>
                <p>
                    <i class="fas fa-envelope mr-2"></i>
                    <a href="mailto:info@constelacionesyeneagrama.com" style="color: #84004B; text-decoration: none;">
                        info@constelacionesyeneagrama.com
                    </a>
                </p>
            </div>
        </div>
    </div>
@endsection

@extends('layouts.main')
@section('content')
    <!-- Header Start -->
    <div class="container-fluid page-header" style="margin-bottom: 90px;">
        <div class="container">
            <div class="d-flex flex-column justify-content-center" style="min-height: 300px">
                <h3 class="display-4 text-white text-uppercase">Nuestros Talleres</h3>
                <div class="d-inline-flex text-white">
                    <p class="m-0 text-uppercase"><a class="text-white" href="{{ route('index') }}">Inicio</a></p>
                    <i class="fa fa-angle-double-right pt-1 px-3"></i>
                    <p class="m-0 text-uppercase">Nuestros Talleres</p>
                </div>
            </div>
        </div>
    </div>
    <!-- Header End -->


    <!-- About Start -->
    {{-- <div class="container-fluid py-5">
        <div class="container py-5">
            <div class="row align-items-center">
                <div class="col-lg-5">
                    <img class="img-fluid rounded mb-4 mb-lg-0" src="img/about.jpg" alt="">
                </div>
                <div class="col-lg-7">
                    <div class="text-left mb-4">
                        <h5 class="text-primary text-uppercase mb-3" style="letter-spacing: 5px;">Nuestros Talleres</h5>
                        <h1>Eneagrama y Reconciliación Biográfica</h1>
                    </div>
                    <p>Aliquyam accusam clita nonumy ipsum sit sea clita ipsum clita, ipsum dolores amet voluptua duo
                        dolores et sit ipsum rebum, sadipscing et erat eirmod diam kasd labore clita est. Diam sanctus
                        gubergren sit rebum clita amet, sea est sea vero sed et. Sadipscing labore tempor at sit dolor clita
                        consetetur diam. Diam ut diam tempor no et, lorem dolore invidunt no nonumy stet ea labore, dolor
                        justo et sit gubergren diam sed sed no ipsum. Sit tempor ut nonumy elitr dolores justo aliquyam
                        ipsum stet</p>
                    <a href="" class="btn btn-primary py-md-2 px-md-4 font-weight-semi-bold mt-2">Learn More</a>
                </div>
            </div>
        </div>
    </div> --}}
    <!-- About End -->

    <!-- De qué trata Eneagramas? de que va todo esto!? 0= -->
    {{-- <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-4">
                <img class="img-fluid rounded mb-4 mb-lg-0" src="{{ asset('img/normal/Eneagrama.webp') }}" alt="Eneagramas">
            </div>
            <div class="col-lg-8">
                <div class="text-left mb-4">
                    <h5 class="text-primary text-uppercase mb-3" style="letter-spacing: 5px;">Taller práctico: Sabiduría
                        de Eneagramas</h5>
                    <h1>¿DE QUÉ SE TRATA ESTE TALLER?</h1>
                </div>
                <p class="text-justify">De conocer y profundizar en la sabiduría del eneagrama, una herramienta que sirve
                    como mapa para
                    conocer los eneatipos o nueve tipos de personalidades del ser humano, propuestos desde estudios
                    tradicionales y corrientes psicológicas contemporáneas sistematizadas por <strong> Ichazo, Naranjo y
                        Hudson.</strong>
                    Con esta herramienta podrás identificar tu tipo de personalidad predominante, reconocer tanto sus
                    virtudes (luz) como sus limitaciones (sombra), para que desde ahí, identifiques tu camino de
                    desarrollo según tu eneatipo, y encuentres estrategias para observarte en conciencia plena y
                    continuar tu proceso de transformación constante.
                </p>
            </div>
        </div>
    </div> --}}

    <!-- Nuestros talleres-->
    <div class="container-fluid py-5">
        <div class="container py-5">
            <div class="text-center mb-5">
                <h5 class="text-primary text-uppercase mb-3" style="letter-spacing: 5px;">Talleres</h5>
                <h1>Elegir taller</h1>
            </div>
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="rounded overflow-hidden mb-2">
                        <img class="img-fluid" src="{{ asset('img/normal/eneagramas-min-01.webp') }}" alt="">
                        <div class="bg-secondary p-4">
                            <div class="d-flex justify-content-between mb-3">
                                <small class="m-0"><i class="fa fa-users text-primary mr-2"></i>25 Students</small>
                                <small class="m-0"><i class="far fa-clock text-primary mr-2"></i>01h 30m</small>
                            </div>
                            <a class="h5" href="">Constelaciones Familiares Grupales</a>
                            <div class="border-top mt-4 pt-4">
                                <div class="d-flex justify-content-between text-justify">
                                    {{-- <h6 class="m-0"><i class="fa fa-star text-primary mr-2"></i>4.5
                                        <small>(250)</small>
                                    </h6>
                                    <h5 class="m-0">$99</h5> --}}
                                    <p>El taller de Constelaciones Familiares es un proceso fenomenológico grupal, donde una
                                        persona (consultante), solicita al constelador, ver algún aspecto de su vida
                                        (familiar, laboral, salud, etc.) El constelador y el consultante eligen
                                        representantes para los aspectos de la consulta de entre las personas que asisten al
                                        taller, de preferencia sin vínculos con el consultante.</p>
                                </div>
                                <a href="" class="btn btn-primary py-md-2 px-md-4 font-weight-semi-bold mt-2">Más
                                    info</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="rounded overflow-hidden mb-2">
                        <img class="img-fluid" src="{{ asset('img/normal/eneagramas-min-02.webp') }}" alt="">
                        <div class="bg-secondary p-4">
                            <div class="d-flex justify-content-between mb-3">
                                <small class="m-0"><i class="fa fa-users text-primary mr-2"></i>25 Students</small>
                                <small class="m-0"><i class="far fa-clock text-primary mr-2"></i>01h 30m</small>
                            </div>
                            <a class="h5" href="">Reconciliación Biográfica y Eneagrama</a>
                            <div class="border-top mt-4 pt-4">
                                <div class="d-flex justify-content-between">
                                    {{-- <h6 class="m-0"><i class="fa fa-star text-primary mr-2"></i>4.5
                                        <small>(250)</small>
                                    </h6>
                                    <h5 class="m-0">$99</h5> --}}
                                    <p class="m-0">
                                        Es un taller grupal que favorece el autoconocimiento, se facilita desde la
                                        comprensión de las 9 personalidades del ser humano, desde su luz y sombra o virtudes
                                        y limidaciones; la comprensión del cerebro triuno o triadas de la personalidad
                                        (sentir, pensar e instinto), sus variantes: social, sexual e indivudal y sus alas
                                        predominantes.
                                    </p>

                                </div>
                                <a href="" class="btn btn-primary py-md-2 px-md-4 font-weight-semi-bold mt-2">Más
                                    info</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="rounded overflow-hidden mb-2">
                        <img class="img-fluid" src="{{ asset('img/normal/eneagramas-min-03.webp') }}" alt="">
                        <div class="bg-secondary p-4">
                            <div class="d-flex justify-content-between mb-3">
                                <small class="m-0"><i class="fa fa-users text-primary mr-2"></i>25 Students</small>
                                <small class="m-0"><i class="far fa-clock text-primary mr-2"></i>01h 30m</small>
                            </div>
                            <a class="h5" href="">Los ciclos de vida en Septenios</a>
                            <div class="border-top mt-4 pt-4">
                                <div class="d-flex justify-content-between">
                                    <h6 class="m-0"><i class="fa fa-star text-primary mr-2"></i>4.5
                                        <small>(250)</small>
                                    </h6>
                                    <h5 class="m-0">$99</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Banner Parallax de contacto -->
    {{-- <div class="container-fluid bg-registration py-5" style="margin: 90px 0;">
        <div class="container py-5">
            <div class="row align-items-center">
                <div class="col-lg-7 mb-5 mb-lg-0">
                    <div class="mb-4">
                        <h5 class="text-primary text-uppercase mb-3" style="letter-spacing: 5px;">Comunícate con nosotros
                        </h5>
                        <h1 class="text-white">O conoce lo que hacemos participando de nuestros talleres</h1>
                    </div>
                    <p class="text-white">IEscríbenos para saber de ti y ampliar la información de tu interés.</p>
                    <ul class="list-inline text-white m-0">
                        <li class="py-2"><i class="fa fa-map-marker-alt text-primary mr-3"></i>Pasaje Esmeralda 200,
                            Cusco, Perú</li>
                        <li class="py-2"><i
                                class="fa fa-envelope text-primary mr-3"></i>info@constelacionesyeneagrama.com </li>
                        <li class="py-2"><i class="fa fa-phone-alt mr-3 text-primary"></i>+51 986 606 091</li>
                    </ul>
                </div>
                <div class="col-lg-5">
                    <div class="card border-0">
                        <div class="card-header bg-light text-center p-4">
                            <h1 class="m-0">Escríbenos</h1>
                        </div>
                        <div class="card-body rounded-bottom bg-primary p-5">
                            <form>
                                <div class="form-group">
                                    <input type="text" class="form-control border-0 p-4" placeholder="Tu nombre"
                                        required="required" />
                                </div>
                                <div class="form-group">
                                    <input type="email" class="form-control border-0 p-4" placeholder="Tu emails"
                                        required="required" />
                                </div>
                                <div class="form-group">
                                    <select class="custom-select border-0 px-4" style="height: 47px;">
                                        <option selected>Selecciona un Taller</option>
                                        <option value="Constelaciones Familiares Grupales">Constelaciones Familiares
                                            Grupales</option>
                                        <option value="Reconciliación Biográfica y Eneagrama">Reconciliación Biográfica y
                                            Eneagrama</option>
                                        <option value="Los ciclos de vida en Septenios">Los ciclos de vida en Septenios
                                        </option>
                                    </select>
                                </div>
                                <div>
                                    <button class="btn btn-dark btn-block border-0 py-3" type="submit">Contactar</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> --}}

    <!-- Blog Start -->
    {{-- <div class="container-fluid py-5">
        <div class="container pt-5 pb-3">
            <div class="text-center mb-5">
                <h5 class="text-primary text-uppercase mb-3" style="letter-spacing: 5px;">Eventos</h5>
                <h1>Nuestros próximos eventos</h1>
            </div>
            <div class="row pb-3">
                <div class="col-lg-4 mb-4">
                    <div class="blog-item position-relative overflow-hidden rounded mb-2">
                        <img class="img-fluid" src="img/blog-1.jpg" alt="">
                        <a class="blog-overlay text-decoration-none" href="">
                            <h5 class="text-white mb-3">Lorem elitr magna stet eirmod labore amet labore clita at ut
                                clita</h5>
                            <p class="text-primary m-0">Jan 01, 2050</p>
                        </a>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="blog-item position-relative overflow-hidden rounded mb-2">
                        <img class="img-fluid" src="img/blog-2.jpg" alt="">
                        <a class="blog-overlay text-decoration-none" href="">
                            <h5 class="text-white mb-3">Lorem elitr magna stet eirmod labore amet labore clita at ut
                                clita</h5>
                            <p class="text-primary m-0">Jan 01, 2050</p>
                        </a>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="blog-item position-relative overflow-hidden rounded mb-2">
                        <img class="img-fluid" src="img/blog-3.jpg" alt="">
                        <a class="blog-overlay text-decoration-none" href="">
                            <h5 class="text-white mb-3">Lorem elitr magna stet eirmod labore amet labore clita at ut
                                clita</h5>
                            <p class="text-primary m-0">Jan 01, 2050</p>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div> --}}

    <!-- Team Start -->
    <div class="container-fluid py-5">
        <div class="container pt-5 pb-3">
            <div class="text-center mb-5">
                <h5 class="text-primary text-uppercase mb-3" style="letter-spacing: 5px;">Talleres</h5>
                <h1>Testimonios</h1>
            </div>
            <div class="container my-5">
                <!-- Bloque 1: Imagen izquierda -->
                <div class="row align-items-center mb-5">
                    <div class="col-md-6">
                        <iframe width="482" height="857" src="https://www.youtube.com/embed/vFUwNhl9A14"
                            title="Testimonio Nely | Constelaciones &amp; Eneagramas" frameborder="0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                            referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                    </div>
                    <div class="col-md-6">
                        <iframe width="482" height="857" src="https://www.youtube.com/embed/mpSmCY2klDg"
                            title="Testimonio Andrea | Constelaciones &amp; Eneagramas" frameborder="0"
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

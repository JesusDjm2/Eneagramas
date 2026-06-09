@extends('layouts.main')
@section('content')
    <!-- Carousel Start -->
    <div class="container-fluid p-0 pb-5 mb-5">
        <div id="header-carousel" class="carousel slide carousel-fade" data-ride="carousel">
            <ol class="carousel-indicators">
                <li data-target="#header-carousel" data-slide-to="0" class="active"></li>
                <li data-target="#header-carousel" data-slide-to="1"></li>
                <li data-target="#header-carousel" data-slide-to="2"></li>
            </ol>
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img class="position-relative w-100" src="{{ asset('img/panoramicos/grupo-mascara-carlos.webp') }}">
                    <div class="carousel-caption d-flex align-items-center justify-content-center">
                        <div class="p-5 text-center" style="width: 100%; max-width: 900px;">
                            <img width="680px" src="{{ asset('img/logo-eneagrama-blanco.png') }}" alt="">
                            <h5 class="text-white text-uppercase mb-md- mt-4">Cuando el individuo es consciente de sí y su
                                sistema, adviene equilibrio.</h5>
                            {{-- <h1 class="display-3 text-white mb-md-4"></h1> --}}
                            <a href="" class="btn btn-primary py-md-2 px-md-4 font-weight-semi-bold mt-2">Saber
                                más</a>
                        </div>
                    </div>
                </div>
                <div class="carousel-item">
                    <img class="position-relative w-100" src="{{ asset('img/panoramicos/Carlos-Andres-Guevar.webp') }}">
                    <div class="carousel-caption d-flex align-items-center justify-content-center">
                        <div class="p-5 text-center" style="width: 100%; max-width: 900px;">
                            <img width="680px" src="{{ asset('img/logo-eneagrama-blanco.png') }}" alt="">
                            <h5 class="text-white text-uppercase mb-md-3 mt-4">Best Online Courses Best Online Learning
                                Platform</h5>
                            <h1 class="display-3 text-white mb-md-4"></h1>
                            <a href="" class="btn btn-primary py-md-2 px-md-4 font-weight-semi-bold mt-2">Saber
                                más</a>
                        </div>
                    </div>
                </div>
                <div class="carousel-item" style="min-height: 300px;">
                    <img class="position-relative w-100" src="{{ asset('img/panoramicos/eneagramas-Cusco-01.webp') }}">
                    <div class="carousel-caption d-flex align-items-center justify-content-center">
                        <div class="p-5 text-center" style="width: 100%; max-width: 900px;">
                            <img width="680px" src="{{ asset('img/logo-eneagrama-blanco.png') }}" alt="">
                            <h5 class="text-white text-uppercase mb-md-3 mt-4">Cuando el individuo es consciente de sí y su
                                sistema, adviene equilibrio.</h5>
                            <h1 class="display-3 text-white mb-md-4"> </h1>
                            <a href="" class="btn btn-primary py-md-2 px-md-4 font-weight-semi-bold mt-2">Saber
                                más</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- De qué trata Eneagramas? de que va todo esto!? 0= -->
    <div class="container">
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
                {{-- <a href="" class="btn btn-primary py-md-2 px-md-4 font-weight-semi-bold mt-2">Learn
                        More</a> --}}
            </div>
        </div>
    </div>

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
    <div class="container-fluid bg-registration py-5" style="margin: 90px 0;">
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
    </div>

    <!-- Blog Start -->
    <div class="container-fluid py-5">
        <div class="container pt-5 pb-3">
            <div class="text-center mb-5">
                <h5 class="text-primary text-uppercase mb-3" style="letter-spacing: 5px;">Eventos</h5>
                <h1>Nuestros próximos eventos</h1>
            </div>

            <div class="row">
                @forelse ($eventos as $evento)
                    <div class="col-12 mb-5">
                        <div class="card h-100 shadow-sm border-1 rounded-4 bg-white">
                            <div class="d-flex flex-column flex-lg-row align-items-start p-3 pt-4 pb-4">
                                <div class="flex-fill col-lg-9">
                                    <h5 class="text-primary fw-bold">{{ $evento->nombre }}</h5>
                                    <p class="mb-0 text-justify">{{ $evento->descripcion }}</p>
                                </div>
                                <div class="mt-3 mt-lg-0 col-lg-3  align-self-lg-center">
                                    <p class="mb-2">
                                        <i class="far fa-calendar-alt me-2 text-primary"></i>
                                        {{ \Carbon\Carbon::parse($evento->fecha)->format('d M Y') }}
                                    </p>
                                    <p class="mb-2">
                                        <i class="far fa-clock me-2 text-primary"></i>
                                        {{ \Carbon\Carbon::parse($evento->hora)->format('h:i A') }}
                                    </p>
                                    <p class="mb-0">
                                        <i class="fas fa-map-marker-alt me-2 text-primary"></i>
                                        {{ $evento->ubicacion }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center">
                        <p class="text-muted">No hay eventos programados por ahora. ¡Vuelve pronto!</p>
                    </div>
                @endforelse
            </div>


        </div>
    </div>

    <!-- Nuestros enfoques -->
    <div class="container-fluid py-5">
        <div class="container pt-5 pb-3">
            <div class="text-center mb-5">
                <h5 class="text-primary text-uppercase mb-3" style="letter-spacing: 5px;">Nuestros</h5>
                <h1>Enfoques</h1>
            </div>
            <div class="container my-5">
                <!-- Bloque 1: Imagen izquierda -->
                <div class="row align-items-center mb-5 seccion-bloque">
                    <div class="col-md-6">
                        <img src="{{ asset('img/normal/enfoque-eneagrama-01.webp') }}" class="img-fluid rounded"
                            alt="Constelaciones Familiares">
                    </div>
                    <div class="col-md-6">
                        <h4>Constelaciones Familiares</h4>
                        <p class="text-justify">
                            Terapia de enfoque sistémico fenomenológico desarrollado por el alemán Bert Hellinger, filósofo,
                            teólogo y psicoterapeuta con estudios en psicoanálisis, terapia gestalt de Fritz Perls, análisis
                            transaccional, entre otros. Este método trabajado en grupo, permite al consultante, identificar
                            los nudos de su sistema familiar asociados a la situación actual que desarmoniza su presente.
                        </p>
                    </div>
                </div>

                <!-- Bloque 2: Imagen derecha -->
                <div class="row align-items-center mb-5 flex-md-row-reverse seccion-bloque">
                    <div class="col-md-6">
                        <img src="{{ asset('img/normal/enfoque-eneagrama-02.webp') }}" class="img-fluid rounded"
                            alt="Constelaciones Familiares">
                    </div>
                    <div class="col-md-6">
                        <h4>Reconciliación Biográfica y desde el Eneagrama</h4>
                        <p class="text-justify">
                            El eneagrama permite identificar 9 tipos de personalidades, desde los rasgos de pensamientos,
                            emociones e impulsos instintivos, es una corriente filósofica sistematizada por el psiquiatra y
                            piscologo George I. Gurdjieff (Armenia), llevada a América por Óscar Ichazo (Bolivia) y
                            relacionada con la psicología por Claudio Naranjo (Chile). El consultante revisa esta
                            herramienta de forma biográfica, desde sus pautas de crianza en la infancia, adolescencia y
                            sistema familiar, relacionado a sus patrones de comportamiento que caracterizan su personalidad
                            actual.
                        </p>
                    </div>
                </div>

                <!-- Bloque 3: Imagen izquierda -->
                <div class="row align-items-center mb-5 seccion-bloque">
                    <div class="col-md-6">
                        <img src="{{ asset('img/normal/enfoque-eneagrama-03.webp') }}" class="img-fluid rounded"
                            alt="Constelaciones Familiares">
                    </div>
                    <div class="col-md-6">
                        <h4>Antroposofía</h4>
                        <p class="text-justify">
                            La antroposofía es una corriente de pensamiento propuesta por el filósofo, educador, artísta y
                            autor literario Rudolf Steiner, austraco-suizo, quien propone la concepción del ser humano,
                            desde la integralidad de sus dimensiones, el pensar, sentir y la voluntad. Estos principios han
                            trascendido a un modelo educativo que promueve comprender el desarrollo de la vida a través de
                            etapas de siete años (septenios), y la relación de estas con las diferentes dimensiones y ciclos
                            de la vida.
                        </p>
                    </div>
                </div>

                <!-- Bloque 4: Imagen derecha -->
                <div class="row align-items-center mb-5 flex-md-row-reverse seccion-bloque">
                    <div class="col-md-6">
                        <img src="{{ asset('img/normal/enfoque-eneagrama-04.webp') }}" class="img-fluid rounded"
                            alt="Constelaciones Familiares">
                    </div>
                    <div class="col-md-6">
                        <h4>Diálogo de saberes</h4>
                        <p class="text-justify">
                            El abogado, educador y filósofo brasileño Paulo Freire, a través de su praxis, propone hacer de
                            la escuela un espacio donde las y los docentes logren dialogar saberes de diferentes
                            cosmovisiones y epistemes, siempre que estas procuren el desarrollo de un ser consciente que
                            desde su individualidad, aporte al trabajo comunitario de la transformación social.
                        </p>
                    </div>
                </div>
            </div>

            {{-- <div class="row">
                <div class="col-md-6 col-lg-3 text-center team mb-4">
                    <div class="team-item rounded overflow-hidden mb-2">
                        <div class="team-img position-relative">
                            <img class="img-fluid" loading="lazy" src="{{ asset('img/team-1.jpg') }}" alt="">
                            <div class="team-social">
                                <a class="btn btn-outline-light btn-square mx-1" href="#"><i
                                        class="fab fa-twitter"></i></a>
                                <a class="btn btn-outline-light btn-square mx-1" href="#"><i
                                        class="fab fa-facebook-f"></i></a>
                                <a class="btn btn-outline-light btn-square mx-1" href="#"><i
                                        class="fab fa-linkedin-in"></i></a>
                            </div>
                        </div>
                        <div class="bg-secondary p-4">
                            <h5>Jhon Doe</h5>
                            <p class="m-0">Web Designer</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 text-center team mb-4">
                    <div class="team-item rounded overflow-hidden mb-2">
                        <div class="team-img position-relative">
                            <img class="img-fluid" src="img/team-2.jpg" alt="">
                            <div class="team-social">
                                <a class="btn btn-outline-light btn-square mx-1" href="#"><i
                                        class="fab fa-twitter"></i></a>
                                <a class="btn btn-outline-light btn-square mx-1" href="#"><i
                                        class="fab fa-facebook-f"></i></a>
                                <a class="btn btn-outline-light btn-square mx-1" href="#"><i
                                        class="fab fa-linkedin-in"></i></a>
                            </div>
                        </div>
                        <div class="bg-secondary p-4">
                            <h5>Jhon Doe</h5>
                            <p class="m-0">Web Designer</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 text-center team mb-4">
                    <div class="team-item rounded overflow-hidden mb-2">
                        <div class="team-img position-relative">
                            <img class="img-fluid" src="img/team-3.jpg" alt="">
                            <div class="team-social">
                                <a class="btn btn-outline-light btn-square mx-1" href="#"><i
                                        class="fab fa-twitter"></i></a>
                                <a class="btn btn-outline-light btn-square mx-1" href="#"><i
                                        class="fab fa-facebook-f"></i></a>
                                <a class="btn btn-outline-light btn-square mx-1" href="#"><i
                                        class="fab fa-linkedin-in"></i></a>
                            </div>
                        </div>
                        <div class="bg-secondary p-4">
                            <h5>Jhon Doe</h5>
                            <p class="m-0">Web Designer</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 text-center team mb-4">
                    <div class="team-item rounded overflow-hidden mb-2">
                        <div class="team-img position-relative">
                            <img class="img-fluid" src="img/team-4.jpg" alt="">
                            <div class="team-social">
                                <a class="btn btn-outline-light btn-square mx-1" href="#"><i
                                        class="fab fa-twitter"></i></a>
                                <a class="btn btn-outline-light btn-square mx-1" href="#"><i
                                        class="fab fa-facebook-f"></i></a>
                                <a class="btn btn-outline-light btn-square mx-1" href="#"><i
                                        class="fab fa-linkedin-in"></i></a>
                            </div>
                        </div>
                        <div class="bg-secondary p-4">
                            <h5>Jhon Doe</h5>
                            <p class="m-0">Web Designer</p>
                        </div>
                    </div>
                </div>
            </div> --}}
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

    <!-- Testimonial Start -->
    {{-- <div class="container-fluid py-5">
        <div class="container py-5">
            <div class="text-center mb-5">
                <h5 class="text-primary text-uppercase mb-3" style="letter-spacing: 5px;">Testimonial</h5>
                <h1>What Say Our Students</h1>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="owl-carousel testimonial-carousel">
                        <div class="text-center">
                            <i class="fa fa-3x fa-quote-left text-primary mb-4"></i>
                            <h4 class="font-weight-normal mb-4">Dolor eirmod diam stet kasd sed. Aliqu rebum est eos.
                                Rebum elitr dolore et eos labore, stet justo sed est sed. Diam sed sed dolor stet amet
                                eirmod eos labore diam</h4>
                            <img class="img-fluid mx-auto mb-3" src="img/testimonial-1.jpg" alt="">
                            <h5 class="m-0">Client Name</h5>
                            <span>Profession</span>
                        </div>
                        <div class="text-center">
                            <i class="fa fa-3x fa-quote-left text-primary mb-4"></i>
                            <h4 class="font-weight-normal mb-4">Dolor eirmod diam stet kasd sed. Aliqu rebum est eos.
                                Rebum elitr dolore et eos labore, stet justo sed est sed. Diam sed sed dolor stet amet
                                eirmod eos labore diam</h4>
                            <img class="img-fluid mx-auto mb-3" src="img/testimonial-2.jpg" alt="">
                            <h5 class="m-0">Client Name</h5>
                            <span>Profession</span>
                        </div>
                        <div class="text-center">
                            <i class="fa fa-3x fa-quote-left text-primary mb-4"></i>
                            <h4 class="font-weight-normal mb-4">Dolor eirmod diam stet kasd sed. Aliqu rebum est eos.
                                Rebum elitr dolore et eos labore, stet justo sed est sed. Diam sed sed dolor stet amet
                                eirmod eos labore diam</h4>
                            <img class="img-fluid mx-auto mb-3" src="img/testimonial-3.jpg" alt="">
                            <h5 class="m-0">Client Name</h5>
                            <span>Profession</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> --}}
    <!-- Testimonial End -->
@endsection

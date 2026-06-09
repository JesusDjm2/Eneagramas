@extends('layouts.main')
@section('content')
    <!-- Header Start -->
    <div class="container-fluid page-header">
        <div class="container">
            <div class="d-flex flex-column justify-content-center" style="min-height: 300px">
                <h3 class="display-4 text-white text-uppercase">Nosotros</h3>
                <div class="d-inline-flex text-white">
                    <p class="m-0 text-uppercase"><a class="text-white" href="{{ route('index') }}">Inicio</a></p>
                    <i class="fa fa-angle-double-right pt-1 px-3"></i>
                    <p class="m-0 text-uppercase">Nosotros</p>
                </div>
            </div>
        </div>
    </div>
    <!-- Header End -->


    <!-- About Start -->
    <div class="container-fluid py-5">
        <div class="container py-5">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <div class="text-left mb-4">
                        <h5 class="text-primary text-uppercase mb-3" style="letter-spacing: 5px;">Mucho gusto</h5>
                        <h1>¡Nosotros somos...!</h1>
                    </div>
                    <p class="text-justify"><strong>Un espacio en constante transformación</strong><br>
                        Este es un espacio en constante camino, gestado e impulsado por y para la integración de la
                        diversidad, de estilos, corrientes y herramientas en pro del desarrollo personal, la consciencia y
                        el encuentro con lo esencial.<br><br>
                        <strong>Estamos en Cusco, Perú</strong><br>
                        En la sierra sur de Perú, en la ciudad del Cusco, contamos con espacio para talleres grupales, el
                        cual es posible gracias al vinculo con el Centro Cultural Pukllasunchis, un proyecto de la
                        Asociación Pukllasunchis, ubicado en la calle Awaqpinta # 563, al costado del Convento Santo
                        Domingo. Paralelamente contamos con un espacio en el Distrito de Santiago, Pasaje Esmeralda, donde
                        se realizan consultas individuales y algunos encuentros con grupos pequeños.<br><br>
                        <strong>Otros lugares también nos reciben</strong><br>
                        También visitamos la bella selva sur del Perú periodicamente, ahí nos hemos vinculado con Janet del
                        Carpio y su grupo de estudio, con quienes cada vez logramos ampliar espacios de reflexión y búsqueda
                        de consciencia. También nos vinculamos con María del Carmen Romeroen Bolivia, para compartir e
                        intercambiar espacios en torno a la Reconciliación Biográfica a través del Eneagrama. Y en Colombia
                        nos seguimos encontrando a través de los espacios propiciados por Alas Colegio y Yoga Hause Cali.
                    </p>
                </div>
                <div class="col-lg-4">
                    <img class="img-fluid rounded mb-4 mb-lg-0" src="img/Coomo-conocii-el-Eneagrama.png" alt="">
                </div>
            </div>
        </div>
    </div>
    <!-- About End -->

    <!-- Banner Parallax de contacto -->
    <div class="container-fluid colibri py-5 mb-5">
        <div class="container py-5">
            <div class="row align-items-center">
                <div class="col-12 text-center">
                    <h2 class="display-5 fw-bold mb-4 text-uppercase text-primary">"Uyway"</h2>
                    <p class="lead fst-italic mx-auto text-white" style="max-width: 1000px; font-size: 1.2rem;">
                        Vocablo quechua que nos recuerda que la vida es un espacio mediante el cual podemos encontrarnos con
                        otros seres, cosmovisiones o experiencias, para criarnos mutuamente, dialogar en saberes y a través
                        de esa interacción, recordarnos la posibilidad de crecer juntos e integralmente.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- De qué trata Eneagramas? de que va todo esto!? 0= -->
    <div class="container">
        <div class="row">
            <div class="col-lg-4">
                 {{-- <img class="img-fluid rounded mb-4 mb-lg-0" src="{{ asset('img/normal/Eneagrama.webp') }}" alt="Eneagramas"> --}}
                <div style="position: sticky; top:3em;">
                    <img class="img-fluid rounded mb-4 mb-lg-0" src="{{ asset('img/normal/Eneagrama.webp') }}"
                        alt="Eneagramas">
                </div>
            </div>
            <div class="col-lg-8">
                <div class="text-left mb-4">
                    <h5 class="text-primary text-uppercase mb-3" style="letter-spacing: 5px;">Construimos comunidad</h5>
                    <h1>Somos</h1>
                </div>
                <p class="text-justify">Una persona ha materializado este espacio, convocando diferentes seres que se unen a
                    esta comunidad, quienes a lo largo del camino aportan por un tiempo, se sostienen una temporada o
                    transitan hacia su propia búsqueda.
                </p>
                <h5 class="text-primary text-uppercase mb-3" style="letter-spacing: 5px;">Carlos andrés guevara zambrano
                </h5>
                <p class="text-justify">
                    Como parte de su búsqueda personal, inicia su formación académica y pedagógica en la Universidad del
                    Valle, Colombia, realizando estudios de Licenciatura en Educación Popular, teniendo como referente los
                    principios de Paulo Freire y el diálogo de saberes, una corriente pedagógica que le permite comprender
                    la educación desde un diálogo intercultural y epistémico, que permita la construcción de una sociedad
                    más tolerante e incluyente.
                </p>
                <p class="text-justify">
                    Desde el 2007 acompaña la formación de niños, niñas, adolescentes, jóvenes y adultos de diferentes
                    contextos socioculturales. Parte de su experiencia pedagógica sucede en el colegio Alas, un espacio
                    donde comprende que la escuela es un espacio de sanación colectiva y social, ahí aprende la filosofía
                    del Eneagrama de parte de sus maestros Hertzel Behar y Pilar Jaramillo.
                </p>
                <p class="text-justify">
                    Paralelamente realiza estudios de especialización en Pedagogía Waldorf en el Colegio Waldorf Luís
                    Horacio Gómez y el Centro Cultural Antroposófico, en su ciudad natal Cali; esta formación le permite
                    comprender la educación como uno de los pilares para el desarrollo de la conciencia y por ende, de una
                    sociedad en más sana y en respeto de todas las dimensiones de la vida.
                </p>
                <p class="text-justify">
                    Llega a Perú en el 2017 y se radica en Cusco en el 2018, donde coordina el área de Investigación de la
                    Escuela Superior Pedagógica Pukllasunchis, acompañando la formación de docentes interculturales
                    bilingües, en su mayoría quechua hablantes de origen indígena y campesino. Es en este entorno cultural,
                    amplia su visión de sanar la historia no sólo individual, sino colectiva, en especial de las y los
                    futuros profesores, quienes por su rol social, son fundamentales para la transformación de una sociedad
                    más equilibrada.
                </p>
                <p class="text-justify">
                    Este momento de vida lo lleva a formarse como Constelador Familiar en el Centro Gaia, en La Paz,
                    Bolivia, con la guía de María del Carmen Romero y Ximena Morales formadas por Bert Hellinger y Tiiu
                    Bolzmann, a quienes reconoce como mentores en la responsabilidad y cuidado que implica sostener la
                    esencia del legado de las Constelaciones Familiares.
                </p>
                <p class="text-justify">
                    Atendiendo a la necesidad de integrar estos elementos desde un sustento teórico y científico, realizó
                    estudios de maestría en Neuropsicología, en la Universidad Alcalá de Henarés y maestría en Investigación
                    Educativa con la Universidad Tech, ambas de España. Estas formaciones le aportaron recursos que
                    actualmente integra en su práxis pedagógica y terapéutica.
                </p>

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
    <div class="container-fluid bg-registration py-5" style="margin-top: 90px;">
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
                                    <input type="email" class="form-control border-0 p-4" placeholder="Tu email"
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
@endsection

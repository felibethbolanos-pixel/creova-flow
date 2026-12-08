
<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Creova Flow</title>

    <meta name="description"
        content="Creova Flow transforma ideas en experiencias digitales mediante diseño, producción audiovisual e inteligencia artificial.">

    <meta name="theme-color" content="#0b0b0b">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Google+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/landing.css?v=16">
    <link rel="manifest" href="manifest.json">
    <link rel="icon" href="icons/icon-192.png">

</head>

<body>


<nav class="navbar navbar-expand-lg navbar-dark fixed-top">

    <div class="container">

        <div class="navbar-top">

            <a class="navbar-brand" href="#inicio">
                Creova <span class="brand-dot">Flow.</span>
            </a>

            <nav class="site-breadcrumb" aria-label="Breadcrumb">
                <ol id="siteBreadcrumb">
                    <li>
                        <a href="#inicio">Inicio</a>
                    </li>
                    <li id="breadcrumbCurrent" aria-current="page">
                        Inicio
                    </li>
                </ol>
            </nav>

            <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#menu"
                aria-controls="menu"
                aria-expanded="false"
                aria-label="Abrir navegación">

                <span class="navbar-toggler-icon"></span>

            </button>

        </div>

        <div class="collapse navbar-collapse" id="menu">

            <ul class="navbar-nav mx-auto">

                <li class="nav-item">
                    <a class="nav-link" href="#inicio" data-crumb="Inicio">
                        Inicio
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#portafolio" data-crumb="Portafolio">
                        Portafolio
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#servicios" data-crumb="Servicios">
                        Servicios
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#quienes-somos" data-crumb="Quiénes somos">
                        Quiénes somos
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#proceso" data-crumb="Proceso">
                        Proceso
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#planes" data-crumb="Planes">
                        Planes
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#contacto" data-crumb="Contáctanos">
                        Contáctanos
                    </a>
                </li>

            </ul>

            <div class="d-flex flex-column flex-lg-row gap-2">

                <a href="acceso.php"
                    class="btn btn-outline-custom">
                    Iniciar sesión
                </a>

                <a href="acceso.php#registro"
                    class="btn btn-light-custom">
                    Crear cuenta
                </a>

            </div>

        </div>

    </div>

</nav>


<header id="inicio" class="hero">

    <div class="container">

        <div class="hero-content">

            <span class="hero-label">
                Estudio creativo · Diseño · Tecnología
            </span>

            <h1>
                Ideas que toman
                <span>forma digital.</span>
            </h1>

            <p class="hero-description">

                Creamos contenido visual, experiencias digitales
                y proyectos creativos que conectan diseño,
                tecnología e inteligencia artificial.

            </p>

            <div class="hero-buttons">

                <a href="#portafolio"
                    class="btn btn-light-custom">

                    Explorar proyectos

                </a>

                <a href="#contacto"
                    class="btn btn-outline-custom">

                    Cuéntanos tu idea

                </a>

            </div>

        </div>


        <div class="hero-visual">

            <img src="assets/images/hero-creova.jpg"
                alt="Proyecto creativo digital de Creova Flow">

            <div class="hero-visual-caption">

                <div>

                    <h3>
                        Creatividad que conecta
                    </h3>

                    <p>
                        Diseño, producción y experiencias digitales.
                    </p>

                </div>

                <a href="#servicios"
                    class="btn btn-outline-custom">

                    Descubrir servicios

                </a>

            </div>

        </div>

    </div>

</header>


<section id="portafolio"
    class="section portfolio-section">

    <div class="container">

        <div class="section-header">

            <span class="section-label">
                01 / Proyectos seleccionados
            </span>

            <h2>
                Ideas convertidas
                en experiencias.
            </h2>

            <p>

                Exploramos diferentes formas de crear contenido
                digital, desde producción audiovisual hasta
                diseño y experiencias tridimensionales.

            </p>

        </div>


        <div class="row g-4">


            <div class="col-md-6 col-lg-4">

                <article class="portfolio-card">

                    <div class="portfolio-image">

                        <img src="assets/images/portfolio-video.jpg"
                            alt="Proyecto de producción audiovisual"
                            loading="lazy">

                    </div>

                    <div class="portfolio-content">

                        <div class="portfolio-category">
                            Video · Producción
                        </div>

                        <h3>
                            Producción audiovisual
                        </h3>

                        <p>
                            Contenido visual para comunicar
                            ideas, productos y marcas.
                        </p>

                    </div>

                </article>

            </div>


            <div class="col-md-6 col-lg-4">

                <article class="portfolio-card">

                    <div class="portfolio-image">

                        <img src="assets/images/portfolio-image.jpg"
                            alt="Proyecto de diseño digital"
                            loading="lazy">

                    </div>

                    <div class="portfolio-content">

                        <div class="portfolio-category">
                            Diseño · Imagen
                        </div>

                        <h3>
                            Arte digital
                        </h3>

                        <p>
                            Imágenes y propuestas visuales
                            para proyectos creativos.
                        </p>

                    </div>

                </article>

            </div>


            <div class="col-md-6 col-lg-4">

                <article class="portfolio-card">

                    <div class="portfolio-image">

                        <img src="assets/images/portfolio-3d.jpg"
                            alt="Proyecto de modelado tridimensional"
                            loading="lazy">

                    </div>

                    <div class="portfolio-content">

                        <div class="portfolio-category">
                            3D · Experiencias
                        </div>

                        <h3>
                            Modelado tridimensional
                        </h3>

                        <p>
                            Objetos, escenarios y experiencias
                            digitales en tres dimensiones.
                        </p>

                    </div>

                </article>

            </div>

        </div>

    </div>

</section>


<section id="servicios"
    class="section services-section">

    <div class="container">

        <div class="section-header">

            <span class="section-label">
                02 / Servicios
            </span>

            <h2>
                Un espacio para
                crear algo diferente.
            </h2>

            <p>

                Integramos herramientas creativas y tecnología
                para desarrollar proyectos digitales
                personalizados.

            </p>

        </div>


        <div class="row g-3">

            <div class="col-md-6 col-lg-4">

                <article class="service-card">

                    <div class="service-number">
                        01
                    </div>

                    <div class="service-media">
                        <img src="assets/images/service-video.jpg"
                            alt="Producción de video en Creova Flow">
                    </div>

                    <h3>
                        Producción de video
                    </h3>

                    <p>
                        Videos promocionales, contenido
                        audiovisual y publicidad digital.
                    </p>

                </article>

            </div>



            <div class="col-md-6 col-lg-4">

                <article class="service-card">

                    <div class="service-number">
                        02
                    </div>

                    <div class="service-media">
                        <img src="assets/images/service-image.jpg"
                            alt="Diseño de imágenes en Creova Flow">
                    </div>

                    <h3>
                        Diseño de imágenes
                    </h3>

                    <p>
                        Arte digital, imágenes creativas
                        y contenido visual para marcas.
                    </p>

                </article>

            </div>


            <div class="col-md-6 col-lg-4">

                <article class="service-card">

                    <div class="service-number">
                        03
                    </div>

                    <div class="service-media">
                        <img src="assets/images/service-3d.jpg"
                            alt="Modelado 3D en Creova Flow">
                    </div>

                    <h3>
                        Modelado 3D
                    </h3>

                    <p>
                        Creación de modelos, objetos,
                        escenarios y recursos tridimensionales.
                    </p>

                </article>

            </div>


            <div class="col-md-6 col-lg-4">

                <article class="service-card">

                    <div class="service-number">
                        04
                    </div>

                    <div class="service-media">
                        <img src="assets/images/service-audio.jpg"
                            alt="Producción de audio en Creova Flow">
                    </div>

                    <h3>
                        Producción de audio
                    </h3>

                    <p>
                        Edición, efectos sonoros y
                        contenido de audio digital.
                    </p>

                </article>

            </div>


            <div class="col-md-6 col-lg-4">

                <article class="service-card">

                    <div class="service-number">
                        05
                    </div>

                    <div class="service-media">
                        <img src="assets/images/service-animation.jpg"
                            alt="Animación en Creova Flow">
                    </div>

                    <h3>
                        Animación
                    </h3>

                    <p>
                        Animaciones 2D, 3D y contenido
                        visual en movimiento.
                    </p>

                </article>

            </div>

            <div class="col-md-6 col-lg-4">

                <article class="service-card">

                    <div class="service-number">
                        06
                    </div>

                    <div class="service-media">
                        <img src="assets/images/service-data.png"
                            alt="Análisis de datos en Creova Flow">
                    </div>

                    <h3>
                        Análisis de datos
                    </h3>

                    <p>
                        Lectura del avance y de los
                        resultados para decidir el siguiente paso.
                    </p>

                </article>

            </div>


            <div class="col-md-6 col-lg-4">

                <article class="service-card">

                    <div class="service-number">
                        07
                    </div>

                    <div class="service-media">
                        <img src="assets/images/service-ai.jpg"
                            alt="Creatividad con IA en Creova Flow">
                    </div>

                    <h3>
                        Creatividad con IA
                    </h3>

                    <p>
                        Ideas, conceptos y contenido
                        generado con herramientas inteligentes.
                    </p>

                </article>

            </div>

        </div>

    </div>

</section>


<section id="quienes-somos"
    class="section about-section">

    <div class="container">

        <div class="section-header">

            <span class="section-label">
                03 / Quiénes somos
            </span>

            <h2>
                Lo que guía
                a Creova Flow.
            </h2>

            <p>
                Somos un estudio creativo que une diseño,
                producción audiovisual e inteligencia artificial
                para convertir ideas en experiencias digitales.
            </p>

        </div>


        <div class="row g-4">

            <div class="col-lg-6">

                <article class="about-card">

                    <span class="about-label">
                        Misión
                    </span>

                    <h3>
                        Transformar ideas en proyectos
                        digitales con forma clara.
                    </h3>

                    <p>
                        Acompañamos a cada cliente desde la
                        propuesta hasta la entrega, con contenido
                        visual, experiencias digitales y
                        seguimiento organizado del avance.
                    </p>

                </article>

            </div>

            <div class="col-lg-6">

                <article class="about-card">

                    <span class="about-label">
                        Visión
                    </span>

                    <h3>
                        Ser el espacio donde creatividad
                        y tecnología trabajan juntas.
                    </h3>

                    <p>
                        Queremos que cada marca encuentre en
                        Creova Flow un lugar para crear algo
                        diferente: diseño, video, audio, 3D
                        e inteligencia artificial en un mismo flujo.
                    </p>

                </article>

            </div>

        </div>


        <div class="about-values">

            <div class="section-header about-values-header">

                <span class="section-label">
                    Valores
                </span>

                <h3>
                    Criterios que sostenemos
                    en cada proyecto.
                </h3>

            </div>

            <div class="row g-3">

                <div class="col-md-6 col-lg-3">

                    <article class="value-card">

                        <span class="value-number">
                            01
                        </span>

                        <h4>
                            Creatividad con propósito
                        </h4>

                        <p>
                            Cada pieza comunica una idea
                            y conecta con quien la ve.
                        </p>

                    </article>

                </div>

                <div class="col-md-6 col-lg-3">

                    <article class="value-card">

                        <span class="value-number">
                            02
                        </span>

                        <h4>
                            Claridad
                        </h4>

                        <p>
                            Procesos definidos, comunicación
                            abierta y avances fáciles de seguir.
                        </p>

                    </article>

                </div>

                <div class="col-md-6 col-lg-3">

                    <article class="value-card">

                        <span class="value-number">
                            03
                        </span>

                        <h4>
                            Tecnología útil
                        </h4>

                        <p>
                            Usamos herramientas digitales e IA
                            para potenciar el resultado, no para
                            complicarlo.
                        </p>

                    </article>

                </div>

                <div class="col-md-6 col-lg-3">

                    <article class="value-card">

                        <span class="value-number">
                            04
                        </span>

                        <h4>
                            Cuidado en la entrega
                        </h4>

                        <p>
                            Revisamos el trabajo hasta que
                            el proyecto quede listo para usarse.
                        </p>

                    </article>

                </div>

            </div>

        </div>


        <div class="about-values team-block">

            <div class="section-header about-values-header">

                <span class="section-label">
                    Equipo fundador
                </span>

                <h3>
                    Las personas detrás
                    de Creova Flow.
                </h3>

            </div>

            <div class="row g-4">

            <div class="col-md-6 col-lg-3">

                <article class="team-card">

                    <div class="team-photo">
                        <img src="assets/images/team-felibeth.jpg"
                            alt="Felibeth Bolaños Altamirano"
                            loading="lazy">
                    </div>

                    <span class="team-role">
                        Directora general y fundadora
                    </span>

                    <h3>
                        Felibeth Bolaños Altamirano
                    </h3>

                    <p>
                        Lidera la visión de Creova Flow, la
                        estrategia de cada proyecto y la
                        relación con clientes y aliados.
                    </p>

                </article>

            </div>

            <div class="col-md-6 col-lg-3">

                <article class="team-card">

                    <div class="team-photo">
                        <img src="assets/images/team-valeria.jpg"
                            alt="Valeria Pérez Tecayehuatl"
                            loading="lazy">
                    </div>

                    <span class="team-role">
                        Directora creativa
                    </span>

                    <h3>
                        Valeria Pérez Tecayehuatl
                    </h3>

                    <p>
                        Define la identidad visual, el diseño
                        de imagen y el lenguaje creativo de
                        las campañas y entregables.
                    </p>

                </article>

            </div>

            <div class="col-md-6 col-lg-3">

                <article class="team-card">

                    <div class="team-photo">
                        <img src="assets/images/team-cesar.jpg"
                            alt="César Delgado Hernández"
                            loading="lazy">
                    </div>

                    <span class="team-role">
                        Desarrollador full stack
                    </span>

                    <h3>
                        César Delgado Hernández
                    </h3>

                    <p>
                        Construye la plataforma, las
                        experiencias web progresivas y las
                        herramientas que sostienen el flujo
                        de trabajo.
                    </p>

                </article>

            </div>

            <div class="col-md-6 col-lg-3">

                <article class="team-card">

                    <div class="team-photo">
                        <img src="assets/images/team-alejandro.jpg"
                            alt="Alejandro Acametitla Hernández"
                            loading="lazy">
                    </div>

                    <span class="team-role">
                        Productor audiovisual
                    </span>

                    <h3>
                        Alejandro Acametitla Hernández
                    </h3>

                    <p>
                        Coordina video, audio y animación
                        para convertir cada idea en contenido
                        listo para publicar.
                    </p>

                </article>

            </div>

            </div>

        </div>

    </div>

</section>


<section id="proceso"
    class="section process-section">

    <div class="container">

        <div class="section-header">

            <span class="section-label">
                04 / Nuestro proceso
            </span>

            <h2>
                De la idea
                al resultado.
            </h2>

            <p>

                Cada proyecto sigue un proceso organizado
                para mantener claridad, comunicación
                y seguimiento.

            </p>

        </div>


        <div class="row g-4">


            <div class="col-md-6">

                <article class="process-item">

                    <div class="row">

                        <div class="col-2">

                            <span class="process-number">
                                01
                            </span>

                        </div>

                        <div class="col-10">

                            <h3>
                                Cuéntanos tu idea
                            </h3>

                            <p>
                                Recibimos tu solicitud y
                                conocemos lo que necesitas.
                            </p>

                        </div>

                    </div>

                </article>

            </div>


            <div class="col-md-6">

                <article class="process-item">

                    <div class="row">

                        <div class="col-2">

                            <span class="process-number">
                                02
                            </span>

                        </div>

                        <div class="col-10">

                            <h3>
                                Diseñamos la propuesta
                            </h3>

                            <p>
                                Definimos las características
                                y el enfoque de tu proyecto.
                            </p>

                        </div>

                    </div>

                </article>

            </div>


            <div class="col-md-6">

                <article class="process-item">

                    <div class="row">

                        <div class="col-2">

                            <span class="process-number">
                                03
                            </span>

                        </div>

                        <div class="col-10">

                            <h3>
                                Creamos y desarrollamos
                            </h3>

                            <p>
                                Trabajamos en el contenido
                                y damos seguimiento al avance.
                            </p>

                        </div>

                    </div>

                </article>

            </div>


            <div class="col-md-6">

                <article class="process-item">

                    <div class="row">

                        <div class="col-2">

                            <span class="process-number">
                                04
                            </span>

                        </div>

                        <div class="col-10">

                            <h3>
                                Revisamos y entregamos
                            </h3>

                            <p>
                                Revisamos el resultado y
                                preparamos la entrega final.
                            </p>

                        </div>

                    </div>

                </article>

            </div>

        </div>

    </div>

</section>


<section id="planes"
    class="section plans-section">

    <div class="container">

        <div class="section-header">

            <span class="section-label">
                05 / Soluciones
            </span>

            <h2>
                Un proyecto para
                cada necesidad.
            </h2>

            <p>

                Conoce nuestras opciones y solicita
                una propuesta de acuerdo con
                las características de tu proyecto.

            </p>

        </div>


        <div class="row g-4">


            <!-- Plan 1 -->

            <div class="col-md-6 col-lg-4">

                <article class="plan-card">

                    <span class="plan-label">
                        Individual
                    </span>

                    <h3>
                        Básico
                    </h3>

                    <p>
                        Para proyectos creativos
                        de alcance individual.
                    </p>

                    <ul>

                        <li>
                            Solicitud de proyecto
                        </li>

                        <li>
                            Seguimiento de trabajo
                        </li>

                        <li>
                            Entrega digital
                        </li>

                    </ul>

                    <a href="acceso.php#registro"
                        class="btn btn-outline-custom w-100">

                        Crear cuenta

                    </a>

                </article>

            </div>


            <!-- Plan 2 -->

            <div class="col-md-6 col-lg-4">

                <article class="plan-card featured">

                    <span class="plan-label">
                        Creadores y negocios
                    </span>

                    <h3>
                        Profesional
                    </h3>

                    <p>
                        Para proyectos que requieren
                        mayor producción y seguimiento.
                    </p>

                    <ul>

                        <li>
                            Servicios creativos
                        </li>

                        <li>
                            Seguimiento personalizado
                        </li>

                        <li>
                            Revisiones de contenido
                        </li>

                    </ul>

                    <a href="acceso.php#registro"
                        class="btn btn-accent w-100">

                        Crear cuenta

                    </a>

                </article>

            </div>


            <!-- Plan 3 -->

            <div class="col-md-6 col-lg-4">

                <article class="plan-card">

                    <span class="plan-label">
                        Empresas
                    </span>

                    <h3>
                        Empresarial
                    </h3>

                    <p>
                        Para necesidades creativas
                        personalizadas y recurrentes.
                    </p>

                    <ul>

                        <li>
                            Proyectos personalizados
                        </li>

                        <li>
                            Producción recurrente
                        </li>

                        <li>
                            Atención personalizada
                        </li>

                    </ul>

                    <a href="acceso.php#registro"
                        class="btn btn-outline-custom w-100">

                        Crear cuenta

                    </a>

                </article>

            </div>

        </div>

    </div>

</section>

<section id="contacto"
    class="section contact-section">

    <div class="container">

        <div class="section-header">

            <span class="section-label">
                06 / Contáctanos
            </span>

            <h2>
                Cuéntanos tu idea.
            </h2>

            <p>
                Escríbenos, llámanos o visita nuestra
                ubicación. Respondemos con una propuesta
                clara para tu proyecto.
            </p>

        </div>


        <div class="row g-4 align-items-stretch">

            <div class="col-lg-5">

                <div class="contact-details">

                    <article class="contact-detail">
                        <span class="contact-detail-label">Correo</span>
                        <a href="mailto:contacto@dxzsolution.com">contacto@dxzsolution.com</a>
                        <a href="mailto:creovaflow@dxzsolution.com">creovaflow@dxzsolution.com</a>
                    </article>

                    <article class="contact-detail">
                        <span class="contact-detail-label">Teléfono</span>
                        <a href="tel:+522221234567">+52 222 123 4567</a>
                        <a href="tel:+522229876543">+52 222 987 6543</a>
                    </article>

                    <article class="contact-detail">
                        <span class="contact-detail-label">Ubicación</span>
                        <p>
                            Av. Juárez 1708, La Paz,<br>
                            72160 Puebla, Pue., México
                        </p>
                    </article>

                    <div class="contact-map">
                        <iframe
                            title="Ubicación de Creova Flow en Puebla"
                            src="https://maps.google.com/maps?q=Av.%20Ju%C3%A1rez%201708%2C%20Puebla%2C%20Mexico&t=&z=15&ie=UTF8&iwloc=&output=embed"
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            allowfullscreen></iframe>
                    </div>

                </div>

            </div>

            <div class="col-lg-7">

                <form id="contactForm" class="contact-form" novalidate>

                    <div class="row g-3">

                        <div class="col-md-6">
                            <label for="contactName">Nombre</label>
                            <input id="contactName" name="nombre" type="text" class="form-control" required autocomplete="name">
                        </div>

                        <div class="col-md-6">
                            <label for="contactEmail">Correo</label>
                            <input id="contactEmail" name="correo" type="email" class="form-control" required autocomplete="email">
                        </div>

                        <div class="col-md-6">
                            <label for="contactPhone">Teléfono</label>
                            <input id="contactPhone" name="telefono" type="tel" class="form-control" autocomplete="tel">
                        </div>

                        <div class="col-md-6">
                            <label for="contactSubject">Asunto</label>
                            <input id="contactSubject" name="asunto" type="text" class="form-control" required>
                        </div>

                        <div class="col-12">
                            <label for="contactMessage">Mensaje</label>
                            <textarea id="contactMessage" name="mensaje" class="form-control" rows="6" required></textarea>
                        </div>

                    </div>

                    <p id="contactFormAlert" class="contact-form-alert d-none" role="status"></p>

                    <div class="contact-form-actions">
                        <button type="submit" class="btn btn-light-custom">
                            Enviar mensaje
                        </button>
                        <a href="acceso.php#registro" class="btn btn-outline-custom">
                            Crear cuenta
                        </a>
                    </div>

                </form>

            </div>

        </div>

    </div>

</section>


<footer class="footer">

    <div class="container">

        <div class="row align-items-center">

            <div class="col-md-6">

                <div class="footer-brand">

                    Creova <span class="brand-dot">Flow.</span>

                </div>

                <p>
                    Diseño, creatividad y experiencias digitales.
                </p>

            </div>


            <div class="col-md-6">

                <div class="footer-links justify-content-md-end">

                    <a href="#inicio">
                        Inicio
                    </a>

                    <a href="#portafolio">
                        Portafolio
                    </a>

                    <a href="#servicios">
                        Servicios
                    </a>

                    <a href="#quienes-somos">
                        Quiénes somos
                    </a>

                    <a href="#contacto">
                        Contáctanos
                    </a>

                </div>

            </div>

        </div>


        <div class="mt-4 pt-4 border-top border-secondary">

            <p>
                © 2026 Creova Flow. Todos los derechos reservados.
            </p>

        </div>

    </div>

</footer>


<script src="assets/js/bootstrap.bundle.min.js"></script>
<script>
    if ("serviceWorker" in navigator) {
        window.addEventListener("load", () => {
            navigator.serviceWorker.register("service-worker.js").catch(() => {});
        });
    }

    (function () {
        const current = document.getElementById("breadcrumbCurrent");
        const labels = {
            inicio: "Inicio",
            portafolio: "Portafolio",
            servicios: "Servicios",
            "quienes-somos": "Quiénes somos",
            proceso: "Proceso",
            planes: "Planes",
            contacto: "Contáctanos"
        };
        const sections = Object.keys(labels)
            .map(id => document.getElementById(id))
            .filter(Boolean);

        function setCrumb(label) {
            if (current) {
                current.textContent = label;
            }
        }

        function fromHash() {
            const id = (location.hash || "#inicio").replace("#", "");
            setCrumb(labels[id] || "Inicio");
        }

        document.querySelectorAll(".nav-link[data-crumb]").forEach(link => {
            link.addEventListener("click", () => {
                setCrumb(link.getAttribute("data-crumb") || "Inicio");
            });
        });

        window.addEventListener("hashchange", fromHash);

        if ("IntersectionObserver" in window && sections.length) {
            const observer = new IntersectionObserver(entries => {
                const visible = entries
                    .filter(entry => entry.isIntersecting)
                    .sort((a, b) => b.intersectionRatio - a.intersectionRatio)[0];

                if (visible && visible.target && labels[visible.target.id]) {
                    setCrumb(labels[visible.target.id]);
                }
            }, {
                rootMargin: "-30% 0px -55% 0px",
                threshold: [0.15, 0.35, 0.55]
            });

            sections.forEach(section => observer.observe(section));
        }

        fromHash();

        const form = document.getElementById("contactForm");
        const alertBox = document.getElementById("contactFormAlert");

        if (form && alertBox) {
            form.addEventListener("submit", event => {
                event.preventDefault();

                if (!form.checkValidity()) {
                    alertBox.classList.remove("d-none", "is-ok");
                    alertBox.classList.add("is-error");
                    alertBox.textContent = "Completa los campos obligatorios para enviar el mensaje.";
                    form.reportValidity();
                    return;
                }

                const nombre = document.getElementById("contactName").value.trim();
                const correo = document.getElementById("contactEmail").value.trim();
                const telefono = document.getElementById("contactPhone").value.trim();
                const asunto = document.getElementById("contactSubject").value.trim();
                const mensaje = document.getElementById("contactMessage").value.trim();
                const body = [
                    "Nombre: " + nombre,
                    "Correo: " + correo,
                    "Teléfono: " + (telefono || "No indicado"),
                    "",
                    mensaje
                ].join("\n");

                window.location.href = "mailto:contacto@dxzsolution.com"
                    + "?subject=" + encodeURIComponent("Creova Flow · " + asunto)
                    + "&body=" + encodeURIComponent(body);

                alertBox.classList.remove("d-none", "is-error");
                alertBox.classList.add("is-ok");
                alertBox.textContent = "Se abrió tu correo para enviar el mensaje. Si no se abre, escribe a contacto@dxzsolution.com.";
                form.reset();
            });
        }
    })();
</script>

</body>

</html>

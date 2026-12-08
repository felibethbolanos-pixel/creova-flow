<?php

require __DIR__ . '/lib/flow.php';

flow_boot();
$contactToken = flow_token();

?>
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
    <link rel="stylesheet" href="assets/css/landing.css?v=22">
    <link rel="manifest" href="manifest.json">
    <link rel="icon" href="icons/icon-192.png">

</head>

<body>


<nav class="navbar navbar-expand-lg navbar-dark fixed-top">

    <div class="container">

        <a class="navbar-brand" href="#inicio">
            Creova <span class="brand-dot">Flow.</span>
        </a>

        <button class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#menu"
            aria-controls="menu"
            aria-expanded="false"
            aria-label="Abrir navegación">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse" id="menu">

            <ul class="navbar-nav mx-auto">

                <li class="nav-item">
                    <a class="nav-link" href="#inicio">
                        Inicio
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#portafolio">
                        Portafolio
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#servicios">
                        Servicios
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#quienes-somos">
                        Quiénes somos
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#proceso">
                        Proceso
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#planes">
                        Planes
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#contacto">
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
                digital: video, diseño, modelado 3D y
                análisis de datos.

            </p>

        </div>


        <div class="row g-4">


            <div class="col-md-6 col-lg-3">

                <article class="portfolio-card">

                    <div class="portfolio-image">

                        <img src="assets/images/portfolio-video.jpg?v=21"
                            alt="Proyecto de producción de video"
                            loading="lazy">

                    </div>

                    <div class="portfolio-content">

                        <div class="portfolio-category">
                            Video · Producción
                        </div>

                        <h3>
                            Producción de video
                        </h3>

                        <p>
                            Creación, edición y postproducción
                            audiovisual con apoyo de IA.
                        </p>

                        <p class="portfolio-tech">
                            Tecnologías: Premiere / DaVinci · IA · VFX
                        </p>

                    </div>

                </article>

            </div>


            <div class="col-md-6 col-lg-3">

                <article class="portfolio-card">

                    <div class="portfolio-image">

                        <img src="assets/images/portfolio-image.jpg?v=21"
                            alt="Proyecto de diseño de imágenes"
                            loading="lazy">

                    </div>

                    <div class="portfolio-content">

                        <div class="portfolio-category">
                            Diseño · Imagen
                        </div>

                        <h3>
                            Diseño de imágenes
                        </h3>

                        <p>
                            Generación y edición de imágenes
                            originales con inteligencia artificial.
                        </p>

                        <p class="portfolio-tech">
                            Tecnologías: IA generativa · Color · Retoque
                        </p>

                    </div>

                </article>

            </div>


            <div class="col-md-6 col-lg-3">

                <article class="portfolio-card">

                    <div class="portfolio-image">

                        <img src="assets/images/portfolio-3d.jpg?v=21"
                            alt="Proyecto de modelado 3D"
                            loading="lazy">

                    </div>

                    <div class="portfolio-content">

                        <div class="portfolio-category">
                            3D · Modelado
                        </div>

                        <h3>
                            Modelado 3D
                        </h3>

                        <p>
                            Creación de modelos, objetos y
                            personajes tridimensionales.
                        </p>

                        <p class="portfolio-tech">
                            Tecnologías: Blender · Modelado · Render
                        </p>

                    </div>

                </article>

            </div>


            <div class="col-md-6 col-lg-3">

                <article class="portfolio-card">

                    <div class="portfolio-image">

                        <img src="assets/images/portfolio-data.jpg?v=21"
                            alt="Proyecto de análisis de datos"
                            loading="lazy">

                    </div>

                    <div class="portfolio-content">

                        <div class="portfolio-category">
                            Datos · Análisis
                        </div>

                        <h3>
                            Análisis de datos
                        </h3>

                        <p>
                            Tableros e indicadores para leer
                            resultados y decidir el siguiente paso.
                        </p>

                        <p class="portfolio-tech">
                            Tecnologías: Dashboards · BI · Visualización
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
                    <div class="service-number">01</div>
                    <div class="service-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="5" width="18" height="14" rx="2"></rect>
                            <path d="m10 9 5 3-5 3z"></path>
                        </svg>
                    </div>
                    <h3>Producción de video</h3>
                </article>
            </div>

            <div class="col-md-6 col-lg-4">
                <article class="service-card">
                    <div class="service-number">02</div>
                    <div class="service-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="3" width="18" height="18" rx="3"></rect>
                            <circle cx="8.5" cy="8.5" r="1.5"></circle>
                            <path d="m21 15-5-5L5 21"></path>
                        </svg>
                    </div>
                    <h3>Diseño de imágenes</h3>
                </article>
            </div>

            <div class="col-md-6 col-lg-4">
                <article class="service-card">
                    <div class="service-number">03</div>
                    <div class="service-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m12 3 9 5-9 5-9-5z"></path>
                            <path d="m3 12 9 5 9-5"></path>
                            <path d="m3 16 9 5 9-5"></path>
                        </svg>
                    </div>
                    <h3>Modelado 3D</h3>
                </article>
            </div>

            <div class="col-md-6 col-lg-4">
                <article class="service-card">
                    <div class="service-number">04</div>
                    <div class="service-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M2 12h3l3-8 5 16 3-8h3"></path>
                        </svg>
                    </div>
                    <h3>Producción de audio</h3>
                </article>
            </div>

            <div class="col-md-6 col-lg-4">
                <article class="service-card">
                    <div class="service-number">05</div>
                    <div class="service-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="9"></circle>
                            <path d="m10 8 6 4-6 4z"></path>
                        </svg>
                    </div>
                    <h3>Animación</h3>
                </article>
            </div>

            <div class="col-md-6 col-lg-4">
                <article class="service-card">
                    <div class="service-number">06</div>
                    <div class="service-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 19V5"></path>
                            <path d="M4 19h16"></path>
                            <path d="M8 16v-5"></path>
                            <path d="M12 16V8"></path>
                            <path d="M16 16v-3"></path>
                        </svg>
                    </div>
                    <h3>Análisis de datos</h3>
                </article>
            </div>

            <div class="col-md-6 col-lg-4">
                <article class="service-card">
                    <div class="service-number">07</div>
                    <div class="service-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 3v3"></path>
                            <path d="M12 18v3"></path>
                            <path d="M3 12h3"></path>
                            <path d="M18 12h3"></path>
                            <circle cx="12" cy="12" r="5"></circle>
                        </svg>
                    </div>
                    <h3>Creatividad con IA</h3>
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

                <form id="contactForm" class="contact-form" novalidate data-token="<?php echo htmlspecialchars($contactToken, ENT_QUOTES, 'UTF-8'); ?>">

                    <div class="row g-3">

                        <div class="col-md-6">
                            <label for="contactName">Nombre</label>
                            <input id="contactName" name="nombre" type="text" class="form-control" required autocomplete="name" maxlength="120">
                        </div>

                        <div class="col-md-6">
                            <label for="contactEmail">Correo</label>
                            <input id="contactEmail" name="correo" type="email" class="form-control" required autocomplete="email" maxlength="160">
                        </div>

                        <div class="col-md-6">
                            <label for="contactPhone">Teléfono</label>
                            <input id="contactPhone" name="telefono" type="tel" class="form-control" autocomplete="tel" maxlength="40">
                        </div>

                        <div class="col-md-6">
                            <label for="contactSubject">Asunto</label>
                            <input id="contactSubject" name="asunto" type="text" class="form-control" required maxlength="160">
                        </div>

                        <div class="col-12">
                            <label for="contactMessage">Mensaje</label>
                            <textarea id="contactMessage" name="mensaje" class="form-control" rows="6" required maxlength="4000"></textarea>
                        </div>

                        <div class="contact-honeypot" aria-hidden="true">
                            <label for="contactCompany">Empresa web</label>
                            <input id="contactCompany" name="empresa_web" type="text" tabindex="-1" autocomplete="off">
                        </div>

                    </div>

                    <p id="contactFormAlert" class="contact-form-alert d-none" role="status"></p>

                    <div class="contact-form-actions">
                        <button type="submit" id="contactSubmit" class="btn btn-light-custom">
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
        const form = document.getElementById("contactForm");
        const alertBox = document.getElementById("contactFormAlert");
        const submitBtn = document.getElementById("contactSubmit");

        if (!form || !alertBox || !submitBtn) {
            return;
        }

        let token = form.getAttribute("data-token") || "";

        function showAlert(message, ok) {
            alertBox.textContent = message || "";
            alertBox.classList.toggle("d-none", !message);
            alertBox.classList.toggle("is-ok", Boolean(ok));
            alertBox.classList.toggle("is-error", Boolean(message) && !ok);
        }

        form.addEventListener("submit", async event => {
            event.preventDefault();
            showAlert("");

            if (!form.checkValidity()) {
                showAlert("Completa los campos obligatorios para enviar el mensaje.", false);
                form.reportValidity();
                return;
            }

            const payload = {
                nombre: document.getElementById("contactName").value.trim(),
                correo: document.getElementById("contactEmail").value.trim(),
                telefono: document.getElementById("contactPhone").value.trim(),
                asunto: document.getElementById("contactSubject").value.trim(),
                mensaje: document.getElementById("contactMessage").value.trim(),
                empresa_web: document.getElementById("contactCompany").value.trim()
            };

            submitBtn.disabled = true;
            submitBtn.textContent = "Enviando...";

            try {
                const response = await fetch("api/index.php?action=contact", {
                    method: "POST",
                    headers: {
                        "Accept": "application/json",
                        "Content-Type": "application/json",
                        "X-Creova-Token": token
                    },
                    credentials: "same-origin",
                    body: JSON.stringify(payload)
                });

                const raw = await response.text();
                let data = {};

                try {
                    data = JSON.parse(raw);
                } catch (error) {
                    throw new Error("No se pudo leer la respuesta del servidor.");
                }

                if (data.token) {
                    token = data.token;
                    form.setAttribute("data-token", token);
                }

                if (!response.ok || data.success === false) {
                    throw new Error(data.message || "No se pudo enviar el mensaje.");
                }

                form.reset();
                showAlert(data.message || "Mensaje enviado. Te contactaremos pronto.", true);
            } catch (error) {
                showAlert(error.message || "No se pudo enviar el mensaje.", false);
            } finally {
                submitBtn.disabled = false;
                submitBtn.textContent = "Enviar mensaje";
            }
        });
    })();
</script>

</body>

</html>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IBI Jícama - Invernadero Inteligente</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --green-primary: #606C38;
            --green-dark: #283618;
            --cream: #FEFAE0;
            --gold: #DDA15E;
            --orange: #BC6C25;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--cream);
            color: var(--green-dark);
            overflow-x: hidden;
        }

        /* Navbar */
        nav {
            position: fixed;
            top: 0;
            width: 100%;
            background: linear-gradient(to bottom, rgba(255, 255, 255, 0.98), rgba(248, 248, 248, 0.95));
            backdrop-filter: blur(15px);
            padding: 1.2rem 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 1000;
            box-shadow: 0 4px 30px rgba(40, 54, 24, 0.08);
            border-bottom: 1px solid rgba(96, 108, 56, 0.1);
        }

        .logo {
            font-size: 2rem;
            font-weight: 800;
            color: var(--green-dark);
            display: flex;
            align-items: center;
            gap: 0.8rem;
            letter-spacing: -0.5px;
        }

        .logo i {
            color: var(--orange);
            font-size: 2.2rem;
            filter: drop-shadow(0 2px 4px rgba(188, 108, 37, 0.3));
        }

        .nav-links {
            display: flex;
            gap: 2rem;
            list-style: none;
        }

        .nav-links a {
            color: var(--green-dark);
            text-decoration: none;
            font-weight: 600;
            font-size: 1.05rem;
            transition: all 0.3s;
            position: relative;
            padding: 0.5rem 0;
        }

        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--orange), var(--gold));
            transition: width 0.3s;
            border-radius: 2px;
        }

        .nav-links a:hover {
            color: var(--orange);
        }

        .nav-links a:hover::after {
            width: 100%;
        }

        .menu-toggle {
            display: none;
            font-size: 1.5rem;
            color: var(--green-dark);
            cursor: pointer;
        }

        /* Hero Section */
        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 10rem 5% 4rem;
            background: linear-gradient(135deg, #FEFAE0 0%, #F5EDD0 50%, rgba(221, 161, 94, 0.15) 100%);
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: -30%;
            right: -15%;
            width: 1000px;
            height: 1000px;
            background: radial-gradient(circle, rgba(188, 108, 37, 0.15) 0%, rgba(221, 161, 94, 0.1) 40%, transparent 70%);
            border-radius: 50%;
            animation: float 25s infinite ease-in-out;
            filter: blur(40px);
        }

        .hero::after {
            content: '';
            position: absolute;
            bottom: -20%;
            left: -10%;
            width: 800px;
            height: 800px;
            background: radial-gradient(circle, rgba(96, 108, 56, 0.1) 0%, transparent 60%);
            border-radius: 50%;
            animation: float 20s infinite ease-in-out reverse;
            filter: blur(50px);
        }

        @keyframes float {
            0%, 100% { transform: translate(0, 0) rotate(0deg) scale(1); }
            33% { transform: translate(30px, -40px) rotate(120deg) scale(1.1); }
            66% { transform: translate(-40px, 30px) rotate(240deg) scale(0.95); }
        }

        .hero-content {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            align-items: center;
            position: relative;
            z-index: 1;
        }

        .hero-text h1 {
            font-size: 4.5rem;
            color: var(--green-dark);
            margin-bottom: 1.5rem;
            line-height: 1.1;
            font-weight: 900;
            letter-spacing: -2px;
        }

        .hero-text .highlight {
            background: linear-gradient(135deg, var(--orange) 0%, var(--gold) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            display: block;
            animation: gradientShift 3s ease infinite;
        }

        @keyframes gradientShift {
            0%, 100% { filter: hue-rotate(0deg) brightness(1); }
            50% { filter: hue-rotate(10deg) brightness(1.1); }
        }

        .hero-text p {
            font-size: 1.4rem;
            color: var(--green-primary);
            margin-bottom: 2.5rem;
            line-height: 1.7;
            font-weight: 400;
            max-width: 90%;
        }

        .cta-buttons {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .btn {
            padding: 1rem 2.5rem;
            border: none;
            border-radius: 50px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }

        .btn-primary {
            background: var(--orange);
            color: white;
            box-shadow: 0 4px 15px rgba(188, 108, 37, 0.3);
        }

        .btn-primary:hover {
            background: var(--green-dark);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(40, 54, 24, 0.4);
        }

        .btn-secondary {
            background: transparent;
            color: var(--green-dark);
            border: 2px solid var(--green-primary);
        }

        .btn-secondary:hover {
            background: var(--green-primary);
            color: white;
        }

        .hero-image {
            position: relative;
            filter: drop-shadow(0 25px 50px rgba(40, 54, 24, 0.25));
        }

        .hero-image::before {
            content: '';
            position: absolute;
            inset: -20px;
            background: linear-gradient(135deg, rgba(188, 108, 37, 0.3), rgba(221, 161, 94, 0.2));
            border-radius: 30px;
            z-index: -1;
            filter: blur(30px);
            opacity: 0.6;
            animation: pulse 4s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); opacity: 0.6; }
            50% { transform: scale(1.05); opacity: 0.8; }
        }

        .hero-image img {
            width: 100%;
            border-radius: 30px;
            box-shadow: 0 30px 70px rgba(40, 54, 24, 0.3), 0 10px 30px rgba(188, 108, 37, 0.2);
            animation: fadeInRight 1.2s ease-out;
            border: 3px solid rgba(255, 255, 255, 0.5);
        }

        @keyframes fadeInRight {
            from {
                opacity: 0;
                transform: translateX(50px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        /* Stats Section */
        .stats {
            padding: 4rem 5%;
            background: var(--green-dark);
            color: white;
        }

        .stats-container {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 3rem;
            text-align: center;
        }

        .stat-item {
            padding: 2rem;
        }

        .stat-number {
            font-size: 3rem;
            font-weight: bold;
            color: var(--gold);
            margin-bottom: 0.5rem;
        }

        .stat-label {
            font-size: 1.1rem;
            opacity: 0.9;
        }

        /* About Section */
        .about {
            padding: 6rem 5%;
            background: var(--cream);
        }

        .section-title {
            text-align: center;
            margin-bottom: 4rem;
        }

        .section-title h2 {
            font-size: 3rem;
            color: var(--green-dark);
            margin-bottom: 1rem;
        }

        .section-title p {
            font-size: 1.2rem;
            color: var(--green-primary);
        }

        .about-content {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            align-items: center;
        }

        .about-card {
            background: white;
            padding: 3rem;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(40, 54, 24, 0.1);
            transition: transform 0.3s;
        }

        .about-card:hover {
            transform: translateY(-10px);
        }

        .about-card h3 {
            color: var(--orange);
            font-size: 1.8rem;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .about-card p {
            color: var(--green-primary);
            line-height: 1.8;
            font-size: 1.1rem;
        }

        /* Services Section */
        .services {
            padding: 6rem 5%;
            background: linear-gradient(180deg, var(--cream) 0%, rgba(96, 108, 56, 0.05) 100%);
        }

        .services-grid {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
        }

        .service-card {
            background: white;
            padding: 2.5rem;
            border-radius: 20px;
            text-align: center;
            transition: all 0.3s;
            border: 2px solid transparent;
        }

        .service-card:hover {
            transform: translateY(-10px);
            border-color: var(--orange);
            box-shadow: 0 15px 40px rgba(188, 108, 37, 0.2);
        }

        .service-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--orange), var(--gold));
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            font-size: 2rem;
            color: white;
        }

        .service-card h3 {
            color: var(--green-dark);
            margin-bottom: 1rem;
            font-size: 1.5rem;
        }

        .service-card p {
            color: var(--green-primary);
            line-height: 1.6;
        }

        /* Video Section */
        .video-section {
            padding: 6rem 5%;
            background: var(--green-dark);
            color: white;
        }

        .video-content {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            align-items: center;
        }

        .video-text h2 {
            font-size: 2.5rem;
            margin-bottom: 2rem;
        }

        .features-list {
            list-style: none;
        }

        .features-list li {
            padding: 1rem 0;
            display: flex;
            align-items: center;
            gap: 1rem;
            font-size: 1.1rem;
        }

        .features-list i {
            color: var(--gold);
            font-size: 1.5rem;
        }

        .video-container {
            position: relative;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        }

        .video-container iframe {
            width: 100%;
            height: 400px;
            border: none;
        }

        /* Contact Section */
        .contact {
            padding: 6rem 5%;
            background: var(--cream);
        }

        .contact-container {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
        }

        .contact-info {
            display: flex;
            flex-direction: column;
            gap: 2rem;
        }

        .info-item {
            display: flex;
            gap: 1.5rem;
            align-items: start;
        }

        .info-icon {
            width: 60px;
            height: 60px;
            background: var(--orange);
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            flex-shrink: 0;
        }

        .info-text h3 {
            color: var(--green-dark);
            margin-bottom: 0.5rem;
        }

        .info-text p {
            color: var(--green-primary);
        }

        .contact-form {
            background: white;
            padding: 3rem;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(40, 54, 24, 0.1);
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: var(--green-dark);
            font-weight: 600;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 1rem;
            border: 2px solid rgba(96, 108, 56, 0.2);
            border-radius: 10px;
            font-size: 1rem;
            transition: border-color 0.3s;
            font-family: inherit;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: var(--orange);
        }

        .form-group textarea {
            resize: vertical;
            min-height: 120px;
        }

        /* Footer */
        footer {
            background: var(--green-dark);
            color: white;
            padding: 4rem 5% 2rem;
        }

        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 3rem;
            margin-bottom: 3rem;
        }

        .footer-section h3 {
            color: var(--gold);
            margin-bottom: 1.5rem;
        }

        .footer-section p,
        .footer-section a {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            display: block;
            margin-bottom: 0.5rem;
            transition: color 0.3s;
        }

        .footer-section a:hover {
            color: var(--gold);
        }

        .social-links {
            display: flex;
            gap: 1rem;
            margin-top: 1rem;
        }

        .social-links a {
            width: 40px;
            height: 40px;
            background: var(--orange);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: transform 0.3s;
        }

        .social-links a:hover {
            transform: translateY(-5px);
            background: var(--gold);
        }

        .footer-bottom {
            text-align: center;
            padding-top: 2rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: rgba(255, 255, 255, 0.6);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .menu-toggle {
                display: block;
            }

            .nav-links {
                position: fixed;
                top: 80px;
                right: -100%;
                width: 100%;
                height: calc(100vh - 80px);
                background: var(--cream);
                flex-direction: column;
                padding: 2rem;
                transition: right 0.3s;
            }

            .nav-links.active {
                right: 0;
            }

            .hero-content,
            .about-content,
            .video-content,
            .contact-container {
                grid-template-columns: 1fr;
            }

            .hero-text h1 {
                font-size: 2.5rem;
            }

            .section-title h2 {
                font-size: 2rem;
            }

            .stats-container {
                grid-template-columns: 1fr;
                gap: 2rem;
            }
        }

        /* Scroll to top button */
        .scroll-top {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            width: 50px;
            height: 50px;
            background: var(--orange);
            color: white;
            border: none;
            border-radius: 50%;
            font-size: 1.5rem;
            cursor: pointer;
            display: none;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 15px rgba(188, 108, 37, 0.4);
            transition: all 0.3s;
            z-index: 999;
        }

        .scroll-top:hover {
            transform: translateY(-5px);
            background: var(--green-dark);
        }

        .scroll-top.active {
            display: flex;
        }
    </style>
</head>
<body>
   <!-- Navigation -->
<nav>
    <div class="logo">
        <img src="landing_page/image/mem.png"" alt="Logo IBI-Jícama" class="logo-img">
        <span>IBI-Jícama</span>
    </div>

    <ul class="nav-links" id="navLinks">
        <li><a href="#inicio">Inicio</a></li>
        <li><a href="#nosotros">Nosotros</a></li>
        <li><a href="#servicios">Servicios</a></li>
        <li><a href="#contacto">Contacto</a></li>
    </ul>

    <div class="menu-toggle" id="menuToggle">
        <i class="fas fa-bars"></i>
    </div>
</nav>


    <!-- Hero Section -->
    <section class="hero" id="inicio">
        <div class="hero-content">
            <div class="hero-text">
                <h1>
                    Invernadero
                    <span class="highlight">Bioclimático Inteligente</span>
                </h1>
                <p>Controla y monitorea tu cultivo en tiempo real desde cualquier dispositivo. Tecnología al servicio de la agricultura sostenible.</p>
                <div class="cta-buttons">
                    
                    <a href="#servicios" class="btn btn-secondary">Conocer Más</a>
                </div>
            </div>
            <div class="hero-image">
                <img src="https://images.unsplash.com/photo-1530836369250-ef72a3f5cda8?w=800" alt="Invernadero Inteligente">
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats">
        <div class="stats-container">
            <div class="stat-item">
                <div class="stat-number">24/7</div>
                <div class="stat-label">Monitoreo Continuo</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">40%</div>
                <div class="stat-label">Ahorro de Agua</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">100%</div>
                <div class="stat-label">Automatizado</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">+50%</div>
                <div class="stat-label">Productividad</div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="about" id="nosotros">
        <div class="section-title">
            <h2>¿Por qué IBI-Jícama?</h2>
            <p>Tecnología eficaz e innovadora al alcance de tu mano</p>
        </div>
        <div class="about-content">
            <div class="about-card">
                <h3><i class="fas fa-eye"></i> Nuestra Visión</h3>
                <p>Nuestra visión es simplificar procesos a través de la tecnología. IBI-Jícama es un sistema diseñado para automatizar y monitorear espacios cerrados de forma inteligente, brindando control, ahorro y comodidad al usuario. Con tecnología intuitiva y diseño moderno, reducimos el trabajo manual y aumentamos la eficiencia.</p>
            </div>
            <div class="about-card">
                <h3><i class="fas fa-bullseye"></i> Nuestra Misión</h3>
                <p>Nuestra misión es transformar entornos tradicionales mediante soluciones tecnológicas inteligentes que automaticen procesos, mejoren el control y optimicen el uso de recursos, brindando a los usuarios eficiencia, comodidad y autonomía en la gestión de sus espacios.</p>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="services" id="servicios">
        <div class="section-title">
            <h2>Nuestros Servicios</h2>
            <p>Diseñados para mejorar la eficiencia de tu cultivo</p>
        </div>
        <div class="services-grid">
            <div class="service-card">
                <div class="service-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <h3>Monitoreo en Tiempo Real</h3>
                <p>Observa datos actualizados de temperatura, humedad, luz y nutrientes desde cualquier lugar a través de nuestra plataforma web y aplicación móvil.</p>
            </div>
            <div class="service-card">
                <div class="service-icon">
                    <i class="fas fa-bell"></i>
                </div>
                <h3>Alertas Inteligentes</h3>
                <p>Recibe notificaciones inmediatas si alguna variable sobrepasa los límites recomendados, permitiéndote actuar a tiempo.</p>
            </div>
            <div class="service-card">
                <div class="service-icon">
                    <i class="fas fa-tint"></i>
                </div>
                <h3>Automatización de Riego</h3>
                <p>El sistema decide cuándo y cuánto regar basado en las necesidades específicas de cada cultivo, optimizando el uso de agua.</p>
            </div>
    }
        </div>
    </section>

    <!-- Video Section -->
    <section class="video-section">
        <div class="video-content">
            <div class="video-text">
                <h2>En IBI-Jícama</h2>
                <p style="margin-bottom: 2rem; opacity: 0.9;">Automatiza tu invernadero para que puedas dedicarte a lo que realmente importa: ver crecer tus cultivos de jícama.</p>
                <ul class="features-list">
                    <li><i class="fas fa-check-circle"></i> Cultivo más eficiente</li>
                    <li><i class="fas fa-check-circle"></i> Información en tiempo real</li>
                    <li><i class="fas fa-check-circle"></i> Control desde cualquier lugar</li>
                    <li><i class="fas fa-check-circle"></i> Sostenibilidad y tecnología</li>
                </ul>
            </div>
            <div class="video-container">
                <iframe src="https://www.youtube.com/embed/K3RwSJHlu4U" allowfullscreen></iframe>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="contact" id="contacto">
        <div class="section-title">
            <h2>Contáctanos</h2>
            <p>Estamos aquí para ayudarte</p>
        </div>
        <div class="contact-container">
            <div class="contact-info">
                <div class="info-item">
                    <div class="info-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div class="info-text">
                        <h3>Email</h3>
                        <p>ibijicama@gmail.com</p>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-icon">
                        <i class="fas fa-phone"></i>
                    </div>
                    <div class="info-text">
                        <h3>Teléfono</h3>
                        <p>+012 345 67890</p>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div class="info-text">
                        <h3>Ubicación</h3>
                        <p>Calle 29 s/n colonia Tres Cruces</p>
                        <p>Maxcanú, Yucatán</p>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="info-text">
                        <h3>Horarios</h3>
                        <p>Lun - Vie: 8:00 AM - 8:00 PM</p>
                        <p>Sábado: 9:00 AM - 12:00 PM</p>
                    </div>
                </div>
            </div>
            <div class="contact-form">
                <h3 style="margin-bottom: 1.5rem; color: var(--green-dark);">Envíanos un mensaje</h3>
                <div class="form-group">
                    <label for="name">Nombre</label>
                    <input type="text" id="name" placeholder="Tu nombre">
                </div>
                <div class="form-group">
                    <label for="email">Correo</label>
                    <input type="email" id="email" placeholder="tu@email.com">
                </div>
                <div class="form-group">
                    <label for="subject">Asunto</label>
                    <input type="text" id="subject" placeholder="¿En qué podemos ayudarte?">
                </div>
                <div class="form-group">
                    <label for="message">Mensaje</label>
                    <textarea id="message" placeholder="Escribe tu mensaje aquí..."></textarea>
                </div>
                <button class="btn btn-primary" style="width: 100%;">Enviar Mensaje</button>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="footer-content">
            <div class="footer-section">
                <h3>IBI-Jícama</h3>
                <p>Invernadero Bioclimático Inteligente</p>
                <p>Transformando la agricultura con tecnología sostenible.</p>
                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
            <div class="footer-section">
                <h3>Enlaces Rápidos</h3>
                <a href="#inicio">Inicio</a>
                <a href="#nosotros">Nosotros</a>
                <a href="#servicios">Servicios</a>
                <a href="#contacto">Contacto</a>
            </div>
            <div class="footer-section">
                <h3>Contacto</h3>
                <p><i class="fas fa-map-marker-alt"></i> Calle 29 s/n, Maxcanú, Yucatán</p>
                <p><i class="fas fa-phone"></i> +012 345 67890</p>
                <p><i class="fas fa-envelope"></i> ibijicama@gmail.com</p>
            </div>
            <div class="footer-section">
                <h3>Horarios</h3>
                <p><strong>Lunes - Viernes</strong></p>
                <p>8:00 AM - 8:00 PM</p>
                <p><strong>Sábados</strong></p>
                <p>9:00 AM - 12:00 PM</p>
                <p><strong>Domingos</strong></p>
                <p>Cerrado</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2025 IBI-Jícama. Todos los derechos reservados. Diseñado por IBI-Jícama Corporación RuJo.</p>
        </div>
    </footer>

    <!-- Scroll to top button -->
    <button class="scroll-top" id="scrollTop">
        <i class="fas fa-arrow-up"></i>
    </button>

    <script>
        // Mobile menu toggle
        const menuToggle = document.getElementById('menuToggle');
        const navLinks = document.getElementById('navLinks');

        menuToggle.addEventListener('click', () => {
            navLinks.classList.toggle('active');
            const icon = menuToggle.querySelector
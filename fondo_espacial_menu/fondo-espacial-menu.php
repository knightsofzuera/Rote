<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio - SWGOH ROTE</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 0;
            background: radial-gradient(circle at 20% 20%, #1a234d, #050819 80%);
            color: #ffffff;
            overflow-x: hidden;
            font-family: "Segoe UI", Roboto, Arial, sans-serif;
            min-height: 100vh;
        }

        .stars, .stars2, .stars3 {
            position: fixed;
            top: 0;
            left: 0;
            width: 200%;
            height: 200%;
            background-repeat: repeat;
            background-size: contain;
            animation: moveStars 60s linear infinite;
            pointer-events: none;
            z-index: -1;
        }

        .stars {
            background-image: url('https://www.transparenttextures.com/patterns/tiny-stars.png');
            opacity: 0.6;
        }

        .stars2 {
            background-image: url('https://www.transparenttextures.com/patterns/stardust.png');
            opacity: 0.4;
            animation-duration: 120s;
        }

        .stars3 {
            background-image: url('https://www.transparenttextures.com/patterns/dark-dot.png');
            opacity: 0.2;
            animation-duration: 180s;
        }

        @keyframes moveStars {
            from { transform: translate(0, 0); }
            to { transform: translate(-50%, -50%); }
        }

        .top-menu {
            width: 100%;
            background: rgba(255, 255, 255, 0.07);
            backdrop-filter: blur(10px);
            position: fixed;
            top: 0;
            left: 0;
            padding: 15px 20px;
            z-index: 10;
            border-bottom: 1px solid rgba(108, 188, 255, 0.18);
        }

        .top-menu ul {
            list-style: none;
            margin: 0;
            padding: 0;
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px 35px;
        }

        .top-menu ul li a {
            color: #ffffff;
            text-decoration: none;
            font-size: 16px;
            font-weight: 600;
            transition: 0.3s;
            letter-spacing: 0.5px;
        }

        .top-menu ul li a:hover {
            color: #6cbcff;
            text-shadow: 0 0 6px #6cbcff;
        }

        .content-fem {
            padding: 110px 20px 50px;
            max-width: 960px;
            margin: 0 auto;
            color: #ffffff;
            text-align: center;
        }

        .content-fem h1 {
            margin: 0 0 12px;
            font-size: 32px;
            letter-spacing: 1px;
        }

        .content-fem p {
            margin: 0 auto;
            max-width: 640px;
            color: #cbd5e1;
            line-height: 1.6;
        }
    </style>
</head>
<body>
    <div class="stars"></div>
    <div class="stars2"></div>
    <div class="stars3"></div>

    <nav class="top-menu">
        <ul>
            <li><a href="#">Inicio</a></li>
            <li><a href="#">Servicios</a></li>
            <li><a href="#">Productos</a></li>
            <li><a href="#">Blog</a></li>
            <li><a href="#">Nosotros</a></li>
            <li><a href="#">Galería</a></li>
            <li><a href="#">Contacto</a></li>
        </ul>
    </nav>

    <main class="content-fem">
        <h1>Centro de Operaciones</h1>
        <p>Selecciona una sección en el menú superior para navegar por la herramienta.</p>
    </main>
</body>
</html>
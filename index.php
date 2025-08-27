<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mutual del Noa</title>
    <link rel="icon" href="/images1/pagina_principal/logo_ico.ico" type="image/x-icon">
    <link rel="stylesheet" href="estilos.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.13.0/css/all.min.css" rel="stylesheet">
    <!-- bootstrap -->

    <link href="/fontawesome/css/fontawesome.css" rel="stylesheet" />
    <link href="/fontawesome/css/brands.css" rel="stylesheet" />
    <link href="/fontawesome/css/solid.css" rel="stylesheet" />

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">


    <link rel="stylesheet" href="/adm2/dashboard/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">

    <style>

        a{
            text-decoration: none;
        }

        h2{
            color: #ff8300;
        }

        .banners{
            background-color: rgba(0,0,0,0);
            width: 100%;
            height: 100%;
            overflow: hidden;
        }

        .slider{
            display: flex;
            width: 100%;
            height: 100%;
            justify-content: center;
        }

        .slider img{
            height: 100%;
        }

        .servicios{

            width: 100%;
            height: 260px;
        }
        .fila-servicios{
            height: 100%;
        }

        .columna{
            padding-left: 0;
            padding-right: 0;
            overflow: hidden;
        }

        .servicio{
            display: flex;
            width: 100%;
            height: 100%;
            transition: 0.2s;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 2rem;
        }

        .servicio:hover{
            scale: 115%;
        }

        .servicio p{
            width: 100%;
            text-align: center;
        }

        /*.servicio1{
            background-color: #700101;
        }

        .servicio2{
            background-color: #9f0101;
        }
        
        .servicio3{
            background-color: #e10000;
        }

        .servicio4{
            background-color: #ff0000;
        }*/

        .cuerpo{
            width: 95%;
            margin-top: 10px;
            margin-bottom: 10px;
        }

        .bloque-movil{
            width: 100%;
            height: 350px;
            overflow: hidden;
            z-index: 0 !important;
        }

        .ctn-bloque-movil{
            position: relative;
            display: inline-block;
            width: 100%;
            height: 100%;
            align-items: center;
            overflow: hidden;
        }

        .leyenda-m{
            width: 80%;
            background: rgba(250,250,250,0.7);
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            padding: 10px;
        }

        .leyenda-m p{
            font-size: 1.1rem;
        }

        .img-bloque-movil{
            width: 100%;
            height: 100%;
            overflow: hidden;
        }

        .img-blq-m{
            display: block;
            height: 100%;
            float: right;
        }

        .img-blq-3{
            display: block;
            height: 100%;
            float: left;
        }

        .bloque2{

            width: 100%;
            padding: 40px;
        }

        .columna-bloque2{
            display: block;
            height: 560px;
        }

        .ctn-texto-blq2{
            width: 100%;
            height: 40%;
        }

        .ctn-img-blq2{
            width: 100%;
            height: 50%;
            overflow: hidden;
        }

        .ctn-img-blq2 img{
            max-width: 100%;
            height: auto;
            width: auto/9; /* Bug de ie8 */
            margin: auto;
        }

        .ctn-btn-blq2{
            display: flex;
            width: 100%;
            height: 10%;
            align-items: center;
        }

        .btn-masinfo{
            border: 1px solid black;
            border-radius: 0;
        }

        .btn-masinfo:hover{
            border: 1px solid black;
            border-radius: 0;
            color: black;
            background: #e7e7e7;
        }

        .bloque-grande{
            width: 100%;
            height: 350px;
            overflow: hidden;
            z-index: 0 !important;
        }

        .ctn-bloque-grande{
            display: flex;
            width: 100%;
            height: 100%;
            align-items: center;
            overflow: hidden;
        }

        .ctn-img-blq-g{
            width: 50%;
            overflow: hidden;
        }

        .img-blq-g{
            width: 100%;
        }

        .ctn-leyenda-blq-g{
            width: 50%;
        }

        .leyenda-blq-g{
            width: 100%;
            padding-left: 30px;
            padding-right: 30px;
        }

        .leyenda-blq-g p{
            font-size: 1.1rem;
        }

        .footer{
            width: 100%;
            /*background-color: #700101;*/
            color: white;
        }

        .ctn-row{
            width: 100%;
            padding: 20px;
        }

        .fila{
            width: 100%;
            margin: auto;
        }

        .ctn-img-footer{
            display: flex;
            width: 100%;
            height: 100%;
            padding: 10px;
            align-items: center;
        }

        .ctn-img-footer img{
            max-width: 100%;
            height: auto;
            width: auto/9; /* Bug de ie8 */
            margin: auto;
        }

        .columnas{
            display: flex; 
        }

        .lista-foot{
            width: 70%;
            padding: 10px;
            margin: auto;
        }

        .footer a{
            color: white;
        }

        .footer-pie{
            width: 100%;
            font-size: 0.7rem;
        }

        .fila-foot{
            text-align: center;
        }

        @media screen and (max-width: 600px) {
        .ocultar{
            display: none;
        }
        
        }

        .movil{
            display: none;
        }

        @media screen and (max-width: 600px) {
        .movil{
            display: block;
        }

        .columna-bloque2{
            margin-bottom: 30px;
        }
        
        }

        #gallery {
        width: 100%;
        height: 500px;
        margin: auto;
        overflow: hidden;
        margin-bottom: 10px;
        z-index: 0 !important;
        }

        /*#gallery-m {
        width: 100%;
        height: 250px;
        margin: auto;
        overflow: hidden;
        margin-bottom: 10px;
        }*/

        .gallery-container {
        display: flex;
        height: 100%;
        transition: transform 0.5s ease-in-out;
        z-index: 0 !important;
        }

        .gallery-item {
        min-width: 100%;
        height: 100%;
        box-sizing: border-box;
        overflow: hidden;
        display: flex;
        justify-content: center;
        z-index: 0 !important;
        }

        .gallery-item img {
        
        height: 100%;
        display: block;
        z-index: 0 !important;
        }

        /* Navegación del Slider */
        .gallery-navigation {
        display: flex;
        justify-content: space-between;
        position: relative;
        top: -275px;
        z-index: 0 !important;
        }

        /*.gallery-navigation-m {
        display: flex;
        justify-content: space-between;
        position: relative;
        top: -175px;
        }*/

        .nav-button {
        background-color: rgba(0,0,0,0.3);
        color: white;
        border: none;
        padding: 10px 20px;
        cursor: pointer;
        border-radius: 5px;
        z-index: 0 !important;
        }

        .nav-button:hover {
        background-color: rgba(0,0,0,0.5);
        z-index: 0 !important;
        }

        .img-movil{
            display: none;
        }

        @media screen and (max-width: 600px) {
        #gallery{
            width: 100%;
            height: 300px;
            margin: auto;
            overflow: hidden;
            margin-bottom: 10px;
            z-index: 0 !important;
        }

        .gallery-navigation {
            display: flex;
            justify-content: space-between;
            position: relative;
            top: -175px;
            z-index: 0 !important;
        }

        .img-grande{
            display: none;
        }

        .img-movil{
            display: block;
        }
        
        }

        .color1{
            background-color: #2F8F9D;
        }

        .color2{
            background-color: #3BACB6;
        }

        .color3{
            background-color: #82DBD8;
        }

        .color4{
            background-color: #B3E8E5;
        }


    </style>

</head>
<body>
    
    <?php include "./nav.php"; ?>
        <!--<section></section>-->

    <!--<div class="banners">
        <div class="slider">
            <img src="/images1/fondo2.jpg" alt="bannernoa">
        </div>
    </div>-->

    <!--slider pagina grande-->
    <section id="gallery">
        <div class="gallery-container">
            <figure class="gallery-item">
                <div class="img-grande">
                    <img  src="/images1/fondo1.jpg" alt="Imagen 1">
                </div>
                <div class="img-movil">
                    <img src="/images1/fondo1m.jpg" alt="Imagen 1">
                </div>
                <figcaption><!--Descripción de la imagen 1--></figcaption>
            </figure>
            <figure class="gallery-item">
                <div class="img-grande">
                    <img src="/images1/fondo2.jpg" alt="Imagen 2">
                </div>
                <div class="img-movil">
                    <img src="/images1/fondo2.jpg" alt="Imagen 2">
                </div>
                <figcaption><!--Descripción de la imagen 2--></figcaption>
            </figure>
            <figure class="gallery-item">
                <div class="img-grande">
                    <img src="/images1/fondo3.jpg" alt="Imagen 3">
                </div>
                <div class="img-movil">
                    <img src="/images1/fondo3m.jpg" alt="Imagen 3">
                </div>
                <figcaption><!--Descripción de la imagen 3--></figcaption>
            </figure>
            <!-- ... otras imágenes ... -->
        </div>
        <div class="gallery-navigation">
            <a class="nav-button prev-button"><i class="fa-solid fa-angle-left"></i></a>
            <a class="nav-button next-button"><i class="fa-solid fa-angle-right"></i></a>
        </div>
    </section>
        
    <!--<p>&nbsp;</p>-->
    <div class="servicios">
            <div class="row fila-servicios">
                <div class="col-sm-12 col-lg-3 columna">
                    <a href="">
                        <div class="servicio servicio1 color1">
                            <p><b>QUIERO SER SOCIO</b></p>
                        </div>
                    </a>
                </div>
                <div class="col-sm-12 col-lg-3 columna">
                    <a href="">
                        <div class="servicio servicio2 color2">
                            <p><b>INFORMACION AL SOCIO</b></p>
                        </div>
                    </a>
                </div>
                <div class="col-sm-12 col-lg-3 columna">
                    <a href="">
                        <div class="servicio servicio3 color3">
                            <p><b>GESTION ONLINE</b></p>
                        </div>
                    </a>
                </div>
                <div class="col-sm-12 col-lg-3 columna">
                    <a href="/adm2/cartilla_medica.php" target="_blank">
                        <div class="servicio servicio4 color4">
                            <p><b>CARTILLA MEDICA</b></p>
                        </div>
                    </a>
                </div>
            </div>
    </div>

    <div class="container-fluid cuerpo">

        <!-- bloque 1 pantalla grande -->
        <div class="bloque-grande ocultar">
            <div class="ctn-bloque-grande">
                <div class="ctn-leyenda-blq-g">
                    <div class="leyenda-blq-g">
                    <p> </p>
                        <h2>Estos son Nuestros Canales de Atención</h2>
                        <p>Resolvé tus consultas y realizá todas tus gestiones a través de nuestros canales digitales, sin moverte de tu casa. O reservá un turno para atención personalizada en nuestras oficinas.</p>
                    </div>
                </div>
                <div class="ctn-img-blq-g">
                    <img class="img-blq-g" src="/images1/pagina_principal/mutual_hands.jpg" alt="mutual">
                </div>
            </div>
        </div>

        <!-- bloque 1 movil -->
        <div class="bloque-movil movil">
            <div class="ctn-bloque-movil">
                <div class="leyenda-m">
                    <p> </p>
                    <h2>Estos son Nuestros Canales de Atención</h2>
                    <p>Resolvé tus consultas y realizá todas tus gestiones a través de nuestros canales digitales, sin moverte de tu casa. O reservá un turno para atención personalizada en nuestras oficinas.</p>
                    <!--<p> </p>
                    <h2>¿Qué es una Mutual?</h2>
                    <p>
                    Una mutual es una entidad sin ánimo de lucro constituida bajo los principios de la solidaridad y 
                    la ayuda mutua donde las que unas personas se unen voluntariamente para tener acceso a unos servicios 
                    basados en la confianza y la reciprocidad.
                    </p>-->
                </div>
                <img class="img-blq-m" src="/images1/pagina_principal/mutual_hands.jpg" alt="mutual">
            </div>
        </div>

        <div class="bloque2">
            <div class="row">
                <div class="col-sm-12 col-lg-4 columna-bloque2">
                    <div class="ctn-texto-blq2">
                      <h2>AES: un programa lleno de beneficios</h2>
                        <p>En nuestro compromiso por promover un estilo de vida saludable, ofrecemos una amplia gama de descuentos en productos y servicios que te ayudarán a alcanzar tus metas de bienestar. </p>
                      <p>&nbsp;</p>
                    </div>
                    <div class="ctn-img-blq2">
                        <img src="/images1/pagina_principal/app-salud1.jpg" alt="">
                    </div>
                    <div class="ctn-btn-blq2">
                        <a href="http://aes.com.ar/"target="_blank"> ><button class="btn btn-masinfo">MÁS INFO</button></a>
                    </div>
                </div>
                <div class="col-sm-12 col-lg-4 columna-bloque2">
                    <div class="ctn-texto-blq2">
                      <h2>Llevá tu credencial digital siempre con vos</h2>
                        <p>Bajá la app en tu celular y tenela a mano para acceder a nuestros servicios en todo momento. También podés compartirla para que alguien compre medicamentos por vos o acompañe a tus hijos al médico.</p>
                    </div>
                    <div class="ctn-img-blq2">
                        <img src="/images1/pagina_principal/app-salud.jpg" alt="">
                    </div>
                    <div class="ctn-btn-blq2">
                        <a href="#"><button class="btn btn-masinfo">MÁS INFO</button></a>
                    </div>
                </div>
                <div class="col-sm-12 col-lg-4 columna-bloque2">
                    <div class="ctn-texto-blq2">
                        <h2>Estos son nuestros canales de atención</h2>
                        <p>Resolvé tus consultas y realizá todas tus gestiones a través de nuestros canales digitales, sin moverte de tu casa. O reservá un turno para atención personalizada en nuestras oficinas.</p>
                    </div>
                    <div class="ctn-img-blq2">
                        <img src="/images1/pagina_principal/app-salud2.jpg" alt="">
                    </div>
                    <div class="ctn-btn-blq2">
                        <a href="#"><button class="btn btn-masinfo">MÁS INFO</button></a>
                    </div>
                </div>
            </div>
        </div>

        <!-- bloque 3 pantalla grande -->
        <div class="bloque-grande ocultar">
            <div class="ctn-bloque-grande">
                <div class="ctn-img-blq-g">
                    <img class="img-blq-g" src="/images1/pagina_principal/medico_0.jpg" alt="mutual">
                </div>
                <div class="ctn-leyenda-blq-g">
                    <div class="leyenda-blq-g">
                        <h2>¿Querés ser prestador?</h2>
                        <p>
                        "¡No pierdas esta oportunidad única de unirte a la red de prestadores de salud más grande del país!** Completa este formulario y comienza a disfrutar de los beneficios de ser parte de nuestra comunidad."**
                        </p>
                        <div class="ctn-btn-blq2">
                            <a href="#"><button class="btn btn-masinfo">MÁS INFO</button></a>
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>

        <!-- bloque 3 pantalla movil -->
        <div class="bloque-movil movil">
            <div class="ctn-bloque-movil">
                <img class="img-blq-m" src="/images1/pagina_principal/medico_0.jpg" alt="mutual">
                <div class="leyenda-m">
                    <h2>¿Querés ser prestador?</h2>
                    <p>
                        "¡No pierdas esta oportunidad única de unirte a la red de prestadores de salud más grande del país!** Completa este formulario y comienza a disfrutar de los beneficios de ser parte de nuestra comunidad."**
                    </p>
                    <!--<h2>Título</h2>
                    <p>
                        Lorem ipsum dolor sit amet consectetur adipisicing elit. Illum quae veniam nulla voluptates 
                        delectus reiciendis excepturi aliquid in facilis explicabo nisi facere voluptatibus, 
                        magnam dolor deleniti optio fuga deserunt cum.
                    </p>-->
                </div>
            </div>
        </div>

    </div>

    <?php include "./footer.php"; ?>

    <!-- Bootstrap -->
    <!--<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>-->


    <script>
        let currentIndex = 0;
    
        document.querySelector('.prev-button').addEventListener('click', () => {
        navigate(-1);
        });
    
        document.querySelector('.next-button').addEventListener('click', () => {
        navigate(1);
        });
    
        function navigate(direction) {
            const galleryContainer = document.querySelector('.gallery-container');
            const totalImages = document.querySelectorAll('.gallery-item').length;
    
            currentIndex = (currentIndex + direction + totalImages) % totalImages;
            const offset = -currentIndex * 100;
    
            galleryContainer.style.transform = `translateX(${offset}%)`;
        }
    </script>
    
    <script>
        let autoplayInterval = null;
        
        function startAutoplay(interval) {
            stopAutoplay(); // Detiene cualquier autoplay anterior para evitar múltiples intervalos.
            autoplayInterval = setInterval(() => {
                navigate(1); // Navega a la siguiente imagen cada intervalo de tiempo.
            }, interval);
        }
        
        function stopAutoplay() {
            clearInterval(autoplayInterval);
        }
        
        // Iniciar autoplay con un intervalo de 3 segundos.
        startAutoplay(5000);
        
        // Opcional: Detener autoplay cuando el usuario interactúa con los botones de navegación.
        //document.querySelectorAll('.nav-button').forEach(button => {
            //button.addEventListener('click', stopAutoplay);
        //});
    </script>    
        
</body>
</html>
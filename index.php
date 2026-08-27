<?php
// ======================================================
// INFORMACIÓN DE LAS MASCOTAS
// ======================================================

$mascotas = [
    [
        "nombre" => "Max",
        "tipo" => "Perro",
        "edad" => "2 años",
        "tamano" => "Mediano",
        "imagen" => "img/perros/max.jpg",
        "descripcion" => "Max es un perro cariñoso, juguetón y muy sociable. Le encanta salir a caminar y compartir con las personas."
    ],
    [
        "nombre" => "Luna",
        "tipo" => "Gato",
        "edad" => "1 año",
        "tamano" => "Pequeño",
        "imagen" => "img/gatos/luna.jpg",
        "descripcion" => "Luna es una gata tranquila y afectuosa. Disfruta de los espacios tranquilos y de recibir cariño."
    ],
    [
        "nombre" => "Rocky",
        "tipo" => "Perro",
        "edad" => "3 años",
        "tamano" => "Grande",
        "imagen" => "img/perros/rocky.jpg",
        "descripcion" => "Rocky es un perro activo y amigable. Es ideal para una familia que disfrute de actividades al aire libre."
    ],
    [
        "nombre" => "Mia",
        "tipo" => "Gato",
        "edad" => "8 meses",
        "tamano" => "Pequeño",
        "imagen" => "img/gatos/mia.jpg",
        "descripcion" => "Mia es una gatita curiosa y juguetona que busca un hogar donde pueda crecer rodeada de cariño."
    ]
];

// ======================================================
// REQUISITOS DE ADOPCIÓN
// ======================================================

$requisitos = [
    "Ser mayor de edad.",
    "Contar con un espacio adecuado y seguro para la mascota.",
    "Comprometerse con la alimentación y cuidado responsable.",
    "Garantizar atención veterinaria cuando sea necesaria.",
    "Aceptar el proceso de seguimiento de la adopción."
];
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Huellas de Esperanza | Adopción de Mascotas</title>

    <link rel="stylesheet" href="css/estilos.css">
</head>

<body>

    <!-- ==================================================
         ENCABEZADO
         ================================================== -->

    <header class="encabezado">

        <div class="contenedor encabezado-contenido">

            <div class="logo">
                <div class="logo-icono">🐾</div>

                <div>
                    <h1>Huellas de Esperanza</h1>
                    <p>Un hogar cambia una vida</p>
                </div>
            </div>

            <nav class="navegacion">
                <a href="#inicio">Inicio</a>
                <a href="#mascotas">Mascotas</a>
                <a href="#requisitos">Requisitos</a>
                <a href="#contacto">Contacto</a>
            </nav>

        </div>

    </header>


    <!-- ==================================================
         SECCIÓN PRINCIPAL / HERO
         ================================================== -->

    <main>

        <section id="inicio" class="hero">

            <div class="contenedor hero-contenido">

                <div class="hero-texto">

                    <span class="etiqueta">ADOPTA CON AMOR</span>

                    <h2>
                        Encuentra a tu
                        <span>nuevo mejor amigo</span>
                    </h2>

                    <p>
                        En Huellas de Esperanza trabajamos para encontrar
                        hogares responsables y llenos de cariño para nuestras
                        mascotas.
                    </p>

                    <a href="#mascotas" class="boton">
                        Ver mascotas
                    </a>

                </div>

                <div class="hero-imagen">
                    <div class="huella-grande">🐾</div>
                </div>

            </div>

        </section>


        <!-- ==================================================
             CATÁLOGO DE MASCOTAS
             ================================================== -->

        <section id="mascotas" class="seccion mascotas">

            <div class="contenedor">

                <div class="titulo-seccion">

                    <span class="etiqueta">CONOCE A NUESTROS AMIGOS</span>

                    <h2>Mascotas disponibles para adopción</h2>

                    <p>
                        Cada uno de ellos está esperando una familia
                        responsable que pueda brindarle un hogar.
                    </p>

                </div>


                <div class="catalogo">

                    <?php foreach ($mascotas as $mascota): ?>

                        <article class="tarjeta-mascota">

                            <div class="imagen-mascota">

                                <img
                                    src="<?= htmlspecialchars($mascota["imagen"]) ?>"
                                    alt="Fotografía de <?= htmlspecialchars($mascota["nombre"]) ?>"
                                >

                            </div>

                            <div class="contenido-mascota">

                                <span class="tipo-mascota">
                                    <?= htmlspecialchars($mascota["tipo"]) ?>
                                </span>

                                <h3>
                                    <?= htmlspecialchars($mascota["nombre"]) ?>
                                </h3>

                                <div class="datos-mascota">

                                    <span>
                                        <strong>Edad:</strong>
                                        <?= htmlspecialchars($mascota["edad"]) ?>
                                    </span>

                                    <span>
                                        <strong>Tamaño:</strong>
                                        <?= htmlspecialchars($mascota["tamano"]) ?>
                                    </span>

                                </div>

                                <p>
                                    <?= htmlspecialchars($mascota["descripcion"]) ?>
                                </p>

                                <a href="#contacto" class="boton-secundario">
                                    Quiero conocerlo
                                </a>

                            </div>

                        </article>

                    <?php endforeach; ?>

                </div>

            </div>

        </section>


        <!-- ==================================================
             REQUISITOS
             ================================================== -->

        <section id="requisitos" class="seccion requisitos">

            <div class="contenedor requisitos-contenido">

                <div class="titulo-seccion">

                    <span class="etiqueta">ADOPCIÓN RESPONSABLE</span>

                    <h2>Requisitos para adoptar</h2>

                    <p>
                        Queremos asegurarnos de que cada mascota llegue
                        a un hogar seguro y responsable.
                    </p>

                </div>


                <div class="lista-requisitos">

                    <?php foreach ($requisitos as $indice => $requisito): ?>

                        <div class="requisito">

                            <span class="numero">
                                <?= $indice + 1 ?>
                            </span>

                            <p>
                                <?= htmlspecialchars($requisito) ?>
                            </p>

                        </div>

                    <?php endforeach; ?>

                </div>

            </div>

        </section>


        <!-- ==================================================
             CONTACTO
             ================================================== -->

        <section id="contacto" class="seccion contacto">

            <div class="contenedor contacto-contenido">

                <div class="contacto-info">

                    <span class="etiqueta">ESTAMOS PARA AYUDARTE</span>

                    <h2>¿Quieres adoptar?</h2>

                    <p>
                        Si alguna de nuestras mascotas llamó tu atención,
                        comunícate con nosotros. Estaremos encantados de
                        acompañarte durante el proceso.
                    </p>

                    <div class="datos-contacto">

                        <p>
                            <strong>📍 Dirección:</strong><br>
                            Calle Principal #123
                        </p>

                        <p>
                            <strong>📞 Teléfono:</strong><br>
                            +593 999 999 999
                        </p>

                        <p>
                            <strong>✉️ Correo:</strong><br>
                            contacto@huellasdeesperanza.com
                        </p>

                    </div>

                </div>


                <div class="formulario-contenedor">

                    <form>

                        <h3>Solicitud de adopción</h3>

                        <div class="campo">

                            <label for="nombre">
                                Nombre completo
                            </label>

                            <input
                                type="text"
                                id="nombre"
                                name="nombre"
                                placeholder="Escribe tu nombre"
                            >

                        </div>


                        <div class="campo">

                            <label for="correo">
                                Correo electrónico
                            </label>

                            <input
                                type="email"
                                id="correo"
                                name="correo"
                                placeholder="correo@ejemplo.com"
                            >

                        </div>


                        <div class="campo">

                            <label for="mascota">
                                Mascota de interés
                            </label>

                            <select id="mascota" name="mascota">

                                <option value="">
                                    Selecciona una mascota
                                </option>

                                <?php foreach ($mascotas as $mascota): ?>

                                    <option value="<?= htmlspecialchars($mascota["nombre"]) ?>">
                                        <?= htmlspecialchars($mascota["nombre"]) ?>
                                    </option>

                                <?php endforeach; ?>

                            </select>

                        </div>


                        <div class="campo">

                            <label for="mensaje">
                                ¿Por qué deseas adoptar?
                            </label>

                            <textarea
                                id="mensaje"
                                name="mensaje"
                                rows="4"
                                placeholder="Cuéntanos un poco sobre ti..."
                            ></textarea>

                        </div>


                        <button type="submit" class="boton">
                            Enviar solicitud
                        </button>

                    </form>

                </div>

            </div>

        </section>

    </main>


    <!-- ==================================================
         PIE DE PÁGINA
         ================================================== -->

    <footer class="pie">

        <div class="contenedor">

            <p>
                © <?= date("Y") ?> Huellas de Esperanza.
                Todos los derechos reservados.
            </p>

            <p>
                Hecho con ❤️ para nuestros amigos de cuatro patas.
            </p>

        </div>

    </footer>

</body>

</html>
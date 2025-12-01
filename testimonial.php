<!DOCTYPE html>
<html lang="es">
  <head>
    <meta charset="utf-8" />
    <title>AmbiTrack</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <meta content="" name="keywords" />
    <meta content="" name="description" />

    <!-- Favicon -->
    <link href="img/icono_ambitrack.ico" rel="icon" />

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500&family=Quicksand:wght@600;700&display=swap"
      rel="stylesheet"
    />

    <!-- Icon Font Stylesheet -->
    <link
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css"
      rel="stylesheet"
    />
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css"
      rel="stylesheet"
    />

    <!-- Libraries Stylesheet -->
    <link href="lib/animate/animate.min.css" rel="stylesheet" />
    <link href="lib/lightbox/css/lightbox.min.css" rel="stylesheet" />
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet" />

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet" />

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet" />
    <link rel="stylesheet" href="css/stylereseña.css">
  </head>

  <body>
    <!-- Spinner Start -->
    <!-- <div
      id="spinner"
      class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center"
    >
      <div
        class="spinner-border text-primary"
        style="width: 3rem; height: 3rem"
        role="status"
      >
        <span class="sr-only">Loading...</span>
      </div>
    </div> -->
    <!-- Spinner End -->

    <!-- Topbar Start -->
    <div class="container-fluid bg-light p-0 wow fadeIn" data-wow-delay="0.1s">
      <div class="row gx-0 d-none d-lg-flex">
        <div class="col-lg-7 px-5 text-start">
          <div class="h-100 d-inline-flex align-items-center py-3 me-4">
            <small class="fa fa-map-marker-alt text-primary me-2"></small>
            <small>Calle 123, Popayan, Colombia</small>
          </div>
        </div>
        <div class="col-lg-5 px-5 text-end">
          <div class="h-100 d-inline-flex align-items-center py-3 me-4">
            <small class="fa fa-phone-alt text-primary me-2"></small>
            <small>+57 324 2767566</small>
          </div>
          <div class="h-100 d-inline-flex align-items-center">
            <a class="btn btn-sm-square bg-white text-primary me-1" href=""
              >🙍‍♂️<i class=""></i
            ></a>
            <a class="btn btn-sm-square bg-white text-primary me-0" href="http://localhost/AmbiTrack/loging.php"
              >📁<i class=""></i
            ></a>
          </div>
        </div>
      </div>
    </div>
    <!-- Topbar End -->

    <!-- Navbar Start -->
    <nav
      class="navbar navbar-expand-lg bg-white navbar-light sticky-top py-lg-0 px-4 px-lg-5 wow fadeIn"
      data-wow-delay="0.1s"
    >
      <a href="index.html" class="navbar-brand p-0">
        <img class="img-fluid me-3" src="img/icono_ambitrack.ico" alt="Icon" />
        <h1 class="m-0 text-primary">AmbiTrack</h1>
      </a>
      <button
        type="button"
        class="navbar-toggler"
        data-bs-toggle="collapse"
        data-bs-target="#navbarCollapse"
      >
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse py-4 py-lg-0" id="navbarCollapse">
        <div class="navbar-nav ms-auto">
          <a href="index.html" class="nav-item nav-link">Inicio</a>
          <a href="about.html" class="nav-item nav-link">Acerca de</a>
          <a href="service.html" class="nav-item nav-link">Servicios</a>
          <div class="nav-item dropdown">
            <a
              href="#"
              class="nav-link dropdown-toggle active"
              data-bs-toggle="dropdown"
              >Paginas</a
            >
            <div class="dropdown-menu rounded-0 rounded-bottom m-0">
              <a href="animal.html" class="dropdown-item">Guias</a>
              <a href="membership.html" class="dropdown-item">Juegos</a>
              <!-- <a href="visiting.html" class="dropdown-item">Visiting Hours</a> -->
              <a href="testimonial.html" class="dropdown-item active"
                >Reseñas</a
              >
              <!-- <a href="404.html" class="dropdown-item">404 Page</a> -->
            </div>
          </div>
          <!-- <a href="contact.html" class="nav-item nav-link">Contact</a> -->
        </div>
        <a href="contact.php" class="btn btn-primary"
          >Reportar<i class="fa fa-arrow-right ms-3"></i
        ></a>
      </div>
    </nav>
    <!-- Navbar End -->

    <!-- Page Header Start -->
    <div
      class="container-fluid header-bg py-5 mb-5 wow fadeIn"
      data-wow-delay="0.1s"
    >
      <div class="container py-5">
        <h1 class="display-4 text-white mb-3 animated slideInDown">
          Reseñas
        </h1>
        <nav aria-label="breadcrumb animated slideInDown">
          <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item">
              <a class="text-white" href="#">Inicio</a>
            </li>
            <li class="breadcrumb-item">
              <a class="text-white" href="#">Paginas</a>
            </li>
            <li class="breadcrumb-item text-primary active" aria-current="page">
              Reseñas
            </li>
          </ol>
        </nav>
      </div>
    </div>
    <!-- Page Header End -->

    <!-- php -->
    <!-- ?php
    include_once ('./clases/conexion1.php');
    $consulta = conexion1::ConexionBD();
    ?> -->
    <!-- php -->

    <!-- Formulario -->
    <form action="./clases/reseña.php" method="POST">
        <input name="codigo" id="codigo"  readonly="readonly" type="hidden">
        <input type="text" name="nombre" id="nombre" placeholder="Nombre">
        <input type="text" name="reseña" id="reseña" placeholder="Ingrese su reseña">
        <input type="email" name="correo" id="correo" placeholder="Ingrese su correo">
        <select type="text" name="puntos" id="puntos">
            <option value="">Puntuacion</option>
            <option value="🌳">🌳</option>
            <option value="🌳🌳">🌳🌳</option>
            <option value="🌳🌳🌳">🌳🌳🌳</option>
            <option value="🌳🌳🌳🌳">🌳🌳🌳🌳</option>
            <option value="🌳🌳🌳🌳🌳">🌳🌳🌳🌳🌳</option>

        </select>
        <input type="submit" name="enviar" id="enviar" value="enviar" style="background-color: rgb(64, 167, 98); color: aliceblue;">
        <input type="submit" name="editar" id="editar" value="editar" style="background-color: rgb(64, 167, 98); color: aliceblue;">
        <input type="submit" name="borrar" id="borrar" value="borrar" style="background-color: rgb(64, 167, 98); color: aliceblue;">
    </form>

    <!-- Tabla -->
    <table id="tablareseña">
        <thead>
            <tr>
                <th>#</th>
                <th>Nombre</th>
                <th>Reseña</th>
                <th>Correo</th>
                <th>Puntuacion</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
          <?php
          include_once('./clases/reseña.php');

          $consulta = reseña::mostrarreseñas();

          foreach($consulta as $fila){
            echo "<tr>";

            echo "<td>".$fila['id_reseña']."</td>";
            echo "<td>".$fila['nombre_reseña']."</td>";
            echo "<td>".$fila['reseña']."</td>";
            echo "<td>".$fila['correo']."</td>";
            echo "<td>".$fila['puntuacion']."</td>";
            echo "<td><button type='button' onclick='seleccionar()'>Seleccionar</button></td>";


            echo "</tr>";
          }
          ?>
        </tbody>
    </table>

    <!-- Footer Start -->
   <div
      class="container-fluid footer bg-dark text-light footer mt-5 pt-5 wow fadeIn"
      data-wow-delay="0.1s"
    >
      <div class="container py-5">
        <div class="row g-5">
          <div class="col-lg-3 col-md-6">
            <h5 class="text-light mb-4">Direccion</h5>
            <p class="mb-2">
              <i class="fa fa-map-marker-alt me-3"></i>Calle 123, Popayan, Colombia
            </p>
            <p class="mb-2">
              <i class="fa fa-phone-alt me-3"></i>+57 324 2767566
            </p>
            <p class="mb-2">
              <i class="fa fa-envelope me-3"></i>info@example.com
            </p>
            <div class="d-flex pt-2">
              <a class="btn btn-outline-light btn-social" href=""
                ><i class="fab fa-twitter"></i
              ></a>
              <a class="btn btn-outline-light btn-social" href=""
                ><i class="fab fa-facebook-f"></i
              ></a>
              <a class="btn btn-outline-light btn-social" href=""
                ><i class="fab fa-youtube"></i
              ></a>
              <a class="btn btn-outline-light btn-social" href=""
                ><i class="fab fa-linkedin-in"></i
              ></a>
            </div>
          </div>
          <div class="col-lg-3 col-md-6">
            <h5 class="text-light mb-4">Enlaces Rapidos</h5>
            <a class="btn btn-link" href="">Sobre Nosotros</a>
            <a class="btn btn-link" href="">Contactenos</a>
            <a class="btn btn-link" href="">Nuestro Servicio</a>
            <a class="btn btn-link" href="">Terminos Y Condiciones</a>
            <a class="btn btn-link" href="">Soporte</a>
          </div>
          <div class="col-lg-3 col-md-6">
            <h5 class="text-light mb-4">Enlaces Populares</h5>
            <a class="btn btn-link" href="">Sobre Nosotros</a>
            <a class="btn btn-link" href="">Contactenos</a>
            <a class="btn btn-link" href="">Nuestro Servicio</a>
            <a class="btn btn-link" href="">Terminos Y Condiciones</a>
            <a class="btn btn-link" href="">Soporte</a>
          </div>
        </div>
      </div>
      <div class="container">
        <div class="copyright">
          <div class="row">
            <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
              &copy; <a class="border-bottom" href="#">Your Site Name</a>, All
              Right Reserved.
            </div>
            <div class="col-md-6 text-center text-md-end">
              <!--/*** This template is free as long as you keep the footer author’s credit link/attribution link/backlink. If you'd like to use the template without the footer author’s credit link/attribution link/backlink, you can purchase the Credit Removal License from "https://htmlcodex.com/credit-removal". Thank you for your support. ***/-->
              Designed By
              <a class="border-bottom" href="https://htmlcodex.com"
                >HTML Codex</a
              >
              <br />Distributed By:
              <a href="https://themewagon.com" target="_blank">ThemeWagon</a>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- Footer End -->

    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"
      ><i class="bi bi-arrow-up"></i
    ></a>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/wow/wow.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/counterup/counterup.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="lib/lightbox/js/lightbox.min.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>
    <script src="js/scritpt.js"></script
  </body>
</html>

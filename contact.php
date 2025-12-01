<!DOCTYPE html>
<html lang="es">
  <head>
    <meta charset="utf-8" />
    <title>AmbiTrack</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <meta content="" name="keywords" />
    <meta content="" name="description" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <style>
    #map {
      height: 400px;
      width: 100%;
    }
    </style>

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
     <link rel="stylesheet" href="css/style5.css">
    

    <link 
    rel="stylesheet" 
    href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" 
    integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" 
    crossorigin=""
    />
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
          <a href="service.html" class="nav-item nav-link">Servicio</a>
          <div class="nav-item dropdown">
            <a
              href="#"
              class="nav-link dropdown-toggle"
              data-bs-toggle="dropdown"
              >Páginas</a
            >
            <div class="dropdown-menu rounded-0 rounded-bottom m-0">
              <a href="animal.html" class="dropdown-item">Guias</a>
              <a href="membership.html" class="dropdown-item">Juegos</a>
              <a href="testimonial.php" class="dropdown-item">Reseñas</a>
            </div>
          </div>
          <a href="contact.html" class="nav-item nav-link active">Reportar</a>
        <!-- </div>
        <a href="" class="btn btn-primary"
          >Buy Ticket<i class="fa fa-arrow-right ms-3"></i
        ></a>
      </div> -->
    </nav>
    <!-- Navbar End -->

    <!-- Page Header Start -->
    <div
      class="container-fluid header-bg py-5 mb-5 wow fadeIn"
      data-wow-delay="0.1s"
    >
      <div class="container py-5">
        <h1 class="display-4 text-white mb-3 animated slideInDown">
          Reportes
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
              Reposte
            </li>
          </ol>
        </nav>
      </div>
    </div>
    <!-- Page Header End -->

    <!-- Contact Start -->
    <div class="container-xxl py-5">
      <div class="container">
        <div class="row g-4 mb-5">
          <div class="col-lg-4 wow fadeInUp" data-wow-delay="0.1s">
            <div class="h-100 bg-light d-flex align-items-center p-5">
              <div class="btn-lg-square bg-white flex-shrink-0">
                <i class="fa fa-map-marker-alt text-primary"></i>
              </div>
              <div class="ms-4">
                <p class="mb-2">
                  <span class="text-primary me-2">#</span>Direccion
                </p>
                <h5 class="mb-0">Calle 123, Popayan, Colombia</h5>
              </div>
            </div>
          </div>
          <div class="col-lg-4 wow fadeInUp" data-wow-delay="0.3s">
            <div class="h-100 bg-light d-flex align-items-center p-5">
              <div class="btn-lg-square bg-white flex-shrink-0">
                <i class="fa fa-phone-alt text-primary"></i>
              </div>
              <div class="ms-4">
                <p class="mb-2">
                  <span class="text-primary me-2">#</span>Telefono
                </p>
                <h5 class="mb-0">+57 324 2767566</h5>
              </div>
            </div>
          </div>
          <div class="col-lg-4 wow fadeInUp" data-wow-delay="0.5s">
            <div class="h-100 bg-light d-flex align-items-center p-5">
              <div class="btn-lg-square bg-white flex-shrink-0">
                <i class="fa fa-envelope-open text-primary"></i>
              </div>
              <div class="ms-4">
                <p class="mb-2">
                  <span class="text-primary me-2">#</span>Correo electronico
                </p>
                <h5 class="mb-0">info@example.com</h5>
              </div>
            </div>
          </div>
        </div>
        <div class="row g-5">
          <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s">
            <p><span class="text-primary me-2">#</span>Reporta</p>
            <h1 class="display-5 mb-4">¿Tienes alguna emergencia? Por favor contátenos</h1>

             <!-- php -->
            <!-- ?php
            include_once ('./clases/conexion1.php');
            $consulta = conexion1::ConexionBD();
            ?> -->
            <!-- php -->

             <!-- inicio del crud -->
             <form>
              <div class="row g-3">
                <div class="col-md-6">
                  <input type="text" name="codigo" id="codigo"  readonly="readonly">
                </div>
                <div class="col-md-6">
                  <div class="form-floating">
                    <select name="tipo" id="tipo" required>
                      <option value="">Tipo de asunto</option>
                      <option value="Tala ilegal">Tala ilegal</option>
                      <option value="Incendio">Incendio</option>
                      <option value="Contaminación del agua">Contaminación del agua</option>
                      <option value="Basura o residuos">Basura o residuos</option>
                    </select>
                  </div>
                </div>

                <div class="col-md-6">
                  <div class="form-floating">
                    <input
                      type="date"
                      class="form-control bg-light border-0"
                      name="fecha"
                      id="fecha"
                      readonly="readonly"
                    />
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-floating">
                    <input type="file" id="imagen" name="imagen">
                  </div>
                </div>
                <div class="col-12">
                  <div class="form-floating">
                    <textarea
                      class="form-control bg-light border-0"
                      placeholder="Leave a message here"
                      name="mensaje"
                      id="mensaje"
                      style="height: 100px"></textarea>
                    <label for="mensaje">Mensaje</label>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-floating">
                    <input type="int" id="latitud" name="latitud" placeholder="Altitud" readonly="readonly">
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-floating">
                    <input type="int" id="longitud" name="longitud" placeholder="Longitud" readonly="readonly">
                  </div>
                </div>
                <div class="col-12">
                  <input type="submit" name="enviar" value="enviar" style="background-color: rgb(64, 167, 98); color: aliceblue;">
                </div>
                
              </div>
            </form>
            <!-- fin del crud -->
          </div>
          <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.5s">
            <div class="h-100" style="min-height: 400px">
              <div id="map-container">
                <div class="container-xxl py-5">
                  <div class="container">
                    <div class="row g-5">
                      <h2>Mi ubicación</h2>
                      <div id="map"></div>
                      <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
                      <script>
                      if (navigator.geolocation) {
                        navigator.geolocation.getCurrentPosition(function(pos) {
                          let lat = pos.coords.latitude;
                          let lon = pos.coords.longitude;
                          let map = L.map('map').setView([lat, lon], 15);
                          L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                            attribution: '&copy; OpenStreetMap contributors'
                          }).addTo(map);
                          L.marker([lat, lon]).addTo(map)
                          .bindPopup("¡Estás aquí!")
                          .openPopup();
                        });
                      }
                      </script>

                    </div>
                  </div>
                </div>
              </div>
              <!-- tabla -->
               <table id="tablareporte">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>Tipo</th>
                    <th>Fecha</th>
                    <th>Imagen</th>
                    <th>Latitud</th>
                    <th>Longitud</th>
                    <th>Id Incidente</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  include_once('./clases/reporte.php');

                  $consulta = reporte::mostrarreporte();

                  foreach($consulta as $fila){
                    echo "<tr>";

                    echo "<td>".$fila['id_reporte']."</td>";
                    echo "<td>".$fila['titulo']."</td>";
                    echo "<td>".$fila['fecha_reporte']."</td>";
                    echo "<td>".$fila['imagen']."</td>";
                    echo "<td>".$fila['descripcion']."</td>";
                    echo "<td>".$fila['latitud']."</td>";
                    echo "<td>".$fila['longitud']."</td>";
                    echo "<td>".$fila['id_incidente']."</td>";
                    echo "<td><button type='button' onclick='seleccionar()'>Seleccionar</button></td>";

                    echo "</tr>";
                  }
                  ?>
                </tbody>
               </table>
            </div>
          </div>
        </div>
      </div> 
    </div>
  </div>
</div>
       
    <!-- Contact End -->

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
          <!-- <div class="col-lg-3 col-md-6">
            <h5 class="text-light mb-4">Newsletter</h5>
            <p>Dolor amet sit justo amet elitr clita ipsum elitr est.</p>
            <div class="position-relative mx-auto" style="max-width: 400px">
              <input
                class="form-control border-0 w-100 py-3 ps-4 pe-5"
                type="text"
                placeholder="Your email"
              />
              <button
                type="button"
                class="btn btn-primary py-2 position-absolute top-0 end-0 mt-2 me-2"
              >
                SignUp
              </button>
            </div>
          </div> -->
        </div>
      </div>
      <div class="container">
        <div class="copyright">
          <div class="row">
            <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
              &copy; <a class="border-bottom" href="#">AmbiTrack</a>, All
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
    <script src="/js/scrit2.js"></script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
  </body>
</html>

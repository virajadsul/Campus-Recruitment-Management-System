<html lang="en">
  <head>
    <link rel="stylesheet" href="style.css" />
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
      crossorigin="anonymous"
    />
	
  </head>

  <body>
<nav class="navbar navbar-expand-lg fixed-top" style="background-color: #000000;" >
  <div class="container-fluid">
    <a class="navbar-brand ">
	<img src="images/logo.jpg" alt="Placify Logo" width="60" height="50" class="me-2">
	PLACIFY
	</a>

    <button
      class="navbar-toggler"
      type="button"
      data-bs-toggle="offcanvas"
      data-bs-target="#offcanvasNavbar"
      aria-controls="offcanvasNavbar"
      aria-label="Toggle navigation"
    >
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasNavbar">
  <div class="offcanvas-header text-black border-bottom">
    <h5 class="offcanvas-title">PLACIFY</h5>
    <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
  </div>

  <div class="offcanvas-body d-flex flex-column flex-lg-row justify-content-lg-end align-items-center gap-2">
    <button class="btn btn-outline-success custom-btn "onclick="window.location.href='student/stuindex.php'">Student Login</button>
    <button class="btn btn-outline-success custom-btn"onclick="window.location.href='company/compindex.php'">Company Login</button>
  </div>
</div>
  </div>
</nav>

<main class="d-flex flex-column text-center"
      style="background:url(images/newimage2.jpeg); background-repeat: no-repeat; background-size: cover; background-position: bottom; height: 100vh; overflow: hidden;">

    <!-- Text Section -->
    <section class="d-flex flex-column justify-content align-items-center"
             style="flex: 1; padding-top: 150px;">

        

            <h5 style="font-size: 3em; color: #0000FF;">
                CAMPUS RECRUITMENT MANAGEMENT SYSTEM
            </h5>

            <h5 style="font-size: 1.5em; color: #0000FF;">
                PLEASE LOGIN TO CONTINUE
            </h5>


    </section>

</main>

    <!-- Bootstrap JS -->
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
      crossorigin="anonymous"
    ></script>
  </body>
</html>

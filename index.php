<html>
	<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
          rel="stylesheet"
          integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
          crossorigin="anonymous">

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
            crossorigin="anonymous"></script>

	</head>
	<body>
	<form action="login.php" method="POST">
	<div class="container-fluid">
		<div class="row">
			<div class="col-sm-9">


				<?php 
					require_once('barrenav.php');
				?>


			</div>
			<div class="col-sm-3">
				<img src="img/chateau_moulinsart.PNG" alt="image chateau moulinsart", style="height: 150px;">
			</div>
		</div>
		<div class="row">
		   <div class="col-sm-9">
				<?php 
					require_once("carousselle.php");
				?>
			</div>
			<div class="col-sm-3">


				<?php
					 require_once('barreconnexion.php');	
				?>


			</div>
		</div>
	</div>
	</body>
</html>
	
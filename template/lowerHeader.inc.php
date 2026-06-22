<header>
		<!-- Loader -->
		<div id="preloader">
			<div id="status">
				<div class="spinner">Loading...</div>
			</div>
		</div>

		<nav class="navbar navbar-expand-lg fixed-top custom-nav sticky">
			<div class="container">

				<a class="navbar-brand pt-0 logo" href="<?= _INDEX_URL ?>">
					<img src="./assets/images/logo1.png" alt="" class="img-fluid logo-light">
					<img src="./assets/images/logo2.png" alt="" class="img-fluid logo-dark">
				</a>

				<button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
					<span class="mdi mdi-menu"></span>
				</button>

				<div class="collapse navbar-collapse" id="navbarCollapse">
					<ul class="navbar-nav ml-auto">
						<li class="nav-item active">
							<a class="nav-link" href="#home"><?= _TOP_TITLE ?></a>
						</li>
						<li class="nav-item">
							<a class="nav-link" href="#about"><?=_PROFILE_TITLE ?></a>
						</li>
						<li class="nav-item">
							<a class="nav-link" href="#client"><?= _CLIENT_TITLE ?></a>
						</li>
						<li class="nav-item">
							<a class="nav-link" href="#work"><?= _WORKS_TITLE ?></a>
						</li>
					</ul>
				</div>
			</div>
		</nav>
</header>
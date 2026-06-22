<section class="section client" id="client">
	<div class="container">

		<div class="row justify-content-center">
			<div class="col-lg-12">
				<div class="text-center">
					<h2><span class="font-weight-bold">業務実績</span></h2>
				</div>
			</div>
		</div>

		<div class="row mt-4 pt-4">
			<div class="col-lg-12">

				<div id="owl-demo" class="owl-carousel">
					<?php foreach (_CLIENT_ROW as $client): ?>
						<?php
							if (!in_array($viewPage, $client['page'], true)) {
								continue;
							}
						?>
						<div class="text-center testi_boxes mx-auto">
							<div class="tam_testi_icon gyoumu-color">
								<p><?= $client['title'] ?>（<?= $client['work_type'] ?>）</p>
							</div>
							<div class="mt-2">
								<div>
									<a href="<?= $client['url'] ?>" target="_blank">
										<img src="<?= $client['image'] ?>" alt="<?= $client['alt'] ?? '' ?>"
											class="mx-auto img-thumbnail img-fluid d-block rounded-circle">
									</a>
								</div>
								<p class="client_review font-italic mt-4 text-center text-muted">
									<?= $client['desc'] ?><br>
									(<?= $client['tech'] ?>)
								</p>
								<p class="client_name text-center mb-0 mt-4">
									<span>
										<a href="<?= $client['url'] ?>" target="_blank" class="gyoumu-url">
											<?= $client['url'] ?>
										</a>
									</span>
								</p>
							</div>
						</div>
					<?php endforeach; ?>
				</div>

			</div>
		</div>

	</div>
</section>
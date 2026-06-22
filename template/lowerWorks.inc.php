<section class="section work text-center bg-light filter-section" id="work">
	<div class="container">
		<h2><span class="font-weight-bold">制作物</span></h2>
		<div class="row mt-5">
			<ul class="col list-unstyled list-inline mb-0 text-uppercase filter_menu menu-filter">
				<?php foreach ($works_filter as $key => $label): ?>
					<li class="list-inline-item">
						<a class="<?= $key === 'all' ? 'active' : '' ?>" data-filter="<?= $key === 'all' ? '*' : '.' . $key ?>"><?= $label ?></a>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</div>

	<div class="container">
		<div class="row mt-4 isotope-container">
			<?php foreach (_WORKS_ROW as $work): ?>

				<?php
					if (!empty($viewPage)) {
						if (!in_array($viewPage, $work['page'], true)) {
							continue;
						}
					}
				?>

				<div class="col-lg-4 filter_item <?= implode(' ', $work['category']) ?>">
					<a href="<?= $work['image'] ?>" class="img-zoom">
						<div class="filter_box">
							<div class="filter_img">
								<img src="<?= $work['image'] ?>" class="img-fluid mx-auto d-block rounded" alt="filter-img">
							</div>
							<div class="filter_detail">
								<p class="mb-2">
									<a style="color:white;" href="<?= $work['url'] ?>">
										<?= $work['desc'] ?>
									</a>
								</p>
								<h4 class="mb-0">
									<a style="color:white;" href="<?= $work['url'] ?>">
										<?= $work['title'] ?>
									</a>
								</h4>
							</div>

						</div>

					</a>

				</div>

			<?php endforeach; ?>

		</div>
	</div>
</section>
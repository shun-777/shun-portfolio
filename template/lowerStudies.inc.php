<section class="section work text-center bg-light filter-section" id="work">
  <div class="container">
    <h2><span class="font-weight-bold">学習履歴</span></h2>
		<div class="row mt-5">
			<ul class="col list-unstyled list-inline mb-0 text-uppercase filter_menu menu-filter">
				<?php foreach ($studies_filter as $key => $label): ?>
					<li class="list-inline-item">
						<a class="<?= $key === 'all' ? 'active' : '' ?>" data-filter="<?= $key === 'all' ? '*' : '.' . $key ?>"><?= $label ?></a>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
  </div>

  <div class="container">
    <div class="row mt-4 isotope-container">
      <?php foreach (_STUDIES_ROW as $study): ?>

        <?php
					if (!empty($viewPage)) {
						if (!in_array($viewPage, $study['page'], true)) {
							continue;
						}
					}
				?>

        <div class="col-lg-4 filter_item <?= implode(' ', $study['category']) ?>">
          <a href="<?= $study['image'] ?>" class="img-zoom">
            <div class="filter_box">
              <div class="filter_img">
                <img src="<?= $study['image'] ?>" class="img-fluid mx-auto d-block rounded" alt="filter-img">
              </div>
              <div class="filter_detail">
                <p class="mb-2">
                  <a style="color:white;" href="<?= $study['url'] ?>">
                    <?= $study['desc'] ?>
                  </a>
                </p>
                <h4 class="mb-0">
                  <a style="color:white;" href="<?= $study['url'] ?>">
                    <?= $study['title'] ?>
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
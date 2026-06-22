<?php
$designer_filters = [
	'banner' => '各種バナー広告',
	'thumbnail' => 'サムネイル',
	'richmenu' => 'リッチメニュー',
	'lp-designer' => 'LP',
	'website-designer' => 'Webサイト',
	'webapp-designer' => 'Webアプリ',
	'businesscard' => '名刺',
	'flyer' => 'チラシ',
	'poster' => 'ポスター',
];

$coder_filters = [
	'lp-coder' => 'LP',
	'website-coder' => 'Webサイト',
	'webapp-coder' => 'Webアプリ',
];

$video_filters = [
	'youtube' => 'YouTube',
	'shorts' => 'ショート動画',
	'reels' => 'リール動画',
];

$writing_filters = [
	'blog' => 'ブログ',
	'ebook' => '電子書籍',
];

$all_categories = [];
foreach (_CLIENT_ROW as $client) {
	if (!empty($client['category'])) {
		$all_categories = array_merge($all_categories, $client['category']);
	}
}
$all_categories = array_unique($all_categories);
?>
<section class="achievements" id="achievements">
	<div class="inner achievement-inner">
		<h2>業務実績</h2>
		<div class="achievement-menu-wrapper">
			<div class="achievement-menu" id="work-filter">
				<div class="filter_wrap">
					<ul class="all-filter">
						<li class="achievement-menu-item"><a class="active" data-filter="*">All</a>
						</li>
					</ul>
				</div>
				<div class="filter_wrap">
					<p class="filter-title design-filter-title">Webデザイナー menu</p>
					<ul class="design-filter">
						<?php foreach ($designer_filters as $key => $label): ?>
							<?php if (in_array($key, $all_categories, true)): ?>
								<li class="achievement-menu-item tag-designer">
									<a data-filter=".<?= $key ?>"><?= $label ?></a>
								</li>
							<?php endif; ?>
						<?php endforeach; ?>
					</ul>
				</div>
				<div class="filter_wrap">
					<p class="filter-title">Webコーダー / Webエンジニア menu</p>
					<ul class="coding-filter">
						<?php foreach ($coder_filters as $key => $label): ?>
							<?php if (in_array($key, $all_categories, true)): ?>
								<li class="achievement-menu-item tag-coder">
									<a data-filter=".<?= $key ?>"><?= $label ?></a>
								</li>
							<?php endif; ?>
						<?php endforeach; ?>
					</ul>
				</div>
				<div class="filter_wrap">
					<p class="filter-title">動画クリエイター menu</p>
					<ul class="video-filter">
						<?php foreach ($video_filters as $key => $label): ?>
							<?php if (in_array($key, $all_categories, true)): ?>
								<li class="achievement-menu-item tag-video">
									<a data-filter=".<?= $key ?>"><?= $label ?></a>
								</li>
							<?php endif; ?>
						<?php endforeach; ?>
					</ul>
				</div>
				<div class="filter_wrap">
					<p class="filter-title">Webライター menu</p>
					<ul class="writing-filter">
						<?php foreach ($writing_filters as $key => $label): ?>
							<?php if (in_array($key, $all_categories, true)): ?>
								<li class="achievement-menu-item tag-writer">
									<a data-filter=".<?= $key ?>"><?= $label ?></a>
								</li>
							<?php endif; ?>
						<?php endforeach; ?>
					</ul>
				</div>
			</div>
		</div>
		<div class="achievement-flex">
			<?php foreach (_CLIENT_ROW as $client): ?>
				<?php
					if (!in_array('top', $client['page'], true)) {
						continue;
					}
				?>
				<div class="achievement-box <?= implode(' ', $client['category']) ?>" data-modal-id="<?= $client['id'] ?>">
					<div class="achievement-imagebox">
						<img src="<?= $client['image'] ?>" alt="<?= $client['alt'] ?? '' ?>">
					</div>
					<p class="achievement-title">
						<?= $client['title'] ?>
					</p>
					<p class="achievement-desc">
						<?= $client['desc'] ?>
					</p>
					<div class="achievement-info">
						<p>◆仕様技術：<?= $client['tech'] ?></p>
						<p>◆使用ツール：<?= $client['tool'] ?></p>
						<p>◆就業形態：<?= $client['work_type'] ?></p>
						<p>
							◆URL：
							<a href="<?= $client['url'] ?>" target="_blank">
								<?= $client['url'] ?>
							</a>
						</p>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>

	<?php foreach (_CLIENT_ROW as $client): ?>
		<div id="modal<?= $client['id'] ?>" class="modal">
			<div class="modal-content">
				<span class="close">&times;</span>
				<p class="modal-title"><?= $client['title'] ?></p>
				<p class="modal-imagebox">
					<img class="modal-image" src="<?= $client['image'] ?>" alt="">
				</p>
				<p class="modal-desc">
					<?= $client['modalDesc'] ?>
				</p>
			</div>
		</div>
	<?php endforeach; ?>

</section>
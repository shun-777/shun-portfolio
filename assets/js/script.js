/*ヘッダーの色変更*/
document.addEventListener('DOMContentLoaded', function() {
	const headerNav = document.querySelector('.header-nav');

	window.addEventListener('scroll', function() {
		if (window.scrollY > 400) {
			headerNav.classList.add('scrolled');
		} else {
			headerNav.classList.remove('scrolled');
		}
	});
});

/*KeyVisualスライダーはJSを使わずCSSアニメーションで記述*/

/*about slider*/
document.addEventListener('DOMContentLoaded', function () {
	let currentIndex = 0;
	const contents = document.querySelectorAll('.about-content');
	const totalSlides = contents.length;
	const prevButton = document.querySelector('.prev');
	const nextButton = document.querySelector('.next');

	function showSlide(index) {
		contents.forEach((content, i) => {
			content.classList.remove('active');
			if (i === index) {
				content.classList.add('active');
			}
		});
	}

	function nextSlide() {
		currentIndex = (currentIndex === totalSlides - 1) ? 0 : currentIndex + 1;
		showSlide(currentIndex);
	}

	function prevSlide() {
		currentIndex = (currentIndex === 0) ? totalSlides - 1 : currentIndex - 1;
		showSlide(currentIndex);
	}

	nextButton.addEventListener('click', nextSlide);
	prevButton.addEventListener('click', prevSlide);

	// 初回表示
	showSlide(currentIndex);
});

/*フィルタリング*/
document.addEventListener("DOMContentLoaded", function () {
	// Get all filter buttons
	const filterButtons = document.querySelectorAll('#work-filter li a');

	// Get all achievement boxes
	const achievementBoxes = document.querySelectorAll('.achievement-box');

	// Function to filter and display achievement boxes
	function filterAchievements(filter) {
		achievementBoxes.forEach(box => {
			// Check if the box matches the filter
			if (filter === '*' || box.classList.contains(filter.substring(1))) {
				box.style.display = 'block';
			} else {
				box.style.display = 'none';
			}
		});
	}

	// Add event listeners to filter buttons
	filterButtons.forEach(button => {
		button.addEventListener('click', function (event) {
			event.preventDefault();
			// Remove 'active' class from all buttons
			filterButtons.forEach(btn => btn.classList.remove('active'));
			// Add 'active' class to the clicked button
			this.classList.add('active');
			// Get the filter value from the clicked button
			const filter = this.getAttribute('data-filter');
			// Filter the achievement boxes
			filterAchievements(filter);
		});
	});

	// Default filter (show all)
	filterAchievements('*');
});

/*モーダルウィンドウ*/
document.querySelectorAll('.achievement-imagebox').forEach(function(imagebox) {
	imagebox.addEventListener('click', function() {
		const box = imagebox.closest('.achievement-box');
		const id = box.dataset.modalId;
		const modal = document.getElementById('modal' + id);

		if (!modal) return;
		modal.classList.add('show');
		modal.style.display = "block";
	});
});

// 閉じるボタンの要素を取得し、クリックイベントを設定
document.querySelectorAll('.modal .close').forEach(function(span) {
	span.addEventListener('click', function() {
		const modal = span.closest('.modal');

		modal.classList.remove('show');

		setTimeout(function() {
			modal.style.display = "none";
		}, 300);
	});
});

// モーダルウィンドウの外側をクリックした時に閉じる
window.addEventListener('click', function(event) {
	document.querySelectorAll('.modal').forEach(function(modal) {
		if (event.target === modal) {
			modal.classList.remove('show');

			setTimeout(function() {
				modal.style.display = "none";
			}, 300);
		}
	});
});

/*トップへ戻るボタン*/
document.addEventListener("DOMContentLoaded", function() {
	const backToTopButton = document.querySelector('.back_top');

	// スムーズスクロールのための関数
	function smoothScrollToTop(duration) {
		const startPosition = window.pageYOffset;
		const startTime = performance.now();

		function scrollStep(currentTime) {
			const timeElapsed = currentTime - startTime;
			const progress = Math.min(timeElapsed / duration, 1);
			const easeInOutQuad = progress < 0.5
				? 2 * progress * progress
				: -1 + (4 - 2 * progress) * progress;

			window.scrollTo(0, startPosition * (1 - easeInOutQuad));

			if (timeElapsed < duration) {
				requestAnimationFrame(scrollStep);
			}
		}

		requestAnimationFrame(scrollStep);
	}

	// クリックイベントリスナーの追加
	backToTopButton.addEventListener('click', function(event) {
		event.preventDefault();
		smoothScrollToTop(1000); // 1秒（1000ミリ秒）かけてスムーズにスクロール
	});
});


<?php require __DIR__ . '/includes/head.php'; ?>
<?php require __DIR__ . '/includes/navbar.php'; ?>

<header class="hero">
	<div class="container">
		<div class="row align-items-center g-5">
			<div class="col-12 col-lg-7">
				<h1 class="display-5 fw-bold mb-3">Hi, I'm Jenrey E. Nuñez</h1>
				<p class="lead text-secondary mb-4">
					College Graduate specializing in design tools and UI/UX workflows. I work with Photoshop, Figma, Canva, and set up databases in MySQL.
				</p>
				<div class="d-flex flex-wrap gap-2">
					<span class="badge rounded-pill skill-badge px-3 py-2">Adobe Photoshop</span>
					<span class="badge rounded-pill skill-badge px-3 py-2">Figma (UI/UX)</span>
					<span class="badge rounded-pill skill-badge px-3 py-2">Canva</span>
					<span class="badge rounded-pill skill-badge px-3 py-2">MySQL</span>
					<span class="badge rounded-pill skill-badge px-3 py-2">Bootstrap</span>
					<span class="badge rounded-pill skill-badge px-3 py-2">PHP</span>
				</div>
				<div class="mt-4 d-flex gap-2">
					<a class="btn btn-primary" href="projects.php">View Projects</a>
					<a class="btn btn-outline-secondary" href="contact.php">Contact Me</a>
				</div>
			</div>
			<div class="col-12 col-lg-5">
				<div class="card shadow-sm">
					<div class="ratio ratio-1x1 bg-light d-flex align-items-center justify-content-center overflow-hidden">
						<img src="profile/1.png" alt="Profile photo" class="img-fluid d-block" style="object-fit: contain; object-position: center; width: 100%; height: 100%;" loading="lazy">
					</div>
				</div>
			</div>
		</div>
	</div>
</header>

<main class="container my-5">
	<section class="mb-5">
		<h2 class="h4 mb-3">Featured Projects</h2>
		<div class="row g-4">
			<?php
				$featuredProjects = [
					[
						'title' => 'Branding Concept',
						'desc' => 'Logo and visual identity mockups created with Photoshop and Canva.',
						'img' => 'storage/CBI%20Design%20Picture.jpg',
					],
					[
						'title' => 'UI/UX Mobile App',
						'desc' => 'Figma prototype for a mobile app with clean flows and components.',
						'img' => 'storage/layout1.jpg',
					],
					[
						'title' => 'Portfolio Website',
						'desc' => 'Responsive Bootstrap site with PHP includes and contact form.',
						'img' => 'https://images.unsplash.com/photo-1461749280684-dccba630e2f6?q=80&w=1200&auto=format&fit=crop',
					],
				];
				foreach ($featuredProjects as $p):
			?>
			<div class="col-12 col-md-6 col-lg-4">
				<div class="card project-card h-100 shadow-sm">
					<img class="card-img-top" src="<?php echo htmlspecialchars($p['img']); ?>" alt="Project cover">
					<div class="card-body">
						<h3 class="h6 fw-semibold mb-2"><?php echo htmlspecialchars($p['title']); ?></h3>
						<p class="text-secondary small mb-0"><?php echo htmlspecialchars($p['desc']); ?></p>
					</div>
				</div>
			</div>
			<?php endforeach; ?>
		</div>
	</section>

	<section>
		
	</section>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>



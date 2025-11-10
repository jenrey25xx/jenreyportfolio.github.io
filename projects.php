<?php require __DIR__ . '/includes/head.php'; ?>
<?php require __DIR__ . '/includes/navbar.php'; ?>

<?php
	// Sample projects array.
	// To switch to MySQL, fetch rows here using PDO with config.php credentials.
	$projects = [
		[
			'title' => 'E‑Commerce UI (Figma)',
			'tags' => ['Figma', 'UI/UX'],
			'desc' => 'Prototype screens designed in Figma for an e‑commerce app.',
			'img' => 'https://images.unsplash.com/photo-1551650975-87deedd944c3?q=80&w=1200&auto=format&fit=crop',
			'link' => 'https://www.figma.com/proto/1AlGT7GTkcogsXNXnlWRVV/JER_e-COMMERSE?node-id=82-811&t=oRXM6Au1kPeGtc3h-1'
		],
		[
			'title' => 'CBI Jersey Design',
			'tags' => ['Photoshop', 'Branding'],
			'desc' => 'Custom polo jersey mockup for CBI MSU-Main Chapter.',
			'img' => 'storage/CBI%20Design%20Picture.jpg',
			'link' => 'storage/CBI%20Design%20Picture.jpg'
		],
		[
			'title' => 'Character Layout',
			'tags' => ['Photoshop', 'Illustration'],
			'desc' => 'Multi-view character layout created in Photoshop.',
			'img' => 'storage/layout1.jpg',
			'link' => 'storage/layout1.jpg'
		],
		[
			'title' => 'Mobile App UI Kit',
			'tags' => ['Figma', 'UI/UX'],
			'desc' => 'Reusable components and flows for a finance app prototype.',
			'img' => 'https://images.unsplash.com/photo-1531297484001-80022131f5a1?q=80&w=1200&auto=format&fit=crop',
			'link' => '#'
		],
		[
			'title' => 'Responsive Website',
			'tags' => ['Bootstrap', 'PHP'],
			'desc' => 'Clean landing page with sections and contact form.',
			'img' => 'https://images.unsplash.com/photo-1518773553398-650c184e0bb3?q=80&w=1200&auto=format&fit=crop',
			'link' => '#'
		],
	];
?>

<main class="container my-5">
	<h1 class="h3 mb-4">Projects</h1>
	<div class="row g-4">
		<?php foreach ($projects as $p): ?>
			<div class="col-12 col-md-6 col-lg-4">
				<div class="card project-card h-100 shadow-sm">
					<img class="card-img-top" src="<?php echo htmlspecialchars($p['img']); ?>" alt="Project cover">
					<div class="card-body">
						<h3 class="h6 fw-semibold mb-2"><?php echo htmlspecialchars($p['title']); ?></h3>
						<p class="text-secondary small mb-3"><?php echo htmlspecialchars($p['desc']); ?></p>
						<div class="d-flex flex-wrap gap-2 mb-3">
							<?php foreach ($p['tags'] as $t): ?>
								<span class="badge rounded-pill text-bg-light border"><?php echo htmlspecialchars($t); ?></span>
							<?php endforeach; ?>
						</div>
						<a class="btn btn-outline-primary btn-sm" href="<?php echo htmlspecialchars($p['link']); ?>" target="_blank" rel="noopener">View</a>
					</div>
				</div>
			</div>
		<?php endforeach; ?>
	</div>

	<div class="mt-5 p-4 bg-white border rounded-3">
		<div class="small text-muted mb-2">Tip</div>
		<p class="mb-0 small text-secondary">
			To load projects from MySQL, create <code>config.php</code> from <code>config.example.php</code>, build a <code>projects</code> table (see <code>database/schema.sql</code>), then use PDO here to query and render results.
		</p>
	</div>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>



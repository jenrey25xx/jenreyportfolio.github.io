<?php require __DIR__ . '/includes/head.php'; ?>
<?php require __DIR__ . '/includes/navbar.php'; ?>

<main class="container my-5">
	<h1 class="h3 mb-4">Contact</h1>
	<div class="row g-4">
		<div class="col-12 col-lg-8">
			<div class="p-4 bg-white border rounded-3">
				<form method="post" action="contact_submit.php">
					<div class="mb-3">
						<label for="name" class="form-label">Name</label>
						<input type="text" class="form-control" id="name" name="name" placeholder="Your name" required>
					</div>
					<div class="mb-3">
						<label for="email" class="form-label">Email</label>
						<input type="email" class="form-control" id="email" name="email" placeholder="you@example.com" required>
					</div>
					<div class="mb-3">
						<label for="message" class="form-label">Message</label>
						<textarea class="form-control" id="message" name="message" rows="5" placeholder="How can I help?" required></textarea>
					</div>
					<button type="submit" class="btn btn-primary">Send</button>
				</form>
			</div>
		</div>
		<div class="col-12 col-lg-4">
			<div class="p-4 bg-white border rounded-3 h-100">
				<div class="small text-muted mb-2">Other ways to reach me</div>
				<div class="d-flex flex-column gap-2">
					<a class="text-decoration-none" href="mailto:nunezjenrey25@gmail.com">nunezjenrey25@gmail.com</a>
					<a class="text-decoration-none" href="tel:09300933781">09300933781</a>

					<a class="text-decoration-none" href="https://www.facebook.com/jenrey.eguia" target="_blank" rel="noopener">Facebook</a>
				</div>
			</div>
		</div>
	</div>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>




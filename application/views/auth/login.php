<div class="tt-card p-4 p-md-5 mx-auto mt-5" style="max-width: 480px;">
	<h1 class="h4 mb-4 text-center">Login</h1>
	<?= validation_errors('<div class="alert alert-danger">', '</div>') ?>
	<form method="post" action="<?= base_url('login') ?>">
		<div class="mb-3">
			<label class="form-label">Email</label>
			<input type="email" name="email" class="form-control" required value="<?= tt_esc(set_value('email')) ?>">
		</div>
		<div class="mb-3">
			<label class="form-label">Password</label>
			<input type="password" name="password" class="form-control" required>
		</div>
		<button type="submit" class="btn btn-primary w-100">Login</button>
	</form>
	<a href="<?= base_url('auth/google') ?>" class="btn btn-outline-secondary w-100 mt-2">Continue with Google</a>
	<p class="text-center mt-3 mb-0 small">No account? <a href="<?= base_url('register') ?>">Sign up</a></p>
</div>

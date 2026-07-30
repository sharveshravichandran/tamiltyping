<h1 class="h3 mt-4 mb-4">Welcome, <?= tt_esc($this->current_user->name) ?></h1>

<div class="row g-3 mb-4">
	<div class="col-md-3"><div class="tt-card p-3 text-center"><div class="h4 mb-0"><?= (int) $favorites_count ?></div><div class="small opacity-75">Favorites</div></div></div>
	<div class="col-md-3"><div class="tt-card p-3 text-center"><div class="h4 mb-0"><?= (int) $unread_notifications ?></div><div class="small opacity-75">Notifications</div></div></div>
	<div class="col-md-3"><div class="tt-card p-3 text-center"><a href="<?= base_url('dashboard/history') ?>" class="text-decoration-none">Typing History →</a></div></div>
	<div class="col-md-3"><div class="tt-card p-3 text-center"><a href="<?= base_url('dashboard/favorites') ?>" class="text-decoration-none">View Favorites →</a></div></div>
</div>

<div class="row g-4">
	<div class="col-md-6">
		<div class="tt-card p-4">
			<h2 class="h6">Recent Typing Sessions</h2>
			<?php if (empty($recent_typing)): ?><p class="opacity-75 small mb-0">Nothing yet.</p><?php endif; ?>
			<?php foreach ($recent_typing as $t): ?>
				<p class="small mb-1 text-truncate"><?= tt_esc($t->output_text) ?></p>
			<?php endforeach; ?>
		</div>
	</div>
	<div class="col-md-6">
		<div class="tt-card p-4">
			<h2 class="h6">Recent Translations</h2>
			<?php if (empty($recent_translations)): ?><p class="opacity-75 small mb-0">Nothing yet.</p><?php endif; ?>
			<?php foreach ($recent_translations as $t): ?>
				<p class="small mb-1 text-truncate"><?= tt_esc($t->source_text) ?> → <?= tt_esc($t->translated_text) ?></p>
			<?php endforeach; ?>
		</div>
	</div>
</div>

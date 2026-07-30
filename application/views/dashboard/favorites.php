<h1 class="h3 mt-4 mb-4">Favorites</h1>
<div class="tt-card p-3">
	<?php if (empty($favorites)): ?>
		<p class="opacity-75 mb-0">No favorites yet.</p>
	<?php endif; ?>
	<?php foreach ($favorites as $f): ?>
		<div class="border-bottom py-2">
			<span class="tt-badge-soft me-2"><?= tt_esc($f->type) ?></span>
			<?= tt_esc($f->content) ?>
		</div>
	<?php endforeach; ?>
</div>

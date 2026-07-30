<h1 class="h3 mt-4 mb-4">Typing History</h1>
<div class="tt-card p-3">
	<?php if (empty($history)): ?>
		<p class="opacity-75 mb-0">No typing history yet.</p>
	<?php endif; ?>
	<?php foreach ($history as $h): ?>
		<div class="border-bottom py-2">
			<div class="small opacity-50"><?= tt_esc($h->created_at) ?></div>
			<div><?= tt_esc($h->output_text) ?></div>
		</div>
	<?php endforeach; ?>
</div>

<h1 class="h3 mt-4 mb-4">Learn English</h1>

<div class="tt-card p-4 mb-4">
	<h2 class="h6">Word of the Day</h2>
	<?php if ($daily_word && $daily_word->dictionary): ?>
		<p class="mb-0"><strong><?= tt_esc($daily_word->dictionary->word_english) ?></strong> — <?= tt_esc($daily_word->dictionary->meaning_english) ?></p>
	<?php endif; ?>
</div>

<div class="row g-3">
	<?php foreach ($categories as $cat): ?>
		<div class="col-md-3">
			<div class="tt-card p-3 text-center">
				<h2 class="h6 mb-0 text-capitalize"><?= tt_esc(str_replace('_', ' ', $cat)) ?></h2>
			</div>
		</div>
	<?php endforeach; ?>
</div>

<div class="text-center mt-4">
	<a href="<?= base_url('learn-english/quiz') ?>" class="btn btn-primary">Take Today's Quiz</a>
</div>

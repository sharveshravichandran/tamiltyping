<div class="tt-card p-4 p-md-5 mx-auto mt-4" style="max-width: 600px;">
	<h1 class="h4 mb-3">Word of the Day</h1>
	<?php if ($daily_word && $daily_word->dictionary): ?>
		<p class="tt-dict-word-tamil mb-1"><?= tt_esc($daily_word->dictionary->word_tamil) ?></p>
		<p class="h5 opacity-75"><?= tt_esc($daily_word->dictionary->word_english) ?></p>
		<p class="mt-3"><?= tt_esc($daily_word->dictionary->meaning_english) ?></p>
		<a href="<?= base_url('dictionary/' . $daily_word->dictionary->slug) ?>" class="btn btn-outline-primary btn-sm">Full Entry →</a>
	<?php else: ?>
		<p class="opacity-75">Nothing scheduled yet.</p>
	<?php endif; ?>
</div>

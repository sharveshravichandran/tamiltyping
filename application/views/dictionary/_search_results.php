<?php if (empty($results)): ?>
	<p class="opacity-75 mb-0">No matches found.</p>
<?php else: ?>
	<?php foreach ($results as $w): ?>
		<a href="<?= base_url('dictionary/' . $w->slug) ?>" class="d-block tt-dict-result text-decoration-none text-body">
			<span class="tt-dict-word-tamil"><?= tt_esc($w->word_tamil) ?></span>
			<span class="opacity-75"> — <?= tt_esc($w->word_english) ?></span>
			<?php if ($w->part_of_speech): ?><span class="tt-badge-soft ms-2"><?= tt_esc($w->part_of_speech) ?></span><?php endif; ?>
		</a>
	<?php endforeach; ?>
<?php endif; ?>

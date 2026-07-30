<div class="tt-card p-4 mt-4">
	<div class="d-flex justify-content-between align-items-start">
		<div>
			<h1 class="tt-dict-word-tamil"><?= tt_esc($word->word_tamil) ?></h1>
			<p class="h5 opacity-75"><?= tt_esc($word->word_english) ?></p>
		</div>
		<?php if (isset($this->current_user) && $this->current_user): ?>
		<button type="button" class="btn btn-outline-danger btn-sm" id="btnFavWord" data-word-id="<?= (int) $word->id ?>">
			<?= $is_favorite ? '★ Favorited' : '☆ Favorite' ?>
		</button>
		<?php endif; ?>
	</div>

	<div class="row mt-3">
		<?php if ($word->ipa): ?><div class="col-auto"><span class="opacity-75">IPA:</span> <?= tt_esc($word->ipa) ?></div><?php endif; ?>
		<?php if ($word->pronunciation): ?><div class="col-auto"><span class="opacity-75">Pronunciation:</span> <?= tt_esc($word->pronunciation) ?></div><?php endif; ?>
		<?php if ($word->part_of_speech): ?><div class="col-auto"><span class="tt-badge-soft"><?= tt_esc($word->part_of_speech) ?></span></div><?php endif; ?>
	</div>

	<hr>

	<?php if ($word->meaning_english): ?><p><strong>English Meaning:</strong> <?= tt_esc($word->meaning_english) ?></p><?php endif; ?>
	<?php if ($word->meaning_tamil): ?><p><strong>Tamil Meaning:</strong> <?= tt_esc($word->meaning_tamil) ?></p><?php endif; ?>

	<?php $examples = $word->examples_array(); if (!empty($examples)): ?>
		<p class="mb-1"><strong>Examples:</strong></p>
		<ul>
			<?php foreach ($examples as $ex): ?><li><?= tt_esc($ex) ?></li><?php endforeach; ?>
		</ul>
	<?php endif; ?>

	<div class="row">
		<?php $syn = $word->synonyms_array(); if (!empty($syn)): ?>
			<div class="col-md-6"><strong>Synonyms:</strong> <?= tt_esc(implode(', ', $syn)) ?></div>
		<?php endif; ?>
		<?php $ant = $word->antonyms_array(); if (!empty($ant)): ?>
			<div class="col-md-6"><strong>Antonyms:</strong> <?= tt_esc(implode(', ', $ant)) ?></div>
		<?php endif; ?>
	</div>

	<?php if ($word->usage_formal): ?><p class="mt-3"><strong>Formal Usage:</strong> <?= tt_esc($word->usage_formal) ?></p><?php endif; ?>
	<?php if ($word->usage_daily): ?><p><strong>Daily Usage:</strong> <?= tt_esc($word->usage_daily) ?></p><?php endif; ?>
</div>

<script>
document.getElementById('btnFavWord')?.addEventListener('click', function () {
	var btn = this;
	fetch('<?= base_url('dictionary/favorite') ?>', {
		method: 'POST',
		headers: { 'Content-Type': 'application/x-www-form-urlencoded', 'X-Requested-With': 'XMLHttpRequest' },
		body: 'word_id=' + btn.dataset.wordId + '&<?= $this->security->get_csrf_token_name() ?>=<?= $this->security->get_csrf_hash() ?>'
	}).then(r => r.json()).then(function (data) {
		if (data.success) btn.textContent = data.is_favorite ? '★ Favorited' : '☆ Favorite';
	});
});
</script>

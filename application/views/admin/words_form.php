<h1 class="h4 mb-4"><?= $word ? 'Edit Word' : 'Add Word' ?></h1>
<form method="post" class="tt-card p-4">
	<?= form_hidden($this->security->get_csrf_token_name(), $this->security->get_csrf_hash()) ?>
	<div class="row g-3">
		<div class="col-md-6">
			<label class="form-label">Tamil Word</label>
			<input type="text" name="word_tamil" class="form-control" value="<?= tt_esc($word->word_tamil ?? '') ?>" required>
		</div>
		<div class="col-md-6">
			<label class="form-label">English Word</label>
			<input type="text" name="word_english" class="form-control" value="<?= tt_esc($word->word_english ?? '') ?>" required>
		</div>
		<div class="col-md-4">
			<label class="form-label">IPA</label>
			<input type="text" name="ipa" class="form-control" value="<?= tt_esc($word->ipa ?? '') ?>">
		</div>
		<div class="col-md-4">
			<label class="form-label">Pronunciation</label>
			<input type="text" name="pronunciation" class="form-control" value="<?= tt_esc($word->pronunciation ?? '') ?>">
		</div>
		<div class="col-md-4">
			<label class="form-label">Part of Speech</label>
			<input type="text" name="part_of_speech" class="form-control" value="<?= tt_esc($word->part_of_speech ?? '') ?>">
		</div>
		<div class="col-md-6">
			<label class="form-label">Meaning (English)</label>
			<textarea name="meaning_english" class="form-control" rows="3"><?= tt_esc($word->meaning_english ?? '') ?></textarea>
		</div>
		<div class="col-md-6">
			<label class="form-label">Meaning (Tamil)</label>
			<textarea name="meaning_tamil" class="form-control" rows="3"><?= tt_esc($word->meaning_tamil ?? '') ?></textarea>
		</div>
		<div class="col-md-12">
			<label class="form-label">Examples (one per line)</label>
			<textarea name="examples" class="form-control" rows="3"><?= tt_esc(implode("\n", $word ? $word->examples_array() : [])) ?></textarea>
		</div>
		<div class="col-md-6">
			<label class="form-label">Synonyms (comma separated)</label>
			<input type="text" name="synonyms" class="form-control" value="<?= tt_esc($word ? implode(', ', $word->synonyms_array()) : '') ?>">
		</div>
		<div class="col-md-6">
			<label class="form-label">Antonyms (comma separated)</label>
			<input type="text" name="antonyms" class="form-control" value="<?= tt_esc($word ? implode(', ', $word->antonyms_array()) : '') ?>">
		</div>
		<div class="col-md-6">
			<label class="form-label">Formal Usage</label>
			<textarea name="usage_formal" class="form-control" rows="2"><?= tt_esc($word->usage_formal ?? '') ?></textarea>
		</div>
		<div class="col-md-6">
			<label class="form-label">Daily Usage</label>
			<textarea name="usage_daily" class="form-control" rows="2"><?= tt_esc($word->usage_daily ?? '') ?></textarea>
		</div>
	</div>
	<button type="submit" class="btn btn-primary mt-4">Save Word</button>
</form>

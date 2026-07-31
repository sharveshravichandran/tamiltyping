<section class="tt-hero">
	<span class="tt-badge-soft mb-3 d-inline-block">100% Free · No Sign-up Required</span>
	<h1>Type in Tamil, <span class="text-primary">Instantly</span></h1>
	<p class="lead">Free Tamil typing, English↔Tamil translation, dictionary and English learning — all in one place.</p>
</section>

<section class="tt-card p-3 p-md-4 mb-4">
	<textarea id="homeTypingPreview" class="form-control" rows="4" placeholder="Type in English, e.g. vanakkam..." style="font-size:1.25rem;"></textarea>
	<div class="d-flex justify-content-between mt-3 flex-wrap gap-2">
		<span class="opacity-75 small">Live phonetic conversion as you type</span>
		<a href="<?= base_url('tamil-typing') ?>" class="btn btn-primary">Open Full Typing Tool →</a>
	</div>
</section>

<div class="row g-4 mb-4">
	<div class="col-md-6">
		<div class="tt-card p-4 h-100">
			<h2 class="h5">Word of the Day</h2>
			<?php if ($daily_word && $daily_word->dictionary): ?>
				<p class="tt-dict-word-tamil mb-1"><?= tt_esc($daily_word->dictionary->word_tamil) ?></p>
				<p class="mb-1"><strong><?= tt_esc($daily_word->dictionary->word_english) ?></strong></p>
				<p class="opacity-75 small mb-0"><?= tt_esc($daily_word->dictionary->meaning_english) ?></p>
			<?php else: ?>
				<p class="opacity-75">No word scheduled yet.</p>
			<?php endif; ?>
		</div>
	</div>
	<div class="col-md-6">
		<div class="tt-card p-4 h-100">
			<h2 class="h5">Popular Words</h2>
			<ul class="list-unstyled mb-0">
				<?php foreach ($popular_words as $w): ?>
					<li class="mb-1">
						<a href="<?= base_url('dictionary/' . $w->slug) ?>" class="text-decoration-none">
							<?= tt_esc($w->word_tamil) ?> — <?= tt_esc($w->word_english) ?>
						</a>
					</li>
				<?php endforeach; ?>
				<?php if (empty($popular_words)): ?>
					<li class="opacity-75">No words yet — add some from Admin &gt; Dictionary.</li>
				<?php endif; ?>
			</ul>
		</div>
	</div>
</div>

<?php if (!empty($latest_grammar)): ?>
<section class="mb-5">
	<h2 class="h4 mb-3">Latest English Lessons</h2>
	<div class="row g-4">
		<?php foreach ($latest_grammar as $g): ?>
			<div class="col-md-4">
				<div class="tt-card p-4 h-100">
					<span class="tt-badge-soft mb-2 d-inline-block"><?= tt_esc(ucfirst($g->category)) ?></span>
					<h3 class="h6"><a class="text-decoration-none" href="<?= base_url('learn-english/grammar/' . $g->slug) ?>"><?= tt_esc($g->title) ?></a></h3>
				</div>
			</div>
		<?php endforeach; ?>
	</div>
</section>
<?php endif; ?>

<script>
document.addEventListener('DOMContentLoaded', function () {
	var box = document.getElementById('homeTypingPreview');
	if (!box) return;

	box.addEventListener('input', function () {
		var raw = box.value;
		var cursor = box.selectionEnd;
		var before = raw.slice(0, cursor);
		var after = raw.slice(cursor);
		var lastChar = before.slice(-1);

		if (/[\s.,!?;:]/.test(lastChar)) {
			var converted = window.TamilTransliterator.transliterate(before);
			box.value = converted + after;
			box.setSelectionRange(converted.length, converted.length);
		}
	});
});
</script>
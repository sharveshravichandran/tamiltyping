<h1 class="h3 mt-4 mb-3">English ↔ Tamil Translator</h1>

<form id="translateForm" class="tt-card p-3 p-md-4 mb-4">
	<div class="row g-3">
		<div class="col-md-5">
			<select id="sourceLang" class="form-select mb-2">
				<option value="auto">Auto Detect</option>
				<option value="en">English</option>
				<option value="ta">Tamil</option>
			</select>
			<textarea id="sourceText" class="form-control" rows="6" placeholder="Enter text..."></textarea>
		</div>
		<div class="col-md-2 d-flex align-items-center justify-content-center">
			<button type="button" id="btnSwapLang" class="btn btn-outline-secondary rounded-circle">⇄</button>
		</div>
		<div class="col-md-5">
			<select id="targetLang" class="form-select mb-2">
				<option value="ta">Tamil</option>
				<option value="en">English</option>
			</select>
			<textarea id="targetText" class="form-control" rows="6" readonly placeholder="Translation appears here..."></textarea>
		</div>
	</div>
	<div id="translateError" class="text-danger small mt-2" style="display:none;"></div>
	<button type="submit" class="btn btn-primary mt-3">Translate</button>
</form>

<?php if (!empty($history)): ?>
<div class="tt-card p-3 p-md-4">
	<h2 class="h6 mb-3">Recent Translations</h2>
	<ul class="list-unstyled mb-0">
		<?php foreach ($history as $h): ?>
			<li class="mb-2 pb-2 border-bottom">
				<div class="small opacity-75"><?= tt_esc($h->source_lang) ?> → <?= tt_esc($h->target_lang) ?></div>
				<div><?= tt_esc(mb_substr($h->source_text, 0, 80)) ?> → <?= tt_esc(mb_substr($h->translated_text, 0, 80)) ?></div>
			</li>
		<?php endforeach; ?>
	</ul>
</div>
<?php endif; ?>
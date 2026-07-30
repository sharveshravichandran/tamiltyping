<h1 class="h3 mt-4 mb-3">Free Tamil Typing</h1>
<p class="opacity-75 mb-4">Type in English below — it converts to Tamil script automatically. Try "vanakkam" or "eppadi irukkinga".</p>

<div class="tt-card mb-3" id="typingBoxWrapper">
	<div class="d-flex justify-content-between align-items-center px-3 pt-3">
		<select id="schemeSelect" class="form-select form-select-sm" style="max-width: 180px;">
			<option value="phonetic">Phonetic</option>
			<option value="tamil99">Tamil99 (coming soon)</option>
			<option value="typewriter">Typewriter (coming soon)</option>
			<option value="inscript">Inscript (coming soon)</option>
		</select>
		<span class="tt-counts">
			<span id="charCount">0</span> characters · <span id="wordCount">0</span> words
		</span>
	</div>
	<textarea id="typingBox" placeholder="Start typing in English..." spellcheck="false"></textarea>
	<div class="tt-toolbar">
		<button id="btnUndo" class="btn btn-sm btn-outline-secondary" type="button">↶ Undo</button>
		<button id="btnRedo" class="btn btn-sm btn-outline-secondary" type="button">↷ Redo</button>
		<button id="btnCopy" class="btn btn-sm btn-outline-secondary" type="button">📋 Copy</button>
		<button id="btnPaste" class="btn btn-sm btn-outline-secondary" type="button">📥 Paste</button>
		<button id="btnClear" class="btn btn-sm btn-outline-secondary" type="button">🗑 Clear</button>
		<button id="btnDownloadTxt" class="btn btn-sm btn-outline-secondary" type="button">⬇ TXT</button>
		<button id="btnDownloadPdf" class="btn btn-sm btn-outline-secondary" type="button">⬇ PDF</button>
		<button id="btnFullscreen" class="btn btn-sm btn-outline-secondary" type="button">⛶ Fullscreen</button>
	</div>
</div>

<div class="tt-card p-3">
	<h2 class="h6 mb-2">Virtual Tamil Keyboard</h2>
	<div class="tt-vkeyboard">
		<?php
		$vkeys = ['அ','ஆ','இ','ஈ','உ','ஊ','எ','ஏ','ஐ','ஒ','ஓ','ஔ','க','ங','ச','ஞ','ட','ண','த','ந','ப','ம','ய','ர','ல','வ','ழ','ள','ற','ன','ஜ','ஷ','ஸ','ஹ','க்ஷ','்'];
		foreach ($vkeys as $k):
		?>
			<button type="button" class="tt-vkey" data-char="<?= tt_esc($k) ?>"><?= tt_esc($k) ?></button>
		<?php endforeach; ?>
	</div>
</div>

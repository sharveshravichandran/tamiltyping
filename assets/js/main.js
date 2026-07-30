/**
 * TamilTyping - main.js
 * Drives the typing box, dictionary search box, and shared UI behaviors.
 * Depends on tamil-transliteration.js and jQuery.
 */
(function ($) {
	'use strict';

	const CSRF_NAME = $('meta[name="csrf-token-name"]').attr('content');
	const CSRF_HASH = $('meta[name="csrf-token-hash"]').attr('content');

	function csrfParam() {
		const p = {};
		if (CSRF_NAME) p[CSRF_NAME] = CSRF_HASH;
		return p;
	}

	// -----------------------------------------------------------
	// Dark mode
	// -----------------------------------------------------------
	function initDarkMode() {
		const root = document.documentElement;
		const stored = localStorage.getItem('tt_theme');
		if (stored === 'dark') root.setAttribute('data-bs-theme', 'dark');

		$('#themeToggle').on('click', function () {
			const isDark = root.getAttribute('data-bs-theme') === 'dark';
			root.setAttribute('data-bs-theme', isDark ? 'light' : 'dark');
			localStorage.setItem('tt_theme', isDark ? 'light' : 'dark');
		});
	}

	// -----------------------------------------------------------
	// Typing box
	// -----------------------------------------------------------
	function initTypingBox() {
		const $box = $('#typingBox');
		if (!$box.length) return;

		const $charCount = $('#charCount');
		const $wordCount = $('#wordCount');
		let undoStack = [];
		let redoStack = [];
		let debounceTimer = null;

		function updateCounts() {
			const text = $box.val() || '';
			$charCount.text(text.length);
			$wordCount.text(text.trim() === '' ? 0 : text.trim().split(/\s+/).length);
		}

		function pushUndo(prevValue) {
			undoStack.push(prevValue);
			if (undoStack.length > 100) undoStack.shift();
			redoStack = [];
		}

		let lastValue = $box.val();

		$box.on('input', function () {
			clearTimeout(debounceTimer);
			const raw = $box.val();
			const cursorAtEnd = this.selectionEnd === raw.length;

			debounceTimer = setTimeout(function () {
				pushUndo(lastValue);
				const converted = window.TamilTransliterator.transliterate(raw);
				$box.val(converted);
				lastValue = converted;
				updateCounts();
				if (cursorAtEnd) {
					$box[0].setSelectionRange(converted.length, converted.length);
				}
			}, 120); // small debounce so mid-word romanization (e.g. "th") has a chance to complete
		});

		$('#btnUndo').on('click', function () {
			if (!undoStack.length) return;
			redoStack.push($box.val());
			$box.val(undoStack.pop());
			lastValue = $box.val();
			updateCounts();
		});

		$('#btnRedo').on('click', function () {
			if (!redoStack.length) return;
			undoStack.push($box.val());
			$box.val(redoStack.pop());
			lastValue = $box.val();
			updateCounts();
		});

		$('#btnCopy').on('click', function () {
			navigator.clipboard.writeText($box.val()).then(function () {
				showToast('Copied to clipboard');
			});
		});

		$('#btnPaste').on('click', async function () {
			try {
				const text = await navigator.clipboard.readText();
				pushUndo($box.val());
				$box.val($box.val() + text);
				lastValue = $box.val();
				updateCounts();
			} catch (e) {
				showToast('Clipboard access denied by browser');
			}
		});

		$('#btnClear').on('click', function () {
			pushUndo($box.val());
			$box.val('');
			lastValue = '';
			updateCounts();
		});

		$('#btnDownloadTxt').on('click', function () {
			const blob = new Blob([$box.val()], { type: 'text/plain;charset=utf-8' });
			const a = document.createElement('a');
			a.href = URL.createObjectURL(blob);
			a.download = 'tamil-typing.txt';
			a.click();
		});

		$('#btnDownloadPdf').on('click', function () {
			$.post('/tamil-typing/save', $.extend({ text: $box.val(), format: 'pdf' }, csrfParam()))
				.done(function (resp) {
					if (resp && resp.download_url) {
						window.location.href = resp.download_url;
					} else {
						showToast('Could not generate PDF right now');
					}
				});
		});

		$('#btnFullscreen').on('click', function () {
			const el = document.getElementById('typingBoxWrapper');
			if (!document.fullscreenElement) {
				el.requestFullscreen();
			} else {
				document.exitFullscreen();
			}
		});

		// Scheme selector - v1 ships phonetic; others are wired for future key-map modules.
		$('#schemeSelect').on('change', function () {
			window.TamilTransliterator.setScheme($(this).val());
		});

		updateCounts();
	}

	// -----------------------------------------------------------
	// Virtual keyboard
	// -----------------------------------------------------------
	function initVirtualKeyboard() {
		$('.tt-vkey').on('click', function () {
			const $box = $('#typingBox');
			if (!$box.length) return;
			const char = $(this).data('char');
			const start = $box[0].selectionStart;
			const end = $box[0].selectionEnd;
			const val = $box.val();
			$box.val(val.slice(0, start) + char + val.slice(end));
			$box[0].setSelectionRange(start + char.length, start + char.length);
			$box.trigger('focus');
			$box.trigger('counts:update');
		});
	}

	// -----------------------------------------------------------
	// Dictionary live search
	// -----------------------------------------------------------
	function initDictionarySearch() {
		const $input = $('#dictionarySearch');
		if (!$input.length) return;
		const $results = $('#dictionaryResults');
		let searchTimer = null;

		$input.on('input', function () {
			clearTimeout(searchTimer);
			const q = $(this).val().trim();
			if (q.length < 2) { $results.empty(); return; }

			searchTimer = setTimeout(function () {
				$.get('/dictionary/search/' + encodeURIComponent(q))
					.done(function (html) {
						$results.html(html);
					});
			}, 250);
		});
	}

	// -----------------------------------------------------------
	// Translator
	// -----------------------------------------------------------
	function initTranslator() {
		const $form = $('#translateForm');
		if (!$form.length) return;

		$form.on('submit', function (e) {
			e.preventDefault();
			const payload = $.extend({
				source_text: $('#sourceText').val(),
				source_lang: $('#sourceLang').val(),
				target_lang: $('#targetLang').val()
			}, csrfParam());

			$('#targetText').val('Translating...');

			$.post('/translate/do', payload)
				.done(function (resp) {
					if (resp.success) {
						$('#targetText').val(resp.translated_text);
					} else {
						$('#targetText').val('');
						showToast(resp.message || 'Translation is not configured yet.');
					}
				})
				.fail(function () {
					$('#targetText').val('');
					showToast('Translation request failed');
				});
		});

		$('#btnSwapLang').on('click', function () {
			const srcVal = $('#sourceLang').val();
			$('#sourceLang').val($('#targetLang').val());
			$('#targetLang').val(srcVal);
			const srcText = $('#sourceText').val();
			$('#sourceText').val($('#targetText').val());
			$('#targetText').val(srcText);
		});
	}

	// -----------------------------------------------------------
	// Toast helper
	// -----------------------------------------------------------
	function showToast(message) {
		let $toast = $('#ttToast');
		if (!$toast.length) {
			$toast = $('<div id="ttToast" class="tt-toast"></div>').appendTo('body');
		}
		$toast.text(message).addClass('show');
		setTimeout(function () { $toast.removeClass('show'); }, 2500);
	}

	$(function () {
		initDarkMode();
		initTypingBox();
		initVirtualKeyboard();
		initDictionarySearch();
		initTranslator();
	});

})(jQuery);

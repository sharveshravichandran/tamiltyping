/**
 * TamilTyping - main.js
 * Drives the typing box, dictionary search box, and shared UI behaviors.
 * Depends on tamil-transliteration.js and jQuery.
 */
(function ($) {
	'use strict';

	const CSRF_NAME = $('meta[name="csrf-token-name"]').attr('content');
	const CSRF_HASH = $('meta[name="csrf-token-hash"]').attr('content');
	const BASE_URL = window.BASE_URL || '/';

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
	// Typing box (word-boundary conversion + suggestion cycling)
	// -----------------------------------------------------------
	function initTypingBox() {
		const $box = $('#typingBox');
		if (!$box.length) return;

		const $charCount = $('#charCount');
		const $wordCount = $('#wordCount');
		let undoStack = [];
		let redoStack = [];

		let lastWord = null;
		let $panel = null;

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

		function closePanel() {
			if ($panel) {
				$panel.remove();
				$panel = null;
			}
		}

		function openPanel() {
			if (!lastWord || lastWord.candidates.length < 2) return;
			closePanel();

			$panel = $('<div class="tt-suggest-panel"></div>');
			lastWord.candidates.forEach(function (candidate, i) {
				const $item = $('<div class="tt-suggest-item"></div>')
					.text(candidate)
					.toggleClass('active', i === lastWord.idx)
					.on('mousedown', function (e) {
						e.preventDefault();
						chooseCandidate(i);
					});
				$panel.append($item);
			});

			$('body').append($panel);
			positionPanel();
		}

		function positionPanel() {
			if (!$panel) return;
			const boxOffset = $box.offset();
			$panel.css({
				position: 'absolute',
				top: boxOffset.top + $box.outerHeight(),
				left: boxOffset.left,
				zIndex: 1000
			});
		}

		function chooseCandidate(i) {
			if (!lastWord) return;
			const raw = $box.val();
			const chosen = lastWord.candidates[i];
			const before = raw.slice(0, lastWord.start);
			const after = raw.slice(lastWord.end);
			const newValue = before + chosen + after;

			pushUndo(raw);
			$box.val(newValue);
			lastValue = newValue;
			lastWord.end = lastWord.start + chosen.length;
			lastWord.idx = i;

			const caret = lastWord.end;
			$box[0].setSelectionRange(caret, caret);
			$box.trigger('focus');
			updateCounts();
			closePanel();
		}

		let lastValue = $box.val();

		$box.on('input', function () {
			const raw = $box.val();
			const cursor = this.selectionEnd;

			const before = raw.slice(0, cursor);
			const after = raw.slice(cursor);
			const lastCharTyped = before.slice(-1);
			const justFinishedWord = /[\s.,!?;:]/.test(lastCharTyped);

			closePanel();

			if (justFinishedWord) {
				const withoutBoundary = before.slice(0, -1);
				const wordMatch = withoutBoundary.match(/([a-zA-Z]+)$/);

				pushUndo(lastValue);
				const converted = window.TamilTransliterator.transliterate(before);
				const newValue = converted + after;
				$box.val(newValue);
				lastValue = newValue;
				$box[0].setSelectionRange(converted.length, converted.length);

				if (wordMatch) {
					const rawWord = wordMatch[1];
					const candidates = window.TamilTransliterator.getCandidates(rawWord);
					const wordStartInBefore = wordMatch.index;
					const convertedPrefix = window.TamilTransliterator.transliterate(before.slice(0, wordStartInBefore));
					lastWord = {
						start: convertedPrefix.length,
						end: convertedPrefix.length + candidates[0].length,
						candidates: candidates,
						idx: 0
					};
				} else {
					lastWord = null;
				}
			} else {
				lastValue = raw;
				lastWord = null;
			}

			updateCounts();
		});

		$box.on('keydown', function (e) {
			if ($panel) {
				if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
					e.preventDefault();
					const dir = e.key === 'ArrowDown' ? 1 : -1;
					const next = (lastWord.idx + dir + lastWord.candidates.length) % lastWord.candidates.length;
					$panel.children().removeClass('active').eq(next).addClass('active');
					lastWord.idx = next;
					return;
				}
				if (e.key === 'Enter' || e.key === ' ') {
					e.preventDefault();
					chooseCandidate(lastWord.idx);
					return;
				}
				if (e.key === 'Escape') {
					e.preventDefault();
					closePanel();
					return;
				}
			}

			if (e.key === 'Backspace' && lastWord && lastWord.candidates.length > 1) {
				const pos = this.selectionStart;
				const noSelection = this.selectionStart === this.selectionEnd;
				if (noSelection && pos === lastWord.end && !$panel) {
					e.preventDefault();
					openPanel();
				}
			}
		});

		$box.on('click', function () {
			if (!lastWord) { closePanel(); return; }
			const pos = this.selectionStart;
			if (pos >= lastWord.start && pos <= lastWord.end && lastWord.candidates.length > 1) {
				openPanel();
			} else {
				closePanel();
			}
		});

		$box.on('blur', function () {
			setTimeout(closePanel, 150);
		});

		$(window).on('resize', positionPanel);

		$('#btnUndo').on('click', function () {
			if (!undoStack.length) return;
			closePanel();
			lastWord = null;
			redoStack.push($box.val());
			$box.val(undoStack.pop());
			lastValue = $box.val();
			updateCounts();
		});

		$('#btnRedo').on('click', function () {
			if (!redoStack.length) return;
			closePanel();
			lastWord = null;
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
				lastWord = null;
				updateCounts();
			} catch (e) {
				showToast('Clipboard access denied by browser');
			}
		});

		$('#btnClear').on('click', function () {
			pushUndo($box.val());
			$box.val('');
			lastValue = '';
			lastWord = null;
			closePanel();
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
			$.post(BASE_URL + 'tamil-typing/save', $.extend({ text: $box.val(), format: 'pdf' }, csrfParam()))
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
				$.get(BASE_URL + 'dictionary/search/' + encodeURIComponent(q))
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

			$.post(BASE_URL + 'translate/do', payload)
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
/**
 * TamilTyping - Phonetic English -> Tamil transliteration engine.
 *
 * Pure client-side, no API dependency. Converts romanized Tamil
 * ("vanakkam") into Tamil script (வணக்கம்) using longest-match
 * consonant/vowel rules, similar in spirit to Google Input Tools /
 * Quillpad phonetic schemes.
 *
 * Exposes: window.TamilTransliterator.transliterate(text)
 *          window.TamilTransliterator.setScheme(name) // 'phonetic' only in v1
 */
(function (global) {
	'use strict';

	// Independent vowels (used when a vowel starts a syllable / word)
	const VOWELS = [
		['aa', 'ஆ'], ['ii', 'ஈ'], ['ee', 'ஈ'], ['uu', 'ஊ'], ['oo', 'ஓ'],
		['ai', 'ஐ'], ['au', 'ஔ'], ['ow', 'ஔ'],
		['a', 'அ'], ['i', 'இ'], ['u', 'உ'], ['e', 'எ'], ['o', 'ஒ']
	];

	// Vowel signs (matras) attached to a consonant. '' = inherent 'a', no sign needed.
	const VOWEL_SIGNS = [
		['aa', 'ா'], ['ii', 'ீ'], ['ee', 'ீ'], ['uu', 'ூ'], ['oo', 'ோ'],
		['ai', 'ை'], ['au', 'ௌ'], ['ow', 'ௌ'],
		['a', ''], ['i', 'ி'], ['u', 'ு'], ['e', 'ெ'], ['o', 'ொ']
	];

	// Consonants, longest romanization first so e.g. 'ng' beats 'n'.
	// Value is the *base* consonant glyph (with inherent 'a').
	const CONSONANTS = [
		['ngh', 'ங்'], ['nj', 'ஞ்'], ['ng', 'ங'],
		['ksh', 'க்ஷ'], ['sh', 'ஷ'], ['ch', 'ச'], ['th', 'த'],
		['dh', 'த'], ['ph', 'ப'], ['zh', 'ழ'], ['ll', 'ள'], ['rr', 'ற'], ['nn', 'ண'],
		['k', 'க'], ['g', 'க'], ['c', 'ச'], ['s', 'ஸ'],
		['t', 'ட'], ['d', 'ட'], ['n', 'ன'], ['p', 'ப'], ['b', 'ப'],
		['m', 'ம'], ['y', 'ய'], ['r', 'ர'], ['l', 'ல'], ['v', 'வ'], ['w', 'வ'],
		['j', 'ஜ'], ['h', 'ஹ'], ['f', 'ஃப']
	];

	// Pulli (virama) removes inherent 'a' when a consonant is not followed by a vowel.
	const PULLI = '்';

	// Common whole-word overrides for irregular / high-frequency words where
	// naive rule-based transliteration diverges from natural Tamil spelling.
	const WORD_OVERRIDES = {
		'vanakkam': 'வணக்கம்',
		'nandri': 'நன்றி',
		'eppadi': 'எப்படி',
		'irukkinga': 'இருக்கீங்க',
		'nalla': 'நல்ல',
		'illai': 'இல்லை',
		'seri': 'சரி',
		'tamil': 'தமிழ்',
		'tamizh': 'தமிழ்',
		'amma': 'அம்மா',
		'appa': 'அப்பா'
	};

	function sortByLengthDesc(pairs) {
		return pairs.slice().sort((a, b) => b[0].length - a[0].length);
	}

	const VOWELS_SORTED = sortByLengthDesc(VOWELS);
	const VOWEL_SIGNS_SORTED = sortByLengthDesc(VOWEL_SIGNS);
	const CONSONANTS_SORTED = sortByLengthDesc(CONSONANTS);

	function matchAt(str, i, table) {
		for (const [roman, tamil] of table) {
			if (str.substr(i, roman.length).toLowerCase() === roman) {
				return { roman, tamil, len: roman.length };
			}
		}
		return null;
	}

	/**
	 * Transliterate one whitespace-delimited word.
	 */
	function transliterateWord(word) {
		if (!word) return word;

		const lower = word.toLowerCase();
		if (WORD_OVERRIDES.hasOwnProperty(lower)) {
			return WORD_OVERRIDES[lower];
		}

		let out = '';
		let i = 0;
		let expectingVowelStart = true; // true at word start / after a pulli-terminated consonant

		while (i < word.length) {
			// Non-alphabetic characters pass through untouched.
			if (!/[a-zA-Z]/.test(word[i])) {
				out += word[i];
				i++;
				expectingVowelStart = true;
				continue;
			}

			const consMatch = matchAt(word, i, CONSONANTS_SORTED);

			if (consMatch) {
				i += consMatch.len;
				// Look for a following vowel sign to attach to this consonant.
				const vowelSignMatch = matchAt(word, i, VOWEL_SIGNS_SORTED);
				if (vowelSignMatch && vowelSignMatch.roman !== 'a') {
					out += consMatch.tamil + vowelSignMatch.tamil;
					i += vowelSignMatch.len;
					expectingVowelStart = false;
				} else if (vowelSignMatch && vowelSignMatch.roman === 'a') {
					// Explicit 'a' just keeps the inherent vowel; consume it.
					out += consMatch.tamil;
					i += vowelSignMatch.len;
					expectingVowelStart = false;
				} else {
					// No vowel follows: check if next char is also a consonant or end of word.
					const nextIsConsonant = matchAt(word, i, CONSONANTS_SORTED);
					const nextIsVowel = matchAt(word, i, VOWEL_SIGNS_SORTED);
					if (nextIsConsonant && !nextIsVowel) {
						out += consMatch.tamil + PULLI;
					} else if (i >= word.length) {
						out += consMatch.tamil + PULLI;
					} else {
						out += consMatch.tamil;
					}
					expectingVowelStart = false;
				}
				continue;
			}

			const vowelMatch = matchAt(word, i, VOWELS_SORTED);
			if (vowelMatch && expectingVowelStart) {
				out += vowelMatch.tamil;
				i += vowelMatch.len;
				expectingVowelStart = false;
				continue;
			}

			// Fallback: unrecognized letter combo, pass through as-is.
			out += word[i];
			i++;
		}

		return out;
	}

	/**
	 * Transliterate a full string, preserving whitespace/punctuation boundaries
	 * so live-typing feels natural (each word converts as soon as a space/
	 * punctuation follows it).
	 */
	function transliterate(text) {
		if (!text) return '';
		return text.split(/(\s+)/).map(function (chunk) {
			if (/^\s+$/.test(chunk)) return chunk;
			// Split further on punctuation so "vanakkam," converts correctly.
			return chunk.replace(/([a-zA-Z]+)/g, function (word) {
				return transliterateWord(word);
			});
		}).join('');
	}

	global.TamilTransliterator = {
		transliterate: transliterate,
		transliterateWord: transliterateWord,
		// v1 ships phonetic only; Tamil99/Typewriter/Inscript key-maps are
		// separate layout tables and are the natural next module to add
		// (they map physical key positions rather than romanized spelling).
		setScheme: function (name) {
			if (name !== 'phonetic') {
				console.warn('[TamilTyping] Scheme "' + name + '" is not implemented yet in this build; using phonetic.');
			}
		}
	};

})(window);

/**
 * TamilTyping - Phonetic English -> Tamil transliteration engine (v2).
 *
 * Pure client-side, no API dependency. Converts romanized Tamil
 * ("vanakkam") into Tamil script (வணக்கம்) using longest-match
 * consonant/vowel rules, similar in spirit to Google Input Tools /
 * Quillpad phonetic schemes.
 *
 * v2 adds candidate suggestions: many Tanglish spellings are genuinely
 * ambiguous (e.g. "kal" could be கல் "stone" or கால் "leg"; the nasal/lateral
 * letters n/l/r each cover 2-3 distinct Tamil consonants). getCandidates()
 * returns an ordered list of plausible Tamil renderings for a word so the
 * UI can offer alternatives instead of silently committing to one guess.
 *
 * Exposes: window.TamilTransliterator.transliterate(text)
 *          window.TamilTransliterator.transliterateWord(word)
 *          window.TamilTransliterator.getCandidates(word)
 *          window.TamilTransliterator.setScheme(name) // 'phonetic' only in v1
 */
(function (global) {
	'use strict';

	// Independent vowels (used when a vowel starts a syllable / word)
	const VOWELS = [
		['aa', 'ஆ'], ['ii', 'ஈ'], ['ee', 'ஈ'], ['uu', 'ஊ'], ['oo', 'ஓ'],
		['ai', 'ஐ'], ['au', 'ஔ'], ['ow', 'ஔ'], ['ae', 'ஏ'],
		['a', 'அ'], ['i', 'இ'], ['u', 'உ'], ['e', 'எ'], ['o', 'ஒ']
	];

	// Vowel signs (matras) attached to a consonant. '' = inherent 'a', no sign needed.
	const VOWEL_SIGNS = [
		['aa', 'ா'], ['ii', 'ீ'], ['ee', 'ீ'], ['uu', 'ூ'], ['oo', 'ோ'],
		['ai', 'ை'], ['au', 'ௌ'], ['ow', 'ௌ'], ['ae', 'ே'],
		['a', ''], ['i', 'ி'], ['u', 'ு'], ['e', 'ெ'], ['o', 'ொ']
	];

	// Consonants, longest romanization first so e.g. 'ng' beats 'n'.
	const CONSONANTS = [
		['ngh', 'ங்'], ['nj', 'ஞ்'], ['ng', 'ங'],
		['ksh', 'க்ஷ'], ['sh', 'ஷ'], ['ch', 'ச'], ['th', 'த'],
		['dh', 'த'], ['ph', 'ப'], ['zh', 'ழ'], ['ll', 'ள'], ['rr', 'ற'], ['nn', 'ண'],
		['k', 'க'], ['g', 'க'], ['c', 'ச'], ['s', 'ஸ'],
		['t', 'ட'], ['d', 'ட'], ['n', 'ன'], ['p', 'ப'], ['b', 'ப'],
		['m', 'ம'], ['y', 'ய'], ['r', 'ர'], ['l', 'ல'], ['v', 'வ'], ['w', 'வ'],
		['j', 'ஜ'], ['h', 'ஹ'], ['f', 'ஃப']
	];

	const PULLI = '்';

	// -----------------------------------------------------------------
	// Candidate dictionary. Each group lists every Tanglish spelling that
	// should resolve to the same word, plus every valid Tamil rendering
	// for that word, ordered by how common it is (first = default shown).
	//
	// To add a word: add a group. Multiple spellings of the same word
	// (e.g. "tamil"/"tamizh"/"thamil") go in the same `keys` array so
	// they all resolve identically. Genuinely different words that share
	// a spelling (e.g. "kal" = stone or leg) go in `candidates` as
	// separate entries so the suggestion UI can offer both.
	// -----------------------------------------------------------------
	const CANDIDATE_GROUPS = [
		{ keys: ['tamil', 'tamizh', 'thamil'], candidates: ['தமிழ்'] },
		{ keys: ['vanakkam', 'vanakam'], candidates: ['வணக்கம்'] },
		{ keys: ['nandri', 'nandi'], candidates: ['நன்றி'] },
		{ keys: ['eppadi', 'eppati', 'epdi'], candidates: ['எப்படி'] },
		{ keys: ['nalla', 'nallaa'], candidates: ['நல்ல'] },
		{ keys: ['illai', 'illa'], candidates: ['இல்லை', 'இல்ல'] },
		{ keys: ['seri', 'sari'], candidates: ['சரி'] },
		{ keys: ['amma', 'ammaa'], candidates: ['அம்மா'] },
		{ keys: ['appa', 'appaa'], candidates: ['அப்பா'] },
		{ keys: ['anna', 'annaa'], candidates: ['அண்ணா', 'அன்னா'] },
		{ keys: ['akka', 'akkaa'], candidates: ['அக்கா'] },
		{ keys: ['thambi'], candidates: ['தம்பி'] },
		{ keys: ['thangai', 'thangaai'], candidates: ['தங்கை'] },
		{ keys: ['naan', 'nan'], candidates: ['நான்'] },
		{ keys: ['nee', 'nii'], candidates: ['நீ'] },
		{ keys: ['avan'], candidates: ['அவன்'] },
		{ keys: ['aval'], candidates: ['அவள்'] },
		{ keys: ['avaru', 'avar'], candidates: ['அவர்'] },
		{ keys: ['enna'], candidates: ['என்ன'] },
		{ keys: ['irukku', 'iruku'], candidates: ['இருக்கு'] },
		{ keys: ['irukkinga', 'irukkeenga'], candidates: ['இருக்கீங்க'] },
		{ keys: ['irukkiraan', 'irukkiran'], candidates: ['இருக்கிறான்'] },
		{ keys: ['kal'], candidates: ['கல்', 'கால்'] },
		{ keys: ['pattu'], candidates: ['பாட்டு', 'பட்டு'] },
		{ keys: ['kai', 'kaai'], candidates: ['கை', 'காய்'] },
		{ keys: ['ur', 'oor', 'ooru'], candidates: ['ஊர்'] },
		{ keys: ['veedu', 'veetu'], candidates: ['வீடு'] },
		{ keys: ['school'], candidates: ['ஸ்கூல்'] },
		{ keys: ['kadhal'], candidates: ['காதல்'] },
		{ keys: ['kadal'], candidates: ['கடல்'] },
		{ keys: ['nanban', 'nanpan'], candidates: ['நண்பன்'] },
		{ keys: ['sappadu', 'saapadu'], candidates: ['சாப்பாடு'] },
		{ keys: ['thanni'], candidates: ['தண்ணீர்', 'தண்ணி'] },
		{ keys: ['kadhai'], candidates: ['கதை'] },
		{ keys: ['padam'], candidates: ['படம்'] },
		{ keys: ['periya'], candidates: ['பெரிய'] },
		{ keys: ['siru', 'sirusu'], candidates: ['சிறு'] },
		{ keys: ['pazham'], candidates: ['பழம்'] },
		{ keys: ['mazhai'], candidates: ['மழை'] },
		{ keys: ['veyyil'], candidates: ['வெயில்'] },
		{ keys: ['kaalai'], candidates: ['காலை'] },
		{ keys: ['maalai'], candidates: ['மாலை'] },
		{ keys: ['iravu'], candidates: ['இரவு'] },
		{ keys: ['pagal'], candidates: ['பகல்'] },
		{ keys: ['vaanam'], candidates: ['வானம்'] },
		{ keys: ['boomi', 'bhoomi'], candidates: ['பூமி'] },
		{ keys: ['nilam'], candidates: ['நிலம்'] },
		{ keys: ['aaru'], candidates: ['ஆறு'] },
		{ keys: ['malai'], candidates: ['மலை'] },
		{ keys: ['kaadu', 'kadu'], candidates: ['காடு'] },
		{ keys: ['ilai'], candidates: ['இலை'] },
		{ keys: ['poo'], candidates: ['பூ'] },
		{ keys: ['maram'], candidates: ['மரம்'] },
		{ keys: ['ponnu'], candidates: ['பொண்ணு'] },
		{ keys: ['payyan'], candidates: ['பையன்'] },
		{ keys: ['sonnen', 'sonnaen'], candidates: ['சொன்னேன்'] },
		{ keys: ['kekkuren', 'ketkuren'], candidates: ['கேட்குறேன்'] },
		{ keys: ['poren', 'poaren'], candidates: ['போறேன்'] },
		{ keys: ['varen'], candidates: ['வரேன்'] },
		{ keys: ['saapten', 'saptaen'], candidates: ['சாப்பிட்டேன்'] },
		{ keys: ['veru', 'verum'], candidates: ['வேறு', 'வெறும்'] },
		{ keys: ['romba'], candidates: ['ரொம்ப'] },
		{ keys: ['konjam', 'konjum'], candidates: ['கொஞ்சம்'] },
		{ keys: ['ippo', 'ippoluthu'], candidates: ['இப்போ', 'இப்பொழுது'] },
		{ keys: ['appo', 'apporam'], candidates: ['அப்போ', 'அப்புறம்'] },
		{ keys: ['inge', 'ingae'], candidates: ['இங்கே'] },
		{ keys: ['ange', 'angae'], candidates: ['அங்கே'] },
		{ keys: ['enga', 'engae'], candidates: ['எங்கே'] },
		{ keys: ['yaar', 'yaaru'], candidates: ['யார்'] },
		{ keys: ['yaen'], candidates: ['ஏன்'] },
		{ keys: ['epo', 'eppo'], candidates: ['எப்போ'] },
		{ keys: ['vanthu', 'vandhu'], candidates: ['வந்து'] },
		{ keys: ['pona', 'poana'], candidates: ['போன'] }
	];

	// Flattened lookup: lowercase key -> candidates array
	const CANDIDATE_INDEX = {};
	CANDIDATE_GROUPS.forEach(function (group) {
		group.keys.forEach(function (key) {
			CANDIDATE_INDEX[key.toLowerCase()] = group.candidates;
		});
	});

	// Ambiguous-consonant swap table used to generate heuristic alternates
	// for words that aren't in the dictionary above. Tanglish routinely
	// collapses these distinct Tamil sounds onto the same English letter.
	const AMBIGUOUS_SWAPS = {
		'ன': ['ண', 'ந'],
		'ந': ['ன', 'ண'],
		'ண': ['ன', 'ந'],
		'ல': ['ள', 'ழ'],
		'ள': ['ல', 'ழ'],
		'ழ': ['ல', 'ள'],
		'ர': ['ற'],
		'ற': ['ர'],
		'ட': ['த'],
		'த': ['ட']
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
	 * Transliterate one whitespace-delimited word using the rule engine only
	 * (no dictionary lookup - used internally by getCandidates as the base
	 * guess, and directly by transliterateWord for dictionary hits).
	 */
	function ruleBasedTransliterate(word) {
		let out = '';
		let i = 0;
		let expectingVowelStart = true;

		while (i < word.length) {
			if (!/[a-zA-Z]/.test(word[i])) {
				out += word[i];
				i++;
				expectingVowelStart = true;
				continue;
			}

			const consMatch = matchAt(word, i, CONSONANTS_SORTED);

			if (consMatch) {
				i += consMatch.len;
				const vowelSignMatch = matchAt(word, i, VOWEL_SIGNS_SORTED);
				if (vowelSignMatch && vowelSignMatch.roman !== 'a') {
					out += consMatch.tamil + vowelSignMatch.tamil;
					i += vowelSignMatch.len;
					expectingVowelStart = false;
				} else if (vowelSignMatch && vowelSignMatch.roman === 'a') {
					out += consMatch.tamil;
					i += vowelSignMatch.len;
					expectingVowelStart = false;
				} else {
					const nextIsConsonant = matchAt(word, i, CONSONANTS_SORTED);
					if (nextIsConsonant) {
						out += consMatch.tamil + PULLI;
					} else if (i >= word.length) {
						out += consMatch.tamil + PULLI;
					} else {
						out += consMatch.tamil + PULLI;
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

			out += word[i];
			i++;
		}

		return out;
	}

	function transliterateWord(word) {
		if (!word) return word;
		const lower = word.toLowerCase();
		if (CANDIDATE_INDEX.hasOwnProperty(lower)) {
			return CANDIDATE_INDEX[lower][0];
		}
		return ruleBasedTransliterate(word);
	}

	/**
	 * Generate up to 2 heuristic alternates for a rule-based (non-dictionary)
	 * output by swapping one ambiguous consonant at a time.
	 */
	function ruleBasedAlternates(baseOutput) {
		const alternates = [];
		for (let i = 0; i < baseOutput.length && alternates.length < 2; i++) {
			const ch = baseOutput[i];
			if (AMBIGUOUS_SWAPS[ch]) {
				const swapped = baseOutput.slice(0, i) + AMBIGUOUS_SWAPS[ch][0] + baseOutput.slice(i + 1);
				if (swapped !== baseOutput && alternates.indexOf(swapped) === -1) {
					alternates.push(swapped);
				}
			}
		}
		return alternates;
	}

	/**
	 * Returns an ordered array of plausible Tamil renderings for one word.
	 * Always returns at least 1 entry (candidates[0] is what
	 * transliterateWord()/transliterate() use by default).
	 */
	function getCandidates(word) {
		if (!word) return [word];
		const lower = word.toLowerCase();
		if (CANDIDATE_INDEX.hasOwnProperty(lower)) {
			return CANDIDATE_INDEX[lower].slice();
		}
		const base = ruleBasedTransliterate(word);
		return [base].concat(ruleBasedAlternates(base));
	}

	/**
	 * Transliterate a full string, preserving whitespace/punctuation boundaries.
	 */
	function transliterate(text) {
		if (!text) return '';
		return text.split(/(\s+)/).map(function (chunk) {
			if (/^\s+$/.test(chunk)) return chunk;
			return chunk.replace(/([a-zA-Z]+)/g, function (word) {
				return transliterateWord(word);
			});
		}).join('');
	}

	global.TamilTransliterator = {
		transliterate: transliterate,
		transliterateWord: transliterateWord,
		getCandidates: getCandidates,
		setScheme: function (name) {
			if (name !== 'phonetic') {
				console.warn('[TamilTyping] Scheme "' + name + '" is not implemented yet in this build; using phonetic.');
			}
		}
	};

})(window);
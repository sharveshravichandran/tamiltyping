<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Server-side mirror of assets/js/tamil-transliteration.js, for the REST
 * API (api/v1/typing/convert) and any server-rendered contexts that need
 * conversion without JS (e.g. bulk-processing an uploaded file). Keep the
 * rule tables in sync with the JS version when either changes.
 */
class Tamil_transliterator
{
	private $vowels = array(
		'aa' => 'ஆ', 'ii' => 'ஈ', 'ee' => 'ஈ', 'uu' => 'ஊ', 'oo' => 'ஓ',
		'ai' => 'ஐ', 'au' => 'ஔ', 'ow' => 'ஔ',
		'a' => 'அ', 'i' => 'இ', 'u' => 'உ', 'e' => 'எ', 'o' => 'ஒ',
	);

	private $vowel_signs = array(
		'aa' => 'ா', 'ii' => 'ீ', 'ee' => 'ீ', 'uu' => 'ூ', 'oo' => 'ோ',
		'ai' => 'ை', 'au' => 'ௌ', 'ow' => 'ௌ',
		'a' => '', 'i' => 'ி', 'u' => 'ு', 'e' => 'ெ', 'o' => 'ொ',
	);

	private $consonants = array(
		'ngh' => 'ங்', 'nj' => 'ஞ்', 'ng' => 'ங',
		'ksh' => 'க்ஷ', 'sh' => 'ஷ', 'ch' => 'ச', 'th' => 'த',
		'dh' => 'த', 'ph' => 'ப', 'zh' => 'ழ', 'll' => 'ள', 'rr' => 'ற', 'nn' => 'ண',
		'k' => 'க', 'g' => 'க', 'c' => 'ச', 's' => 'ஸ',
		't' => 'ட', 'd' => 'ட', 'n' => 'ன', 'p' => 'ப', 'b' => 'ப',
		'm' => 'ம', 'y' => 'ய', 'r' => 'ர', 'l' => 'ல', 'v' => 'வ', 'w' => 'வ',
		'j' => 'ஜ', 'h' => 'ஹ', 'f' => 'ஃப',
	);

	private $word_overrides = array(
		'vanakkam' => 'வணக்கம்', 'nandri' => 'நன்றி', 'eppadi' => 'எப்படி',
		'nalla' => 'நல்ல', 'illai' => 'இல்லை', 'seri' => 'சரி',
		'tamil' => 'தமிழ்', 'tamizh' => 'தமிழ்', 'amma' => 'அம்மா', 'appa' => 'அப்பா',
	);

	const PULLI = '்';

	private $consonants_by_len;
	private $vowels_by_len;
	private $vowel_signs_by_len;

	public function __construct()
	{
		$this->consonants_by_len = $this->sort_by_len_desc($this->consonants);
		$this->vowels_by_len = $this->sort_by_len_desc($this->vowels);
		$this->vowel_signs_by_len = $this->sort_by_len_desc($this->vowel_signs);
	}

	private function sort_by_len_desc($map)
	{
		$keys = array_keys($map);
		usort($keys, function ($a, $b) { return mb_strlen($b) - mb_strlen($a); });
		$sorted = array();
		foreach ($keys as $k) $sorted[$k] = $map[$k];
		return $sorted;
	}

	private function match_at($str, $i, $table)
	{
		foreach ($table as $roman => $tamil) {
			$len = strlen($roman);
			if (strtolower(substr($str, $i, $len)) === $roman) {
				return array('roman' => $roman, 'tamil' => $tamil, 'len' => $len);
			}
		}
		return null;
	}

	public function transliterate_word($word)
	{
		if ($word === '') return $word;

		$lower = strtolower($word);
		if (isset($this->word_overrides[$lower])) return $this->word_overrides[$lower];

		$out = '';
		$i = 0;
		$len = strlen($word);

		while ($i < $len) {
			$char = $word[$i];
			if (!preg_match('/[a-zA-Z]/', $char)) {
				$out .= $char;
				$i++;
				continue;
			}

			$cons = $this->match_at($word, $i, $this->consonants_by_len);
			if ($cons) {
				$i += $cons['len'];
				$vsign = $this->match_at($word, $i, $this->vowel_signs_by_len);

				if ($vsign && $vsign['roman'] !== 'a') {
					$out .= $cons['tamil'] . $vsign['tamil'];
					$i += $vsign['len'];
				} elseif ($vsign && $vsign['roman'] === 'a') {
					$out .= $cons['tamil'];
					$i += $vsign['len'];
				} else {
					$next_cons = $this->match_at($word, $i, $this->consonants_by_len);
					if (($next_cons && !$vsign) || $i >= $len) {
						$out .= $cons['tamil'] . self::PULLI;
					} else {
						$out .= $cons['tamil'];
					}
				}
				continue;
			}

			$vowel = $this->match_at($word, $i, $this->vowels_by_len);
			if ($vowel) {
				$out .= $vowel['tamil'];
				$i += $vowel['len'];
				continue;
			}

			$out .= $char;
			$i++;
		}

		return $out;
	}

	public function transliterate($text)
	{
		if ($text === null || $text === '') return '';
		return preg_replace_callback('/[a-zA-Z]+/', function ($m) {
			return $this->transliterate_word($m[0]);
		}, $text);
	}
}

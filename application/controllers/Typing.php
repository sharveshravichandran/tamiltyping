<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Typing extends MY_Controller
{
	public function index()
	{
		Analytics::track('pageview', '/tamil-typing', $this->current_user->id ?? null);

		$data = array(
			'meta_title' => 'Free Tamil Typing Online - Type in Tamil | ' . Setting::get('site_name'),
			'meta_description' => 'Type in Tamil online for free using English keyboard. Phonetic Tamil typing with live conversion, word suggestions and auto correction.',
		);

		$this->load->view('templates/header', $data);
		$this->load->view('typing/index', $data);
		$this->load->view('templates/footer');
	}

	/**
	 * Persists a finished typing session (for logged-in users' history)
	 * and, when format=pdf, generates a downloadable PDF of the text.
	 * Actual live conversion happens client-side (assets/js/tamil-transliteration.js);
	 * this endpoint is only hit on explicit Save / Download PDF.
	 */
	public function save()
	{
		if (!$this->input->is_ajax_request()) show_404();

		$text = tt_clean_input($this->input->post('text'));
		$format = $this->input->post('format');

		if ($this->current_user) {
			TypingHistory::log($this->current_user->id, null, $text, $text);
		} else {
			TypingHistory::log(null, $this->guest_session_id(), $text, $text);
		}

		if ($format === 'pdf') {
			// PDF generation is handled by the `pdf` library (e.g. TCPDF/mPDF)
			// wired in application/libraries/Pdf_generator.php. Placeholder
			// return here keeps the endpoint contract stable for the frontend.
			$this->load->library('Pdf_generator');
			$path = $this->pdf_generator->text_to_pdf($text, 'tamil-typing');
			tt_json(array('download_url' => base_url($path)));
			return;
		}

		tt_json(array('success' => true));
	}
}

<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Renders plain text (including Tamil script) to a downloadable PDF.
 * Requires a PDF library capable of embedding a Tamil-supporting font -
 * TCPDF or mPDF both work; install via Composer:
 *   composer require mpdf/mpdf
 * and place a Tamil Unicode font (e.g. Noto Sans Tamil .ttf) under
 * application/third_party/fonts/, then implement text_to_pdf() below.
 * FPDF alone will NOT work here since it has no Unicode/complex-script support.
 */
class Pdf_generator
{
	public function text_to_pdf($text, $filename_prefix = 'document')
	{
		if (!class_exists('\Mpdf\Mpdf')) {
			throw new Exception('mPDF is not installed. Run: composer require mpdf/mpdf');
		}

		$mpdf = new \Mpdf\Mpdf(array(
			'mode' => 'utf-8',
			'default_font' => 'notosanstamil', // register this font in mPDF's font config
		));
		$mpdf->WriteHTML('<pre style="white-space:pre-wrap;font-size:14pt;">' . htmlspecialchars($text, ENT_QUOTES, 'UTF-8') . '</pre>');

		$filename = $filename_prefix . '-' . time() . '.pdf';
		$path = 'uploads/exports/' . $filename;
		$mpdf->Output(FCPATH . $path, \Mpdf\Output\Destination::FILE);

		return $path;
	}
}

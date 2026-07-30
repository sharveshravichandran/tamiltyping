<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Learn extends MY_Controller
{
	public function index()
	{
		$data = array(
			'meta_title' => 'Learn English Online Free | ' . Setting::get('site_name'),
			'meta_description' => 'Free English learning: vocabulary, idioms, phrasal verbs, grammar and daily quizzes.',
			'categories' => array('grammar', 'idiom', 'phrasal_verb', 'pronunciation', 'listening', 'speaking', 'reading', 'writing'),
			'daily_word' => DailyWord::for_today(),
		);

		$this->load->view('templates/header', $data);
		$this->load->view('learn/index', $data);
		$this->load->view('templates/footer');
	}

	public function grammar($slug)
	{
		$lesson = Grammar::find_by_slug($slug);
		if (!$lesson) show_404();

		$data = array(
			'lesson' => $lesson,
			'meta_title' => $lesson->title . ' | ' . Setting::get('site_name'),
			'meta_description' => strip_tags(mb_substr((string) $lesson->content, 0, 160)),
		);

		$this->load->view('templates/header', $data);
		$this->load->view('learn/grammar', $data);
		$this->load->view('templates/footer');
	}

	public function quiz()
	{
		$data = array(
			'meta_title' => 'Daily English Quiz | ' . Setting::get('site_name'),
			'quizzes' => Quiz::daily_set(5),
		);

		$this->load->view('templates/header', $data);
		$this->load->view('learn/quiz', $data);
		$this->load->view('templates/footer');
	}

	public function submit_quiz()
	{
		if (!$this->input->is_ajax_request()) show_404();

		$quiz_id = (int) $this->input->post('quiz_id');
		$selected = (int) $this->input->post('selected_option');
		$quiz = Quiz::find($quiz_id);

		if (!$quiz) { tt_json(array('success' => false), 404); return; }

		$is_correct = ($selected === (int) $quiz->correct_option);

		if ($this->current_user) {
			QuizScore::record($this->current_user->id, $quiz_id, $is_correct);
		}

		tt_json(array('success' => true, 'is_correct' => $is_correct, 'explanation' => $quiz->explanation));
	}

	public function word_of_the_day()
	{
		$daily = DailyWord::for_today();
		$data = array(
			'meta_title' => 'Word of the Day | ' . Setting::get('site_name'),
			'daily_word' => $daily,
		);

		$this->load->view('templates/header', $data);
		$this->load->view('learn/word_of_the_day', $data);
		$this->load->view('templates/footer');
	}
}

<h1 class="h3 mt-4 mb-4">Daily English Quiz</h1>
<div id="quizApp">
	<?php foreach ($quizzes as $q): ?>
		<div class="tt-card p-4 mb-3 quiz-item" data-quiz-id="<?= (int) $q->id ?>">
			<p class="fw-bold"><?= tt_esc($q->question) ?></p>
			<?php foreach ($q->options_array() as $i => $opt): ?>
				<button type="button" class="btn btn-outline-secondary btn-sm me-2 mb-2 quiz-option" data-index="<?= $i ?>"><?= tt_esc($opt) ?></button>
			<?php endforeach; ?>
			<div class="quiz-result small mt-2"></div>
		</div>
	<?php endforeach; ?>
	<?php if (empty($quizzes)): ?><p class="opacity-75">No quiz questions yet.</p><?php endif; ?>
</div>

<script>
document.querySelectorAll('.quiz-option').forEach(function (btn) {
	btn.addEventListener('click', function () {
		var item = btn.closest('.quiz-item');
		var quizId = item.dataset.quizId;
		fetch('<?= base_url('learn-english/quiz/submit') ?>', {
			method: 'POST',
			headers: { 'Content-Type': 'application/x-www-form-urlencoded', 'X-Requested-With': 'XMLHttpRequest' },
			body: 'quiz_id=' + quizId + '&selected_option=' + btn.dataset.index + '&<?= $this->security->get_csrf_token_name() ?>=<?= $this->security->get_csrf_hash() ?>'
		}).then(r => r.json()).then(function (data) {
			var result = item.querySelector('.quiz-result');
			result.textContent = data.is_correct ? '✅ Correct!' : '❌ Not quite. ' + (data.explanation || '');
		});
	});
});
</script>

<h1 class="h4 mb-4">Dashboard</h1>
<div class="row g-3">
	<div class="col-md-2"><div class="tt-card p-3 text-center"><div class="h4"><?= (int) $total_users ?></div><div class="small opacity-75">Users</div></div></div>
	<div class="col-md-2"><div class="tt-card p-3 text-center"><div class="h4"><?= (int) $total_words ?></div><div class="small opacity-75">Dictionary Words</div></div></div>
	<div class="col-md-2"><div class="tt-card p-3 text-center"><div class="h4"><?= (int) $total_blog_posts ?></div><div class="small opacity-75">Blog Posts</div></div></div>
	<div class="col-md-3"><div class="tt-card p-3 text-center"><div class="h4"><?= (int) $total_typing_sessions ?></div><div class="small opacity-75">Typing Sessions</div></div></div>
	<div class="col-md-3"><div class="tt-card p-3 text-center"><div class="h4"><?= (int) $total_translations ?></div><div class="small opacity-75">Translations</div></div></div>
</div>

<div class="tt-card p-3 mt-4">
	<h2 class="h6">Recent Feedback</h2>
	<?php foreach ($recent_feedback as $f): ?>
		<div class="border-bottom py-2 small"><?= tt_esc($f->message) ?></div>
	<?php endforeach; ?>
	<?php if (empty($recent_feedback)): ?><p class="opacity-75 mb-0 small">No feedback yet.</p><?php endif; ?>
</div>

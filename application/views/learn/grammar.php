<article class="tt-card p-4 p-md-5 mt-4">
	<span class="tt-badge-soft mb-2 d-inline-block text-capitalize"><?= tt_esc(str_replace('_', ' ', $lesson->category)) ?></span>
	<h1 class="h3"><?= tt_esc($lesson->title) ?></h1>
	<div class="mt-3"><?= $lesson->content /* admin-authored lesson HTML */ ?></div>
</article>

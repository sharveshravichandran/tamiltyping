<article class="tt-card p-4 p-md-5 mt-4">
	<h1 class="h3"><?= tt_esc($post->title) ?></h1>
	<p class="opacity-50 small">Published <?= tt_esc($post->published_at) ?> · <?= (int) $post->views ?> views</p>
	<div class="mt-3">
		<?= $post->content /* stored HTML from the admin rich-text editor; sanitize on save, not on render */ ?>
	</div>
</article>

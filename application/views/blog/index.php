<h1 class="h3 mt-4 mb-4">Blog</h1>
<div class="row g-4">
	<?php foreach ($posts as $p): ?>
		<div class="col-md-4">
			<div class="tt-card p-4 h-100">
				<h2 class="h6"><a class="text-decoration-none" href="<?= base_url('blog/' . $p->slug) ?>"><?= tt_esc($p->title) ?></a></h2>
				<p class="small opacity-75"><?= tt_esc($p->excerpt) ?></p>
			</div>
		</div>
	<?php endforeach; ?>
	<?php if (empty($posts)): ?><p class="opacity-75">No posts yet.</p><?php endif; ?>
</div>

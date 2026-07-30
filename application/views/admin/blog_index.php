<div class="d-flex justify-content-between align-items-center mb-4">
	<h1 class="h4 mb-0">Blog Posts</h1>
	<a href="<?= base_url('admin/blog/create') ?>" class="btn btn-primary btn-sm">+ New Post</a>
</div>
<div class="tt-card p-3">
	<table class="table table-sm align-middle">
		<thead><tr><th>Title</th><th>Status</th><th>Views</th><th></th></tr></thead>
		<tbody>
		<?php foreach ($posts as $p): ?>
			<tr>
				<td><?= tt_esc($p->title) ?></td>
				<td><span class="tt-badge-soft"><?= tt_esc($p->status) ?></span></td>
				<td><?= (int) $p->views ?></td>
				<td>
					<a href="<?= base_url('admin/blog/edit/' . $p->id) ?>" class="btn btn-sm btn-outline-secondary">Edit</a>
					<a href="<?= base_url('admin/blog/delete/' . $p->id) ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this post?')">Delete</a>
				</td>
			</tr>
		<?php endforeach; ?>
		</tbody>
	</table>
</div>

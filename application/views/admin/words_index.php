<div class="d-flex justify-content-between align-items-center mb-4">
	<h1 class="h4 mb-0">Dictionary Words (<?= (int) $total ?>)</h1>
	<a href="<?= base_url('admin/dictionary/create') ?>" class="btn btn-primary btn-sm">+ Add Word</a>
</div>
<div class="tt-card p-3">
	<table class="table table-sm align-middle">
		<thead><tr><th>Tamil</th><th>English</th><th>POS</th><th>Searches</th><th></th></tr></thead>
		<tbody>
		<?php foreach ($words as $w): ?>
			<tr>
				<td><?= tt_esc($w->word_tamil) ?></td>
				<td><?= tt_esc($w->word_english) ?></td>
				<td><?= tt_esc($w->part_of_speech) ?></td>
				<td><?= (int) $w->search_count ?></td>
				<td>
					<a href="<?= base_url('admin/dictionary/edit/' . $w->id) ?>" class="btn btn-sm btn-outline-secondary">Edit</a>
					<a href="<?= base_url('admin/dictionary/delete/' . $w->id) ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this word?')">Delete</a>
				</td>
			</tr>
		<?php endforeach; ?>
		</tbody>
	</table>
</div>

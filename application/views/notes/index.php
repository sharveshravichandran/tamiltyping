<h1 class="h3 mt-4 mb-4">My Notes</h1>
<div class="row g-4">
	<div class="col-md-3">
		<div class="tt-card p-3">
			<h2 class="h6">Folders</h2>
			<ul class="list-unstyled">
				<li class="mb-1"><a href="<?php base_url('notes') ?>" class="text-decoration-none">All Notes</a></li>
				<?php foreach ($folders as $f)
				{
					echo '<li class="mb-1"><a href="'. base_url('notes?folder=' . $f->id) .'" class="text-decoration-none">'. tt_esc($f->name) .'</a></li>';
				} 
				?>
			</ul>
			<form id="newFolderForm" class="d-flex gap-2 mt-2">
				<input type="text" name="name" class="form-control form-control-sm" placeholder="New folder">
				<button class="btn btn-sm btn-outline-primary" type="submit">+</button>
			</form>
		</div>
	</div>
	<div class="col-md-9">
		<div class="tt-card p-3">
			<?php 
			if (empty($notes))
			{
				echo '<p class="opacity-75 mb-0">No notes yet.</p>';
			}
			?>
			<?php 
			foreach ($notes as $n): ?>
				<div class="border-bottom py-2">
					<div class="fw-bold"><?php tt_esc($n->title) ?></div>
					<div class="small opacity-75 text-truncate"><?php tt_esc($n->content) ?></div>
					<a href="<?php base_url('notes/delete/' . $n->id) ?>" class="small text-danger" onclick="return confirm('Delete this note?')">Delete</a>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</div>

<script>
document.getElementById('newFolderForm')?.addEventListener('submit', function (e) {
	e.preventDefault();
	fetch('<?php base_url('notes/create_folder') ?>', {
		method: 'POST',
		headers: { 'Content-Type': 'application/x-www-form-urlencoded', 'X-Requested-With': 'XMLHttpRequest' },
		body: new URLSearchParams(new FormData(this)) + '&<?php $this->security->get_csrf_token_name() ?>=<?php $this->security->get_csrf_hash() ?>'
	}).then(() => location.reload());
});
</script>

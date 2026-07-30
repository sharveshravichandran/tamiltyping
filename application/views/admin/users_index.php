<h1 class="h4 mb-4">Manage Users</h1>
<div class="tt-card p-3">
	<table class="table table-sm align-middle">
		<thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Joined</th><th></th></tr></thead>
		<tbody>
		<?php foreach ($users as $u): ?>
			<tr>
				<td><?= tt_esc($u->name) ?></td>
				<td><?= tt_esc($u->email) ?></td>
				<td>
					<form method="post" action="<?= base_url('admin/users/update_role/' . $u->id) ?>" class="d-inline">
						<?= form_hidden($this->security->get_csrf_token_name(), $this->security->get_csrf_hash()) ?>
						<select name="role" onchange="this.form.submit()" class="form-select form-select-sm d-inline w-auto">
							<option value="user" <?= $u->role === 'user' ? 'selected' : '' ?>>User</option>
							<option value="editor" <?= $u->role === 'editor' ? 'selected' : '' ?>>Editor</option>
							<option value="admin" <?= $u->role === 'admin' ? 'selected' : '' ?>>Admin</option>
						</select>
					</form>
				</td>
				<td>
					<form method="post" action="<?= base_url('admin/users/update_status/' . $u->id) ?>" class="d-inline">
						<?= form_hidden($this->security->get_csrf_token_name(), $this->security->get_csrf_hash()) ?>
						<select name="status" onchange="this.form.submit()" class="form-select form-select-sm d-inline w-auto">
							<option value="active" <?= $u->status === 'active' ? 'selected' : '' ?>>Active</option>
							<option value="banned" <?= $u->status === 'banned' ? 'selected' : '' ?>>Banned</option>
							<option value="pending" <?= $u->status === 'pending' ? 'selected' : '' ?>>Pending</option>
						</select>
					</form>
				</td>
				<td class="small opacity-75"><?= tt_esc($u->created_at) ?></td>
			</tr>
		<?php endforeach; ?>
		</tbody>
	</table>
</div>

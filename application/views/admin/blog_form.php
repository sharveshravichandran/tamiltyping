<h1 class="h4 mb-4"><?= $post ? 'Edit Post' : 'New Post' ?></h1>
<form method="post" class="tt-card p-4">
	<?= form_hidden($this->security->get_csrf_token_name(), $this->security->get_csrf_hash()) ?>
	<div class="mb-3">
		<label class="form-label">Title</label>
		<input type="text" name="title" class="form-control" value="<?= tt_esc($post->title ?? '') ?>" required>
	</div>
	<div class="mb-3">
		<label class="form-label">Excerpt</label>
		<textarea name="excerpt" class="form-control" rows="2"><?= tt_esc($post->excerpt ?? '') ?></textarea>
	</div>
	<div class="mb-3">
		<label class="form-label">Content (HTML)</label>
		<textarea name="content" class="form-control" rows="10"><?= $post->content ?? '' ?></textarea>
		<small class="text-muted">Plain HTML editor for v1 — swap in TinyMCE/CKEditor for a rich WYSIWYG experience.</small>
	</div>
	<div class="row g-3">
		<div class="col-md-6">
			<label class="form-label">Meta Title</label>
			<input type="text" name="meta_title" class="form-control" value="<?= tt_esc($post->meta_title ?? '') ?>">
		</div>
		<div class="col-md-6">
			<label class="form-label">Meta Description</label>
			<input type="text" name="meta_description" class="form-control" value="<?= tt_esc($post->meta_description ?? '') ?>">
		</div>
		<div class="col-md-4">
			<label class="form-label">Status</label>
			<select name="status" class="form-select">
				<option value="draft" <?= (isset($post) && $post && $post->status === 'draft') ? 'selected' : '' ?>>Draft</option>
				<option value="published" <?= (isset($post) && $post && $post->status === 'published') ? 'selected' : '' ?>>Published</option>
			</select>
		</div>
	</div>
	<button type="submit" class="btn btn-primary mt-4">Save Post</button>
</form>

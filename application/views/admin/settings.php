<h1 class="h4 mb-4">Site Settings</h1>
<form method="post" class="tt-card p-4" style="max-width: 700px;">
	<?= form_hidden($this->security->get_csrf_token_name(), $this->security->get_csrf_hash()) ?>
	<div class="mb-3">
		<label class="form-label">Site Name</label>
		<input type="text" name="site_name" class="form-control" value="<?= tt_esc($settings['site_name']) ?>">
	</div>
	<div class="mb-3">
		<label class="form-label">Tagline</label>
		<input type="text" name="site_tagline" class="form-control" value="<?= tt_esc($settings['site_tagline']) ?>">
	</div>
	<div class="mb-3">
		<label class="form-label">Default Meta Description</label>
		<textarea name="default_meta_description" class="form-control" rows="2"><?= tt_esc($settings['default_meta_description']) ?></textarea>
	</div>
	<hr>
	<h2 class="h6">Translation Provider</h2>
	<div class="mb-3">
		<label class="form-label">Provider</label>
		<select name="translation_provider" class="form-select">
			<option value="none" <?= $settings['translation_provider'] === 'none' ? 'selected' : '' ?>>None (disabled)</option>
			<option value="google" <?= $settings['translation_provider'] === 'google' ? 'selected' : '' ?>>Google Cloud Translate</option>
			<option value="libretranslate" <?= $settings['translation_provider'] === 'libretranslate' ? 'selected' : '' ?>>LibreTranslate</option>
			<option value="mymemory" <?= $settings['translation_provider'] === 'mymemory' ? 'selected' : '' ?>>MyMemory</option>
		</select>
	</div>
	<div class="mb-3">
		<label class="form-label">API Key</label>
		<input type="text" name="translation_api_key" class="form-control" value="<?= tt_esc($settings['translation_api_key']) ?>">
	</div>
	<button type="submit" class="btn btn-primary">Save Settings</button>
</form>

<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="csrf-token-name" content="<?= $this->security->get_csrf_token_name() ?>">
	<meta name="csrf-token-hash" content="<?= $this->security->get_csrf_hash() ?>">
	<meta name="google-site-verification" content="Lzibg0JOK8oHOAWK_1zsweUmcCrqYBSpBQPb9Sz2SFw" />

	<?php tt_seo_meta(array(
		'title' => $meta_title ?? Setting::get('site_name'),
		'description' => $meta_description ?? Setting::get('default_meta_description'),
	)) ?>
	<link rel="icon" href="<?= base_url('assets/img/favicon.ico') ?>">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Tamil:wght@400;600;700&display=swap" rel="stylesheet">
	<link href="<?= base_url('assets/css/style.css') ?>" rel="stylesheet">
	<script>window.BASE_URL = "<?= base_url() ?>";</script>
</head>
<body>

<nav class="navbar navbar-expand-lg sticky-top tt-card mx-auto mt-2" style="max-width: 1200px;">
	<div class="container-fluid">
		<a class="navbar-brand fw-bold" href="<?= base_url() ?>">தமிழ்<span class="text-primary">Typing</span></a>
		<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
			<span class="navbar-toggler-icon"></span>
		</button>
		<div class="collapse navbar-collapse" id="navMain">
			<ul class="navbar-nav me-auto mb-2 mb-lg-0">
				<li class="nav-item"><a class="nav-link" href="<?= base_url('tamil-typing') ?>">Type Tamil</a></li>
				<li class="nav-item"><a class="nav-link" href="<?= base_url('translate') ?>">Translate</a></li>
				<!-- <li class="nav-item"><a class="nav-link" href="<?php // base_url('dictionary') ?>">Dictionary</a></li>
				<li class="nav-item"><a class="nav-link" href="<?php // base_url('learn-english') ?>">Learn English</a></li>
				<li class="nav-item"><a class="nav-link" href="<?php //base_url('blog') ?>">Blog</a></li> -->
			</ul>
			<div class="d-flex align-items-center gap-2">
				<button id="themeToggle" class="btn btn-sm btn-outline-secondary" type="button" aria-label="Toggle dark mode">🌓</button>
				<?php 
					if (isset($this->current_user) && $this->current_user)
					{
						echo '<a href="'.base_url('dashboard') .'" class="btn btn-sm btn-outline-primary">Dashboard</a>';
						echo '<a href="'. base_url('logout') .'" class="btn btn-sm btn-primary">Logout</a>';
					}
					else
					{
						echo '<a href="'. base_url('login').'" class="btn btn-sm btn-outline-primary">Login</a>';
						echo '<a href="'. base_url('auth/register') .'" class="btn btn-sm btn-primary">Sign Up</a>';
					}
				?>
			</div>
		</div>
	</div>
</nav>

<main class="container" style="max-width: 1200px;">
	<?php if ($this->session->flashdata('error')): ?>
		<div class="alert alert-danger mt-3"><?= tt_esc($this->session->flashdata('error')) ?></div>
	<?php endif; ?>
	<?php if ($this->session->flashdata('success')): ?>
		<div class="alert alert-success mt-3"><?= tt_esc($this->session->flashdata('success')) ?></div>
	<?php endif; ?>
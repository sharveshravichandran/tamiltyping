<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="csrf-token-name" content="<?= $this->security->get_csrf_token_name() ?>">
	<meta name="csrf-token-hash" content="<?= $this->security->get_csrf_hash() ?>">
	<title><?= tt_esc($meta_title ?? 'Admin') ?> | TamilTyping Admin</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
	<link href="<?= base_url('assets/css/style.css') ?>" rel="stylesheet">
</head>
<body>
<div class="d-flex">
	<nav class="bg-dark text-white p-3" style="width: 220px; min-height: 100vh;">
		<h2 class="h5 mb-4">TamilTyping Admin</h2>
		<ul class="nav flex-column">
			<li class="nav-item"><a class="nav-link text-white-50" href="<?= base_url('admin') ?>">Dashboard</a></li>
			<li class="nav-item"><a class="nav-link text-white-50" href="<?= base_url('admin/users') ?>">Users</a></li>
			<li class="nav-item"><a class="nav-link text-white-50" href="<?= base_url('admin/dictionary') ?>">Dictionary</a></li>
			<li class="nav-item"><a class="nav-link text-white-50" href="<?= base_url('admin/blog') ?>">Blog</a></li>
			<li class="nav-item"><a class="nav-link text-white-50" href="<?= base_url('admin/settings') ?>">Settings</a></li>
			<li class="nav-item mt-4"><a class="nav-link text-white-50" href="<?= base_url() ?>">← Back to Site</a></li>
			<li class="nav-item"><a class="nav-link text-white-50" href="<?= base_url('logout') ?>">Logout</a></li>
		</ul>
	</nav>
	<main class="flex-grow-1 p-4">
		<?php if ($this->session->flashdata('success')): ?>
			<div class="alert alert-success"><?= tt_esc($this->session->flashdata('success')) ?></div>
		<?php endif; ?>

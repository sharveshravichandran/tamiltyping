-- =========================================================
-- TamilTyping - Database Schema
-- Engine: InnoDB, Charset: utf8mb4 (required for Tamil script)
-- =========================================================

CREATE DATABASE IF NOT EXISTS `tamiltyping` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `tamiltyping`;

-- ---------------------------------------------------------
-- users
-- ---------------------------------------------------------
CREATE TABLE `users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(150) NOT NULL,
  `email` VARCHAR(191) NOT NULL,
  `password` VARCHAR(255) NULL COMMENT 'NULL if Google-only login',
  `google_id` VARCHAR(191) NULL,
  `avatar` VARCHAR(255) NULL,
  `role` ENUM('user','editor','admin') NOT NULL DEFAULT 'user',
  `status` ENUM('active','banned','pending') NOT NULL DEFAULT 'active',
  `email_verified_at` DATETIME NULL,
  `remember_token` VARCHAR(255) NULL,
  `last_login_at` DATETIME NULL,
  `last_login_ip` VARCHAR(45) NULL,
  `created_at` DATETIME NOT NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_users_email` (`email`),
  UNIQUE KEY `uq_users_google_id` (`google_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------------
-- languages (for future multi-language expansion beyond Tamil)
-- ---------------------------------------------------------
CREATE TABLE `languages` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `code` VARCHAR(10) NOT NULL COMMENT 'ta, en, etc',
  `name` VARCHAR(100) NOT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_languages_code` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------------
-- typing_history
-- ---------------------------------------------------------
CREATE TABLE `typing_histories` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NULL COMMENT 'NULL for guest sessions',
  `session_id` VARCHAR(64) NULL COMMENT 'guest tracking',
  `input_text` MEDIUMTEXT NOT NULL,
  `output_text` MEDIUMTEXT NOT NULL,
  `scheme` ENUM('phonetic','tamil99','typewriter','inscript') NOT NULL DEFAULT 'phonetic',
  `char_count` INT UNSIGNED NOT NULL DEFAULT 0,
  `word_count` INT UNSIGNED NOT NULL DEFAULT 0,
  `created_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_typing_history_user` (`user_id`),
  CONSTRAINT `fk_typing_history_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------------
-- translations (log of translate requests + cache)
-- ---------------------------------------------------------
CREATE TABLE `translations` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NULL,
  `source_lang` VARCHAR(10) NOT NULL,
  `target_lang` VARCHAR(10) NOT NULL,
  `source_text` MEDIUMTEXT NOT NULL,
  `source_hash` CHAR(64) NOT NULL COMMENT 'sha256 of source_text+langs, for cache lookups',
  `translated_text` MEDIUMTEXT NOT NULL,
  `provider` VARCHAR(50) NULL COMMENT 'e.g. google, libretranslate',
  `created_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_translations_hash` (`source_hash`),
  KEY `idx_translations_user` (`user_id`),
  CONSTRAINT `fk_translations_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------------
-- favorites (saved words / translations / dictionary entries)
-- ---------------------------------------------------------
CREATE TABLE `favorites` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `type` ENUM('translation','dictionary_word','note') NOT NULL,
  `ref_id` BIGINT UNSIGNED NULL COMMENT 'id in the referenced table, if applicable',
  `content` MEDIUMTEXT NULL COMMENT 'snapshot text for quick display',
  `created_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_favorites_user` (`user_id`),
  CONSTRAINT `fk_favorites_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------------
-- dictionary
-- ---------------------------------------------------------
CREATE TABLE `dictionaries` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `word_tamil` VARCHAR(255) NOT NULL,
  `word_english` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(255) NOT NULL,
  `ipa` VARCHAR(255) NULL,
  `pronunciation` VARCHAR(255) NULL,
  `part_of_speech` VARCHAR(50) NULL COMMENT 'noun, verb, adjective, etc',
  `meaning_tamil` TEXT NULL,
  `meaning_english` TEXT NULL,
  `examples` TEXT NULL COMMENT 'JSON array of example sentences',
  `synonyms` TEXT NULL COMMENT 'JSON array',
  `antonyms` TEXT NULL COMMENT 'JSON array',
  `usage_formal` TEXT NULL,
  `usage_daily` TEXT NULL,
  `search_count` INT UNSIGNED NOT NULL DEFAULT 0,
  `created_at` DATETIME NOT NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_dictionary_slug` (`slug`),
  KEY `idx_dictionary_word_english` (`word_english`),
  FULLTEXT KEY `ftx_dictionary_words` (`word_tamil`,`word_english`,`meaning_english`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------------
-- daily_words
-- ---------------------------------------------------------
CREATE TABLE `daily_words` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `dictionary_id` INT UNSIGNED NOT NULL,
  `show_date` DATE NOT NULL,
  `created_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_daily_words_date` (`show_date`),
  CONSTRAINT `fk_daily_words_dictionary` FOREIGN KEY (`dictionary_id`) REFERENCES `dictionary`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------------
-- grammar (lessons: grammar, idioms, phrasal verbs etc.)
-- ---------------------------------------------------------
CREATE TABLE `grammars` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `category` ENUM('grammar','idiom','phrasal_verb','pronunciation','listening','speaking','reading','writing') NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(255) NOT NULL,
  `content` MEDIUMTEXT NOT NULL,
  `level` ENUM('beginner','intermediate','advanced') NOT NULL DEFAULT 'beginner',
  `is_published` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME NOT NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_grammar_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------------
-- blog_posts
-- ---------------------------------------------------------
CREATE TABLE `blog_posts` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NULL COMMENT 'author',
  `title` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(255) NOT NULL,
  `excerpt` VARCHAR(500) NULL,
  `content` LONGTEXT NOT NULL,
  `featured_image` VARCHAR(255) NULL,
  `meta_title` VARCHAR(255) NULL,
  `meta_description` VARCHAR(500) NULL,
  `status` ENUM('draft','published') NOT NULL DEFAULT 'draft',
  `views` INT UNSIGNED NOT NULL DEFAULT 0,
  `published_at` DATETIME NULL,
  `created_at` DATETIME NOT NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_blog_posts_slug` (`slug`),
  KEY `idx_blog_posts_status` (`status`),
  CONSTRAINT `fk_blog_posts_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------------
-- quizzes / quiz_scores
-- ---------------------------------------------------------
CREATE TABLE `quizzes` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(255) NOT NULL,
  `category` VARCHAR(100) NULL,
  `question` TEXT NOT NULL,
  `options` TEXT NOT NULL COMMENT 'JSON array of options',
  `correct_option` TINYINT UNSIGNED NOT NULL COMMENT 'index into options',
  `explanation` TEXT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `quiz_scores` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `quiz_id` INT UNSIGNED NOT NULL,
  `is_correct` TINYINT(1) NOT NULL,
  `attempted_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_quiz_scores_user` (`user_id`),
  CONSTRAINT `fk_quiz_scores_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_quiz_scores_quiz` FOREIGN KEY (`quiz_id`) REFERENCES `quizzes`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------------
-- notes
-- ---------------------------------------------------------
CREATE TABLE `note_folders` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `name` VARCHAR(150) NOT NULL,
  `created_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_note_folders_user` (`user_id`),
  CONSTRAINT `fk_note_folders_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `notes` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `folder_id` INT UNSIGNED NULL,
  `title` VARCHAR(255) NOT NULL DEFAULT 'Untitled',
  `content` MEDIUMTEXT NULL,
  `created_at` DATETIME NOT NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_notes_user` (`user_id`),
  KEY `idx_notes_folder` (`folder_id`),
  CONSTRAINT `fk_notes_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_notes_folder` FOREIGN KEY (`folder_id`) REFERENCES `note_folders`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------------
-- settings (key/value site config)
-- ---------------------------------------------------------
CREATE TABLE `settings` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `setting_key` VARCHAR(100) NOT NULL,
  `setting_value` TEXT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_settings_key` (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------------
-- feedback
-- ---------------------------------------------------------
CREATE TABLE `feedbacks` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NULL,
  `name` VARCHAR(150) NULL,
  `email` VARCHAR(191) NULL,
  `message` TEXT NOT NULL,
  `page_url` VARCHAR(255) NULL,
  `status` ENUM('new','reviewed','resolved') NOT NULL DEFAULT 'new',
  `created_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_feedback_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------------
-- analytics (simple pageview/event log)
-- ---------------------------------------------------------
CREATE TABLE `analytics` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `event_type` VARCHAR(50) NOT NULL COMMENT 'pageview, typing_used, translate_used, etc',
  `page_url` VARCHAR(255) NULL,
  `user_id` INT UNSIGNED NULL,
  `ip_address` VARCHAR(45) NULL,
  `user_agent` VARCHAR(255) NULL,
  `created_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_analytics_event` (`event_type`),
  KEY `idx_analytics_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------------
-- notifications
-- ---------------------------------------------------------
CREATE TABLE `notifications` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `message` TEXT NULL,
  `link` VARCHAR(255) NULL,
  `is_read` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_notifications_user` (`user_id`),
  CONSTRAINT `fk_notifications_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------------
-- seed data
-- ---------------------------------------------------------
INSERT INTO `languages` (`code`,`name`,`is_active`) VALUES
('ta','Tamil',1),
('en','English',1);

INSERT INTO `settings` (`setting_key`,`setting_value`) VALUES
('site_name', 'TamilTyping'),
('site_tagline', 'Free Tamil Typing, Translation & Dictionary'),
('site_url', 'https://tamiltyping.mrwhite.website'),
('default_meta_description', 'Free online Tamil typing, English to Tamil translation, Tamil dictionary and English learning platform.'),
('translation_provider', 'none'),
('translation_api_key', '');

INSERT INTO `dictionary` (`word_tamil`,`word_english`,`slug`,`ipa`,`pronunciation`,`part_of_speech`,`meaning_tamil`,`meaning_english`,`examples`,`synonyms`,`antonyms`,`usage_formal`,`usage_daily`,`created_at`) VALUES
('வணக்கம்', 'hello / greetings', 'vanakkam', '/ʋəˈnakːam/', 'va-nak-kam', 'interjection', 'ஒரு நபரை வாழ்த்தும் சொல்', 'A respectful greeting used to say hello or goodbye in Tamil.', '["வணக்கம், எப்படி இருக்கீங்க?","Vanakkam, how are you?"]', '["நமஸ்காரம்"]', '[]', 'Used in formal greetings, speeches, and letters.', 'Used daily when meeting or leaving someone.', NOW()),
('நன்றி', 'thank you', 'nandri', '/nan̪d̺ɾi/', 'nan-dri', 'interjection', 'நன்றி தெரிவிக்கும் சொல்', 'An expression of gratitude, equivalent to "thank you".', '["உங்கள் உதவிக்கு நன்றி","Thank you for your help"]', '["நன்றி பாராட்டுகிறேன்"]', '[]', 'Common in formal correspondence and speeches.', 'Used casually in everyday conversation.', NOW());

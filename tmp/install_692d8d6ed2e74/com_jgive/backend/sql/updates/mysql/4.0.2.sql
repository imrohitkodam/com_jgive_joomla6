--
-- Update for version 4.0.2
-- Adds amount_suggestions column to campaigns table
--

ALTER TABLE `#__jg_campaigns` ADD `amount_suggestions` text COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL;

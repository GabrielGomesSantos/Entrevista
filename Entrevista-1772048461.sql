CREATE TABLE IF NOT EXISTS `Usuario` (
	`id` int AUTO_INCREMENT NOT NULL UNIQUE,
	`nome` varchar(255) NOT NULL,
	`email` varchar(255) NOT NULL UNIQUE,
	`message` text NOT NULL,
	PRIMARY KEY (`id`)
);


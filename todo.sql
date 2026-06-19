CREATE TABLE `todo` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tugas` varchar(255) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

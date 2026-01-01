CREATE TABLE `reviews` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `product_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `name` varchar(100) NOT NULL,
  `rating` int(1) NOT NULL,
  `comment` text NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

INSERT INTO `reviews` (`product_id`, `user_id`, `name`, `rating`, `comment`) VALUES
(1, NULL, 'John Doe', 5, 'Excellent laptop! Very fast and reliable. Perfect for gaming and work.'),
(1, NULL, 'Sarah Smith', 4, 'Great performance but a bit heavy to carry around.'),
(2, NULL, 'Mike Johnson', 5, 'Love the Surface Pro! Perfect for my design work.'),
(3, NULL, 'Emily Brown', 4, 'Good value for money. Works well for everyday tasks.'),
(5, NULL, 'David Lee', 5, 'Best tablet I have ever owned. Highly recommended!'),
(12, NULL, 'Chris Wilson', 5, 'Amazing gaming PC! Runs all my games smoothly.'),
(14, NULL, 'Lisa Anderson', 4, 'Great gaming performance. Good value for the price.');

-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 30, 2024 at 01:02 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `farmfresh`
--

-- --------------------------------------------------------

--
-- Table structure for table `ordered_products`
--

CREATE TABLE `ordered_products` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL CHECK (`quantity` > 0),
  `status` varchar(100) NOT NULL DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ordered_products`
--

INSERT INTO `ordered_products` (`id`, `order_id`, `product_id`, `quantity`, `status`) VALUES
(7, 20, 3, 2, 'shipped'),
(8, 20, 4, 1, 'delivered'),
(9, 20, 7, 3, 'shipped'),
(10, 21, 3, 4, 'delivered'),
(11, 21, 7, 1, 'delivered'),
(12, 22, 3, 2, 'shipped'),
(13, 22, 5, 4, 'Pending');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `buyer_id` int(11) NOT NULL,
  `status` enum('pending','shipped','delivered') DEFAULT 'pending',
  `price` float NOT NULL,
  `order_date` date NOT NULL DEFAULT current_timestamp(),
  `address` varchar(255) DEFAULT NULL,
  `contact_number` varchar(15) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `buyer_id`, `status`, `price`, `order_date`, `address`, `contact_number`) VALUES
(20, 3, 'pending', 12.84, '2024-11-30', '1/2 Test address', '3123123123'),
(21, 3, 'delivered', 13.75, '2024-11-30', 'New Road, Ave 100022', '231241342345'),
(22, 3, 'pending', 20.34, '2024-11-30', '1/2 JS Ave, LXT 110022', '+10 1234 5432');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `seller_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock` int(11) NOT NULL,
  `image_path` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `seller_id`, `name`, `description`, `price`, `stock`, `image_path`) VALUES
(2, 4, 'Fresh Box', 'This is a fresh morning delivery box', 25.99, 10, 'https://photos.prnewswire.com/prnfull/20151029/282097'),
(3, 4, 'Fresh Tomatoes', 'Organic red tomatoes, harvested daily.', 2.99, 100, 'https://www.bettycrocker.com/-/media/GMI/Core-Sites/BC/legacy/Images/Bettys-Dish/July/Tomatoes/Tomato_Uses_beauty.jpg'),
(4, 5, 'Green Lettuce', 'Fresh and crispy lettuce for healthy salads.', 1.49, 50, 'https://www.agrikendra.com/wp-content/uploads/2022/01/lettuce-seeds.jpg'),
(5, 5, 'Free-Range Eggs', 'Farm fresh eggs from free-range chickens.', 3.59, 200, 'https://i0.wp.com/valleypasturefarm.com/test/wp-content/uploads/2015/04/eggsforsale-e1584830771324.jpg?resize=1114%2C660&ssl=1'),
(6, 5, 'Cucumbers', 'Crisp cucumbers, perfect for snacking or salads.', 1.29, 75, 'https://yardandgarden.extension.iastate.edu/files/inline-images/cucumbers.jpg'),
(7, 4, 'Carrots', 'Sweet and crunchy carrots, great for soups or snacking.', 1.79, 120, 'https://5.imimg.com/data5/SELLER/Default/2022/10/JY/SK/TN/161422039/fresh-carrots-fresh-red-carrot-for-sale-1513637912-3529401.jpeg');

-- --------------------------------------------------------

--
-- Table structure for table `tips`
--

CREATE TABLE `tips` (
  `id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `content` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tips`
--

INSERT INTO `tips` (`id`, `title`, `content`) VALUES
(1, 'Soil Preparation', 'Prepare your soil by removing weeds, rocks, and debris. Add compost to improve soil texture and fertility.'),
(2, 'Watering Techniques', 'Water your plants early in the morning or late in the evening to minimize water loss due to evaporation.'),
(3, 'Composting', 'Start composting kitchen scraps, leaves, and grass clippings to create nutrient-rich soil for your garden.'),
(4, 'Pest Control', 'Use natural methods like neem oil or insecticidal soap to manage pests instead of harmful chemicals.'),
(5, 'Crop Rotation', 'Rotate crops each season to reduce soil depletion and prevent pest build-up.'),
(6, 'Mulching', 'Apply mulch around your plants to retain moisture, suppress weeds, and maintain consistent soil temperature.'),
(7, 'Fertilizing', 'Fertilize plants regularly with organic fertilizers to promote healthy growth and vibrant blooms.'),
(8, 'Pruning Tips', 'Prune your plants regularly to remove dead or damaged parts, improve air circulation, and encourage new growth.'),
(9, 'Seed Starting', 'Start seeds indoors before the last frost to extend your growing season and ensure strong, healthy plants.'),
(11, 'Watering Techniques for Crops', 'Proper watering is essential for crop health. Water in the early morning or late evening to avoid evaporation during the heat of the day. Ensure even moisture distribution for deep root growth.'),
(12, 'Soil Fertility and Composting', 'To improve soil fertility, use organic compost, manure, or green manure. Composting reduces waste and creates nutrient-rich soil that helps crops thrive.'),
(13, 'Pest Control Without Chemicals', 'Use natural pest control methods like introducing beneficial insects (ladybugs, bees), companion planting, and crop rotation to reduce the need for chemical pesticides.');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('seller','buyer') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `fullname`, `email`, `password`, `role`) VALUES
(1, 'Rohan', 'asd@asd', '$2y$10$evu/BMlhWEYw4XQHGCXM2Oa3RWeJUiDb4c.MCO9lcsp1TQvALfmf.', 'buyer'),
(2, 'Kelly', 'qwe@qwe', '$2y$10$api0h9NciSRgykzgjMd7q.iqiqOpV..fZe1tTaiDoJ/gGOIaVQuXq', 'buyer'),
(3, 'John Doe', 'jd@mail.com', '$2y$10$B8iAkjfSXW6dosWsJiw2F.4SWJqqqWF2lsHV27LsIl8nULKoVinAm', 'buyer'),
(4, 'Billy Max', 'bmax@mail.com', '$2y$10$riqpt8TVuf7XzFR5p/2PsuFXdx78e7ZtA7ykcI9KVRKd5jEWVygpq', 'seller'),
(5, 'Ashley Cox', 'ash@mail.com', '$2y$10$z/mK8I0zH/oR2CEM8zsom.bkr3DjXZAzB6tcHWW.LwfIygqUDdPau', 'seller');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `ordered_products`
--
ALTER TABLE `ordered_products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `buyer_id` (`buyer_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `seller_id` (`seller_id`);

--
-- Indexes for table `tips`
--
ALTER TABLE `tips`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `ordered_products`
--
ALTER TABLE `ordered_products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tips`
--
ALTER TABLE `tips`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `ordered_products`
--
ALTER TABLE `ordered_products`
  ADD CONSTRAINT `ordered_products_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `ordered_products_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`buyer_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`seller_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

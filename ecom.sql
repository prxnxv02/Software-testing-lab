-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Jul 15, 2025 at 04:34 AM
-- Server version: 10..4.28-MariaDB
-- PHP Version: 8.0.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ecom`
--

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `status` varchar(20) DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `created_at`, `status`) VALUES
(1, 1, '2025-07-08 11:41:59', 'cancelled'),
(2, 1, '2025-07-08 11:43:04', 'cancelled'),
(3, 1, '2025-07-08 11:48:25', 'cancelled'),
(4, 1, '2025-07-08 11:51:31', 'pending'),
(5, 1, '2025-07-08 11:59:50', 'pending'),
(6, 1, '2025-07-08 12:06:42', 'pending'),
(7, 1, '2025-07-10 22:02:02', 'pending'),
(8, 1, '2025-07-10 22:23:45', 'cancelled'),
(9, 1, '2025-07-14 19:10:57', 'pending'),
(10, 1, '2025-07-14 21:18:33', 'pending'),
(11, 1, '2025-07-14 21:18:53', 'pending'),
(12, 6, '2025-07-14 21:40:54', 'placed'),
(13, 7, '2025-07-14 21:41:22', 'placed');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `product_name` varchar(255) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `image` text DEFAULT NULL,
  `status` varchar(20) DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_name`, `price`, `quantity`, `image`, `status`) VALUES
(1, 1, 'Apple MacBook Air M1', 1199.00, 1, 'https://m.media-amazon.com/images/I/71jG+e7roXL._AC_UF1000,1000_QL80_.jpg', 'cancelled'),
(2, 1, 'Sony WH-1000XM5 Headphones', 399.99, 1, 'https://www.sony.co.in/image/6145c1d32e6ac8e63a46c912dc33c5bb?fmt=pjpeg&wid=330&bgcolor=FFFFFF&bgc=FFFFFF', 'active'),
(3, 1, 'Canon EOS R50 Mirrorless Camera', 679.00, 1, 'https://www.justcanon.in/cdn/shop/products/EOSR10withRF-S18-45mmf4.5-6.3ISSTMFront_500X700.jpg?v=1718110942', 'active'),
(4, 2, 'Durex Condom', 29.99, 1, 'https://assets.myntassets.com/h_1440,q_100,w_1080/v1/assets/images/23026802/2025/4/8/e0794455-cf50-4924-8766-cd2e8e55f42c1744105143607-Durex-Intense-Stimulating-Dotted-Ribbed-Condoms-with-Desirex-1.jpg', 'active'),
(5, 3, 'Apple MacBook Air M1', 1199.00, 1, 'https://m.media-amazon.com/images/I/71jG+e7roXL._AC_UF1000,1000_QL80_.jpg', 'active'),
(6, 4, 'boAt Airdopes 141', 29.99, 1, 'https://img.tatacliq.com/images/i14/1348Wx2000H/MP000000019328537_1348Wx2000H_202310300314281.jpeg', 'cancelled'),
(7, 4, 'Canon EOS R50 Mirrorless Camera', 679.00, 3, 'https://www.justcanon.in/cdn/shop/products/EOSR10withRF-S18-45mmf4.5-6.3ISSTMFront_500X700.jpg?v=1718110942', 'active'),
(8, 5, 'Canon EOS R50 Mirrorless Camera', 679.00, 1, 'https://www.justcanon.in/cdn/shop/products/EOSR10withRF-S18-45mmf4.5-6.3ISSTMFront_500X700.jpg?v=1718110942', 'cancelled'),
(9, 5, 'Logitech MX Master 3S', 99.99, 1, 'https://www.gdgtme.com/wp-content/uploads/2022/08/Logitech-MX-Master-3S-Review-8.jpg', 'active'),
(10, 5, 'boAt Airdopes 141', 29.99, 1, 'https://img.tatacliq.com/images/i14/1348Wx2000H/MP000000019328537_1348Wx2000H_202310300314281.jpeg', 'active'),
(11, 5, 'Prestige Electric Kettle', 24.99, 1, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTMyWoyawhmVk0_eJ_MMorCQRU02hasWf2YbA&s', 'active'),
(12, 5, 'Samsung Galaxy Tab S9', 799.99, 1, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQDk5TEsMik4DJ9q5fLmDL7x0dZKW4ZCsw_9A&s', 'active'),
(13, 6, 'Echo Dot (5th Gen)', 49.99, 1, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ5v49zJx1t8DUDGUjo70Oj8br7M8lsf-WbtQ&s', 'active'),
(14, 6, 'Dell Inspiron 15 Laptop', 649.00, 1, 'https://i.dell.com/is/image/DellContent/content/dam/ss2/product-images/dell-client-products/notebooks/inspiron-notebooks/15-3535-amd/spi/plastic/black/ng/notebook-inspiron-15-3535-plastic-black-campaign-hero-504x350-ng.psd?fmt=jpg&wid=570&hei=400', 'cancelled'),
(15, 6, 'boAt Airdopes 141', 29.99, 1, 'https://img.tatacliq.com/images/i14/1348Wx2000H/MP000000019328537_1348Wx2000H_202310300314281.jpeg', 'active'),
(16, 7, 'Samsung 55\" QLED Smart TV', 799.99, 1, 'https://images.samsung.com/is/image/samsung/p6pim/in/qa55q60daulxl/gallery/in-qled-q60d-qa55q60daulxl-539976106?$684_547_PNG$', 'cancelled'),
(17, 8, 'Apple MacBook Air M1', 1199.00, 1, 'https://m.media-amazon.com/images/I/71jG+e7roXL._AC_UF1000,1000_QL80_.jpg', 'active'),
(18, 8, 'Sony WH-1000XM5 Headphones', 399.99, 1, 'https://www.sony.co.in/image/6145c1d32e6ac8e63a46c912dc33c5bb?fmt=pjpeg&wid=330&bgcolor=FFFFFF&bgc=FFFFFF', 'active'),
(19, 9, 'Apple MacBook Air M1', 1199.00, 1, 'https://m.media-amazon.com/images/I/71jG+e7roXL._AC_UF1000,1000_QL80_.jpg', 'active'),
(20, 10, 'Sony WH-1000XM5 Headphones', 399.99, 1, 'https://www.sony.co.in/image/6145c1d32e6ac8e63a46c912dc33c5bb?fmt=pjpeg&wid=330&bgcolor=FFFFFF&bgc=FFFFFF', 'active'),
(21, 10, 'Canon EOS R50 Mirrorless Camera', 679.00, 1, 'https://www.justcanon.in/cdn/shop/products/EOSR10withRF-S18-45mmf4.5-6.3ISSTMFront_500X700.jpg?v=1718110942', 'active'),
(22, 11, 'Apple MacBook Air M1', 1199.00, 1, 'https://m.media-amazon.com/images/I/71jG+e7roXL._AC_UF1000,1000_QL80_.jpg', 'active'),
(23, 11, 'Sony WH-1000XM5 Headphones', 399.99, 1, 'https://www.sony.co.in/image/6145c1d32e6ac8e63a46c912dc33c5bb?fmt=pjpeg&wid=330&bgcolor=FFFFFF&bgc=FFFFFF', 'active'),
(24, 12, 'Sony WH-1000XM5 Headphones', 399.99, 1, 'https://www.sony.co.in/image/6145c1d32e6ac8e63a46c912dc33c5bb?fmt=pjpeg&wid=330&bgcolor=FFFFFF&bgc=FFFFFF', 'placed'),
(25, 12, 'Canon EOS R50 Mirrorless Camera', 679.00, 1, 'https://www.justcanon.in/cdn/shop/products/EOSR10withRF-S18-45mmf4.5-6.3ISSTMFront_500X700.jpg?v=1718110942', 'placed'),
(26, 13, 'Samsung 55\" QLED Smart TV', 799.99, 1, 'https://images.samsung.com/is/image/samsung/p6pim/in/qa55q60daulxl/gallery/in-qled-q60d-qa55q60daulxl-539976106?$684_547_PNG$', 'placed'),
(27, 13, 'Dell Inspiron 15 Laptop', 649.00, 1, 'https://i.dell.com/is/image/DellContent/content/dam/ss2/product-images/dell-client-products/notebooks/inspiron-notebooks/15-3535-amd/spi/plastic/black/ng/notebook-inspiron-15-3535-plastic-black-campaign-hero-504x350-ng.psd?fmt=jpg&wid=570&hei=400', 'placed');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(1000) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `description`, `price`, `image`) VALUES
(1, 'Apple MacBook Air M1', '13.6-inch Retina display with Apple M2 chip, lightweight and powerful.', 1199.00, 'https://m.media-amazon.com/images/I/71jG+e7roXL._AC_UF1000,1000_QL80_.jpg'),
(2, 'Sony WH-1000XM5 Headphones', 'Industry-leading noise cancelling over-ear headphones.', 399.99, 'https://www.sony.co.in/image/6145c1d32e6ac8e63a46c912dc33c5bb?fmt=pjpeg&wid=330&bgcolor=FFFFFF&bgc=FFFFFF'),
(3, 'Canon EOS R50 Mirrorless Camera', 'Compact APS-C mirrorless camera perfect for creators.', 679.00, 'https://www.justcanon.in/cdn/shop/products/EOSR10withRF-S18-45mmf4.5-6.3ISSTMFront_500X700.jpg?v=1718110942'),
(4, 'Apple Watch Series 9', 'Advanced smartwatch with health and fitness tracking.', 399.00, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcT_7AaNNNMdVtNXMCCRxQZ0f8vVlD9JJtjT3g&s'),
(5, 'Samsung 55\" QLED Smart TV', '4K UHD QLED with HDR and Smart Hub functionality.', 799.99, 'https://images.samsung.com/is/image/samsung/p6pim/in/qa55q60daulxl/gallery/in-qled-q60d-qa55q60daulxl-539976106?$684_547_PNG$'),
(6, 'Dell Inspiron 15 Laptop', '15.6-inch laptop with Intel i5, 16GB RAM, 512GB SSD.', 649.00, 'https://i.dell.com/is/image/DellContent/content/dam/ss2/product-images/dell-client-products/notebooks/inspiron-notebooks/15-3535-amd/spi/plastic/black/ng/notebook-inspiron-15-3535-plastic-black-campaign-hero-504x350-ng.psd?fmt=jpg&wid=570&hei=400'),
(7, 'Logitech MX Master 3S', 'Ergonomic wireless mouse with ultra-fast scrolling.', 99.99, 'https://www.gdgtme.com/wp-content/uploads/2022/08/Logitech-MX-Master-3S-Review-8.jpg'),
(8, 'Mi Smart Air Fryer 3.5L', 'Oil-free cooking with smart app control.', 89.99, 'https://i02.appmifile.com/82_operator_sg/09/08/2022/eab61b4ea95a44b024e7adadbc41325b.jpg'),
(9, 'boAt Airdopes 141', 'TWS earbuds with long battery and ENx tech.', 29.99, 'https://img.tatacliq.com/images/i14/1348Wx2000H/MP000000019328537_1348Wx2000H_202310300314281.jpeg'),
(10, 'HP DeskJet 2331 All-in-One Printer', 'Print, scan, and copy with compact design.', 49.99, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcR5nHbaIDw8mJYsZqJ3Roc2e-DuYt3ymqyaug&s'),
(11, 'Fitbit Charge 6', 'Advanced fitness tracker with heart rate, GPS, and Google Maps.', 159.95, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTMWgyPnA54EIqhBtsLXFFM03cuMILP1Bd4VQ&s'),
(12, 'Echo Dot (5th Gen)', 'Smart speaker with Alexa and improved bass.', 49.99, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ5v49zJx1t8DUDGUjo70Oj8br7M8lsf-WbtQ&s'),
(13, 'Philips Hue Smart Bulb', 'Color-changing LED smart bulb with app and voice control.', 34.99, 'https://www.assets.signify.com/is/image/Signify/8719514328204-929002489601-Hue_WCA-9W-A60-E27-EUR-RTP-TRN?wid=500&qlt=82'),
(14, 'Prestige Electric Kettle', '1.5L stainless steel body with auto shut-off.', 24.99, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTMyWoyawhmVk0_eJ_MMorCQRU02hasWf2YbA&s'),
(15, 'Nike Revolution 6 Running Shoes', 'Men’s lightweight, breathable running shoes.', 65.00, 'https://static.nike.com/a/images/t_PDP_936_v1/f_auto,q_auto:eco/88c3280a-1b77-4cf9-957f-d71b91e90393/NIKE+REVOLUTION+6+NN.png'),
(16, 'Wildcraft Hypadura Backpack', '35L waterproof travel backpack with laptop sleeve.', 39.99, 'https://assets.myntassets.com/h_1440,q_100,w_1080/v1/assets/images/7952313/2019/11/25/a3aa9cb5-8b8d-4738-a588-d97c934d07601574681497398-Dris-35L-Black-Backpack-5821574681494849-1.jpg'),
(17, 'Samsung Galaxy Tab S9', '11-inch AMOLED tablet with S Pen and Snapdragon 8 Gen 2.', 799.99, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQDk5TEsMik4DJ9q5fLmDL7x0dZKW4ZCsw_9A&s'),
(18, 'TP-Link WiFi 6 Router (AX1800)', 'Next-gen router with faster speed and wider coverage.', 99.99, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRbrZOJ4V0rJSx-ckoMTAmAYD9IG4lJfUcN7Q&s'),
(19, 'Casio FX-991ES Plus Scientific Calculator', 'For engineering, science and mathematics students.', 17.99, 'https://www.satyamstationers.com/cdn/shop/files/Picsart-24-09-22_00-24-11-634.jpg?v=1726944956&width=1445'),
(20, 'Lifelong Air Bike Exercise Machine', 'Stationary bike with adjustable resistance and monitor.', 139.99, 'https://magnuscadeaux.com/image/cache/catalog/LIFELONG/1005-1500x1500.jpg'),
(21, 'Durex Condom', 'Confidence, comfort, and pleasure — all in one pack', 29.99, 'https://assets.myntassets.com/h_1440,q_100,w_1080/v1/assets/images/23026802/2025/4/8/e0794455-cf50-4924-8766-cd2e8e55f42c1744105143607-Durex-Intense-Stimulating-Dotted-Ribbed-Condoms-with-Desirex-1.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `street` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `address`, `city`, `street`) VALUES
(1, 'john_doe', '123456', '123 Baker Street', 'London', 'Baker Street'),
(2, 'jane_smith', '1cb9cd0ccf4ef2d100a0d111f8c6bfa2', '456 Elm Street', 'New York', 'Elm Street'),
(3, 'alice_kumar', '8c78cae26c3419094d76ba60e6b83b1b', '78 Nehru Road', 'Delhi', 'Nehru Road'),
(4, 'bob_ramos', '0f04507d40f4c9cc377fcf0e96843a15', '90 Ocean Ave', 'San Francisco', 'Ocean Ave'),
(5, 'linda_fern', '4e7ccedb15f1e57fd8040b7ef59a8f73', '12 Palm Grove', 'Mumbai', 'Palm Grove'),
(6, 'soundar raj m', 'e10adc3949ba59abbe56e057f20f883e', 'PSG', 'Coimbatore', 'peelamedu'),
(7, 'jhon', '4d2ff2f945883e090ac4de4fb9e23fab', 'house', 'city', 'street'),
(8, 'jhon_wick', 'e10adc3949ba59abbe56e057f20f883e', 'PSG', 'city', 'peelamedu');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

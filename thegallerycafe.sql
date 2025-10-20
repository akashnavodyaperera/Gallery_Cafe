-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 05, 2024 at 07:43 AM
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
-- Database: `thegallerycafe`
--

-- --------------------------------------------------------

--
-- Table structure for table `contactus`
--

CREATE TABLE `contactus` (
  `Con_Id` int(10) NOT NULL,
  `Con_Name` varchar(50) NOT NULL,
  `Con_Phoneno` varchar(10) NOT NULL,
  `Con_Email` varchar(100) NOT NULL,
  `Con_Message` varchar(300) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contactus`
--

INSERT INTO `contactus` (`Con_Id`, `Con_Name`, `Con_Phoneno`, `Con_Email`, `Con_Message`) VALUES
(4, 'Garuka', '0704582289', 'garu@gmail.com', 'Is there any promotion'),
(5, 'Aruna', '0704582698', 'aruna@gmail.com', 'i want book the restaurant for one day\r\n'),
(6, 'Helith', '0704582658', 'heli@gmail.com', 'I cannot use my email');

-- --------------------------------------------------------

--
-- Table structure for table `customer`
--

CREATE TABLE `customer` (
  `Cus_Id` int(20) NOT NULL,
  `Cus_Name` varchar(50) NOT NULL,
  `Cus_Email` varchar(100) NOT NULL,
  `Cus_Phoneno` varchar(10) NOT NULL,
  `Cus_Address` varchar(200) NOT NULL,
  `Cus_Username` varchar(20) NOT NULL,
  `Cus_Password` char(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customer`
--

INSERT INTO `customer` (`Cus_Id`, `Cus_Name`, `Cus_Email`, `Cus_Phoneno`, `Cus_Address`, `Cus_Username`, `Cus_Password`) VALUES
(11, 'T', 'tharuuuu@gmail.com', '0704582242', 'Panadura', 'ttt', '$2y$10$gYIvfQrPg1.vDvk3w9XHcORk.xuugDEuBE/TTpu6Autsbwijhvt56'),
(14, 'garuka', 'garuka@gmail.com', '0704582236', 'Eluwil, Panadura', 'garuka', '$2y$10$p2yadmtF0C3Uzf531S4AgOTpMmdxGs28gm3R7f5rhMsehY4fNp7HO'),
(15, 'Perera', 'akawwwsh@gmail.com', '0704582242', 'wqwe', 'pp', '$2y$10$/7252O4yesUCz0iyUQOGrOZgAAEsUWFQl8DfkRgKS.Ac4Nly05weG'),
(18, 'amal', 'amal@gmail.com', '0704582242', 'Eluwil, Panadura', 'amal', '$2y$10$SAr.oLkCkFcUomXewgK7j.tlOKlXigMktmoxdPRlrOfcOGP0/zsry');

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `E_id` int(11) NOT NULL,
  `E_image` varchar(255) NOT NULL,
  `E_title` varchar(255) NOT NULL,
  `E_description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `events`
--

INSERT INTO `events` (`E_id`, `E_image`, `E_title`, `E_description`) VALUES
(6, '1728066725_spicy.jpeg', 'Hot Spicy Day', 'All spicy dishes get off in 20.10.2024');

-- --------------------------------------------------------

--
-- Table structure for table `item`
--

CREATE TABLE `item` (
  `Item_Id` int(10) NOT NULL,
  `Item_Category` char(100) NOT NULL,
  `Item_Name` varchar(100) NOT NULL,
  `Item_Description` varchar(100) NOT NULL,
  `Item_Price` decimal(10,2) NOT NULL,
  `Item_Image` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `item`
--

INSERT INTO `item` (`Item_Id`, `Item_Category`, `Item_Name`, `Item_Description`, `Item_Price`, `Item_Image`) VALUES
(31, 'MainCourses', 'Spaghetti Carbonara', 'Pasta tossed in creamy eggs, cheese, pancetta, and pepper for rich flavor.', 2000.00, 'Spaghetti Carbonara.jpeg'),
(32, 'MainCourses', 'Lasagna', 'Layers of pasta, meat sauce, béchamel, and cheese baked for a comforting dish.', 1500.00, 'Lasagna.jpeg'),
(33, 'MainCourses', 'Mapo Tofu', 'Spicy Sichuan tofu dish featuring ground meat, bringing heat and rich umami flavors.', 1800.00, 'Mapo Tofu.jpeg'),
(34, 'MainCourses', 'Lamprais', 'Rice and curries baked in banana leaves, delivering a unique blend of flavors and textures.', 1000.00, 'Lamprais.jpeg'),
(35, 'SideDishes', 'Garlic Bread', 'Bread topped with garlic, olive oil, and herbs, perfect for dipping in sauces.', 800.00, 'Garlic Bread.jpeg'),
(36, 'SideDishes', 'Spring Rolls', 'Crispy fried rolls filled with vegetables or meat, perfect as a tasty appetizer.', 700.00, 'Spring Rolls.jpeg'),
(37, 'SideDishes', 'Caprese Salad', ' Fresh tomatoes, mozzarella, and basil drizzled with olive oil for a refreshing appetizer.', 1200.00, 'Caprese Salad.jpeg'),
(38, 'SideDishes', 'Pol Sambol', 'Spicy coconut relish made with chili, lime, and onions, enhancing any dish with zest.', 600.00, 'Pol sambol.jpeg'),
(39, 'Soup', 'Minestrone', 'Hearty vegetable and pasta soup, filled with fresh produce and flavorful herbs for warmth.', 800.00, 'Minestrone.jpeg'),
(40, 'Soup', 'Hot and Sour Soup', 'Spicy and tangy soup featuring tofu, mushrooms, and bamboo shoots, warming and flavorful.', 1300.00, 'Hot and Sour Soup.jpeg'),
(41, 'Soup', 'Sweet Corn Soup', 'Creamy corn-based soup, often combined with chicken or crab for added richness.', 900.00, 'Sweet Corn Soup.jpeg'),
(42, 'Soup', 'Tomato Soup', 'Spicy tomato soup with Sri Lankan spices, providing warmth and comfort in every bowl.', 600.00, 'hakkali (Tomato Soup).jpeg'),
(43, 'Desserts', 'Tiramisu', 'Coffee-flavored dessert layered with mascarpone cheese and ladyfingers, offering indulgent sweetness', 700.00, 'Tiramisu.jpeg'),
(44, 'Desserts', 'Cannoli', 'Crisp pastry tubes filled with sweet ricotta cheese, a delightful treat with crunchy texture.', 900.00, 'Cannoli.jpeg'),
(45, 'Desserts', 'Tangyuan', 'Glutinous rice balls filled with sweet fillings served in syrup, symbolizing reunion and togethernes', 1000.00, 'Tangyuan.jpeg'),
(46, 'Desserts', 'Watalappam', 'Creamy coconut custard flavored with jaggery and spices, a rich dessert often enjoyed during celebra', 600.00, 'Wattapalan.jpeg'),
(47, 'Beverages', 'Espresso', 'Strong, concentrated Italian coffee served in small shots, perfect for a quick caffeine boost.', 500.00, 'Espresso.jpeg'),
(48, 'Beverages', 'Bubble Tea', 'Tea combined with milk and chewy tapioca balls, providing a fun, interactive beverage experience.', 600.00, 'Bubble Tea.jpeg'),
(49, 'Beverages', 'Faluda', 'Sweet drink made with rose syrup, jelly, and basil seeds, perfect for cooling off.', 400.00, 'Faluda.jpeg');

-- --------------------------------------------------------

--
-- Table structure for table `order`
--

CREATE TABLE `order` (
  `Order_ID` int(11) NOT NULL,
  `Order_Name` varchar(100) NOT NULL,
  `Order_Address` varchar(255) NOT NULL,
  `Order_Phone` varchar(15) NOT NULL,
  `Order_Date` datetime DEFAULT current_timestamp(),
  `Order_Items` text NOT NULL,
  `Order_Status` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order`
--

INSERT INTO `order` (`Order_ID`, `Order_Name`, `Order_Address`, `Order_Phone`, `Order_Date`, `Order_Items`, `Order_Status`) VALUES
(8, 'Amal', 'Panadura', '0704582242', '2024-10-05 00:43:37', '[{\"itemName\":\"Spaghetti Carbonara\",\"itemQuantity\":3,\"itemPrice\":2000},{\"itemName\":\"Lamprais\",\"itemQuantity\":1,\"itemPrice\":1000},{\"itemName\":\"Mapo Tofu\",\"itemQuantity\":1,\"itemPrice\":1800}]', 1);

-- --------------------------------------------------------

--
-- Table structure for table `parking_slots`
--

CREATE TABLE `parking_slots` (
  `slot_id` int(11) NOT NULL,
  `slot_number` int(11) NOT NULL,
  `is_booked` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `parking_slots`
--

INSERT INTO `parking_slots` (`slot_id`, `slot_number`, `is_booked`) VALUES
(1, 1, 1),
(2, 2, 1),
(3, 3, 0),
(4, 4, 1),
(5, 5, 0),
(6, 6, 0),
(7, 7, 0),
(8, 8, 0),
(9, 9, 0),
(10, 10, 1),
(11, 11, 0),
(12, 12, 0),
(13, 13, 1),
(14, 14, 0),
(15, 15, 0),
(16, 16, 0),
(17, 17, 0),
(18, 18, 0),
(19, 19, 0),
(20, 20, 0);

-- --------------------------------------------------------

--
-- Table structure for table `pre_orders`
--

CREATE TABLE `pre_orders` (
  `Pre_Id` int(11) NOT NULL,
  `C_username` varchar(255) NOT NULL,
  `Pre_order_details` text NOT NULL,
  `Pre_arrival_date` date NOT NULL,
  `Pre_arrival_time` time NOT NULL,
  `Created_At` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_confirmed` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pre_orders`
--

INSERT INTO `pre_orders` (`Pre_Id`, `C_username`, `Pre_order_details`, `Pre_arrival_date`, `Pre_arrival_time`, `Created_At`, `is_confirmed`) VALUES
(11, 'amal', 'Item: Spaghetti Carbonara, Quantity: 2, Price: 2000', '2024-10-16', '12:34:00', '2024-10-04 19:01:07', 1),
(12, 'amal', 'Item: Lamprais, Quantity: 1, Price: 1000', '2024-10-16', '12:34:00', '2024-10-04 19:01:07', 1);

-- --------------------------------------------------------

--
-- Table structure for table `promotion`
--

CREATE TABLE `promotion` (
  `P_id` int(11) NOT NULL,
  `P_image` varchar(255) NOT NULL,
  `P_name` varchar(100) NOT NULL,
  `P_description` text NOT NULL,
  `P_price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `promotion`
--

INSERT INTO `promotion` (`P_id`, `P_image`, `P_name`, `P_description`, `P_price`) VALUES
(5, 'images/Caprese Salad.jpeg', 'Caprese Salad', '20% off', 960.00);

-- --------------------------------------------------------

--
-- Table structure for table `reservations`
--

CREATE TABLE `reservations` (
  `Res_Id` int(11) NOT NULL,
  `Cus_Id` int(20) NOT NULL,
  `Res_Date` date NOT NULL,
  `Res_Time` time NOT NULL,
  `Res_Guests` int(3) NOT NULL,
  `Res_Message` varchar(255) DEFAULT NULL,
  `Res_Confirmed` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reservations`
--

INSERT INTO `reservations` (`Res_Id`, `Cus_Id`, `Res_Date`, `Res_Time`, `Res_Guests`, `Res_Message`, `Res_Confirmed`) VALUES
(8, 18, '2024-10-10', '12:46:00', 10, 'I want two table', 1),
(9, 18, '2024-10-09', '15:49:00', 20, 'i want a kids chair', 0);

-- --------------------------------------------------------

--
-- Table structure for table `staff`
--

CREATE TABLE `staff` (
  `S_Id` int(5) NOT NULL,
  `S_Name` varchar(100) NOT NULL,
  `S_Email` varchar(100) NOT NULL,
  `S_Phoneno` varchar(10) NOT NULL,
  `S_Position` text NOT NULL,
  `S_Username` varchar(20) NOT NULL,
  `S_Password` char(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `staff`
--

INSERT INTO `staff` (`S_Id`, `S_Name`, `S_Email`, `S_Phoneno`, `S_Position`, `S_Username`, `S_Password`) VALUES
(3, 'Akash', 'aksasdada@gmail.com', '070458663', 'manager', 'akash', '$2y$10$i1oG2tGttHItMmkzvb8VAOKs8Nb/zmG3jTrCCco7X1ueZid0FIcqa'),
(4, 'Akash', 'darshanishyamali@gmail.com', '0704582245', 'manager', 'navodya', '$2y$10$/t4qGKLuuOP.UyKrzj5ft.1l0p03GJAz3/xchbXIGMw2HEBNpawTa'),
(5, 'Kamal', 'kamal@gmail.com', '0704582245', 'Manager', 'kamal', '$2y$10$fD8G36ZCCxBPyK0asHqGCeuNa0sTFlyPbi/pJM41ncep2zqJweLgG');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `contactus`
--
ALTER TABLE `contactus`
  ADD PRIMARY KEY (`Con_Id`);

--
-- Indexes for table `customer`
--
ALTER TABLE `customer`
  ADD PRIMARY KEY (`Cus_Id`),
  ADD UNIQUE KEY `C_username` (`Cus_Username`);

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`E_id`);

--
-- Indexes for table `item`
--
ALTER TABLE `item`
  ADD PRIMARY KEY (`Item_Id`);

--
-- Indexes for table `order`
--
ALTER TABLE `order`
  ADD PRIMARY KEY (`Order_ID`);

--
-- Indexes for table `parking_slots`
--
ALTER TABLE `parking_slots`
  ADD PRIMARY KEY (`slot_id`),
  ADD UNIQUE KEY `slot_number` (`slot_number`);

--
-- Indexes for table `pre_orders`
--
ALTER TABLE `pre_orders`
  ADD PRIMARY KEY (`Pre_Id`);

--
-- Indexes for table `promotion`
--
ALTER TABLE `promotion`
  ADD PRIMARY KEY (`P_id`);

--
-- Indexes for table `reservations`
--
ALTER TABLE `reservations`
  ADD PRIMARY KEY (`Res_Id`),
  ADD KEY `Cus_Id` (`Cus_Id`);

--
-- Indexes for table `staff`
--
ALTER TABLE `staff`
  ADD PRIMARY KEY (`S_Id`),
  ADD UNIQUE KEY `S_Username` (`S_Username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `contactus`
--
ALTER TABLE `contactus`
  MODIFY `Con_Id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `customer`
--
ALTER TABLE `customer`
  MODIFY `Cus_Id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `E_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `item`
--
ALTER TABLE `item`
  MODIFY `Item_Id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT for table `order`
--
ALTER TABLE `order`
  MODIFY `Order_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `parking_slots`
--
ALTER TABLE `parking_slots`
  MODIFY `slot_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT for table `pre_orders`
--
ALTER TABLE `pre_orders`
  MODIFY `Pre_Id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `promotion`
--
ALTER TABLE `promotion`
  MODIFY `P_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `reservations`
--
ALTER TABLE `reservations`
  MODIFY `Res_Id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `staff`
--
ALTER TABLE `staff`
  MODIFY `S_Id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `reservations`
--
ALTER TABLE `reservations`
  ADD CONSTRAINT `reservations_ibfk_1` FOREIGN KEY (`Cus_Id`) REFERENCES `customer` (`Cus_Id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

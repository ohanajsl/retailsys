-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 02, 2025 at 03:34 PM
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
-- Database: `retail_inventory_sales`
--

-- --------------------------------------------------------

--
-- Table structure for table `customer`
--

CREATE TABLE `customer` (
  `CUSTOMER_ID` int(11) NOT NULL,
  `FIRST_NAME` varchar(30) NOT NULL,
  `LAST_NAME` varchar(30) NOT NULL,
  `PHONE` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customer`
--

INSERT INTO `customer` (`CUSTOMER_ID`, `FIRST_NAME`, `LAST_NAME`, `PHONE`) VALUES
(1, 'Esther', 'Chanda', '0954321098'),
(2, 'Jasiel', 'Mbewe', '0962345678'),
(3, 'Michael', 'Tembo', '0971234567');

-- --------------------------------------------------------

--
-- Table structure for table `inventory`
--

CREATE TABLE `inventory` (
  `PRODUCT_ID` int(11) NOT NULL,
  `QUANTITY` int(11) NOT NULL,
  `LAST_RESTOCKED` date NOT NULL,
  `MIN_STOCK_LEVEL` int(11) NOT NULL DEFAULT 5
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `inventory`
--

INSERT INTO `inventory` (`PRODUCT_ID`, `QUANTITY`, `LAST_RESTOCKED`, `MIN_STOCK_LEVEL`) VALUES
(6, 20, '0000-00-00', 5);

--
-- Triggers `inventory`
--
DELIMITER $$
CREATE TRIGGER `prevent_negative_inventory` BEFORE UPDATE ON `inventory` FOR EACH ROW SET NEW.QUANTITY = GREATEST(0, NEW.QUANTITY)
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `product`
--

CREATE TABLE `product` (
  `PRODUCT_ID` int(11) NOT NULL,
  `PRODUCT_NAME` varchar(50) NOT NULL,
  `PRICE` decimal(10,2) NOT NULL,
  `SUPPLIER_ID` int(11) NOT NULL,
  `COST_PRICE` decimal(10,2) NOT NULL,
  `REORDER_LEVEL` int(11) NOT NULL DEFAULT 10
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product`
--

INSERT INTO `product` (`PRODUCT_ID`, `PRODUCT_NAME`, `PRICE`, `SUPPLIER_ID`, `COST_PRICE`, `REORDER_LEVEL`) VALUES
(1, 'pork', 12.00, 1, 145.00, 20),
(2, 'Freshpikt Baked Beans 410g', 25.00, 2, 18.00, 23),
(3, 'Parmalat Milk 500ml', 12.50, 3, 9.00, 14),
(4, 'beef', 12.00, 1, 120.00, 20),
(6, 'eggs', 12.00, 1, 123.00, 10);

-- --------------------------------------------------------

--
-- Table structure for table `sales`
--

CREATE TABLE `sales` (
  `SALE_ID` int(11) NOT NULL,
  `STAFF_NO` int(11) NOT NULL,
  `CUSTOMER_ID` int(11) NOT NULL,
  `SALE_DATE` int(11) NOT NULL,
  `TOTAL_PRICE` decimal(10,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sale_items`
--

CREATE TABLE `sale_items` (
  `ITEM_ID` int(11) NOT NULL,
  `SALE_ID` int(11) NOT NULL,
  `PRODUCT_ID` int(11) NOT NULL,
  `QUANTITY` int(11) NOT NULL,
  `PRICE` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Triggers `sale_items`
--
DELIMITER $$
CREATE TRIGGER `adjust_inventory_after_update` AFTER UPDATE ON `sale_items` FOR EACH ROW UPDATE inventory
SET QUANTITY = QUANTITY + OLD.QUANTITY - NEW.QUANTITY
WHERE PRODUCT_ID = NEW.PRODUCT_ID AND OLD.PRODUCT_ID = NEW.PRODUCT_ID
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `reduce_inventory_after_insert` AFTER INSERT ON `sale_items` FOR EACH ROW UPDATE inventory
SET QUANTITY = QUANTITY - NEW.QUANTITY
WHERE PRODUCT_ID = NEW.PRODUCT_ID
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `restore_inventory_after_delete` AFTER DELETE ON `sale_items` FOR EACH ROW UPDATE inventory
SET QUANTITY = QUANTITY + OLD.QUANTITY
WHERE PRODUCT_ID = OLD.PRODUCT_ID
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `update_sale_total_after_delete` AFTER DELETE ON `sale_items` FOR EACH ROW UPDATE sales
SET TOTAL_PRICE = (
    SELECT IFNULL(SUM(QUANTITY * PRICE), 0)
    FROM sale_items
    WHERE SALE_ID = OLD.SALE_ID
)
WHERE SALE_ID = OLD.SALE_ID
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `update_sale_total_after_insert` AFTER INSERT ON `sale_items` FOR EACH ROW UPDATE sales
SET TOTAL_PRICE = (
    SELECT IFNULL(SUM(QUANTITY * PRICE), 0)
    FROM sale_items
    WHERE SALE_ID = NEW.SALE_ID
)
WHERE SALE_ID = NEW.SALE_ID
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `update_sale_total_after_update` AFTER UPDATE ON `sale_items` FOR EACH ROW UPDATE sales
SET TOTAL_PRICE = (
    SELECT IFNULL(SUM(QUANTITY * PRICE), 0)
    FROM sale_items
    WHERE SALE_ID = NEW.SALE_ID
)
WHERE SALE_ID = NEW.SALE_ID
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `staff`
--

CREATE TABLE `staff` (
  `STAFF_NO` int(20) NOT NULL,
  `STAFF_ID` varchar(10) NOT NULL,
  `FIRST_NAME` varchar(20) NOT NULL,
  `LAST_NAME` varchar(20) NOT NULL,
  `PHONE` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `staff`
--

INSERT INTO `staff` (`STAFF_NO`, `STAFF_ID`, `FIRST_NAME`, `LAST_NAME`, `PHONE`) VALUES
(2, 'EMJSM', 'Ohana', 'Edward', '0770119740'),
(5, 'XXM', 'Ohana', 'jasiel', '0770119741');

-- --------------------------------------------------------

--
-- Table structure for table `supplier`
--

CREATE TABLE `supplier` (
  `SUPPLIER_ID` int(11) NOT NULL,
  `SUPPLIER_NAME` varchar(100) NOT NULL,
  `PHONE` varchar(15) NOT NULL,
  `EMAIL` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `supplier`
--

INSERT INTO `supplier` (`SUPPLIER_ID`, `SUPPLIER_NAME`, `PHONE`, `EMAIL`) VALUES
(1, 'Zambeef Products PLC', '0211234567', 'orders@zambeef.co.zm'),
(2, 'Freshpikt Ltd', '0211234568', 'supply@freshpikt.co.zm'),
(3, 'Parmalat Zambia', '0211234569', 'sales@parmalat.co.zm');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `customer`
--
ALTER TABLE `customer`
  ADD PRIMARY KEY (`CUSTOMER_ID`),
  ADD UNIQUE KEY `PHONE` (`PHONE`);

--
-- Indexes for table `inventory`
--
ALTER TABLE `inventory`
  ADD KEY `PRODUCT_ID` (`PRODUCT_ID`);

--
-- Indexes for table `product`
--
ALTER TABLE `product`
  ADD PRIMARY KEY (`PRODUCT_ID`),
  ADD UNIQUE KEY `PRODUCT_NAME` (`PRODUCT_NAME`),
  ADD KEY `supplier_id` (`SUPPLIER_ID`);

--
-- Indexes for table `sales`
--
ALTER TABLE `sales`
  ADD PRIMARY KEY (`SALE_ID`),
  ADD KEY `staff_no_fk` (`STAFF_NO`),
  ADD KEY `CUSTOMER_ID` (`CUSTOMER_ID`);

--
-- Indexes for table `sale_items`
--
ALTER TABLE `sale_items`
  ADD PRIMARY KEY (`ITEM_ID`),
  ADD KEY `SALE_ID` (`SALE_ID`),
  ADD KEY `PRODUCT_ID` (`PRODUCT_ID`);

--
-- Indexes for table `staff`
--
ALTER TABLE `staff`
  ADD PRIMARY KEY (`STAFF_NO`),
  ADD UNIQUE KEY `STAFF_ID` (`STAFF_ID`);

--
-- Indexes for table `supplier`
--
ALTER TABLE `supplier`
  ADD PRIMARY KEY (`SUPPLIER_ID`),
  ADD UNIQUE KEY `SUPPLIER_NAME` (`SUPPLIER_NAME`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `sale_items`
--
ALTER TABLE `sale_items`
  MODIFY `ITEM_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `inventory`
--
ALTER TABLE `inventory`
  ADD CONSTRAINT `inventory_ibfk_1` FOREIGN KEY (`PRODUCT_ID`) REFERENCES `product` (`PRODUCT_ID`);

--
-- Constraints for table `product`
--
ALTER TABLE `product`
  ADD CONSTRAINT `supplier_id` FOREIGN KEY (`SUPPLIER_ID`) REFERENCES `supplier` (`SUPPLIER_ID`);

--
-- Constraints for table `sales`
--
ALTER TABLE `sales`
  ADD CONSTRAINT `sales_ibfk_1` FOREIGN KEY (`CUSTOMER_ID`) REFERENCES `customer` (`CUSTOMER_ID`),
  ADD CONSTRAINT `staff_no_fk` FOREIGN KEY (`STAFF_NO`) REFERENCES `staff` (`STAFF_NO`);

--
-- Constraints for table `sale_items`
--
ALTER TABLE `sale_items`
  ADD CONSTRAINT `sale_items_ibfk_1` FOREIGN KEY (`SALE_ID`) REFERENCES `sales` (`SALE_ID`),
  ADD CONSTRAINT `sale_items_ibfk_2` FOREIGN KEY (`PRODUCT_ID`) REFERENCES `product` (`PRODUCT_ID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

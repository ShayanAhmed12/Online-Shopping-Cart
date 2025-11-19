-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 19, 2022 at 10:55 PM
-- Server version: 10.4.25-MariaDB
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `shayaneprojectshoppingcartdb`
--

-- --------------------------------------------------------

--
-- Table structure for table `carts`
--

CREATE TABLE `carts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `prod_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `prod_qty` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category_status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `category_name`, `category_status`, `created_at`, `updated_at`) VALUES
(1, 'Gift Articles', 'Active', '2022-12-19 15:47:59', '2022-12-19 15:47:59'),
(2, 'Dolls', 'Inactive', '2022-12-19 15:48:04', '2022-12-19 15:49:03'),
(3, 'Files', 'Active', '2022-12-19 15:48:13', '2022-12-19 15:48:13'),
(4, 'Greeting Cards', 'Active', '2022-12-19 15:48:23', '2022-12-19 15:48:23'),
(5, 'Hand Bags', 'Active', '2022-12-19 15:48:29', '2022-12-19 15:48:29'),
(6, 'Wallets', 'Active', '2022-12-19 15:48:33', '2022-12-19 15:48:33'),
(7, 'Beauty Products', 'Active', '2022-12-19 15:48:42', '2022-12-19 15:48:42');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(12, '2014_10_12_000000_create_users_table', 1),
(13, '2014_10_12_100000_create_password_resets_table', 1),
(14, '2019_08_19_000000_create_failed_jobs_table', 1),
(15, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(16, '2022_11_27_211555_products', 1),
(17, '2022_11_27_212748_create_categories_table', 1),
(18, '2022_12_08_153759_cart', 1),
(19, '2022_12_15_124438_add_role_to_users_table', 1),
(20, '2022_12_16_150115_orders', 1),
(21, '2022_12_16_150935_order_items', 1),
(22, '2022_12_17_184119_create_payments_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_user` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `order_status` int(11) NOT NULL DEFAULT 1,
  `order_price` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `order_first_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `order_last_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `order_address_1` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `order_address_2` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `order_city` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `order_state` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `order_zipcode` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `order_email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `order_phone` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `order_payment` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `orderid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `product_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `product_qty` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `payment_orderid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payment_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payment_cc_num` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_cc_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_cc_expdate` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_cc_cvv` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `p_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `stock` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `p_desc_short` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `p_desc_long` varchar(2000) COLLATE utf8mb4_unicode_ci NOT NULL,
  `p_price_regular` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `p_price_sale` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cat_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `p_name`, `stock`, `p_desc_short`, `p_desc_long`, `p_price_regular`, `p_price_sale`, `cat_id`, `image`, `created_at`, `updated_at`) VALUES
(1000003, 'Special Box for Women', '26', 'Get special gift box for your women. This box includes bracelet, necklace, teddy bear keychain, perfume, nail polish and watch.  Gift it to your women, lady, wife, girlfriend, sister, mother, daughter and best friend.', 'Special Box for Women Online Gift in Pakistan\r\nWe provide premium quality gift products.\r\nFine quality customization guaranteed.\r\nCreative Packaging options available.\r\nCan be ordered in bulk quantity for promotions and events as a corporate gift.\r\nDelivery all over Pakistan within 4 to 6 workings days. It’s our responsibility to get your product delivered safely.\r\nYou will receive an order confirmation call once you place the order.\r\nFor more gift ideas check our gift guide for you.', '3499', NULL, '1', '1671484143.jpg', '2022-12-19 16:09:03', '2022-12-19 16:09:03'),
(1000004, 'Hexagon Picture Explosion Box', '31', 'This is the ideal gift for your loved one on an anniversary, birthday, or Valentine’s Day. This customized explosion box has 24 pictures of your choice.', 'Hexagon Picture Explosion Box Card Online for Sale\r\nAre you looking for handmade gift or card ideas for your loved ones? The Elegance presents best quality handmade DIY 3D Explosion box with colors and theme of your choice. Be it Birthday, Anniversary or Valentine, we will provide you amazing Hexagon Explosion Box make it mine.\r\n\r\nHexagon Explosion box with layers can be made of any desired theme.\r\nSelect your favorite color combination for the explosion box.\r\nShare picture or video of any explosion you liked online and we will make exactly same DIY box gift.\r\nSend 20 pictures along with names, quotes or messages you want on box.\r\nGenuine Quality\r\nExtra charges will be applied for extra gift packaging or wrapping on request.\r\nCan be ordered in bulk quantity for promotions and events.\r\nYou will receive order confirmation call once you place the order.`````````````````````````', '3499', '3399', '1', '1671484257.jpg', '2022-12-19 16:10:57', '2022-12-19 16:10:57'),
(1000005, 'Best Man Gift Box', '21', 'This basket box includes Perfume, Name Wallet, Watch, Cufflink box, 2 KitKat and Teddy Bear Keychain  Cow Leather Wallet Cufflink design may vary as per availability Free Gift Card Box Packaging Included', 'Best Man Gift Box Online Shopping in Pakistan\r\nWe provide premium quality gift products.\r\nFine quality customization guaranteed.\r\nCreative Packaging options available.\r\nCan be ordered in bulk quantity for promotions and events as a corporate gift.\r\nYou will receive an order confirmation call once you place the order.\r\nFor more gift ideas check our gift guide for you.', '4499', '3999', '1', '1671484363.jpg', '2022-12-19 16:12:43', '2022-12-19 16:12:43'),
(1000006, 'Elite Gift Box for Men', '75', 'Surprise your loved ones with this amazing gift box that includes all the good quality essentials for a man. The items are neatly packed inside a box. Best Quality Formal Shirt A graceful Tie A Elegant Wristwatch Yatch Men Perfume.', 'Quality of gifts and products is guaranteed\r\nSend Eid Gifts to all over Pakistan.\r\nGet Free Gift Card.\r\nYou will receive order confirmation call once you place the order.\r\nFor Help, visit our FAQ Page.\r\nCheck our policies, on Policy Page.\r\nFor available payment options, visit our Payment Methods Page.', '3599', NULL, '1', '1671484458.jpg', '2022-12-19 16:14:18', '2022-12-19 16:14:18'),
(1000007, 'Deal for Tech Savvy', '16', 'This Deal for Tech Savvy for men is the summarized collection of all the things which will help him while he is on the journey of fulfilling his dreams. This gift package contains genuine cow leather wallet, genuine leather keychain, genuine leather belt,', 'Deal for Tech Savvy Dad | Fathers Day Gifts from Daughter | Good Fathers Day Gifts\r\nIs your dad tech savvy? The Elegance has got good fathers day gifts for tech savvy families. On Father’s Day 2021, present your dad with cool devices and gadgets that he finds useful. Good Father’s Day gifts are those which are not only good looking but also usable. Hence, dear daughters, present this tech package as fathers day gifts from daughter!\r\n\r\nDeal of Power bank, Card Holder, Pen, Keychain\r\nGenuine Quality.\r\nSend Father’s Day gifts to Pakistan.\r\nTech Gifts can be ordered in bulk as a giveaway to clients, customers, students, employees and guest as a corporate gift.\r\nYou will receive order confirmation call once you place the order.', '4999', '4699', '1', '1671484558.jpg', '2022-12-19 16:15:58', '2022-12-19 16:15:58'),
(1000008, 'Smart Watch Mi Band 5', '4', 'Get your smart man this smartwatch to make his life a little easy. This is the ideal gift for any man so that he can keep a track of his physical activities as well.  Smartwatch Mi band 5. High-Quality Products Guaranteed. Comes with a Free Gift Card.', 'Quality of gifts and products is guaranteed\r\nSend Father’s Day Gifts to all over Pakistan.\r\nGet Free Gift Card.\r\nYou will receive order confirmation call once you place the order.\r\nFor Help, visit our FAQ Page.\r\nCheck our policies, on Policy Page.\r\nFor available payment options, visit our Payment Methods Page.', '6499', NULL, '1', '1671484638.jpg', '2022-12-19 16:17:18', '2022-12-19 16:17:18'),
(1000009, 'Sooez Cute Folders, 5 Pocket Folder with Labels, Letter Size Expanding File Folder Organizer', '162', 'Sooez Cute Folders, 5 Pocket Folder with Labels, Letter Size Expanding File Folder Organizer, Portable Accordion File Folder for Documents, Aesthetic Paper Organizer Folder for School Office', 'Sooez Cute Folders, 5 Pocket Folder with Labels, Letter Size Expanding File Folder Organizer, Portable Accordion File Folder for Documents, Aesthetic Paper Organizer Folder for School Office', '3538', NULL, '3', '1671484860.jpg', '2022-12-19 16:21:00', '2022-12-19 16:21:00'),
(1000010, 'Forvencer Expanding File Folder', '22', 'Forvencer Expanding File Folder, Cute Folder for Important Documents 5 Pocket Folder Organizer with Labels Accordion Folder Letter Size Paper Organizer Folder Portable Aesthetic Folders for School', 'Forvencer Expanding File Folder, Cute Folder for Important Documents 5 Pocket Folder Organizer with Labels Accordion Folder Letter Size Paper Organizer Folder Portable Aesthetic Folders for School', '3199', '3099', '3', '1671484908.jpg', '2022-12-19 16:21:48', '2022-12-19 16:21:48'),
(1000011, 'Sooez 24 Pockets Expanding File Folder with Blank Labels', '46', 'Sooez 24 Pockets Expanding File Folder with Blank Labels, According File Organizer with Expandable Cover, Desktop Accordion Folders Letter A4 Paper Document Storage Organizer, Black', 'Sooez 24 Pockets Expanding File Folder with Blank Labels, According File Organizer with Expandable Cover, Desktop Accordion Folders Letter A4 Paper Document Storage Organizer, Black', '5999', NULL, '3', '1671484974.jpg', '2022-12-19 16:22:54', '2022-12-19 16:22:54'),
(1000012, '12 Pack Plastic Envelopes Poly Envelopes', '32', '12 Pack Plastic Envelopes Poly Envelopes, LEOBRO A4 Clear File Bags Document Folders Document Organizers with Snap Button for Document Stationery Tools Organization, in 6 Assorted Colors', '12 Pack Plastic Envelopes Poly Envelopes, LEOBRO A4 Clear File Bags Document Folders Document Organizers with Snap Button for Document Stationery Tools Organization, in 6 Assorted Colors', '5399', NULL, '3', '1671485006.jpg', '2022-12-19 16:23:26', '2022-12-19 16:23:26'),
(1000013, 'Amazon Basics Expanding Organizer File Folder', '23', 'Amazon Basics Expanding Organizer File Folder, Letter Size - Black', 'Amazon Basics Expanding Organizer File Folder, Letter Size - Black', '5399', NULL, '3', '1671485046.jpg', '2022-12-19 16:24:06', '2022-12-19 16:24:06'),
(1000014, 'Pendaflex File Folders, Letter Size', '12', 'Pendaflex File Folders, Letter Size, 8-1/2\" x 11\", Classic Manila, 1/3-Cut Tabs in Left, Right, Center Positions, 100 Per Box (65213)', 'Pendaflex File Folders, Letter Size, 8-1/2\" x 11\", Classic Manila, 1/3-Cut Tabs in Left, Right, Center Positions, 100 Per Box (65213)', '7199', NULL, '3', '1671485072.jpg', '2022-12-19 16:24:32', '2022-12-19 16:24:32'),
(1000015, 'Brown Eid Greeting Card', '26', 'These Greeting Cards are just the BEST to give to your loved Ones.  Size A5 -Dimensions (W x H): 6.5 x 8 Inches Made on thick Card (290 gsm) Digitally printed with high resolution printing (Image uploaded is of low quality for fast browsing)', 'Key Features:\r\nPerfect item for gift to someone who is valuable for you\r\nSize A5 -Dimensions (W x H): 6.5 x 8 Inches\r\nMade on thick Card (290 gsm)\r\nDigitally printed with high resolution printing\r\n(Image uploaded is of low quality for fast browsing)\r\nCoated all four sides to prevent printing\r\nPlain Inner sides for you to write any text or add any image\r\nPerfectly creased that enhances the finish of card\r\nComes with an envelope', '250', NULL, '4', '1671485380.jpg', '2022-12-19 16:29:40', '2022-12-19 16:29:40'),
(1000016, 'Begum Greeting Card', '12', 'These Greeting Cards are just the BEST to give to your loved Ones.  Size A5 -Dimensions (W x H): 6.5 x 8 Inches Made on thick Card (290 gsm) Digitally printed with high resolution printing (Image uploaded is of low quality for fast browsing)', 'Perfect item for gift to someone who is valuable for you\r\nSize A5 -Dimensions (W x H): 6.5 x 8 Inches\r\nMade on thick Card (290 gsm)\r\nDigitally printed with high resolution printing\r\n(Image uploaded is of low quality for fast browsing)\r\nCoated all four sides to prevent printing\r\nPlain Inner sides for you to write any text or add any image\r\nPerfectly creased that enhances the finish of card\r\nComes with an envelope', '300', NULL, '4', '1671485434.jpg', '2022-12-19 16:30:34', '2022-12-19 16:30:34'),
(1000017, 'Tum Jo Aey Greeting Card', '12', 'Express your sentiments to your loved ones by sending this lovely greeting card.  Product Description:  Size – Width 5.5 inches x Height 8 inches Made on thick Card (290 gsm)', 'Key Features:\r\n\r\nPerfect item for gift to someone who is valuable for you\r\nSize A5 -Dimensions (W x H): 6.5 x 8 Inches\r\nMade on thick Card (290 gsm)\r\nDigitally printed with high resolution printing\r\n(Image uploaded is of low quality for fast browsing)\r\nCoated all four sides to prevent printing\r\nPlain Inner sides for you to write any text or add any image\r\nPerfectly creased that enhances the finish of card\r\nComes with an envelope', '200', NULL, '4', '1671485465.jpg', '2022-12-19 16:31:05', '2022-12-19 16:31:05'),
(1000018, 'The Best Dad Greeting Card', '36', 'Size A5 -Dimensions (W x H): 6.5 x 8 Inches Made on thick Card (290 gsm) Digital printed with fine quality', '“A father is someone you look up to, no matter how tall you grow”\r\n Key Features\r\nSize A5 -Dimensions (W x H): 6.5 x 8 Inches\r\nMade on thick Card (290 gsm)\r\nDigital printed with fine quality\r\nCoated all four sides to prevent printing\r\nPerfectly creased that enhances the finish of card\r\nPerfect item for gift to someone who is valuable for you', '200', NULL, '4', '1671485495.jpg', '2022-12-19 16:31:35', '2022-12-19 16:31:35'),
(1000019, 'Happy Father’s Day Greeting Card', '56', 'Size A5 -Dimensions (W x H): 6.5 x 8 Inches Made on thick Card (290 gsm) Digital printed with fine quality', '“A father is someone you look up to, no matter how tall you grow”\r\n Key Features\r\nSize A5 -Dimensions (W x H): 6.5 x 8 Inches\r\nMade on thick Card (290 gsm)\r\nDigital printed with fine quality\r\nCoated all four sides to prevent printing\r\nPerfectly creased that enhances the finish of card\r\nPerfect item for gift to someone who is valuable for you', '200', NULL, '4', '1671485529.jpg', '2022-12-19 16:32:09', '2022-12-19 16:49:43'),
(1000020, 'Love You Mom Customized Greeting Card', '67', 'Size A5 -Dimensions (W x H): 6.5 x 8 Inches Made on thick Card (290 gsm) Digital printed with fine quality', 'A mother is a person who seeing there are only four pieces of pie for five people, promptly announces she never did care for pie.\r\n\r\n— TENNEVA JORDAN\r\n\r\n Key Features\r\nSize A5 -Dimensions (W x H): 6.5 x 8 Inches\r\nMade on thick Card (290 gsm)\r\nDigital printed with fine quality\r\nCoated all four sides to prevent printing\r\nPerfectly creased that enhances the finish of card\r\nPerfect item for gift to someone who is valuable for you', '200', NULL, '4', '1671485568.jpg', '2022-12-19 16:32:48', '2022-12-19 16:32:48'),
(1000021, 'Ainvoer Black Hand & Shoulder Bag With Scarf Tassel', '12', 'Three Compartments 1 Outer Zipper Pocket Inner Zipper Pockets Total 5 Inner Pockets Adjustable & Detachable Shoulder Strap', 'Three Compartments\r\n1 Outer Zipper Pocket\r\nInner Zipper Pockets\r\nTotal 5 Inner Pockets\r\nAdjustable & Detachable Shoulder Strap\r\nSize (Length x Height)\r\n12.2 x 8.1 inch\r\nFabric/Material\r\nFaux Leather\r\n\r\nColor\r\nBlack, Light Pink, Off White\r\n\r\nShape\r\nShoulder Bag', '3399', '2999', '5', '1671485681.jpg', '2022-12-19 16:34:41', '2022-12-19 16:34:41'),
(1000022, 'Luxury Glossy Patent Leather 3 Piece Burgundy Ladies Bag Set', '5', 'Closure Type: Zipper 2 Inner Pockets Glossy Shining Look Adjustable and Detachable Shoulder Strap', 'Closure Type: Zipper\r\n2 Inner Pockets\r\nGlossy Shining Look\r\nAdjustable and Detachable Shoulder Strap\r\nSize (Length x Height)\r\n12.5 x 11 inch\r\nFabric/Material\r\nFaux Leather\r\n\r\nColor\r\nBurgundy\r\n\r\nShape\r\nHandbag, Tote', '5799', '5099', '5', '1671485742.jpg', '2022-12-19 16:35:42', '2022-12-19 16:35:42'),
(1000023, 'Embroidered PU Black & White Ladies HandBag', '13', 'Contrast Color Embroidery Available in Black & White Colors Fancy Handle 1 Inner Zipper Pockets Detachable Shoulder Strap', 'Contrast Color Embroidery\r\nAvailable in Black & White Colors\r\nFancy Handle\r\n1 Inner Zipper Pockets\r\nDetachable Shoulder Strap\r\nSize (Length x Height)\r\n8.7 x 7.9 inch\r\nFabric/Material\r\nFaux Leather\r\n\r\nColor\r\nBlack, White\r\n\r\nShape\r\nHandbag', '3499', '3099', '5', '1671485783.jpg', '2022-12-19 16:36:23', '2022-12-19 16:36:23'),
(1000024, 'Diamond Lattice Design PU Leather Fancy Hand Bag', '17', 'Closure Type: Zipper Diamond Lattice Design Gold Color Thread Coating Stylish Tassel Multiple Inner Compartments Detachable Shoulder Strap', 'Closure Type: Zipper\r\nDiamond Lattice Design\r\nGold Color Thread Coating\r\nStylish Tassel\r\nMultiple Inner Compartments\r\nDetachable Shoulder Strap\r\nSize (Length x Height)\r\n11.4 x 8.2 inch\r\nFabric/Material\r\nFaux Leather\r\n\r\nColor\r\nBlack\r\n\r\nShape\r\nHandbag', '2999', '2799', '5', '1671485824.jpg', '2022-12-19 16:37:04', '2022-12-19 16:37:04'),
(1000025, 'Palatial Inter Locked Texture PU Leather Handbag', '0', 'Closure Type: Zipper Multiple inner compartments Magnetic Lock in inner compartments Triangular Inter locked design Detachable Shoulder Strap', 'Closure Type: Zipper\r\nMultiple inner compartments\r\nMagnetic Lock in inner compartments\r\nTriangular Inter locked design\r\nDetachable Shoulder Strap\r\nSize (Length x Height)\r\n10 x 8 inch\r\nFabric/Material\r\nFaux Leather\r\n\r\nColor\r\nBlack, Burgundy\r\n\r\nShape\r\nHandbag', '3099', '2899', '5', '1671485870.jpg', '2022-12-19 16:37:50', '2022-12-19 16:37:50'),
(1000026, 'Elegant Boston Ladies Indigo Premium Quality PU Leather Tote Bag', '19', 'Closure Type: Zipper High Quality Material 1 Outer Zipper Pocket 2 Inner Zipper Pockets Adjustable & Detachable Shoulder Strap', 'Closure Type: Zipper\r\nHigh Quality Material\r\n1 Outer Zipper Pocket\r\n2 Inner Zipper Pockets\r\nAdjustable & Detachable Shoulder Strap\r\nSize (Length x Height)\r\n12 x 9 inch\r\nFabric/Material\r\nFaux Leather\r\n\r\nColor\r\nIndigo\r\n\r\nShape', '3299', NULL, '5', '1671485907.jpg', '2022-12-19 16:38:27', '2022-12-19 16:38:27'),
(1000027, 'Coach C0082 Medium Corner Zip Wallet In Signature Canvas', '14', 'This Medium Corner Zip Wallet In Signature Canvas comes with a snap closure and seven credit card slots along with a full-length bill compartments and Zip Coin Pockets.', 'Brand	\r\nCoach\r\n\r\nColor	\r\nGold/Khaki\r\n\r\nDimensions	\r\n5\" (L) x 3 1/2\" (H) x 1/2\" (W)\r\n\r\nMaterial	\r\nSignature coated canvas and smooth leather', '3150', NULL, '6', '1671486123.jpg', '2022-12-19 16:42:03', '2022-12-19 16:42:03'),
(1000028, 'Michael Kors 36F1LCOF6B Signature Cooper 3 In 1 Wallet With Stripes', '12', 'Settle up in style with our Cooper 3 in 1 Striped wallet. Crafted on Signature Coated Canvas, it boasts multiple card slots and a passcase for added organization.', 'Brand	\r\nMichael Kors\r\n\r\nColor	\r\nBrown / Multi\r\n\r\nDimensions	\r\n11cm (W) x 9.5cm (H) x 2cm (D)\r\n\r\nMaterial	\r\nSignature coated canvas', '3269', NULL, '6', '1671486188.jpg', '2022-12-19 16:43:08', '2022-12-19 16:43:08'),
(1000029, 'Michael Kors 35F8GTVW9B Jet Set Travel Large Flat Multifunction Wristlet Wallet', '10', 'This MIchael Kors wallet consists of a Gold-tone hardware with Zip around Closure and a Detachable wrist strap along with One ID Window, One Bill Compartments, and Seven Card Slots.', 'Brand	\r\nMichael Kors\r\n\r\nColor	\r\nBrown\r\n\r\nDimensions	\r\n17.5cm W x 10cm H x 3cm D\r\n\r\nMaterial	\r\nLogo-print canvas', '3459', NULL, '6', '1671486222.jpg', '2022-12-19 16:43:42', '2022-12-19 16:43:42'),
(1000030, 'Michael Kors 35F8GTVW0L Jet Set Travel Large Double Zip Wristlet Wallet', '12', 'This multifunction Wallet from the MICHAEL Michael Kors range is beautifully crafted from saffiano leather with their signature continental zip around finish and logo front. The detachable wrist strap means this accessory is easy to carry with enough room', 'This multifunction Wallet from the MICHAEL Michael Kors range is beautifully crafted from saffiano leather with their signature continental zip around finish and logo front. The detachable wrist strap means this accessory is easy to carry with enough room for your phone, cards, notes and coins. \r\n\r\nBrand	\r\nMichael Kors\r\n\r\nColor	\r\nMerlot\r\n\r\nDimensions	\r\nH9.5cm x W16.5 x D2.5 cm\r\n\r\nMaterial	\r\nLeather', '3460', NULL, '6', '1671486252.jpg', '2022-12-19 16:44:12', '2022-12-19 16:44:12'),
(1000031, 'Michael Kors 35F8GTVF3B Signature Large Trifold Jet Set Travel Wallet In Brown Acorn', '5', 'This MIchael Kors wallet consists of a Trifold Design with Snap Closure and Back Zip Pocket along with One ID Window, Four Bill Compartments, and Seventeen Card Slots.', 'This MIchael Kors wallet consists of a Trifold Design with Snap Closure and Back Zip Pocket along with One ID Window, Four Bill Compartments, and Seventeen Card Slots.', '3940', NULL, '6', '1671486314.jpg', '2022-12-19 16:45:14', '2022-12-19 16:45:14'),
(1000032, 'Jade Organic Rose Water', '34', 'Jade Organic Rose Water They can also help cuts, burns, and even scars heal faster.', 'Jade Organic Rose Water\r\nRose water has antiseptic and antibacterial properties that can help wounds heal faster. These properties can help clean and fight off infection of cuts and burns.', '299', NULL, '7', '1671486426.png', '2022-12-19 16:47:06', '2022-12-19 16:47:06'),
(1000033, 'MAC Prep + Prime Fix + Primer Setting Spray - Pinklite 3.4 FL. OZ.LIQ/100ML - 773602506675', '12', 'MAC Prep + Prime Fix + Primer Setting Spray - Pinklite 3.4 FL. OZ.LIQ/100ML - 773602506675  A lightweight mist of water packed with vitamins and minerals, infused with a blend of green tea, chamomile and cucumber to gently soothe and refresh the skin.', 'MAC Prep + Prime Fix + Primer Setting Spray - Pinklite 3.4 FL. OZ.LIQ/100ML - 773602506675\r\n\r\nA lightweight mist of water packed with vitamins and minerals, infused with a blend of green tea, chamomile and cucumber to gently soothe and refresh the skin. Gives an instant boost of hydration while delivering a soft sheen to refresh and finish makeup. This holy grail of hydrating mists can be used with other products in near-endless ways – improve the wear of makeup, or moisturize and soothe tired skin. A delicious twist in a permanent romantic rose scent, calming lavender scent, or creamy coconut scent. Packaging may vary.', '5600', NULL, '7', '1671486483.jpg', '2022-12-19 16:48:03', '2022-12-19 16:48:03'),
(1000034, 'The Ordinary High Coverage Concealer - 1.0P Very Fair - 8ml', '9', 'A high-spreadability suspension system that offers very high coverage with a real skin finish', 'A high-spreadability suspension system that offers very high coverage with a real skin finish. Packaged with a thin nozzle applicator for precise and easy application, this formula allows high pigments to look natural on the skin, and resists collecting in fine lines.\r\n\r\nAvailable across a 36 shade range. The shades are divided into four categories: 1 for lighter tones, 2 for medium tones, 3 for dark/deep tones, and 4 for deeper tones.', '2000', NULL, '7', '1671486524.jpg', '2022-12-19 16:48:44', '2022-12-19 16:48:44'),
(1000035, 'Jade Sunscreen Helio Pro', '17', 'Jade Sunscreen Helio Pro Your Summer Essentials To Always Make Your Skin Look Perfect & Protected.', 'Jade Sunscreen Helio Pro\r\n1. Mattifying 2. Non- greasy and oil free sunscreen. 3. Vanishing 4. Waterproof 5. Sunblock with powerful protection of UVA / UVB with SPF 50 sun protection.', '645', NULL, '7', '1671486565.png', '2022-12-19 16:49:25', '2022-12-19 16:49:25'),
(1000036, 'Barbie Secret Agent Spy Squad Motorcycle', '2', 'Roll into action with the Barbie Spy Squad motorcycle and help save the day! In the action-adventure film, Barbie and her friends, Teresa and Renee, are world-class gymnasts recruited to be a secret agents This play set includes a fabulous motorcycle with', 'Roll into action with the Barbie Spy Squad motorcycle and help save the day!\r\nIn the action-adventure film, Barbie and her friends, Teresa and Renee, are world-class gymnasts recruited to be a secret agents\r\nThis play set includes a fabulous motorcycle with detachable sidecar and techbot pet to capture the spy gadget and sidekick fun!', '6000', '5600', '2', '1671486796.jpg', '2022-12-19 16:53:16', '2022-12-19 16:53:16'),
(1000037, 'Barbie Disney Elsa Princess With Friend', '6', 'Barbie doll is ready for anything in a versatile pink dress that\'s right on trend with a signature heart print in more shades of pink', 'Barbie doll is ready for anything in a versatile pink dress that\'s right on trend with a signature heart print in more shades of pink\r\n​White platform sneakers make a cool statement.\r\n​Her blonde hair is styled straight for a modern look.\r\n​Young fashionistas ages 3 to 7 years old will love the bright colours and trendy style.\r\n​Kids can tell all kinds of stories because when a girl plays with Barbie, she imagines everything she can become', '7750', '6500', '2', '1671486860.jpg', '2022-12-19 16:54:20', '2022-12-19 16:54:45');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `role` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `role`) VALUES
(1, 'admin', 'admin@admin.com', NULL, '$2y$10$DxPrcjaRD1DWxkckwRD9q.wo2BcZq7Jj9plVbiOlvIy5c0.hIQohe', NULL, '2022-12-19 15:26:19', '2022-12-19 15:26:19', 2),
(2, 'employee', 'employee@employee.com', NULL, '$2y$10$mSy.k6upAfDZJaVmhZldreYJ3w.w8wZjy8rs5Qr7uV3qE799UpQe.', NULL, '2022-12-19 15:26:58', '2022-12-18 19:00:00', 1),
(3, 'user', 'user@user.com', NULL, '$2y$10$8Sy65TBKMXpSYL1s8fQSDOWDFTtI329ScL7wgzkFr6qvks6LrEfsC', NULL, '2022-12-19 15:27:43', '2022-12-19 15:27:43', 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `carts`
--
ALTER TABLE `carts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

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
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `carts`
--
ALTER TABLE `carts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10000001;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1000038;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

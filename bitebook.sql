-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 06, 2025 at 03:19 PM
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
-- Database: `bitebook`
--

-- --------------------------------------------------------

--
-- Table structure for table `recipes`
--

CREATE TABLE `recipes` (
  `recipe_id` int(4) NOT NULL,
  `user_name` varchar(100) NOT NULL,
  `recipe_title` varchar(150) NOT NULL,
  `cook_time` int(3) NOT NULL,
  `prepration_time` int(3) NOT NULL,
  `servings` int(2) NOT NULL,
  `description` text NOT NULL,
  `ingredients` text NOT NULL,
  `prepration_steps` text NOT NULL,
  `difficulty` varchar(50) NOT NULL,
  `category` varchar(50) NOT NULL,
  `recipe_image` mediumblob NOT NULL,
  `DOE` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `recipes`
--

INSERT INTO `recipes` (`recipe_id`, `user_name`, `recipe_title`, `cook_time`, `prepration_time`, `servings`, `description`, `ingredients`, `prepration_steps`, `difficulty`, `category`, `recipe_image`, `DOE`) VALUES
(9, 'Gorden Ramsy', 'Gulab Jamun', 20, 30, 6, 'Soft, melt-in-mouth fried milk dumplings soaked in rose-scented syrup — a classic Indian dessert.', '1 cup milk powder\r\n\r\n¼ cup all-purpose flour (maida)\r\n\r\n1 tbsp ghee\r\n\r\n⅓ cup milk (plus extra if needed)\r\n\r\nA pinch of baking soda\r\n\r\nOil or ghee, for frying\r\n\r\nFor syrup: 1½ cups sugar, 1½ cups water, few strands saffron (optional), ½ tsp cardamom powder, 1 tsp rose water', 'In a bowl, mix milk powder, flour, and baking soda. Add ghee and mix till crumbly.\r\n\r\nGradually add milk to form a soft dough (not sticky). Let it rest 10 min.\r\n\r\nMeanwhile, in a saucepan, make the syrup: combine sugar & water, bring to boil, simmer until slightly sticky, add cardamom, saffron, rose water; keep warm.\r\n\r\nDivide dough into small portions, roll into smooth balls (no cracks).\r\n\r\nHeat oil/ghee over low-medium heat (not too hot). Fry balls, turning gently, until golden brown.\r\n\r\nRemove and immediately immerse in warm syrup; let soak for 30 min.\r\n\r\nServe warm or at room temperature.', 'Medium', 'Dessert / Indian sweets', 0x75706c6f6164732f47756c6162204a616d756e2e6a706567, '0000-00-00'),
(10, 'Gorden Ramsy', 'Jalebi', 20, 15, 15, 'Coil-shaped, deep-fried, crisp batter dipped in saffron-scented sugar syrup — tangy and sweet.', '1 cup all-purpose flour (maida)\r\n\r\n2 tbsp rice flour\r\n\r\n¼ tsp baking powder\r\n\r\n½ cup yogurt\r\n\r\nWater, as needed\r\n\r\nOil/ghee for frying\r\n\r\nFor syrup: 1 cup sugar, ½ cup water, a pinch saffron, ¼ tsp cardamom powder, 1 tsp lemon juice', 'Mix maida, rice flour, baking powder, yogurt, and enough water to get a thick batter. Let it rest 10 min.\r\n\r\nPrepare syrup: boil sugar & water until sticky, add saffron, cardamom, lemon juice; keep warm.\r\n\r\nPour batter into a squeeze bottle or cloth piping bag.\r\n\r\nHeat oil/ghee on medium heat.\r\n\r\nPipe spirals or pretzel shapes into hot oil; fry until crisp and golden, flipping as needed.\r\n\r\nImmediately dip fried jalebis into warm syrup, soak briefly, remove to a rack.\r\n\r\nServe fresh for best crispness.', 'Medium', 'Dessert / Indian sweets', 0x75706c6f6164732f4a616c6562692e6a706567, '0000-00-00'),
(11, 'Gorden Ramsy', 'Sheera / Suji Halwa', 15, 5, 4, 'A warm, comforting semolina pudding flavored with ghee, cardamom, nuts — often made for festivals and breakfast.', '1 cup semolina (suji / rava)\r\n\r\n2 tbsp ghee\r\n\r\n¾ cup sugar\r\n\r\n2½ cups water (or milk + water mix)\r\n\r\nNuts (cashews, almonds), raisins\r\n\r\n¼ tsp cardamom powder', 'Heat ghee in pan, roast semolina until aromatic and lightly golden.\r\n\r\nMeanwhile, boil water (or milk mixture) with sugar in another pan.\r\n\r\nGradually add the hot liquid to roasted semolina, stirring continuously to avoid lumps.\r\n\r\nCook on low heat, stirring, until mixture thickens and leaves the sides of pan.\r\n\r\nAdd nuts, raisins, cardamom, mix well.\r\n\r\nServe hot, garnished with more nuts.', 'Easy', 'Breakfast / Indian sweets', 0x75706c6f6164732f53756a692d48616c77612e6a7067, '0000-00-00'),
(12, 'Gorden Ramsy', 'Kesari Baat', 15, 5, 4, 'A South Indian sweet semolina dish often made for breakfast or dessert, tinted orange by saffron or food color.', '1 cup semolina (rava)\r\n\r\n½ cup sugar\r\n\r\n2½ cups water\r\n\r\n2 tbsp ghee\r\n\r\nA few strands saffron (or a pinch food color)\r\n\r\nNuts (cashew, almond), raisins\r\n\r\n¼ tsp cardamom powder', 'Heat ghee, roast semolina lightly till it smells nice.\r\n\r\nBoil water + sugar + saffron (or color) in another pan.\r\n\r\nAdd the hot liquid to semolina gradually, stirring to prevent lumps.\r\n\r\nCook on low, stirring until it thickens.\r\n\r\nAdd nuts, raisins, cardamom, mix well.\r\n\r\nServe warm.', 'Easy', 'Breakfast / Dessert', 0x75706c6f6164732f4b657361726920426161742e6a7067, '0000-00-00'),
(13, 'Gorden Ramsy', 'Aloo Paratha', 15, 15, 4, 'A stuffed flatbread with spiced potato filling — a hearty Indian breakfast or meal.', '2 cups whole wheat flour + extra for dusting\r\n\r\nWater & salt to knead dough\r\n\r\nFor filling: 2 large potatoes (boiled, mashed), 1 small onion (finely chopped), green chili (optional), coriander leaves, salt, red chili powder, garam masala, amchur (dry mango powder)\r\n\r\nGhee or oil for cooking', 'Prepare dough from flour, water, salt; rest 10 min.\r\n\r\nMix mashed potatoes with onions, spices, coriander.\r\n\r\nDivide dough & filling into equal portions.\r\n\r\nRoll one dough ball lightly, place filling in center, close edges, flatten, and roll gently into paratha.\r\n\r\nHeat tawa / griddle; cook paratha with ghee/oil on both sides until golden brown.\r\n\r\nServe with yogurt, pickle, or chutney.', 'Medium', 'Breakfast / Indian main', 0x75706c6f6164732f416c6f6f2d506172617468612e6a706567, '0000-00-00'),
(14, 'Gorden Ramsy', 'Scrambled Eggs', 10, 5, 2, 'Spicy, flavorful scrambled eggs cooked with onions, tomatoes, and Indian spices — quick and satisfying.', '3 eggs\r\n\r\n1 onion, finely chopped\r\n\r\n1 tomato, chopped\r\n\r\n1 green chili (optional), chopped\r\n\r\n½ tsp ginger-garlic paste\r\n\r\n¼ tsp turmeric, ¼ tsp red chili powder, salt\r\n\r\nFresh coriander leaves\r\n\r\n1 tbsp oil or butter', 'Beat eggs lightly, set aside.\r\n\r\nHeat oil in skillet; sauté onions until translucent.\r\n\r\nAdd ginger-garlic paste, green chili, sauté briefly.\r\n\r\nAdd tomato, spices; cook until tomato softens.\r\n\r\nPour eggs, scramble gently, cook until just set.\r\n\r\nGarnish with coriander, serve hot.', 'Easy', 'Breakfast', 0x75706c6f6164732f4567672d426875726a692e6a7067, '0000-00-00'),
(15, 'Gorden Ramsy', 'Vegetable Stir-Fry Noodles', 10, 10, 2, 'A colorful, quick Asian-style noodle dish tossed with crisp vegetables and savory sauce — perfect for busy weeknights.', '150 g noodles (egg or ramen)\r\n\r\n1 tbsp sesame oil\r\n\r\n1 onion, sliced\r\n\r\n2 garlic cloves, minced\r\n\r\n1 carrot, julienned\r\n\r\n½ red bell pepper, sliced\r\n\r\n1 cup broccoli florets\r\n\r\n2 tbsp soy sauce\r\n\r\n1 tbsp oyster sauce\r\n\r\n1 tsp chili sauce (optional)\r\n\r\n½ tsp black pepper\r\n\r\nSpring onions & sesame seeds for garnish', 'Boil noodles until just tender, drain, and toss with a little oil.\r\n\r\nHeat sesame oil in a wok; sauté onion and garlic for 30 seconds.\r\n\r\nAdd all vegetables and stir-fry 3–4 minutes on high heat.\r\n\r\nAdd sauces and cooked noodles; toss until evenly coated.\r\n\r\nGarnish with spring onions and sesame seeds. Serve hot.', 'Easy', 'Asian / Quick Meal', 0x75706c6f6164732f566567657461626c652d537469722d46726965642d4e6f6f646c65732e6a7067, '0000-00-00'),
(16, 'Gorden Ramsy', 'Chocolate Lava Cake', 15, 12, 4, 'A decadent individual chocolate cake with a gooey molten center — best served warm with ice cream.', '100 g dark chocolate\r\n\r\n80 g unsalted butter\r\n\r\n2 eggs + 2 egg yolks\r\n\r\n¼ cup sugar\r\n\r\n2 tbsp all-purpose flour\r\n\r\nPinch of salt\r\n\r\nButter & cocoa powder for greasing ramekins', 'Preheat oven to 200 °C (390 °F). Butter 4 ramekins, dust with cocoa.\r\n\r\nMelt chocolate and butter together; cool slightly.\r\n\r\nWhisk eggs, yolks, and sugar until pale and thick.\r\n\r\nStir in melted chocolate mixture, then sift in flour and salt.\r\n\r\nPour into ramekins; bake 11–12 minutes — edges set, center soft.\r\n\r\nLet cool 1 min, then invert onto plates. Serve warm with vanilla ice cream.', 'Medium', 'Dessert / Chocolate', 0x75706c6f6164732f43686f636f6c617465204c6176612043616b652e6a7067, '0000-00-00'),
(17, 'Piyush', 'Chai', 5, 1, 4, 'Tea is a drink which refreshes the mind whether its morning or night ', 'water\r\nmilk \r\ntea leafs\r\nsugar \r\nginger \r\ncardamom\r\n', 'Boil 4 and half cup of water \r\nAfter 1 minute of boiling add milk\r\nThen add sugar , ginger and cardomom\r\nAdd sugar \r\nStir it evenly\r\nServe ', 'Easy', 'Drink / Breakfast', 0x75706c6f6164732f636861692e6a7067, '0000-00-00'),
(18, 'Piyush', 'Maggie', 10, 3, 2, 'Spicy noodle with green vegies all boiled in water and served ', 'Maggie\r\nWater\r\ngreen vegetable\'s', 'Stir fry the vegetable\'s\r\nAdd the water in it\r\nAfter a boil add maggie noodle\r\nCook the maggie till it becomes soft  \r\n', 'Easy', 'Breakfast / Quick food', 0x75706c6f6164732f6d61676769652e706e67, '0000-00-00');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(3) NOT NULL,
  `user_name` varchar(100) NOT NULL,
  `user_pass` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `DOC` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `user_name`, `user_pass`, `email`, `DOC`) VALUES
(4, 'Gorden Ramsy', '$2y$10$st1GIIlglAbPIk0QlVmzNOLqETw2QF/5eqftMH63DWNDE.XxazrLK', 'gorden@gmail.com', '2025-10-05'),
(6, 'Piyush', '$2y$10$1nVgM/6oHOXVpkmxEaq0wuKUbzPD5BnKJTHdGtJPSlPXSJWLNV9n.', 'piyush@gmail.com', '2025-10-05');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `recipes`
--
ALTER TABLE `recipes`
  ADD PRIMARY KEY (`recipe_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `recipes`
--
ALTER TABLE `recipes`
  MODIFY `recipe_id` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(3) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: recipe_hub_db
-- ------------------------------------------------------
-- Server version	10.4.32-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Current Database: `recipe_hub_db`
--

/*!40000 DROP DATABASE IF EXISTS `recipe_hub_db`*/;

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `recipe_hub_db` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */;

USE `recipe_hub_db`;

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `badge_color` varchar(30) DEFAULT 'primary',
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES (1,'Italian Classics','Traditional pasta, artisanal risotto, hand-stretched pizza, and Tuscan roasts.','danger','2026-10-14 12:08:44'),(2,'Vietnamese Street Food','Fresh herbs, aromatic pho broths, crispy banh mi, and caramelised claypot dishes.','success','2026-10-14 12:08:44'),(3,'Japanese & Umami','Ramen bowls, crisp tempura, sashimi carving, and fermented miso delicacies.','primary','2026-10-14 12:08:44'),(4,'French Bistro','Buttery sauces, classic bouillabaisse, slow-braised duck confit, and flaky pastries.','info','2026-10-14 12:08:44'),(5,'Artisan Bakery & Desserts','Sourdough loaves, decadent chocolate fondant, fruit tarts, and delicate macarons.','warning','2026-10-14 12:08:44');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `contact_messages`
--

DROP TABLE IF EXISTS `contact_messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `sender_name` varchar(255) NOT NULL,
  `sender_email` varchar(255) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `contact_messages`
--

LOCK TABLES `contact_messages` WRITE;
/*!40000 ALTER TABLE `contact_messages` DISABLE KEYS */;
INSERT INTO `contact_messages` VALUES (1,'Professor Arthur Pendelton','a.pendelton@greenwich.ac.uk','Culinary Workshop Collaboration','Hello team, we are organizing a sustainable food waste symposium next month and would love to feature the student recipe portal during our keynote session. Please contact our department office.',0,'2026-10-14 12:08:44'),(2,'Emily Watson','e.watson@greenwich.edu.vn','Recipe Submission Guidelines','Hi Administrator, could you let me know if there are specific dietary label badges available for gluten-free and allergen-safe recipes?',1,'2026-10-14 12:08:44');
/*!40000 ALTER TABLE `contact_messages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `courses`
--

DROP TABLE IF EXISTS `courses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `courses` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `course_name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `course_name` (`course_name`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `courses`
--

LOCK TABLES `courses` WRITE;
/*!40000 ALTER TABLE `courses` DISABLE KEYS */;
INSERT INTO `courses` VALUES (1,'Quick Weeknight Dinners','Wholesome, flavorful dishes ready from pan to plate in under 35 minutes.','2026-10-14 12:08:44'),(2,'Weekend Masterclass','Multi-step artisan recipes designed for slow-cooking and gourmet entertaining.','2026-10-14 12:08:44'),(3,'Healthy & Plant-Powered','Nutrient-dense vegetarian and vegan recipes without compromising on richness.','2026-10-14 12:08:44'),(4,'Desserts & Sweet Treats','Indulgent baked confections, creams, and plated celebration desserts.','2026-10-14 12:08:44');
/*!40000 ALTER TABLE `courses` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `recipes`
--

DROP TABLE IF EXISTS `recipes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `recipes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `course_id` int(11) DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `summary` text NOT NULL,
  `ingredients` mediumtext NOT NULL,
  `instructions` mediumtext NOT NULL,
  `prep_time` int(11) NOT NULL DEFAULT 15,
  `cook_time` int(11) NOT NULL DEFAULT 30,
  `servings` int(11) NOT NULL DEFAULT 4,
  `difficulty` enum('Easy','Medium','Hard') NOT NULL DEFAULT 'Easy',
  `image_path` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_recipes_user` (`user_id`),
  KEY `fk_recipes_category` (`category_id`),
  KEY `fk_recipes_course` (`course_id`),
  CONSTRAINT `fk_recipes_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_recipes_course` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_recipes_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `recipes`
--

LOCK TABLES `recipes` WRITE;
/*!40000 ALTER TABLE `recipes` DISABLE KEYS */;
INSERT INTO `recipes` VALUES (1,2,1,1,'Authentic Roman Spaghetti alla Carbonara','Silky egg-yolk and Pecorino Romano emulsion coating al dente spaghetti with crispy guanciale.','• 400g Spaghetti (bronze-cut preferred)\n• 180g Guanciale (cured pork jowl), cubed\n• 4 large Fresh egg yolks + 1 whole egg\n• 90g Pecorino Romano cheese, freshly grated\n• 30g Parmigiano-Reggiano cheese, grated\n• 2 tbsp Freshly cracked coarse black pepper\n• Sea salt (for pasta water only)','1. Bring 4 litres of water to a rolling boil with moderate salt.\n2. In a cold skillet, add cubed guanciale and cook over medium-low heat until browned and crispy, releasing its golden pork fat. Remove pan from heat.\n3. In a bowl, whisk egg yolks, whole egg, grated Pecorino, Parmigiano, and cracked black pepper into a thick paste.\n4. Boil spaghetti until 2 minutes before al dente. Reserve 1 cup of starchy pasta water.\n5. Transfer hot pasta directly into the skillet with guanciale fat, tossing vigorously.\n6. Let the pan cool for 30 seconds (so eggs do not scramble), then pour in the egg-cheese paste while vigorously swirling. Add pasta water splash by splash until a lustrous, creamy sauce forms.\n7. Serve immediately topped with extra crispy guanciale and Pecorino.',10,15,4,'Medium','carbonara.jpg','2026-10-14 12:08:44','2026-10-14 12:08:44'),(2,3,2,2,'Traditional Hanoi Beef Pho (Phở Bò Gia Truyền)','A crystal-clear, aromatic 8-hour beef bone broth infused with star anise, charred ginger, and cinnamon over flat rice noodles.','• 1.5kg Beef marrow and knuckle bones\n• 500g Beef brisket or flank\n• 300g Thinly shaved beef tenderloin (for serving raw)\n• 1 large Yellow onion & 100g fresh ginger (charred)\n• 5 Star anise pods & 1 Cinnamon stick (toasted)\n• 3 Black cardamom pods & 1 tsp coriander seeds\n• 3 tbsp Vietnamese fish sauce (Nước mắm Phú Quốc)\n• 1 tbsp Yellow rock sugar\n• 500g Fresh flat pho rice noodles (Bánh phở)\n• Fresh herbs: Thai basil, cilantro, scallions, lime wedges','1. Parboil beef bones in boiling water for 10 minutes to release impurities, then drain and rinse thoroughly in cold water.\n2. Char the whole onion and ginger over an open flame until blackened and fragrant. Peel off burnt skin and rinse.\n3. Lightly toast star anise, cinnamon stick, black cardamom, and coriander seeds in a dry pan until aromatic; place into a spice sachet.\n4. In a clean stockpot, cover bones and beef brisket with 5 litres of fresh water. Bring to a simmer, skimming any foam continuously.\n5. Add charred ginger, onion, spice sachet, rock sugar, and fish sauce. Simmer gently uncovered for 6 to 8 hours.\n6. Remove brisket once tender, chill, and thinly slice. Strain the broth until crystal clear.\n7. Blanch rice noodles in boiling water for 15 seconds, drain, and place in serving bowls. Top with cooked brisket slices and raw shaved tenderloin.\n8. Ladle boiling broth over the meat to gently cook it. Garnish with chopped scallions, cilantro, Thai basil, and lime.',30,360,6,'Hard','pho_bo.jpg','2026-10-14 12:08:44','2026-10-14 12:08:44'),(3,5,3,1,'Rich Tonkotsu Style Ramen with Ajitsuke Tamago','Velvety, collagen-rich broth served with springy noodles, melt-in-mouth chashu pork, and jammy marinated ramen eggs.','• 1.2kg Pork neck bones & pork trotters\n• 400g Rolled pork belly (Chashu)\n• 4 Soft-boiled eggs (marinated in soy sauce and mirin)\n• 4 bundles Fresh ramen noodles\n• 4 tbsp Shoyu ramen tare (concentrated soy base)\n• 2 tbsp Black garlic oil (Mayu)\n• Garnish: Menma (bamboo shoots), nori seaweed sheets, scallions','1. Soak pork bones in cold water for 2 hours, then boil vigorously for 20 minutes, discarding the first batch of water.\n2. Scrub bones clean and simmer with fresh water at a rolling boil for 8 hours to emulsify pork fat and collagen into an opaque, milky white broth.\n3. Braise rolled pork belly in soy sauce, mirin, sake, and ginger for 2 hours until ultra-tender, then chill and slice.\n4. To serve, ladle 2 tablespoons of tare into deep bowls, pour in piping hot tonkotsu broth, and whisk together.\n5. Boil fresh ramen noodles for exactly 90 seconds, drain well, and fold into the broth.\n6. Arrange chashu slices, halved jammy ramen eggs, bamboo shoots, and nori sheets on top. Drizzle with black garlic oil.',20,240,4,'Hard','tonkotsu_ramen.jpg','2026-10-14 12:08:44','2026-10-14 12:08:44'),(4,4,1,1,'Classic Tuscan Chicken Under a Brick (Pollo al Mattone)','Crispy, herb-infused flattened chicken roasted with garlic cloves, rosemary sprigs, and lemon zest.','• 1 Whole organic chicken (approx 1.4kg), spatchcocked\n• 4 cloves Garlic, minced\n• 2 sprigs Fresh rosemary, finely chopped\n• 1 tbsp Fresh thyme leaves\n• 1 Lemon, zested and halved\n• 3 tbsp Extra virgin olive oil\n• 1 tsp Crushed red pepper flakes\n• 1.5 tsp Flaky sea salt','1. Spatchcock the chicken by removing the backbone with poultry shears, then press firmly on the breastbone to flatten completely.\n2. Rub thoroughly with olive oil, minced garlic, chopped rosemary, thyme, lemon zest, chili flakes, and coarse sea salt.\n3. Heat a heavy cast-iron skillet over medium-high heat with a splash of olive oil.\n4. Place the chicken skin-side down in the hot skillet. Cover with baking parchment and weigh down heavily with a foil-wrapped brick or second heavy cast iron pan.\n5. Cook for 20 minutes over medium heat until the skin is deep golden and shatteringly crisp.\n6. Flip the chicken, baste with pan juices, and roast in an oven preheated to 200°C for another 18 minutes until internal temperature reaches 75°C.\n7. Rest for 10 minutes before carving into juicy quarters. Squeeze fresh lemon over the top.',15,40,4,'Medium','tuscan_chicken.jpg','2026-10-14 12:08:44','2026-10-14 12:08:44'),(5,4,5,4,'Molten Dark Chocolate Lava Cakes with Sea Salt','Warm, decadent individual chocolate soufflé cakes with a luscious flowing ganache core, balanced by Maldon sea salt.','• 200g High-quality dark chocolate (70% cocoa solids), chopped\n• 100g Unsalted European butter\n• 2 large Whole eggs + 2 egg yolks\n• 60g Caster sugar\n• 35g All-purpose flour, sifted\n• 1 tsp Pure vanilla bean paste\n• 1 pinch Maldon sea salt flakes\n• Unsweetened cocoa powder (for dusting ramekins)','1. Preheat oven to 210°C (fan 190°C). Butter four 150ml ceramic ramekins and dust inside with cocoa powder, tapping out any excess.\n2. Melt dark chocolate and butter together in a heatproof bowl set over a pot of barely simmering water (bain-marie), stirring until glossy. Cool slightly.\n3. In a separate bowl, whisk whole eggs, yolks, and caster sugar on high speed for 3 minutes until pale, thick, and doubled in volume.\n4. Gently fold the melted chocolate mixture and vanilla into the whipped eggs using a silicone spatula.\n5. Sift in the flour and fold minimally until just incorporated without deflating the batter.\n6. Divide batter evenly among the prepared ramekins.\n7. Bake for precisely 10 to 12 minutes until the edges are firm and matte but the center still wobbles gently.\n8. Let stand for 1 minute, run a thin palette knife around the rim, invert onto warm dessert plates, and dust with powdered sugar and sea salt flakes.',15,12,4,'Easy','chocolate_lava.jpg','2026-10-14 12:08:44','2026-10-14 12:08:44'),(6,3,2,1,'Saigon Crispy Pork & Prawn Spring Rolls (Chả Giò)','Crunchy golden net rice paper parcels filled with seasoned minced pork, tiger prawns, wood-ear mushrooms, and glass noodles.','• 300g Minced pork shoulder\n• 200g Fresh tiger prawns, peeled, deveined, and minced\n• 30g Dried wood-ear mushrooms (mộc nhĩ), rehydrated and shredded\n• 50g Glass vermicelli noodles (miến), soaked and snipped\n• 1 small Jicama or carrot, finely julienned and moisture squeezed out\n• 1 Shallot & 2 cloves garlic, finely minced\n• 1 Egg yolk (to bind filling)\n• 1 pack Rice paper sheets (Bánh tráng rế)\n• Vegetable oil for deep frying\n• Dipping sauce: Garlic, chili, lime juice, sugar, fish sauce (Nước chấm)','1. In a mixing bowl, combine minced pork, chopped prawns, wood-ear mushrooms, glass noodles, jicama, shallots, egg yolk, fish sauce, and black pepper. Mix thoroughly until sticky.\n2. Lay a rice paper sheet flat on a clean board. Place 1 tablespoon of filling along the lower third.\n3. Fold bottom edge over filling, fold both sides inward tightly, and roll upward snugly into a neat cylinder.\n4. Heat cooking oil in a deep skillet to 160°C. Fry rolls in batches for 5 minutes until lightly golden, then remove.\n5. Increase oil heat to 185°C and flash-fry the rolls a second time for 2 minutes. This double-fry technique ensures hours of crispiness.\n6. Drain on paper towels and serve piping hot with crisp lettuce leaves, fresh mint, and sweet-sour garlic dipping sauce.',25,20,6,'Medium','cha_gio.jpg','2026-10-14 12:08:44','2026-10-14 12:08:44');
/*!40000 ALTER TABLE `recipes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `full_name` varchar(255) NOT NULL,
  `user_name` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `profile_image` varchar(255) DEFAULT 'chef_default.png',
  `chef_title` varchar(100) DEFAULT 'Culinary Enthusiast',
  `phone` varchar(25) DEFAULT NULL,
  `bio` text DEFAULT NULL,
  `role` enum('admin','chef') NOT NULL DEFAULT 'chef',
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_name` (`user_name`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Executive Chef Marcus','admin','admin@greenwichgourmet.ac.uk','$2y$10$RYzQnxVQ5bhG0C6xBLKDOez3XnbkIhjnYLs6/y4QjbS2V6lVIoe1m','chef_marcus.jpg','Head Administrator & Culinary Director','+442083318000','Overseeing culinary standards and digital platform operations for Greenwich Culinary Arts.','admin','2026-10-14 12:08:44'),(2,'Gordon Ramsay','gramsay','ramsay@greenwichgourmet.ac.uk','$2y$10$RYzQnxVQ5bhG0C6xBLKDOez3XnbkIhjnYLs6/y4QjbS2V6lVIoe1m','chef_ramsay.jpg','Michelin-starred Consultant Chef','+447700900123','Passionate about precision, rustic Italian pasta, and farm-to-table seasonal produce.','chef','2026-10-14 12:08:44'),(3,'Chef Alex Vance','alexvance','chef.alex@greenwich.edu.vn','$2y$10$RYzQnxVQ5bhG0C6xBLKDOez3XnbkIhjnYLs6/y4QjbS2V6lVIoe1m','chef_alex.jpg','Student Contributor & Food Stylist','+84912345678','Culinary Arts student and blogger specialising in modern Vietnamese fusion dishes.','chef','2026-10-14 12:08:44'),(4,'Sofia Bianchi','sbianchi','sofia@greenwichgourmet.ac.uk','$2y$10$RYzQnxVQ5bhG0C6xBLKDOez3XnbkIhjnYLs6/y4QjbS2V6lVIoe1m','chef_sofia.jpg','Pastry Chef & Italian Specialist','+39066987123','Born in Florence, sharing authentic handmade pasta traditions and artisanal sourdough.','chef','2026-10-14 12:08:44'),(5,'Kenji Takahashi','ktakahashi','kenji@greenwichgourmet.ac.uk','$2y$10$RYzQnxVQ5bhG0C6xBLKDOez3XnbkIhjnYLs6/y4QjbS2V6lVIoe1m','chef_kenji.jpg','Ramen & Umami Researcher','+81335912345','Food scientist focused on 24-hour broths, dashi extractions, and Japanese fermentation.','chef','2026-10-14 12:08:44');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-10-25  2:01:47

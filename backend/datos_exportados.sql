/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.20-13.1.2-MariaDB, for Linux (x86_64)
--
-- Host: 127.0.0.1    Database: agenda_contactos
-- ------------------------------------------------------
-- Server version	13.1.2-MariaDB

SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT;
SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS;
SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION;
SET NAMES utf8mb4;
SET @OLD_TIME_ZONE=@@TIME_ZONE;
SET TIME_ZONE='+00:00';
SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0;
SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0;
SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO';
/*M!100616 SET @OLD_NOTE_VERBOSITY=@@NOTE_VERBOSITY, NOTE_VERBOSITY=0 */;

--
-- Table structure for table `contactos`
--

DROP TABLE IF EXISTS `contactos`;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8mb4;
CREATE TABLE `contactos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `usuario_id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `apellido` varchar(100) DEFAULT NULL,
  `telefono` varchar(20) NOT NULL,
  `email` varchar(120) DEFAULT NULL,
  `direccion` varchar(255) DEFAULT NULL,
  `notas` text DEFAULT NULL,
  `foto` varchar(255) NOT NULL,
  `fecha_creacion` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_contactos_usuario_id` (`usuario_id`),
  CONSTRAINT `fk_contactos_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SET character_set_client = @saved_cs_client;

--
-- Dumping data for table `contactos`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `contactos` WRITE;
ALTER TABLE `contactos` DISABLE KEYS;
INSERT INTO `contactos` (`id`, `usuario_id`, `nombre`, `apellido`, `telefono`, `email`, `direccion`, `notas`, `foto`, `fecha_creacion`) VALUES (1,2,'ana','Lopez','123123123','ana@correo.com','calle central','test','','2026-12-05 21:47:30'),
(2,2,'Alan','Bryto','961666333','creeper@gmail.com','La mision','hola','http://127.0.0.1:8000/api/uploads/contactos/de745db931bb65fdf92c864fbef43c66.jpg','2026-12-06 00:43:02'),
(3,2,'Caleb','Arguello','9612223331','caleb@gmail.com','campanario',':&gt;','','2026-12-06 00:43:36'),
(4,2,'Roberto','Alvarado','8912839','piojoalvarado@gmail.com','El retiro','el piojo alvarado','http://127.0.0.1:8000/api/uploads/contactos/d967d77ae0d622fa5bda2e3011da128a.png','2026-12-06 00:44:15'),
(5,2,'sebastian','yirenki','9998881','jaiba@gmail.com','fondo de bikini','el jaibas','','2026-12-06 00:44:50'),
(6,2,'Esteban','Dido','1231234132','dido@gmail.com','Av Central #321','este bandido','','2026-12-06 00:45:53'),
(7,2,'Sergio','Luna','189239812','luna@sergi.com','Patria Nueva','sergi linux','http://127.0.0.1:8000/api/uploads/contactos/ea40a302eea26316c9989c3bd696da1f.jpg','2026-12-06 00:56:28');
ALTER TABLE `contactos` ENABLE KEYS;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `usuarios`
--

DROP TABLE IF EXISTS `usuarios`;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8mb4;
CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre_de_usuario` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `token` varchar(255) DEFAULT NULL,
  `token_expiracion` datetime DEFAULT NULL,
  `fecha_registro` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `nombre_de_usuario` (`nombre_de_usuario`),
  KEY `idx_usuarios_token` (`token`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SET character_set_client = @saved_cs_client;

--
-- Dumping data for table `usuarios`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `usuarios` WRITE;
ALTER TABLE `usuarios` DISABLE KEYS;
INSERT INTO `usuarios` (`id`, `nombre_de_usuario`, `password`, `foto`, `token`, `token_expiracion`, `fecha_registro`) VALUES (2,'admin','$2y$12$HaCL5qrwQCMxPBJ25tnOlu2fQvqFQDgYC3jcEMSjSHsa57xCd4QcG','http://127.0.0.1:8000/api/uploads/usuarios/5689f59c500f659118367464c40b074b.png','6a019e09f5630c8b6dd9af7e6b48c52552266856e336425ac83703c5b50c9002','2026-12-06 15:47:08','2026-12-05 21:38:58');
ALTER TABLE `usuarios` ENABLE KEYS;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;
SET TIME_ZONE=@OLD_TIME_ZONE;

SET SQL_MODE=@OLD_SQL_MODE;
SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS;
SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS;
SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT;
SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS;
SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION;
/*M!100616 SET NOTE_VERBOSITY=@OLD_NOTE_VERBOSITY */;

-- Dump completed on 2026-12-05 19:08:54

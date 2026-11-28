-- Migracion: Sistema de 3 Roles (Super Admin, Jefe, Cobrador) + Modulo de Rutas
-- Compatible con MariaDB (XAMPP) sobre `ci-cobranza2.sql` y `ci-cobranza3.sql`

-- 1. Asegurar columnas `rol` y `status` en `users`
ALTER TABLE `users`
  ADD COLUMN IF NOT EXISTS `rol` varchar(20) NOT NULL DEFAULT 'cobrador' AFTER `password`;

ALTER TABLE `users`
  MODIFY COLUMN `rol` varchar(20) NOT NULL DEFAULT 'cobrador';

ALTER TABLE `users`
  ADD COLUMN IF NOT EXISTS `status` tinyint(1) NOT NULL DEFAULT 1 AFTER `rol`;

-- Migrar administrador existente a `super_admin`
UPDATE `users`
SET `rol` = 'super_admin'
WHERE `email` = 'admin@gmail.com' OR `rol` = 'administrador' OR `rol` IS NULL OR `rol` = '';

-- Garantizar usuarios base de prueba (clave por defecto: admin123)
INSERT INTO `users` (`first_name`, `last_name`, `email`, `password`, `rol`, `status`)
SELECT 'Carlos', 'Supervisor', 'jefe@gmail.com',
       'ad57cb3de9c53c1fc7de94665f6f1db2dfbcaaf73063769fed0b3011466eba602c2f423c4725c6dfacdc2973a518a18e0784e848ca3aabd7cadfd140df1df447',
       'jefe', 1
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `users` WHERE `email` = 'jefe@gmail.com');

INSERT INTO `users` (`first_name`, `last_name`, `email`, `password`, `rol`, `status`)
SELECT 'Renzo', 'Costa', 'cobrador@gmail.com',
       'ad57cb3de9c53c1fc7de94665f6f1db2dfbcaaf73063769fed0b3011466eba602c2f423c4725c6dfacdc2973a518a18e0784e848ca3aabd7cadfd140df1df447',
       'cobrador', 1
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `users` WHERE `email` = 'cobrador@gmail.com');

-- 2. Crear tabla `routes`
CREATE TABLE IF NOT EXISTS `routes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `zone` varchar(150) DEFAULT NULL,
  `jefe_id` int(11) DEFAULT NULL,
  `cobrador_id` int(11) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_routes_jefe` (`jefe_id`),
  KEY `idx_routes_cobrador` (`cobrador_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

-- 3. Vincular `customers`, `loans` y `loan_items` con rutas y cobrador
ALTER TABLE `customers`
  MODIFY COLUMN `gender` enum('masculino','femenino','') DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS `route_id` int(11) DEFAULT NULL AFTER `loan_status`,
  ADD INDEX IF NOT EXISTS `idx_customers_route` (`route_id`);

ALTER TABLE `loans`
  ADD COLUMN IF NOT EXISTS `route_id` int(11) DEFAULT NULL AFTER `coin_id`,
  ADD INDEX IF NOT EXISTS `idx_loans_route` (`route_id`);

ALTER TABLE `loan_items`
  ADD COLUMN IF NOT EXISTS `collected_by` int(11) DEFAULT NULL AFTER `status`,
  ADD INDEX IF NOT EXISTS `idx_loan_items_collector` (`collected_by`);

-- 4. Crear ruta inicial y vincular clientes y prestamos sin ruta
INSERT INTO `routes` (`name`, `zone`, `jefe_id`, `cobrador_id`, `status`)
SELECT 'Ruta 1 - Centro', 'Zona Centro',
       (SELECT `id` FROM `users` WHERE `rol` = 'jefe' ORDER BY `id` ASC LIMIT 1),
       (SELECT `id` FROM `users` WHERE `rol` = 'cobrador' ORDER BY `id` ASC LIMIT 1),
       1
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `routes`);

UPDATE `customers`
SET `route_id` = (SELECT `id` FROM `routes` ORDER BY `id` ASC LIMIT 1)
WHERE `route_id` IS NULL;

UPDATE `loans` l
LEFT JOIN `customers` c ON c.`id` = l.`customer_id`
SET l.`route_id` = COALESCE(c.`route_id`, (SELECT `id` FROM `routes` ORDER BY `id` ASC LIMIT 1))
WHERE l.`route_id` IS NULL;

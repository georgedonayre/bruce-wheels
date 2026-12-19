-- bruce wheels schema (local xampp)
-- before importing: create an empty db `bruce_wheels` (utf8mb4_unicode_ci) and select it in phpmyadmin
-- drops and recreates all 9 tables, so existing data is wiped
-- no create database / use line, so it works on infinityfree too

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS sales, wishlists, reservations, vehicle_photos,
                     vehicles, variants, models, makes, users;

SET FOREIGN_KEY_CHECKS = 1;


-- users: customer, staff and admin accounts
--   customer: reserve, wishlist
--   staff: manage vehicles, reservations, sales
--   admin: full access

CREATE TABLE users (
  user_id        INT AUTO_INCREMENT PRIMARY KEY,
  full_name      VARCHAR(100) NOT NULL,
  email          VARCHAR(150) NOT NULL UNIQUE,
  password_hash  VARCHAR(255) NOT NULL,
  phone          VARCHAR(20) NULL,
  role           ENUM('customer', 'staff', 'admin') NOT NULL DEFAULT 'customer',
  created_at     TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

  INDEX idx_users_role (role)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- makes: car manufacturers

CREATE TABLE makes (
  make_id  INT AUTO_INCREMENT PRIMARY KEY,
  name     VARCHAR(60) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- models: one model belongs to one make

CREATE TABLE models (
  model_id   INT AUTO_INCREMENT PRIMARY KEY,
  make_id    INT NOT NULL,
  name       VARCHAR(60) NOT NULL,
  body_type  VARCHAR(20) NOT NULL,

  -- name only has to be unique within its make
  UNIQUE KEY uq_models_make_name (make_id, name),

  CONSTRAINT fk_models_make
    FOREIGN KEY (make_id) REFERENCES makes(make_id)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- variants: versions of a model

CREATE TABLE variants (
  variant_id    INT AUTO_INCREMENT PRIMARY KEY,
  model_id      INT NOT NULL,
  name          VARCHAR(80) NOT NULL,
  engine        VARCHAR(50) NULL,
  transmission  VARCHAR(20) NOT NULL,
  fuel_type     VARCHAR(20) NOT NULL,
  seats         TINYINT NOT NULL,
  base_price    DECIMAL(12,2) NOT NULL,

  -- unique within its model
  UNIQUE KEY uq_variants_model_name (model_id, name),

  CONSTRAINT fk_variants_model
    FOREIGN KEY (model_id) REFERENCES models(model_id)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- vehicles: the actual cars, each tied to one variant
-- vin, color, mileage, condition and price are per vehicle

CREATE TABLE vehicles (
  vehicle_id         INT AUTO_INCREMENT PRIMARY KEY,
  variant_id         INT NOT NULL,
  vin                CHAR(17) NOT NULL UNIQUE,
  year               SMALLINT NOT NULL,
  color              VARCHAR(30) NOT NULL,
  mileage_km         INT NOT NULL DEFAULT 0,
  vehicle_condition  ENUM('new', 'used') NOT NULL,
  price              DECIMAL(12,2) NOT NULL,
  description        TEXT NULL,
  status             ENUM('available', 'reserved', 'sold') NOT NULL DEFAULT 'available',

  -- soft delete
  is_deleted   BOOLEAN NOT NULL DEFAULT FALSE,

  created_at   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

  INDEX idx_vehicles_active_status (is_deleted, status),
  INDEX idx_vehicles_year_price (year, price),
  INDEX idx_vehicles_created (created_at),

  CONSTRAINT fk_vehicles_variant
    FOREIGN KEY (variant_id) REFERENCES variants(variant_id)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- vehicle_photos: image paths, many per vehicle

CREATE TABLE vehicle_photos (
  photo_id    INT AUTO_INCREMENT PRIMARY KEY,
  vehicle_id  INT NOT NULL,
  file_path   VARCHAR(255) NOT NULL,

  -- shown in the catalog
  is_primary  BOOLEAN NOT NULL DEFAULT FALSE,

  -- carousel order
  sort_order  TINYINT NOT NULL DEFAULT 0,

  INDEX idx_photos_vehicle_sort (vehicle_id, is_primary, sort_order),

  CONSTRAINT fk_photos_vehicle
    FOREIGN KEY (vehicle_id) REFERENCES vehicles(vehicle_id)
    ON UPDATE CASCADE ON DELETE CASCADE
    -- photos go with the vehicle
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- reservations: customer requests to reserve a vehicle
-- handled_by is the staff member assigned

CREATE TABLE reservations (
  reservation_id  INT AUTO_INCREMENT PRIMARY KEY,
  user_id         INT NOT NULL,
  vehicle_id      INT NOT NULL,
  status          ENUM('pending', 'confirmed', 'cancelled', 'sold') NOT NULL DEFAULT 'pending',
  handled_by      INT NULL,
  reserved_at     TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

  INDEX idx_reservations_user_status (user_id, status),
  INDEX idx_reservations_vehicle_status (vehicle_id, status),

  -- can't delete a user with reservations
  CONSTRAINT fk_reservations_customer
    FOREIGN KEY (user_id) REFERENCES users(user_id)
    ON UPDATE CASCADE ON DELETE RESTRICT,

  -- can't delete a reserved vehicle
  CONSTRAINT fk_reservations_vehicle
    FOREIGN KEY (vehicle_id) REFERENCES vehicles(vehicle_id)
    ON UPDATE CASCADE ON DELETE RESTRICT,

  -- keep reservation if staff is deleted
  CONSTRAINT fk_reservations_handler
    FOREIGN KEY (handled_by) REFERENCES users(user_id)
    ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- wishlists: vehicles saved by customers

CREATE TABLE wishlists (
  user_id     INT NOT NULL,
  vehicle_id  INT NOT NULL,
  added_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

  PRIMARY KEY (user_id, vehicle_id),

  CONSTRAINT fk_wishlists_user
    FOREIGN KEY (user_id) REFERENCES users(user_id)
    ON UPDATE CASCADE ON DELETE CASCADE,

  CONSTRAINT fk_wishlists_vehicle
    FOREIGN KEY (vehicle_id) REFERENCES vehicles(vehicle_id)
    ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- sales: one row per sold vehicle, with buyer and staff

CREATE TABLE sales (
  sale_id         INT AUTO_INCREMENT PRIMARY KEY,
  vehicle_id      INT NOT NULL UNIQUE,
  customer_id     INT NOT NULL,
  sold_by         INT NOT NULL,
  reservation_id  INT NULL UNIQUE,
  sale_price      DECIMAL(12,2) NOT NULL,
  sold_at         TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

  INDEX idx_sales_sold_at (sold_at),
  INDEX idx_sales_customer (customer_id),

  CONSTRAINT fk_sales_vehicle
    FOREIGN KEY (vehicle_id) REFERENCES vehicles(vehicle_id)
    ON UPDATE CASCADE ON DELETE RESTRICT,

  CONSTRAINT fk_sales_customer
    FOREIGN KEY (customer_id) REFERENCES users(user_id)
    ON UPDATE CASCADE ON DELETE RESTRICT,

  CONSTRAINT fk_sales_staff
    FOREIGN KEY (sold_by) REFERENCES users(user_id)
    ON UPDATE CASCADE ON DELETE RESTRICT,

  -- null for walk-in sales
  CONSTRAINT fk_sales_reservation
    FOREIGN KEY (reservation_id) REFERENCES reservations(reservation_id)
    ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
-- DB: faktur_penjualan (dengan login/registrasi & no_telp di customer)
CREATE DATABASE IF NOT EXISTS faktur_penjualan
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE faktur_penjualan;

DROP TABLE IF EXISTS detail_faktur;
DROP TABLE IF EXISTS faktur;
DROP TABLE IF EXISTS produk;
DROP TABLE IF EXISTS customer;
DROP TABLE IF EXISTS perusahaan;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(120) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE perusahaan (
  id_perusahaan INT AUTO_INCREMENT PRIMARY KEY,
  nama_perusahaan VARCHAR(120) NOT NULL,
  alamat VARCHAR(255) NULL,
  no_telp VARCHAR(25) NULL,
  fax VARCHAR(25) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE customer (
  id_customer INT AUTO_INCREMENT PRIMARY KEY,
  nama_customer VARCHAR(120) NOT NULL,
  no_telp VARCHAR(25) NULL,
  alamat VARCHAR(255) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE produk (
  id_produk INT AUTO_INCREMENT PRIMARY KEY,
  nama_produk VARCHAR(120) NOT NULL,
  price DECIMAL(12,2) NOT NULL,
  jenis VARCHAR(60) NULL,
  stock INT NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE faktur (
  no_faktur VARCHAR(20) PRIMARY KEY,
  tgl_faktur DATETIME NOT NULL,
  due_date DATE NULL,
  metode_bayar ENUM('TUNAI','TRANSFER','KARTU') NOT NULL,
  ppn DECIMAL(5,2) NOT NULL DEFAULT 11.00,
  dp DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  grand_total DECIMAL(14,2) NOT NULL DEFAULT 0.00,
  user VARCHAR(60) NOT NULL,
  id_customer INT NOT NULL,
  id_perusahaan INT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_faktur_customer FOREIGN KEY (id_customer) REFERENCES customer(id_customer)
    ON UPDATE RESTRICT ON DELETE RESTRICT,
  CONSTRAINT fk_faktur_perusahaan FOREIGN KEY (id_perusahaan) REFERENCES perusahaan(id_perusahaan)
    ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE detail_faktur (
  id_detail BIGINT AUTO_INCREMENT PRIMARY KEY,
  no_faktur VARCHAR(20) NOT NULL,
  id_produk INT NOT NULL,
  qty INT NOT NULL,
  price DECIMAL(12,2) NOT NULL,
  subtotal DECIMAL(14,2) AS (qty * price) STORED,
  CONSTRAINT fk_detail_faktur FOREIGN KEY (no_faktur) REFERENCES faktur(no_faktur)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_detail_produk FOREIGN KEY (id_produk) REFERENCES produk(id_produk)
    ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB;

-- seed admin (password: admin123)
INSERT INTO users (name,email,password_hash) VALUES
('Administrator','admin@example.com', '$2y$10$J7m6qQ8X5B6w8jE7mS7ZzOcQqE0bI2xg6o0Zk1n2m9d4e1YQ7oI4a');

-- seed master
INSERT INTO perusahaan (nama_perusahaan, alamat, no_telp, fax) VALUES
('PT EO.STAR', 'Jl. Melati No. 1, Tangerang', '021-5550001', '021-5550002'),
('CV Mandiri Sejahtera', 'Jl. Mawar No. 2, Jakarta', '021-7771234', '021-7771235'),
('PT Nusantara Tech', 'Jl. Kenanga No. 3, Bandung', '022-888222', '022-888223'),
('UD Sukses Makmur', 'Jl. Dahlia No. 4, Bekasi', '021-444111', '021-444112'),
('PT Awan Biru', 'Jl. Anggrek No. 5, Depok', '021-999000', '021-999001');

INSERT INTO customer (nama_customer, no_telp, alamat) VALUES
('Dewi Lestari', '081234567890', 'Jl. Nangka 10, Tangerang'),
('Budi Santoso', '081234567891', 'Jl. Ceri 5, Jakarta'),
('Rudi Hartono', '081234567892', 'Jl. Mangga 88, Bandung'),
('Sari Ayu', '081234567893', 'Jl. Duku 7, Bekasi'),
('Fikri Ananda', '081234567894', 'Jl. Durian 3, Depok');

INSERT INTO produk (nama_produk, price, jenis, stock) VALUES
('Kertas A4 80gsm', 55000.00, 'ATK', 200),
('Tinta Printer 003 Black', 95000.00, 'ATK', 120),
('Binder B5', 35000.00, 'ATK', 150),
('Mouse Wireless', 120000.00, 'Elektronik', 80),
('Flashdisk 32GB', 75000.00, 'Elektronik', 100);

INSERT INTO faktur (no_faktur, tgl_faktur, due_date, metode_bayar, ppn, dp, grand_total, user, id_customer, id_perusahaan) VALUES
('F-2025-0001', '2025-11-06 10:15:00', '2025-12-06', 'TUNAI', 11.00, 0.00, 0.00, 'Administrator', 1, 1),
('F-2025-0002', '2025-11-06 11:00:00', '2025-12-06', 'TRANSFER', 11.00, 100000.00, 0.00, 'Administrator', 2, 1);

INSERT INTO detail_faktur (no_faktur, id_produk, qty, price) VALUES
('F-2025-0001', 1, 3, 55000.00),
('F-2025-0001', 4, 1, 120000.00),
('F-2025-0001', 5, 2, 75000.00),
('F-2025-0002', 2, 2, 95000.00),
('F-2025-0002', 1, 5, 55000.00),
('F-2025-0002', 3, 4, 35000.00);

UPDATE faktur f
JOIN (SELECT no_faktur, SUM(subtotal) AS total_sub FROM detail_faktur GROUP BY no_faktur) d
  ON d.no_faktur = f.no_faktur
SET f.grand_total = ROUND( (d.total_sub - f.dp) * (1 + (f.ppn/100)), 2 );
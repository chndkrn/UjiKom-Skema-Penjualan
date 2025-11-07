-- PATCH: Kontrol stok otomatis pada transaksi penjualan
-- Jalankan di phpMyAdmin pada database: faktur_penjualan

DROP TRIGGER IF EXISTS trg_bi_detail_decrement_stock;
DROP TRIGGER IF EXISTS trg_bu_detail_adjust_stock;
DROP TRIGGER IF EXISTS trg_bd_detail_restore_stock;
DROP TRIGGER IF EXISTS trg_bd_faktur_restore_stock;

DELIMITER $$

CREATE TRIGGER trg_bi_detail_decrement_stock
BEFORE INSERT ON detail_faktur
FOR EACH ROW
BEGIN
  DECLARE cur_stock INT;
  SELECT stock INTO cur_stock FROM produk WHERE id_produk = NEW.id_produk FOR UPDATE;
  IF cur_stock IS NULL THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Produk tidak ditemukan';
  END IF;
  IF NEW.qty IS NULL OR NEW.qty <= 0 THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Qty harus > 0';
  END IF;
  IF cur_stock < NEW.qty THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Stok tidak cukup';
  END IF;
  UPDATE produk SET stock = stock - NEW.qty WHERE id_produk = NEW.id_produk;
END$$

CREATE TRIGGER trg_bu_detail_adjust_stock
BEFORE UPDATE ON detail_faktur
FOR EACH ROW
BEGIN
  DECLARE diff INT;
  DECLARE cur_stock INT;
  SET diff = NEW.qty - OLD.qty;
  IF diff <> 0 THEN
    SELECT stock INTO cur_stock FROM produk WHERE id_produk = NEW.id_produk FOR UPDATE;
    IF diff > 0 AND cur_stock < diff THEN
      SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Stok tidak cukup untuk penambahan qty';
    END IF;
    UPDATE produk SET stock = stock - diff WHERE id_produk = NEW.id_produk;
  END IF;
END$$

CREATE TRIGGER trg_bd_detail_restore_stock
BEFORE DELETE ON detail_faktur
FOR EACH ROW
BEGIN
  UPDATE produk SET stock = stock + OLD.qty WHERE id_produk = OLD.id_produk;
END$$

CREATE TRIGGER trg_bd_faktur_restore_stock
BEFORE DELETE ON faktur
FOR EACH ROW
BEGIN
  UPDATE produk p
  JOIN detail_faktur d ON d.id_produk = p.id_produk
  SET p.stock = p.stock + d.qty
  WHERE d.no_faktur = OLD.no_faktur;
END$$

DELIMITER ;

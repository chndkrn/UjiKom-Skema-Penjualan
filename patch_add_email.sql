-- Patch: tambahkan kolom email untuk perusahaan
ALTER TABLE perusahaan ADD COLUMN email VARCHAR(120) NULL AFTER fax;

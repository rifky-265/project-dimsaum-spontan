CREATE DATABASE IF NOT EXISTS dimsum_spontan;
USE dimsum_spontan;

--  TABEL MENU
CREATE TABLE menu (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  deskripsi TEXT,
  harga INT NOT NULL,
  kategori ENUM('Makanan','Minuman') NOT NULL,
  gambar VARCHAR(255),
  stok INT DEFAULT 0
);

--  TABEL PESANAN
CREATE TABLE pesanan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  meja VARCHAR(10) NOT NULL,
  total INT NOT NULL,
  metode_pembayaran ENUM('Tunai','QRIS') NOT NULL DEFAULT 'Tunai',
  status ENUM('Pending','Diproses','Selesai') DEFAULT 'Pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

--  TABEL DETAIL PESANAN
CREATE TABLE detail_pesanan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  pesanan_id INT NOT NULL,
  menu_id INT NOT NULL,
  qty INT NOT NULL,
  harga INT NOT NULL,
  FOREIGN KEY (pesanan_id) REFERENCES pesanan(id) ON DELETE CASCADE,
  FOREIGN KEY (menu_id) REFERENCES menu(id) ON DELETE CASCADE
);

--  TABEL LAPORAN PENJUALAN
CREATE TABLE laporan_penjualan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  tanggal DATE NOT NULL,
  total_penjualan DECIMAL(15,2) NOT NULL,
  dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

--  DATA MENU
INSERT INTO menu (nama, deskripsi, harga, kategori, gambar, stok) VALUES
('Dimsum Ayam', 'Dimsum ayam lembut dengan saus khas.', 15000, 'Makanan', 'dimsum_ayam.jpg', 20),
('Dimsum Udang', 'Dimsum isi udang segar.', 18000, 'Makanan', 'dimsum_udang.jpg', 20),
('Dimsum Mentai', 'Dimsum mentai dengan keju lumer.', 20000, 'Makanan', 'dimsum_mentai.jpg', 20),
('Dimsum Kepiting', 'Dimsum dengan isian kepiting gurih.', 22000, 'Makanan', 'dimsum_kepiting.jpg', 20),
('Siomay Ayam', 'Siomay ayam kenyal gurih.', 15000, 'Makanan', 'siomay_ayam.jpg', 20),
('Lumpia Udang', 'Lumpia isi udang renyah.', 17000, 'Makanan', 'lumpia_udang.jpg', 20),
('Pao Coklat', 'Bakpao isi coklat manis.', 12000, 'Makanan', 'pao_coklat.jpg', 20),
('Pao Pandan', 'Bakpao rasa pandan lembut.', 12000, 'Makanan', 'pao_pandan.jpg', 20),
('Hakau Udang', 'Dimsum hakau isi udang premium.', 22000, 'Makanan', 'hakau_udang.jpg', 20),

('Es Teh Manis', 'Teh manis dingin segar.', 8000, 'Minuman', 'es_teh_manis.jpg', 50),
('Es Jeruk', 'Es jeruk segar perasan asli.', 10000, 'Minuman', 'es_jeruk.jpg', 50),
('Air Mineral', 'Air mineral botol dingin.', 6000, 'Minuman', 'air_mineral.jpg', 50),
('Thai Tea', 'Thai tea original dengan susu kental.', 15000, 'Minuman', 'thai_tea.jpg', 50),
('Green Tea Latte', 'Matcha green tea dengan susu.', 18000, 'Minuman', 'green_tea_latte.jpg', 50),
('Kopi Susu Gula Aren', 'Kopi susu kekinian dengan gula aren.', 20000, 'Minuman', 'kopi_susu_gula_aren.jpg', 50);

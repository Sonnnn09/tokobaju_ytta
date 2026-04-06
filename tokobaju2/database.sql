
CREATE DATABASE IF NOT EXISTS db_tokobaju2;
USE db_tokobaju2;

CREATE TABLE users (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    username   VARCHAR(50)  NOT NULL UNIQUE,
    email      VARCHAR(100) NOT NULL UNIQUE,
    password   VARCHAR(255) NOT NULL,
    role       ENUM('admin', 'seller', 'user') NOT NULL DEFAULT 'user',
    status     ENUM('aktif', 'nonaktif') NOT NULL DEFAULT 'aktif',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE admin (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    user_id      INT NOT NULL UNIQUE,
    nama_lengkap VARCHAR(100),
    no_hp        VARCHAR(20),
    password     VARCHAR(255) NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);


CREATE TABLE sellers (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    user_id      INT NOT NULL UNIQUE,
    nama_toko    VARCHAR(100) NOT NULL,
    alamat_toko  TEXT,
    no_hp        VARCHAR(20),
    no_rekening  VARCHAR(50),
    nama_bank    VARCHAR(50),
    nama_pemilik VARCHAR(100),
    saldo        INT NOT NULL DEFAULT 0,
    status       ENUM('pending', 'aktif', 'ditolak', 'nonaktif') NOT NULL DEFAULT 'pending',
    created_at   DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);


CREATE TABLE products (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    seller_id  INT NOT NULL,
    nama       VARCHAR(100) NOT NULL,
    harga      INT NOT NULL,
    stok       INT NOT NULL DEFAULT 0,
    deskripsi  TEXT,
    gambar     VARCHAR(255) DEFAULT 'default.jpg',
    status     ENUM('aktif', 'nonaktif') NOT NULL DEFAULT 'aktif',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (seller_id) REFERENCES sellers(id) ON DELETE CASCADE
);


CREATE TABLE orders (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    user_id    INT NOT NULL,
    total      INT NOT NULL,
    alamat     TEXT NOT NULL,
    status     ENUM('pending', 'dikirim', 'selesai', 'dibatalkan') NOT NULL DEFAULT 'pending',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE order_items (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    order_id    INT NOT NULL,
    product_id  INT NOT NULL,
    seller_id   INT NOT NULL,
    nama_produk VARCHAR(100),
    harga       INT NOT NULL,
    qty         INT NOT NULL,
    FOREIGN KEY (order_id)   REFERENCES orders(id)   ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id)  ON DELETE CASCADE,
    FOREIGN KEY (seller_id)  REFERENCES sellers(id)   ON DELETE CASCADE
);

CREATE TABLE transaksi_saldo (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    seller_id  INT NOT NULL,
    order_id   INT,
    jumlah     INT NOT NULL,
    jenis      ENUM('masuk', 'keluar') NOT NULL,
    keterangan VARCHAR(255),
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (seller_id) REFERENCES sellers(id) ON DELETE CASCADE
);

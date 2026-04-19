CREATE TABLE mahasiswa (
    id BIGINT(20) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nim VARCHAR(255) NOT NULL,
    nama VARCHAR(255) NOT NULL,
    id_prodi VARCHAR(255) NULL,
    status_aktif ENUM('0', '1') DEFAULT '1',
    created_at TIMESTAMP NULL DEFAULT NULL,
    updated_at TIMESTAMP NULL DEFAULT NULL
);

INSERT INTO mahasiswa (nim, nama, id_prodi, status_aktif) 
VALUES ('250101099', 'Budi Utomo', '1', '1');

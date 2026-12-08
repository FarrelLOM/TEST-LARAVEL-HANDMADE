-- Active: 1792044129100@@absensikaryawan-farrellom21-a495.l.aivencloud.com@21044@proctoringdb3
use proctoringdb3;

CREATE TABLE mst_tim (
  tim_id   BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  tim_name VARCHAR(100) NOT NULL,
  PRIMARY KEY (tim_id)
)

CREATE TABLE pegawai (
  peg_id   BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  peg_nama VARCHAR(100) NULL,
  PRIMARY KEY (peg_id)
)

CREATE TABLE trx_tim_peg (
  tim_peg_id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  tim_id     BIGINT UNSIGNED NOT NULL,
  peg_id     BIGINT UNSIGNED NOT NULL,
  PRIMARY KEY (tim_peg_id),
  UNIQUE KEY uk_tim_peg (tim_id, peg_id),
  CONSTRAINT fk_trx_tim FOREIGN KEY (tim_id) REFERENCES mst_tim (tim_id) ON DELETE CASCADE,
  CONSTRAINT fk_trx_peg FOREIGN KEY (peg_id) REFERENCES pegawai (peg_id) ON DELETE CASCADE
)
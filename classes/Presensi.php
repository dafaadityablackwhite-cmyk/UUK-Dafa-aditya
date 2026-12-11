<?php
class Presensi extends BaseModel
{
    private ?int $id = null;
    private string $nisn = '';

    public function __construct(PDO $db)
    {
        parent::__construct($db);
    }

    public function getId(): ?int { return $this->id; }
    public function setId(?int $v): void { $this->id = $v; }
    public function getNisn(): string { return $this->nisn; }
    public function setNisn(string $v): void { $this->nisn = trim($v); }

    /** Semua log (INNER JOIN 3 tabel), terbaru di atas. */
    public function getAll(): array
    {
        return $this->search();
    }

    /** Rekap dengan filter. $f: tanggal (Y-m-d), id_kelas, q (nama/NISN). */
    public function search(array $f = []): array
    {
        $sql = 'SELECT p.id, s.nisn, s.nama, k.nama_kelas, p.tanggal_waktu
                FROM presensi p
                INNER JOIN siswa s ON p.nisn = s.nisn
                INNER JOIN kelas k ON s.id_kelas = k.id_kelas
                WHERE 1=1';
        $params = [];
        if (!empty($f['tanggal'])) {
            $sql .= ' AND DATE(p.tanggal_waktu) = :tgl';
            $params[':tgl'] = $f['tanggal'];
        }
        if (!empty($f['id_kelas'])) {
            $sql .= ' AND k.id_kelas = :kls';
            $params[':kls'] = (int) $f['id_kelas'];
        }
        if (!empty($f['q'])) {
            $sql .= ' AND (s.nama LIKE :q1 OR s.nisn LIKE :q2)';
            $params[':q1'] = '%' . $f['q'] . '%';
            $params[':q2'] = '%' . $f['q'] . '%';
        }
        $sql .= ' ORDER BY p.tanggal_waktu DESC, p.id DESC';
        $st = $this->db->prepare($sql);
        $st->execute($params);
        return $st->fetchAll();
    }

    /** Tap kartu: hanya NISN yang dikirim; id & tanggal_waktu diisi database. */
    public function tap(): int
    {
        
        $st = $this->db->prepare('INSERT INTO presensi (nisn) VALUES (:n)');
        $st->execute([':n' => $this->nisn]);
        return (int) $this->db->lastInsertId();
    }

    public function findDetail(int $id): ?array
    {
        $st = $this->db->prepare(
            'SELECT p.id, s.nisn, s.nama, k.nama_kelas, p.tanggal_waktu
             FROM presensi p
             INNER JOIN siswa s ON p.nisn = s.nisn
             INNER JOIN kelas k ON s.id_kelas = k.id_kelas
             WHERE p.id = :id'
        );
        $st->execute([':id' => $id]);
        return $st->fetch() ?: null;
    }

    public function delete(int $id): bool
    {
        $st = $this->db->prepare('DELETE FROM presensi WHERE id = :id');
        return $st->execute([':id' => $id]);
    }
}

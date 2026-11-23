<?php
class Kelas extends BaseModel
{
    private ?int $idKelas = null;
    private string $namaKelas = '';
    private string $jurusan = '';

    public function __construct(PDO $db)
    {
        parent::__construct($db);
    }

    // ---- getter & setter ----
    public function getIdKelas(): ?int { return $this->idKelas; }
    public function setIdKelas(?int $v): void { $this->idKelas = $v; }
    public function getNamaKelas(): string { return $this->namaKelas; }
    public function setNamaKelas(string $v): void { $this->namaKelas = trim($v); }
    public function getJurusan(): string { return $this->jurusan; }
    public function setJurusan(string $v): void { $this->jurusan = trim($v); }

    // ---- query ----
    public function getAll(): array
    {
        $sql = 'SELECT k.id_kelas, k.nama_kelas, k.jurusan, COUNT(s.nisn) AS jumlah_siswa
                FROM kelas k LEFT JOIN siswa s ON s.id_kelas = k.id_kelas
                GROUP BY k.id_kelas, k.nama_kelas, k.jurusan
                ORDER BY k.nama_kelas';
        return $this->db->query($sql)->fetchAll();
    }

    public function find(int $id): ?array
    {
        $st = $this->db->prepare('SELECT * FROM kelas WHERE id_kelas = :id');
        $st->execute([':id' => $id]);
        return $st->fetch() ?: null;
    }

    public function create(): bool
    {
        $st = $this->db->prepare('INSERT INTO kelas (nama_kelas, jurusan) VALUES (:n, :j)');
        return $st->execute([':n' => $this->namaKelas, ':j' => $this->jurusan]);
    }

    public function update(): bool
    {
        $st = $this->db->prepare('UPDATE kelas SET nama_kelas = :n, jurusan = :j WHERE id_kelas = :id');
        return $st->execute([':n' => $this->namaKelas, ':j' => $this->jurusan, ':id' => $this->idKelas]);
    }

    public function delete(int $id): bool
    {
        $st = $this->db->prepare('DELETE FROM kelas WHERE id_kelas = :id');
        return $st->execute([':id' => $id]);
    }

    public function countSiswa(int $id): int
    {
        $st = $this->db->prepare('SELECT COUNT(*) FROM siswa WHERE id_kelas = :id');
        $st->execute([':id' => $id]);
        return (int) $st->fetchColumn();
    }

    public function namaExists(string $nama, ?int $exceptId = null): bool
    {
        $st = $this->db->prepare('SELECT COUNT(*) FROM kelas WHERE nama_kelas = :n AND id_kelas <> :id');
        $st->execute([':n' => $nama, ':id' => $exceptId ?? 0]);
        return (int) $st->fetchColumn() > 0;
    }

    /** Validasi sisi server; hasil: [kolom => pesan] */
    public function validate(): array
    {
        $err = [];
        if ($this->namaKelas === '') {
            $err['nama_kelas'] = 'Nama kelas wajib diisi.';
        } elseif (mb_strlen($this->namaKelas) > 20) {
            $err['nama_kelas'] = 'Nama kelas maksimal 20 karakter.';
        } elseif ($this->namaExists($this->namaKelas, $this->idKelas)) {
            $err['nama_kelas'] = 'Nama kelas sudah digunakan.';
        }
        if ($this->jurusan === '') {
            $err['jurusan'] = 'Jurusan wajib diisi.';
        } elseif (mb_strlen($this->jurusan) > 50) {
            $err['jurusan'] = 'Jurusan maksimal 50 karakter.';
        }
        return $err;
    }
}

<?php
class Siswa extends BaseModel
{
    private string $nisn = '';
    private string $nama = '';
    private ?string $alamat = null;
    private ?int $idKelas = null;

    public function __construct(PDO $db)
    {
        parent::__construct($db);
    }

    public function getNisn(): string { return $this->nisn; }
    public function setNisn(string $v): void { $this->nisn = trim($v); }
    public function getNama(): string { return $this->nama; }
    public function setNama(string $v): void { $this->nama = trim($v); }
    public function getAlamat(): ?string { return $this->alamat; }
    public function setAlamat(?string $v): void
    {
        $v = $v === null ? '' : trim($v);
        $this->alamat = $v === '' ? null : $v;
    }
    public function getIdKelas(): ?int { return $this->idKelas; }
    public function setIdKelas(?int $v): void { $this->idKelas = $v; }

    /** Daftar siswa + nama kelas (INNER JOIN), opsional pencarian nama/NISN. */
    public function getAll(string $keyword = ''): array
    {
        $sql = 'SELECT s.nisn, s.nama, s.alamat, k.nama_kelas
                FROM siswa s INNER JOIN kelas k ON s.id_kelas = k.id_kelas';
        $params = [];
        if ($keyword !== '') {
            $sql .= ' WHERE s.nama LIKE :kw OR s.nisn LIKE :kw2';
            $params = [':kw' => "%$keyword%", ':kw2' => "%$keyword%"];
        }
        $sql .= ' ORDER BY s.nama';
        $st = $this->db->prepare($sql);
        $st->execute($params);
        return $st->fetchAll();
    }

    public function find(string $nisn): ?array
    {
        $st = $this->db->prepare('SELECT * FROM siswa WHERE nisn = :n');
        $st->execute([':n' => $nisn]);
        return $st->fetch() ?: null;
    }

    public function create(): bool
    {
        $st = $this->db->prepare('INSERT INTO siswa (nisn, nama, alamat, id_kelas) VALUES (:n, :nm, :a, :k)');
        return $st->execute([':n' => $this->nisn, ':nm' => $this->nama, ':a' => $this->alamat, ':k' => $this->idKelas]);
    }

    public function update(): bool
    {
        $st = $this->db->prepare('UPDATE siswa SET nama = :nm, alamat = :a, id_kelas = :k WHERE nisn = :n');
        return $st->execute([':n' => $this->nisn, ':nm' => $this->nama, ':a' => $this->alamat, ':k' => $this->idKelas]);
    }

    public function delete(string $nisn): bool
    {
        $st = $this->db->prepare('DELETE FROM siswa WHERE nisn = :n');
        return $st->execute([':n' => $nisn]);
    }

    public function nisnExists(string $nisn): bool
    {
        return $this->find($nisn) !== null;
    }

    public function validate(bool $isNew): array
    {
        $err = [];
        if (!preg_match('/^\d{10}$/', $this->nisn)) {
            $err['nisn'] = 'NISN wajib 10 digit angka.';
        } elseif ($isNew && $this->nisnExists($this->nisn)) {
            $err['nisn'] = 'NISN sudah terdaftar.';
        }
        if ($this->nama === '') {
            $err['nama'] = 'Nama wajib diisi.';
        } elseif (mb_strlen($this->nama) > 100) {
            $err['nama'] = 'Nama maksimal 100 karakter.';
        }
        if ($this->alamat !== null && mb_strlen($this->alamat) > 255) {
            $err['alamat'] = 'Alamat maksimal 255 karakter.';
        }
        if ($this->idKelas === null) {
            $err['id_kelas'] = 'Kelas wajib dipilih.';
        } elseif ((new Kelas($this->db))->find($this->idKelas) === null) {
            $err['id_kelas'] = 'Kelas yang dipilih tidak ada.';
        }
        return $err;
    }
}

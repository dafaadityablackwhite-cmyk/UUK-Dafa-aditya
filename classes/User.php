<?php
class User extends BaseModel
{
    public function getAll(): array
    {
        return $this->db->query('SELECT id_user, username FROM users')->fetchAll();
    }

    public function findByUsername(string $username): ?array
    {
        $st = $this->db->prepare('SELECT * FROM users WHERE username = :u LIMIT 1');
        $st->execute([':u' => $username]);
        return $st->fetch() ?: null;
    }

    /** Mengembalikan data user jika login benar, null jika salah. */
    public function attempt(string $username, string $password): ?array
    {
        $user = $this->findByUsername($username);
        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return null;
    }
}

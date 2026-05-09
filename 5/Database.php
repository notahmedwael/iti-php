<?php
class Database {
    private PDO $pdo;

    public function __construct(string $path = 'users.db') {
        $this->pdo = new PDO("sqlite:" . $path);
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $this->createTableIfNeeded();
    }

    private function createTableIfNeeded(): void {
        $this->pdo->exec("CREATE TABLE IF NOT EXISTS users (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL,
            email TEXT UNIQUE NOT NULL,
            password TEXT NOT NULL,
            room_no TEXT,
            exit_status INTEGER DEFAULT 0,
            profile_pic TEXT
        )");
    }

    public function fetchAllUsers(): array {
        return $this->pdo->query("SELECT * FROM users")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getUserById(int $id): ?array {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$id]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        return $user === false ? null : $user;
    }

    public function deleteUser(int $id): bool {
        $stmt = $this->pdo->prepare("DELETE FROM users WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function insertUser(string $name, string $email, string $passwordHash, string $room, int $exitInt): int {
        $sql = "INSERT INTO users (name, email, password, room_no, exit_status) VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$name, $email, $passwordHash, $room, $exitInt]);
        return (int)$this->pdo->lastInsertId();
    }

    public function updateProfilePic(int $id, string $path): bool {
        $stmt = $this->pdo->prepare("UPDATE users SET profile_pic = ? WHERE id = ?");
        return $stmt->execute([$path, $id]);
    }

    public function updateUser(int $id, string $name, string $room): bool {
        $stmt = $this->pdo->prepare("UPDATE users SET name = ?, room_no = ? WHERE id = ?");
        return $stmt->execute([$name, $room, $id]);
    }
}

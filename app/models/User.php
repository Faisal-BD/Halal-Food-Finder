<?php
class User
{
    private mysqli $db;

    public function __construct()
    {
        $this->db = getDB();
    }

    public function register(string $name, string $email, string $password, string $country): bool
    {
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $this->db->prepare(
            "INSERT INTO users (name, email, password, country) VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("ssss", $name, $email, $hash, $country);
        return $stmt->execute();
    }

    public function findByEmail(string $email): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc() ?: null;
    }

    public function getAll(): array
    {
        $result = $this->db->query("SELECT * FROM users ORDER BY created_at DESC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    /** Image filenames belonging to a user's restaurants (for cleanup before delete). */
    public function restaurantImages(int $id): array
    {
        $stmt = $this->db->prepare(
            "SELECT image FROM restaurants WHERE user_id = ? AND image IS NOT NULL AND image <> ''"
        );
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return array_column($stmt->get_result()->fetch_all(MYSQLI_ASSOC), 'image');
    }

    /** Delete a non-admin user. Their restaurants cascade automatically. */
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM users WHERE id = ? AND role != 'admin'");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}

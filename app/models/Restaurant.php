<?php
class Restaurant
{
    private mysqli $db;

    public function __construct()
    {
        $this->db = getDB();
    }

    public function add(array $data, int $userId): bool
    {
        $stmt = $this->db->prepare(
            "INSERT INTO restaurants
                (user_id, name, address, city, country, cuisine, phone, description, image)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param(
            "issssssss",
            $userId, $data['name'], $data['address'], $data['city'], $data['country'],
            $data['cuisine'], $data['phone'], $data['description'], $data['image']
        );
        return $stmt->execute();
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE restaurants
                SET name=?, address=?, city=?, country=?, cuisine=?, phone=?,
                    description=?, status=?, image=?
              WHERE id=?"
        );
        $stmt->bind_param(
            "sssssssssi",
            $data['name'], $data['address'], $data['city'], $data['country'], $data['cuisine'],
            $data['phone'], $data['description'], $data['status'], $data['image'], $id
        );
        return $stmt->execute();
    }

    /**
     * Approved restaurants, with optional filters and row limit.
     */
    public function getApproved(
        ?string $country = null,
        ?string $city = null,
        ?string $search = null,
        ?string $cuisine = null,
        ?int $limit = null
    ): array {
        $sql    = "SELECT r.*, u.name AS added_by
                     FROM restaurants r
                     JOIN users u ON r.user_id = u.id
                    WHERE r.status = 'approved'";
        $params = [];
        $types  = "";

        if ($country) { $sql .= " AND r.country LIKE ?"; $params[] = "%{$country}%"; $types .= "s"; }
        if ($city)    { $sql .= " AND r.city LIKE ?";    $params[] = "%{$city}%";    $types .= "s"; }
        if ($cuisine) { $sql .= " AND r.cuisine = ?";    $params[] = $cuisine;       $types .= "s"; }
        if ($search) {
            $sql .= " AND (r.name LIKE ? OR r.description LIKE ? OR r.city LIKE ? OR r.cuisine LIKE ?)";
            array_push($params, "%{$search}%", "%{$search}%", "%{$search}%", "%{$search}%");
            $types .= "ssss";
        }

        $sql .= " ORDER BY r.created_at DESC";

        if ($limit !== null) {
            $sql .= " LIMIT ?";
            $params[] = $limit;
            $types   .= "i";
        }

        $stmt = $this->db->prepare($sql);
        if ($params) {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            "SELECT r.*, u.name AS added_by
               FROM restaurants r
               JOIN users u ON r.user_id = u.id
              WHERE r.id = ?"
        );
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc() ?: null;
    }

    public function getAll(): array
    {
        $result = $this->db->query(
            "SELECT r.*, u.name AS added_by
               FROM restaurants r
               JOIN users u ON r.user_id = u.id
              ORDER BY r.created_at DESC"
        );
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function updateStatus(int $id, string $status): bool
    {
        $stmt = $this->db->prepare("UPDATE restaurants SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $status, $id);
        return $stmt->execute();
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM restaurants WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    /** Distinct countries that currently have approved listings. */
    public function getCountries(): array
    {
        $result = $this->db->query(
            "SELECT DISTINCT country FROM restaurants WHERE status = 'approved' ORDER BY country"
        );
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    /** Distinct cuisines that currently have approved listings. */
    public function getCuisines(): array
    {
        $result = $this->db->query(
            "SELECT DISTINCT cuisine
               FROM restaurants
              WHERE status = 'approved' AND cuisine IS NOT NULL AND cuisine <> ''
              ORDER BY cuisine"
        );
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    /** Public headline numbers for the homepage. */
    public function getPublicStats(): array
    {
        $row = $this->db->query(
            "SELECT COUNT(*) AS restaurants, COUNT(DISTINCT country) AS countries
               FROM restaurants WHERE status = 'approved'"
        )->fetch_assoc();

        return [
            'restaurants' => (int) ($row['restaurants'] ?? 0),
            'countries'   => (int) ($row['countries'] ?? 0),
        ];
    }

    /** Aggregate counts for the admin dashboard. */
    public function getCounts(): array
    {
        return [
            'total'    => (int) $this->db->query("SELECT COUNT(*) c FROM restaurants")->fetch_assoc()['c'],
            'pending'  => (int) $this->db->query("SELECT COUNT(*) c FROM restaurants WHERE status='pending'")->fetch_assoc()['c'],
            'approved' => (int) $this->db->query("SELECT COUNT(*) c FROM restaurants WHERE status='approved'")->fetch_assoc()['c'],
            'users'    => (int) $this->db->query("SELECT COUNT(*) c FROM users WHERE role='user'")->fetch_assoc()['c'],
        ];
    }
}

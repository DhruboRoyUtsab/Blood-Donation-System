<?php
/**
 * User Model
 * Handles all database logic related to users
 * (Admin / Donor / Requester) — Authentication lives here.
 */
class User extends Model
{
    public function findByEmail(string $email)
    {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch();
    }

    public function findById(int $id)
    {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function findByRememberToken(string $token)
    {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE remember_token = ?");
        $stmt->execute([hash('sha256', $token)]);
        return $stmt->fetch();
    }

    public function create(array $data): bool
    {
        $stmt = $this->db->prepare(
            "INSERT INTO users (name, email, password, role, blood_group, phone, address)
             VALUES (:name, :email, :password, :role, :blood_group, :phone, :address)"
        );
        return $stmt->execute([
            ':name'        => $data['name'],
            ':email'       => $data['email'],
            ':password'    => password_hash($data['password'], PASSWORD_DEFAULT),
            ':role'        => $data['role'],
            ':blood_group' => $data['blood_group'] ?: null,
            ':phone'       => $data['phone'] ?: null,
            ':address'     => $data['address'] ?: null,
        ]);
    }

    public function updateProfile(int $id, array $data): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE users SET name=:name, phone=:phone, address=:address,
             blood_group=:blood_group WHERE id=:id"
        );
        return $stmt->execute([
            ':name'        => $data['name'],
            ':phone'       => $data['phone'],
            ':address'     => $data['address'],
            ':blood_group' => $data['blood_group'],
            ':id'          => $id,
        ]);
    }

    public function updatePassword(int $id, string $newPassword): bool
    {
        $stmt = $this->db->prepare("UPDATE users SET password=:p WHERE id=:id");
        return $stmt->execute([
            ':p'  => password_hash($newPassword, PASSWORD_DEFAULT),
            ':id' => $id,
        ]);
    }

    public function setRememberToken(int $id, string $hashedToken): bool
    {
        $stmt = $this->db->prepare("UPDATE users SET remember_token=:t WHERE id=:id");
        return $stmt->execute([':t' => $hashedToken, ':id' => $id]);
    }

    public function clearRememberToken(int $id): bool
    {
        $stmt = $this->db->prepare("UPDATE users SET remember_token=NULL WHERE id=:id");
        return $stmt->execute([':id' => $id]);
    }

    public function toggleAvailability(int $id, int $available): bool
    {
        $stmt = $this->db->prepare("UPDATE users SET is_available=:a WHERE id=:id");
        return $stmt->execute([':a' => $available, ':id' => $id]);
    }

    public function setLastDonationDate(int $id, string $date): bool
    {
        $stmt = $this->db->prepare("UPDATE users SET last_donation_date=:d WHERE id=:id");
        return $stmt->execute([':d' => $date, ':id' => $id]);
    }

    /** Find available donors, optionally filtered by blood group */
    public function findAvailableDonors(?string $bloodGroup = null): array
    {
        if ($bloodGroup) {
            $stmt = $this->db->prepare(
                "SELECT * FROM users WHERE role='donor' AND is_available=1
                 AND blood_group=:bg AND status='active' ORDER BY name"
            );
            $stmt->execute([':bg' => $bloodGroup]);
        } else {
            $stmt = $this->db->query(
                "SELECT * FROM users WHERE role='donor' AND is_available=1
                 AND status='active' ORDER BY name"
            );
        }
        return $stmt->fetchAll();
    }

    public function allUsers(): array
    {
        $stmt = $this->db->query("SELECT * FROM users ORDER BY created_at DESC");
        return $stmt->fetchAll();
    }

    public function setStatus(int $id, string $status): bool
    {
        $stmt = $this->db->prepare("UPDATE users SET status=:s WHERE id=:id");
        return $stmt->execute([':s' => $status, ':id' => $id]);
    }

    public function countByRole(string $role): int
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM users WHERE role=:r");
        $stmt->execute([':r' => $role]);
        return (int) $stmt->fetchColumn();
    }
}

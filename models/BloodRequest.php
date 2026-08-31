<?php
/**
 * BloodRequest Model
 * Handles blood requests created by "requester" users.
 */
class BloodRequest extends Model
{
    public function create(array $data): bool
    {
        $stmt = $this->db->prepare(
            "INSERT INTO blood_requests
                (requester_id, patient_name, blood_group, units_needed, hospital, urgency, additional_info)
             VALUES (:requester_id, :patient_name, :blood_group, :units_needed, :hospital, :urgency, :info)"
        );
        return $stmt->execute([
            ':requester_id'  => $data['requester_id'],
            ':patient_name'  => $data['patient_name'],
            ':blood_group'   => $data['blood_group'],
            ':units_needed'  => $data['units_needed'],
            ':hospital'      => $data['hospital'],
            ':urgency'       => $data['urgency'],
            ':info'          => $data['additional_info'],
        ]);
    }

    public function findById(int $id)
    {
        $stmt = $this->db->prepare("SELECT * FROM blood_requests WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function allByRequester(int $requesterId): array
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM blood_requests WHERE requester_id=? ORDER BY created_at DESC"
        );
        $stmt->execute([$requesterId]);
        return $stmt->fetchAll();
    }

    /** All open (pending/matched) requests that a donor could respond to */
    public function allOpenRequests(?string $bloodGroup = null): array
    {
        $sql = "SELECT r.*, u.name AS requester_name, u.phone AS requester_phone
                FROM blood_requests r
                JOIN users u ON u.id = r.requester_id
                WHERE r.status IN ('pending','matched')";
        $params = [];
        if ($bloodGroup) {
            $sql .= " AND r.blood_group = :bg";
            $params[':bg'] = $bloodGroup;
        }
        $sql .= " ORDER BY FIELD(r.urgency,'critical','high','medium','low'), r.created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function allRequests(): array
    {
        $stmt = $this->db->query(
            "SELECT r.*, u.name AS requester_name FROM blood_requests r
             JOIN users u ON u.id = r.requester_id
             ORDER BY r.created_at DESC"
        );
        return $stmt->fetchAll();
    }

    public function updateStatus(int $id, string $status): bool
    {
        $stmt = $this->db->prepare("UPDATE blood_requests SET status=:s WHERE id=:id");
        return $stmt->execute([':s' => $status, ':id' => $id]);
    }

    public function countByStatus(string $status): int
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM blood_requests WHERE status=:s");
        $stmt->execute([':s' => $status]);
        return (int) $stmt->fetchColumn();
    }
}

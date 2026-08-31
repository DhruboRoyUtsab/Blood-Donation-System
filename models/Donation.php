<?php
/**
 * Donation Model
 * Represents a donor's pledge/response to a specific blood request.
 */
class Donation extends Model
{
    public function create(int $donorId, int $requestId): bool
    {
        // prevent duplicate pledge by the same donor on the same request
        $check = $this->db->prepare(
            "SELECT id FROM donations WHERE donor_id=? AND request_id=? AND status='pledged'"
        );
        $check->execute([$donorId, $requestId]);
        if ($check->fetch()) {
            return false;
        }

        $stmt = $this->db->prepare(
            "INSERT INTO donations (donor_id, request_id, status) VALUES (?, ?, 'pledged')"
        );
        $ok = $stmt->execute([$donorId, $requestId]);

        if ($ok) {
            // mark the request as "matched" so requester knows a donor responded
            $this->db->prepare("UPDATE blood_requests SET status='matched' WHERE id=?")
                      ->execute([$requestId]);
        }
        return $ok;
    }

    public function allByDonor(int $donorId): array
    {
        $stmt = $this->db->prepare(
            "SELECT d.*, r.patient_name, r.blood_group, r.hospital, r.urgency, r.status AS request_status
             FROM donations d
             JOIN blood_requests r ON r.id = d.request_id
             WHERE d.donor_id = ?
             ORDER BY d.created_at DESC"
        );
        $stmt->execute([$donorId]);
        return $stmt->fetchAll();
    }

    public function allByRequest(int $requestId): array
    {
        $stmt = $this->db->prepare(
            "SELECT d.*, u.name AS donor_name, u.phone AS donor_phone, u.blood_group
             FROM donations d
             JOIN users u ON u.id = d.donor_id
             WHERE d.request_id = ?
             ORDER BY d.created_at ASC"
        );
        $stmt->execute([$requestId]);
        return $stmt->fetchAll();
    }

    public function markCompleted(int $donationId, string $date): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE donations SET status='completed', donation_date=:d WHERE id=:id"
        );
        return $stmt->execute([':d' => $date, ':id' => $donationId]);
    }

    public function countCompletedByDonor(int $donorId): int
    {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM donations WHERE donor_id=? AND status='completed'"
        );
        $stmt->execute([$donorId]);
        return (int) $stmt->fetchColumn();
    }

    public function countAll(): int
    {
        return (int) $this->db->query("SELECT COUNT(*) FROM donations")->fetchColumn();
    }
}

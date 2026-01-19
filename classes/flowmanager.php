<?php
require_once "flow.php";

class FlowManager {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function addflow(flow $flow){
        $stmt = $this->conn->prepare(
            "INSERT INTO flows (user_id, type, title, amount)
             VALUES (?, ?, ?, ?)"
        );
        $stmt->execute([
            $flow->user_id,
            $flow->type,        // ENUM value: Revenue/Expenditure
            $flow->description,
            $flow->amount
        ]);
    }

    public function deleteflow($id){
        $stmt = $this->conn->prepare("DELETE FROM flows WHERE id=?");
        $stmt->execute([$id]);
    }

    public function getFlows($user_id, $search = ''){
        $query = "
            SELECT * FROM flows
            WHERE user_id = ?
            AND (title LIKE ? OR type LIKE ?)
            ORDER BY created_at DESC
        ";
        $stmt = $this->conn->prepare($query);
        $searchTerm = "%$search%";
        $stmt->execute([$user_id, $searchTerm, $searchTerm]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getSummary($user_id){
        $sql = "
            SELECT
                SUM(CASE WHEN type='income' THEN amount ELSE 0 END) AS cash_in,
                SUM(CASE WHEN type='expense' THEN amount ELSE 0 END) AS drains
            FROM flows
            WHERE user_id = ?
        ";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$user_id]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        $cashIn = $data['cash_in'] ?? 0;
        $drains = $data['drains'] ?? 0;

        return [
            'cash_in' => $cashIn,
            'drains' => $drains,
            'balance' => $cashIn - $drains
        ];
    }
}
?>

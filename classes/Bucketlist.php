<?php
class Bucketlist {
    private $db;
    public function __construct($db)
    {
        $this->db = $db;
    }

    public function getAll() {
        $sql = "SELECT * FROM bucketlist_items";
        $result = $this->db->query($sql);
        return $result;
    }

    public function add($name, $description, $priority) {
        $sql = "INSERT INTO bucketlist_items (name, description, priority) VALUES (?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("ssi", $name, $description, $priority);
        return $stmt->execute();
    }

    public function delete($id) {
$sql = "DELETE FROM bucketlist_items WHERE id = ?";
$stmt = $this->db->prepare($sql);
$stmt->bind_param("i", $id);
return $stmt->execute();
    }
}



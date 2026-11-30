<?php
//Klassen som kommer hantera önskningarna i databasen
class Bucketlist {
    private $db;
    //Tar emot och sparar databasanslutningen
    public function __construct($db)
    {
        $this->db = $db;
    }
//Hämtar alla önskningarna från databasen
    public function getAll() {
        $sql = "SELECT * FROM bucketlist_items";
        $result = $this->db->query($sql);
        return $result;
    }
//Lägger till nya önskningar
//Frågetecken är place holders för värdena
    public function add($name, $description, $priority) {
        $sql = "INSERT INTO bucketlist_items (name, description, priority) VALUES (?, ?, ?)";
        //Förbereder SQL-frågan
        $stmt = $this->db->prepare($sql);
        //Kopplar variablerna till place holders
        //ssi står för string string int
        $stmt->bind_param("ssi", $name, $description, $priority);
        //Om det lyckas så returneras detta
        return $stmt->execute();
    }
//Raderar önskningar med hjälp av id
    public function delete($id) {
$sql = "DELETE FROM bucketlist_items WHERE id = ?";
$stmt = $this->db->prepare($sql);
$stmt->bind_param("i", $id);
return $stmt->execute();
    }
}



<?php
class Milestone {
    private $conn;

    public function __construct($db){
        $this->conn = $db;
    }

    public function getByProject($id){
        $stmt = $this->conn->prepare("SELECT * FROM milestones WHERE project_id=?");
        $stmt->bind_param("i",$id);
        $stmt->execute();
        return $stmt->get_result();
    }
}
?>
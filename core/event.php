<?php
class Event{
    private $conn;
    private $table_event = 'events';
    private $table_body = 'bodies';
    private $table_picture = 'pictures';

    public function __construct($db){
        $this->conn = $db;
    } 

    public function get_all_events(){
        $query = 'SELECT * FROM '.$this->table_event;

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt;
    }

    public function get_all_bodies(){
        $query = 'SELECT * FROM '.$this->table_body;

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt;
    }

    public function get_all_pictures(){
        $query = 'SELECT * FROM '.$this->table_picture;

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt;
    }

    public function get_events_by_year_and_region($year, $region){
        $query = 'SELECT * FROM '.$this->table_event.' WHERE :year BETWEEN year_begin AND year_end AND (id_region = :region OR id_region = 26)';
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':year', $year);
        $stmt->bindParam(':region', $region);
    
        $stmt->execute();
    
        return $stmt;
    }

    public function get_events_by_year($year){
        $query = 'SELECT * FROM '.$this->table_event.' WHERE :year BETWEEN year_begin AND year_end';
    
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':year', $year);
        $stmt->execute();
    
        return $stmt;
    }
}
?>
<?php
class User {
    private $conn;
    private $table_name = "users";

    public $id;
    public $name;
    public $email;
    public $phone;
    public $status;
    public $created_at;
    public $updated_at;

    public function __construct($db) {
        $this->conn = $db;
    }

    // GET all users
    public function read() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // GET single user
    public function readOne() {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = ? LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if($row) {
            $this->name = $row['name'];
            $this->email = $row['email'];
            $this->phone = $row['phone'];
            $this->status = $row['status'];
            $this->created_at = $row['created_at'];
            $this->updated_at = $row['updated_at'];
            return true;
        }
        return false;
    }

    // POST - Create user
    public function create() {
        $query = "INSERT INTO " . $this->table_name . " 
                 SET name=:name, email=:email, phone=:phone, status=:status";
        
        $stmt = $this->conn->prepare($query);

        // sanitize
        $this->name = htmlspecialchars(strip_tags($this->name));
        $this->email = htmlspecialchars(strip_tags($this->email));
        $this->phone = htmlspecialchars(strip_tags($this->phone));
        $this->status = htmlspecialchars(strip_tags($this->status));

        // bind data
        $stmt->bindParam(":name", $this->name);
        $stmt->bindParam(":email", $this->email);
        $stmt->bindParam(":phone", $this->phone);
        $stmt->bindParam(":status", $this->status);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // PUT - Update entire user
    public function update() {
        $query = "UPDATE " . $this->table_name . " 
                 SET name=:name, email=:email, phone=:phone, status=:status 
                 WHERE id=:id";
        
        $stmt = $this->conn->prepare($query);

        // sanitize
        $this->name = htmlspecialchars(strip_tags($this->name));
        $this->email = htmlspecialchars(strip_tags($this->email));
        $this->phone = htmlspecialchars(strip_tags($this->phone));
        $this->status = htmlspecialchars(strip_tags($this->status));
        $this->id = htmlspecialchars(strip_tags($this->id));

        // bind data
        $stmt->bindParam(":name", $this->name);
        $stmt->bindParam(":email", $this->email);
        $stmt->bindParam(":phone", $this->phone);
        $stmt->bindParam(":status", $this->status);
        $stmt->bindParam(":id", $this->id);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // PATCH - Partial update
    public function patch() {
        $query = "UPDATE " . $this->table_name . " SET ";
        $fields = [];
        $params = [];

        if(!empty($this->name)) {
            $fields[] = "name=:name";
            $params[':name'] = htmlspecialchars(strip_tags($this->name));
        }
        if(!empty($this->email)) {
            $fields[] = "email=:email";
            $params[':email'] = htmlspecialchars(strip_tags($this->email));
        }
        if(!empty($this->phone)) {
            $fields[] = "phone=:phone";
            $params[':phone'] = htmlspecialchars(strip_tags($this->phone));
        }
        if(!empty($this->status)) {
            $fields[] = "status=:status";
            $params[':status'] = htmlspecialchars(strip_tags($this->status));
        }

        if(empty($fields)) {
            return false;
        }

        $query .= implode(", ", $fields) . " WHERE id=:id";
        $params[':id'] = htmlspecialchars(strip_tags($this->id));

        $stmt = $this->conn->prepare($query);
        
        foreach($params as $key => &$value) {
            $stmt->bindParam($key, $value);
        }

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // DELETE user
    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }
}
?>
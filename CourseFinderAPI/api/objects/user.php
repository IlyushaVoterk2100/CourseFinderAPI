<?php 

class User {
    private $conn;
    private $table_name = "kretov_users";
    public $id;
    public $name;
    public $surname;
    public $lastname;
    public $email;
    public $password;
    public $role;

    public function __construct($db) {
        $this->conn = $db;
    }

    function check_password() {
        $query = "SELECT * FROM kretov_users WHERE email = ?";
        $stmt = $this->conn->prepare($query);
        $this->email = htmlspecialchars(strip_tags($this->email));
        $stmt->bindParam(1, $this->email);
        $stmt->execute();
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            if ($row["email"] && password_verify($this->password, $row['password'])) {
                $this->role = $row['role'];
                return true;
            }
        }
        return false;   
    }

    function count() {
        $query = "SELECT COUNT(*) as total_rows FROM kretov_courses";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row["total_rows"];
    }

    function read() {
        $query = "SELECT u.user_id, u.surname, name, u.lastname, u.email, r.role FROM kretov_users u LEFT JOIN kretov_roles r ON u.role = r.id";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    function read_one() {
        $query = "SELECT u.user_id, u.surname, name, u.lastname, u.email, r.role FROM kretov_users u LEFT JOIN kretov_roles r ON u.role = r.id WHERE u.user_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        $this->id = $row["user_id"];
        $this->surname = $row["surname"];
        $this->name = $row["name"];
        $this->lastname = $row["lastname"];
        $this->email = $row["email"];
        $this->role = $row["role"];
    }

    function read_paging($from_record_num, $records_per_page) {
        $query = "SELECT u.user_id, u.surname, name, u.lastname, u.email, r.role FROM kretov_users u LEFT JOIN kretov_roles r ON u.role = r.id GROUP BY u.user_id ORDER BY u.user_id DESC LIMIT ?, ?";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(1, $from_record_num, PDO::PARAM_INT);
        $stmt->bindParam(2, $records_per_page, PDO::PARAM_INT);

        $stmt->execute();
        return $stmt;
    }

    function create() {
        $query = "INSERT INTO kretov_users SET name=:name, surname=:surname, lastname=:lastname, email=:email, password=:password, role=:role";
        $stmt = $this->conn->prepare($query);

        $this->name = htmlspecialchars(strip_tags($this->name));
        $this->surname = htmlspecialchars(strip_tags($this->surname));
        $this->lastname = htmlspecialchars(strip_tags($this->lastname));
        $this->email = htmlspecialchars(strip_tags($this->email));
        $this->password = htmlspecialchars(strip_tags($this->password));
        $this->role= htmlspecialchars(strip_tags($this->role));
        
        $stmt->bindParam(":name", $this->name);
        $stmt->bindParam(":surname", $this->surname);
        $stmt->bindParam(":lastname", $this->lastname);
        $stmt->bindParam(":email", $this->email);
        $stmt->bindParam(":password", $this->password);
        $stmt->bindParam(":role", $this->role);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    function update() {
        $query = "UPDATE kretov_users SET name=:name, surname=:surname, lastname=:lastname, email=:email, role=:role WHERE user_id = :id";
        $stmt = $this->conn->prepare($query);

        $this->name = htmlspecialchars(strip_tags($this->name));
        $this->surname = htmlspecialchars(strip_tags($this->surname));
        $this->lastname = htmlspecialchars(strip_tags($this->lastname));
        $this->email = htmlspecialchars(strip_tags($this->email));
        $this->role = htmlspecialchars(strip_tags($this->role));

        $stmt->bindParam(":id", $this->id);
        $stmt->bindParam(":name", $this->name);
        $stmt->bindParam(":surname", $this->surname);
        $stmt->bindParam(":lastname", $this->lastname);
        $stmt->bindParam(":email", $this->email);
        $stmt->bindParam(":role", $this->role);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    function delete() {
        $query = "DELETE FROM kretov_users WHERE user_id = ?";
        $stmt = $this->conn->prepare($query);
        $this->id = htmlspecialchars(strip_tags($this->id));
        $stmt->bindParam(1, $this->id);
        if ($stmt->execute()){
            return true;
        }
        return false;
    }
}

?>
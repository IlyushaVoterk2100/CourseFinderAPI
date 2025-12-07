<?php 

class Course {
    private $conn;
    private $table_name = "kretov_courses";

    public $id;
    public $name;
    public $discr;
    public $fulldiscr;
    public $preview;
    public $author;
    public $users_email;

    public function __construct($db) {
        $this->conn = $db;
    }

    function read() {
        $query = "SELECT c.course_id, c.name, c.discr, c.fulldiscr, CONCAT(a.surname, ' ', a.name, ' ', a.lastname) AS author, c.preview, GROUP_CONCAT(u.surname, ' ', u.name, ' ', u.lastname SEPARATOR ', ') AS users FROM kretov_courses c LEFT JOIN kretov_userscourses uc ON uc.course_id = c.course_id LEFT JOIN kretov_users a ON c.author = a.user_id LEFT JOIN kretov_users u ON uc.user_id = u.user_id GROUP BY c.course_id";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    function read_one() {
        $query = "SELECT c.course_id, c.name, c.discr, c.fulldiscr, CONCAT(a.surname, ' ', a.name, ' ', a.lastname) AS author, c.preview, GROUP_CONCAT(u.surname, ' ', u.name, ' ', u.lastname SEPARATOR ', ') AS users FROM kretov_courses c LEFT JOIN kretov_userscourses uc ON uc.course_id = c.course_id LEFT JOIN kretov_users a ON c.author = a.user_id LEFT JOIN kretov_users u ON uc.user_id = u.user_id WHERE c.course_id = ? GROUP BY c.course_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        $this->name = $row["name"];
        $this->discr = $row["discr"];
        $this->fulldiscr = $row["fulldiscr"];
        $this->author = $row["author"];
        $this->preview = $row["preview"];
        $this->users = $row["users"];
    }

    function read_paging($from_record_num, $records_per_page) {
        $query = "SELECT c.course_id, c.name, c.discr, c.fulldiscr, CONCAT(a.surname, ' ', a.name, ' ', a.lastname) AS author, c.preview, GROUP_CONCAT(u.surname, ' ', u.name, ' ', u.lastname SEPARATOR ', ') AS users FROM kretov_courses c LEFT JOIN kretov_userscourses uc ON uc.course_id = c.course_id LEFT JOIN kretov_users a ON c.author = a.user_id LEFT JOIN kretov_users u ON uc.user_id = u.user_id  GROUP BY c.course_id ORDER BY c.course_id DESC LIMIT ?, ?";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(1, $from_record_num, PDO::PARAM_INT);
        $stmt->bindParam(2, $records_per_page, PDO::PARAM_INT);

        $stmt->execute();
        return $stmt;
    }

    function count() {
        $query = "SELECT COUNT(*) as total_rows FROM kretov_courses";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row["total_rows"];
    }

    function create() {
        $query = "INSERT INTO kretov_courses SET name=:name, discr=:discr, fulldiscr=:fulldiscr, author=:author, preview=:preview";
        $stmt = $this->conn->prepare($query);

        $this->name = htmlspecialchars(strip_tags($this->name));
        $this->discr = htmlspecialchars(strip_tags($this->discr));
        $this->fulldiscr = htmlspecialchars(strip_tags($this->fulldiscr));
        $this->author = htmlspecialchars(strip_tags($this->author));
        if (!empty($this->preview)) {
            $this->preview = htmlspecialchars(strip_tags($this->preview));
        }
        else {
            $this->preview = NULL;
        }
        
        $stmt->bindParam(":name", $this->name);
        $stmt->bindParam(":discr", $this->discr);
        $stmt->bindParam(":fulldiscr", $this->fulldiscr);
        $stmt->bindParam(":author", $this->author);
        $stmt->bindParam(":preview", $this->preview);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    function update() {
        $query = "UPDATE kretov_courses SET name=:name, discr=:discr, fulldiscr=:fulldiscr, author=:author, preview=:preview WHERE course_id = :id";
        $stmt = $this->conn->prepare($query);

        $this->name = htmlspecialchars(strip_tags($this->name));
        $this->discr = htmlspecialchars(strip_tags($this->discr));
        $this->fulldiscr = htmlspecialchars(strip_tags($this->fulldiscr));
        $this->author = htmlspecialchars(strip_tags($this->author));
        if (!empty($this->preview)) {
            $this->preview = htmlspecialchars(strip_tags($this->preview));
        }
        else {
            $this->preview = NULL;
        }
        $stmt->bindParam(":id", $this->id);
        $stmt->bindParam(":name", $this->name);
        $stmt->bindParam(":discr", $this->discr);
        $stmt->bindParam(":fulldiscr", $this->fulldiscr);
        $stmt->bindParam(":author", $this->author);
        $stmt->bindParam(":preview", $this->preview);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    function delete() {
        $query = "DELETE FROM kretov_courses WHERE course_id = ?";
        $stmt = $this->conn->prepare($query);
        $this->id = htmlspecialchars(strip_tags($this->id));
        $stmt->bindParam(1, $this->id);
        if ($stmt->execute()){
            return true;
        }
        return false;
    }

    function search($keywords) {
        $query = "SELECT c.course_id, c.name, c.discr, c.fulldiscr, CONCAT(a.surname, ' ', a.name, ' ', a.lastname) AS author, c.preview, GROUP_CONCAT(u.surname, ' ', u.name, ' ', u.lastname SEPARATOR ', ') AS users FROM kretov_courses c LEFT JOIN kretov_userscourses uc ON uc.course_id = c.course_id LEFT JOIN kretov_users a ON c.author = a.user_id LEFT JOIN kretov_users u ON uc.user_id = u.user_id WHERE c.name LIKE ? OR c.discr LIKE ? OR c.fulldiscr LIKE ? OR author LIKE ? GROUP BY c.course_id";
        $stmt = $this->conn->prepare($query);
        $keywords = htmlspecialchars(strip_tags($keywords));
        $keywords = "%{$keywords}%";
        $stmt->bindParam(1, $keywords);
        $stmt->bindParam(2, $keywords);
        $stmt->bindParam(3, $keywords);
        $stmt->bindParam(4, $keywords);

        $stmt->execute();
        return $stmt;
    }   

    function joining($user_id) {
        $query = "INSERT INTO kretov_userscourses SET user_id = ?, course_id = ?";
        $stmt = $this->conn->prepare($query);
        $user_id = htmlspecialchars(strip_tags($user_id));
        $this->id = htmlspecialchars(strip_tags($this->id));
        $stmt->bindParam(1, $user_id);
        $stmt->bindParam(2, $this->id);
        if ($stmt->execute()){
            return true;
        }
        return false;
    }

    function unjoining($user_id) {
        $query = "DELETE FROM kretov_userscourses WHERE user_id = ? AND course_id = ?";
        $stmt = $this->conn->prepare($query);
        $user_id = htmlspecialchars(strip_tags($user_id));
        $this->id = htmlspecialchars(strip_tags($this->id));
        $stmt->bindParam(1, $user_id);
        $stmt->bindParam(2, $this->id);
        if ($stmt->execute()){
            return true;
        }
        return false;
    }
}

?>
<?php
// ==========================================
// 1. Database Package Classes
// ==========================================

class DbConnection {
    private $connection;
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $db_name = "dental_clinic";

    public function __construct() {
        $this->connection = new mysqli($this->host, $this->user, $this->pass, $this->db_name);
        if ($this->connection->connect_error) {
            die("Connection failed: " . $this->connection->connect_error);
        }
    }

    public function getConnection() {
        return $this->connection;
    }
}

class DbFacade {
    private $dbConnection;

    public function __construct() {
        $this->dbConnection = new DbConnection();
    }

    public function savePatient($name) {
        $conn = $this->dbConnection->getConnection();
        $stmt = $conn->prepare("INSERT INTO patients (name) VALUES (?)");
        $stmt->bind_param("s", $name);
        return $stmt->execute();
    }

    public function saveAppointment($patientId, $dentistId, $date, $time) {
        $conn = $this->dbConnection->getConnection();
        $stmt = $conn->prepare("INSERT INTO appointments (patient_id, dentist_id, appointment_date, appointment_time) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iiss", $patientId, $dentistId, $date, $time);
        return $stmt->execute();
    }

    public function getPatient($name) {
        $conn = $this->dbConnection->getConnection();
        $sql = "SELECT * FROM patients WHERE name = '$name' LIMIT 1";
        $result = $conn->query($sql);
        if ($result->num_rows > 0) {
            return $result->fetch_assoc();
        }
        return null;
    }

    public function getDentists() {
        $conn = $this->dbConnection->getConnection();
        return $conn->query("SELECT * FROM dentists");
    }
    
    public function verifyLogin($username, $password) {
        $conn = $this->dbConnection->getConnection();
        $sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
        $result = $conn->query($sql);
        return $result->num_rows > 0;
    }
}

// ==========================================
// 2. Application Logic Package Classes
// ==========================================

class Patient {
    private $patientId;
    private $name;

    public function __construct($patientId, $name) {
        $this->patientId = $patientId;
        $this->name = $name;
    }

    public function getPatientId() { return $this->patientId; }
    public function getName() { return $this->name; }
}

class Dentist {
    private $dentistId;
    private $name;

    public function __construct($dentistId, $name) {
        $this->dentistId = $dentistId;
        $this->name = $name;
    }

    public function getDentistId() { return $this->dentistId; }
    public function getName() { return $this->name; }
}

class Appointment {
    private $appointmentId;
    private $date;
    private $time;

    public function __construct($appointmentId, $date, $time) {
        $this->appointmentId = $appointmentId;
        $this->date = $date;
        $this->time = $time;
    }
    
    public function create() {
        // Implementation usually handled by Facade in this design
    }
}

// ==========================================
// 3. UIFacade (The Mediator)
// ==========================================

class UIFacade {
    private $dbFacade;

    public function __construct() {
        $this->dbFacade = new DbFacade();
    }

    public function bookAppointment($patientName, $dentistId, $date, $time) {
        // 1. Handle Patient Logic
        $patientData = $this->dbFacade->getPatient($patientName);
        if (!$patientData) {
            $this->dbFacade->savePatient($patientName);
            $patientData = $this->dbFacade->getPatient($patientName);
        }
        $patientId = $patientData['id'];

        // 2. Save Appointment
        return $this->dbFacade->saveAppointment($patientId, $dentistId, $date, $time);
    }

    public function login($username, $password) {
        return $this->dbFacade->verifyLogin($username, $password);
    }

    public function getDentistsList() {
        return $this->dbFacade->getDentists();
    }
}
?>

<?php
define("DB_HOST", "localhost");
define("DB_USER", "root");
define("DB_PASS", "");
define("DB_NAME", "giaohang");

?>


<?php
class Database
{
    public $host   = DB_HOST;
    public $user   = DB_USER;
    public $pass   = DB_PASS;
    public $dbname = DB_NAME;
    public $link;
    public $error;
    public function __construct()
    {
        $this->connectDB();
        $this->link->set_charset("utf8mb4");

    }

    private function connectDB()
    {
        $this->link = new mysqli(
            $this->host,
            $this->user,
            $this->pass,
            $this->dbname
        );
        if (!$this->link) {
            $this->link->set_charset("utf8mb4");
            $this->error = "Connection fail" . $this->link->connect_error;
            return false;
        }
    }

    // Select or Read data
    public function select($query)
    {
        $result = $this->link->query($query) or
            die($this->link->error . __LINE__);
            $this->link->set_charset("utf8mb4");

        if ($result->num_rows > 0) {
            return $result;
        } else {
            return false;
        }
    }

    // Insert data
    public function insert($query)
    {
        $insert_row = $this->link->query($query) or
            die($this->link->error . __LINE__);
            $this->link->set_charset("utf8mb4");

        if ($insert_row) {
            return $insert_row;
        } else {
            return false;
        }
    }

    // Update data
    public function update($query)
    {
        $update_row = $this->link->query($query) or
            die($this->link->error . __LINE__);
            $this->link->set_charset("utf8mb4");

        if ($update_row) {
            return $update_row;
        } else {
            return false;
        }
    }

    // Delete data
    public function delete($query)
    {
        $delete_row = $this->link->query($query) or
            die($this->link->error . __LINE__);
        if ($delete_row) {
            return $delete_row;
        } else {
            return false;
        }
    }
    public function last_id()
    {
        $this->link->set_charset("utf8mb4");
        return $this->link->insert_id;
    }

    public function get_Numrow($query)
    { 
        $num_row = $this->link->query($query);

        if ($num_row !== false) {

            if ($num_row->num_rows > 0) {
                $this->link->set_charset("utf8mb4");
                return $result =  $num_row->num_rows;
            } else {
                return 0;
            }
        } else {
            return false;
        }
    }
    
}

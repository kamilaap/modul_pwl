<?php
class database {
    /** @var string */
    var $host     = "localhost";
    /** @var string */
    var $username = "root";
    /** @var string */
    var $password = "";
    /** @var string */
    var $database = "pw";
    /** @var \mysqli */
    var $koneksi;

    function __construct(){
        $this->koneksi = mysqli_connect(
            $this->host,
            $this->username,
            $this->password,
            $this->database
        );
        if(mysqli_connect_errno()){
            echo "Koneksi database gagal : " . mysqli_connect_error();
        }
    }

    function tampil_data($query){
        $sql = mysqli_query($this->koneksi, $query);
        $hasil = [];
        while($data = mysqli_fetch_assoc($sql)){
            $hasil[] = $data;
        }
        return $hasil;
    }

    function query_data($query){
        $sql = mysqli_query($this->koneksi, $query);
        return $sql ? true : false;
    }

    function get_data($query){
        $sql = mysqli_query($this->koneksi, $query);
        return $sql->fetch_assoc();
    }

    function escape($string){
        return mysqli_real_escape_string($this->koneksi, $string);
    }
}
?>
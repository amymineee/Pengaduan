<?php

class Pengaduan{

    private $conn;
    private $table_name = "pengaduan";

    public $id;
    public $nama;
    public $kategori;
    public $judul;
    public $isi;
    public $status;
    public $tanggal;

    public function __construct($db){
        $this->conn = $db;
    }

    public function read(){

        $query = "SELECT * FROM ".$this->table_name." ORDER BY id DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt;
    }

    public function create(){

        $query = "INSERT INTO ".$this->table_name."
                  (nama,kategori,judul,isi,status)
                  VALUES (?,?,?,?,?)";

        $stmt = $this->conn->prepare($query);

        if($stmt->execute([
            $this->nama,
            $this->kategori,
            $this->judul,
            $this->isi,
            $this->status
        ])){
            return true;
        }

        return false;
    }

}
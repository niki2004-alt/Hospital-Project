<?php
    $path = realpath(__DIR__."/../");
    require_once("$path/Model/specialties.php");
    require_once("$path/Database/DatabaseConnection.php");

    class SpecialtiesRepository {
        public static $table_name = "specialties";
        private $connection;

        public function __construct(){
            $this->connection = DatabaseConnection::getInstance();
        }

        public function getAll(){
            $specialties = [];
            $query = "SELECT * FROM ". self::$table_name . ";";

            $results = $this->connection->query($query);
            if($results){
                while($row = mysqli_fetch_object($results)){
                    $specialties[] = $this->toModel($row);
                }
            }
            return $specialties;
        }

        public function find($id){
            $specialties   = null;
            $query  = "SELECT * FROM ".self::$table_name." WHERE id = $id;";
            $result = $this->connection->query($query);
            if($result) $specialties = $this->toModel(mysqli_fetch_object($result));
            return $specialties;
        }

        public function delete(Model $model){}
        public function create(Model $model){}
        public function update(Model $model){}

        public function toModel($obj){
            $specialties = null;
            if($obj)
                $specialties = new Specialty($obj->id, $obj->specialty_name);
            return $specialties;
        }
    }
?>  
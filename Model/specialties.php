<?php
    $path = realpath(__DIR__."/../");
    require_once("$path/Model/Model.php");
    require_once("$path/Repositories/SpecialtiesRepo.php");

    class Specialty extends Model{
        public $id;
        public $specialty_name;
        
        public function __construct($id, $specialty_name)
        {
            $this->id           =   $id;
            $this->specialty_name    =   $specialty_name;
        }

    }
?>  
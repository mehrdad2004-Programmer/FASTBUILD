<?php

    require_once __DIR__ . "/FASTDB_CONNECTION.php";

    class FASTDB_DATABASE extends FASTDB_CONNECTION
        {
            private $FASTDB_NAME;

            public function __construct()
                {
                    //TO USE DATABASE CONNECTION
                    parent::__construct();
                }

            public function createFASTDB(string $DB_NAME):string
                {
                    try 
                        {
                            $this->FASTDB_NAME = $DB_NAME;

                            $sql = "CREATE DATABASE IF NOT EXISTS :FASTDB_NAME";
                            $res = $this->CONN->prepare($sql);
                            $res->bindParam(":FASTDB_NAME", $this->FASTDB_NAME);

                            $res->execute();

                            return "DATABASE " . $this->FASTDB_NAME . " WAS CREATED SUCCESSFULLY";
                        }
                    catch(Exception $e)
                        {
                            return $e->getMessage() . " at line " . $e->getLine();
                        }
                }

            public function dropFASTDB(string $DB_NAME):string
                {
                    try 
                        {
                            $this->FASTDB_NAME = $DB_NAME;
                            
                            $sql = "DROP DATABASE IF EXISTS :FASTDB_NAME";
                            $res = $this->CONN->prepare($sql);
                            $res->bindParam(":FASTDB_NAME", $this->FASTDB_NAME);

                            $res->execute();
                            
                            return "DATABASE " . $this->FASTDB_NAME . " WAS DROPPED SUCCESSFULLY";
                        }
                    catch(Exception $e)
                        {
                            return $e->getMessage() . " at line " . $e->getLine();
                        }
                }
        }
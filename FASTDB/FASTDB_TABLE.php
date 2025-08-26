<?php

    require_once __DIR__ . "/FASTDB_CONNECTION.php";

    class FASTDB_TABLE extends FASTDB_CONNECTION
        {
            private $FASTDB_TABLE;

            public function __construct()
                {
                    parent::__construct();
                }

            public function createFASTTABLE(string $TABLE_NAME):string
                {
                    try 
                        {
                            $this->FASTDB_TABLE = $TABLE_NAME;

                            $sql = "CREATE TABLE IF NOT EXISTS :FASTDB_TABLE";
                            $res = $this->CONN->prepare($sql);
                            $res->bindParam(":FASTDB_TABLE", $this->FASTDB_TABLE);

                            $res->execute();

                            return "TABLE " . $this->FASTDB_TABLE . " WAS CREATED SUCCESSFULLY";
                        }
                    catch(Exception $e)
                        {
                            return $e->getMessage() . " at line " . $e->getMessage();
                        }
                    
                }

            public function dropFASTDBTABLE(string $TABLE_NAME):string
                {
                    try
                        {
                            $this->FASTDB_TABLE = $TABLE_NAME;

                            $sql = "DROP TABLE IF EXISTS :FASTDB_TABLE";
                            $res = $this->CONN->prepare($sql);
                            $res->bindParam(":FASTDB_TABLE", $this->FASTDB_TABLE);

                            $res->execute();

                            return "TABLE " . $this->FASTDB_TABLE . " WAS DROPPED SUCCESSFULLY";
                        }
                    catch(Exception $e)
                        {
                            return $e->getMessage() . " at line " . $e->getLine();
                        }
                }
        }

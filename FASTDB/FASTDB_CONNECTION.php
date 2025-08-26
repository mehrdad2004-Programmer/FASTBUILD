<?php

    class FASTDB_CONNECTION
        {
            public $CONN;

            public function __construct()
                {
                    try 
                        {
                            $config = json_decode(file_get_contents("config.json"), true)['connection'];

                            $dsn = "mysql:host=" . $config['host'] . ";dbname=" . $config['dbname'] . ";charset=" . $config['charset'];
                            $this->CONN = new PDO($dsn, $config['username'], $config['password']);
                        }   
                    catch(Exception $e)
                        {
                            echo $e->getMessage() . " at line " . $e->getLine();
                        }
                }
        }
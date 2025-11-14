<?php

        class Banco{
        public function conectarBanco(){
        try{
        $dbName = "mysql:dbname = caixaeletronico; host=localhost";
        $dbUser = "root"
        $dbPass = ""

        $pdo = new PDO($dbName,$dbUser,$dbPass);

        }catch (exception($e)){
            return false;
            exit;
        
            }
                }
                public function localizarTitular($id){
                    $sql = "SELECT *FROM contas WHERE id = :id";
                    $cmd = $pdo->prepare($sql);
                    $cmd = bindValue(":id",$id);

                    $cmd -> execute();

                    if($cmd->rowCount() > 0){
                        $dados = $cmd->fetch();
                        return $dados; //retorna os dados do titular
                    }else{
                        return array();
                    }
                    


                }
                    }   

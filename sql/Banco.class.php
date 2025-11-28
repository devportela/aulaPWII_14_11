<?php

        class Banco{
        public function conectarBanco(){
        try{
        $dbName = "mysql:dbname=caixaeletronico; host=localhost";
        $dbUser = "root"
        $dbPass = ""

        $this->pdo = new PDO($dbName,$dbUser,$dbPass);
        return true;
        }catch (exception $e ){
            return false;
                
            }
                }
                public function localizarTitular($id){
                    $sql = "SELECT *FROM contas WHERE id = :id";
                    $sql = $pdo->prepare($sql);
                    $slq = bindValue(":id",$id);
                    $slq -> execute();

                    if($slq->rowCount() > 0){
                        $dados = $slq->fetch();
                    }else{
                        $dados =  array();
                    }
                    return $dados;
                    


                }
                    }   

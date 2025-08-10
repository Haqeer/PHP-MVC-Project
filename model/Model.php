<?php

use Dba\Connection;

class Model
{
    protected $connection  = '';
    protected $servername = 'localhost';
    protected $username = 'root';
    protected $password = '';
    protected $dbname = 'codewithabrar';

    function __construct()
    {
        mysqli_report(MYSQLI_REPORT_STRICT);
        try {
            $this->connection  = new mysqli($this->servername, $this->username, $this->password, $this->dbname);
        } catch (Exception $ex) {
            echo "The connection is Failed: " . $ex->getMessage();
            exit;
        }
    }

    public function insertData($tableName, $data)
    {

        //INSERT INTO users ($cols) VALUES($Valuses);

        $cols = implode(',', array_keys($data));
        $values = implode("','", $data);
        $sql = "INSERT INTO $tableName ($cols) VALUES ('$values')";
        $query = $this->connection->query($sql);
        if ($query) {
            $response['Data'] = '';
            $response['Code'] = true;
            $response['Message'] = 'Data Inserted Succesfully';
        } else {
            $response['Data'] = '';
            $response['Code'] = false;
            $response['Message'] = 'Data Insertion failed';
        }
        return $response;
    }

    function loginData($email, $password){
        //SELECT * FROM users WHERE email = '' AND password='';
        $sql = "SELECT * FROM users WHERE email = '$email'";
        $query = $this->connection->query($sql);
        $userData = $query->fetch_object();

        if($query->num_rows > 0 && password_verify($password,  $userData->password)){
            $response['Data'] = $userData;
            $response['Code'] = true;
            $response['Message'] = 'Login Succesfully';

        }else{
            $response['Data'] = '';
            $response['Code'] = false;
            $response['Message'] = 'Your email or password is incorrect';
        }
      return $response;

    }
    function selectData($tableName, $condition=[]){
        
        $sql = "SELECT * FROM $tableName";
         
        if(!empty($condition)){
            $sql .= " WHERE ";
            foreach($condition as $key => $value){
                $sql .= "$key = '$value' AND";
            }
             $sql = substr( $sql, offset:0, length:-4);
        }
        $query = $this->connection->query($sql);

        if($query->num_rows > 0){
            while($fetchData = $query->fetch_object()){
               
                $allData[]  =$fetchData;
            }
            $response['Data'] = $allData;
            $response['Code'] = true;
            $response['Message'] = 'Data Retrived Succesfully';

        }else{
             $response['Data'] = '';
            $response['Code'] = false;
            $response['Message'] = 'Something went wrong';
        }
        
        return $response;
    }
    function updateData($tableName, $updates, $conditions)
    {
       $sql = "UPDATE $tableName SET ";
       foreach($updates as $key=>$value){
        $sql .= "$key = '$value',";
       }

       $sql = rtrim($sql, ',');
       $sql .= " WHERE ";
       foreach($conditions as $key=>$value){
        $sql .= "$key = '$value' AND";
       }
        $sql = rtrim($sql, 'AND');
       $query = $this->connection->query($sql);
       return $query;

    }

    function deleteData($tableName, $conditions){
        //DELETE FROM $tableName WHERE id = 1;
        $sql = "DELETE FROM $tableName WHERE ";
        foreach($conditions as $key=>$value){
            $sql .= "$key = $value";
        }
        return $this->connection->query($sql);
    }
    
}

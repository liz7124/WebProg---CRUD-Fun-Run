<?php

function connect_db(){
    $host = "localhost";
    $user = "root";
    $pwd = "";
    $db = "test";
    $mysqli = new mysqli($host,$user,$pwd,$db);

    // Check connection
    if ($mysqli -> connect_errno) {
        echo "Failed to connect to MySQL: " . $mysqli -> connect_error;
        exit();
    }
    return $mysqli;
}

function insert($fname,$email,$nohp,$usia,$gender,$kategori,$ukuran,$alamat){
    $conn = connect_db();
    $sql = "INSERT INTO peserta (full_name, email, no_hp, usia, gender, kategori, ukuran, alamat) VALUES ('$fname','$email','$nohp',$usia,'$gender','$kategori','$ukuran','$alamat')";
    echo $sql; //debug

    if ($conn->query($sql) === TRUE) {
        echo "New record created successfully";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

function read_data(){
    $allData = array();
    $conn = connect_db();
    $sql = "SELECT * FROM peserta";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        // output data of each row
        while($row = $result->fetch_assoc()) {
            $data['id'] = $row['id'];
            $data['fname'] = $row['full_name'];
            $data['email'] = $row['email'];
            $data['nohp'] = $row['no_hp'];
            $data['usia'] = $row['usia'];
            $data['gender'] = $row['gender'];
            $data['kategori'] = $row['kategori'];
            $data['ukuran'] = $row['ukuran'];
            $data['alamat'] = $row['alamat'];
            array_push($allData,$data);
        }
    } else {
        echo "0 results";
    }
    //var_dump($allData);
    return $allData;
    
}

function read_data_by_id($id){
    //$allData = array();
    $conn = connect_db();
    $sql = "SELECT * FROM peserta WHERE id=$id";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        // output data of each row
        while($row = $result->fetch_assoc()) {
            $data['id'] = $row['id'];
            $data['fname'] = $row['full_name'];
            $data['email'] = $row['email'];
            $data['nohp'] = $row['no_hp'];
            $data['usia'] = $row['usia'];
            $data['gender'] = $row['gender'];
            $data['kategori'] = $row['kategori'];
            $data['ukuran'] = $row['ukuran'];
            $data['alamat'] = $row['alamat'];
            //array_push($allData,$data);
        }
    } else {
        echo "0 results";
    }
    return $data;
}

function update($id,$fname,$email,$nohp,$usia,$gender,$kategori,$ukuran,$alamat){
    $conn = connect_db();
    $sql = "UPDATE peserta SET full_name='$fname', email='$email', no_hp='$nohp', usia=$usia, gender='$gender', kategori='$kategori', ukuran='$ukuran', alamat='$alamat' WHERE id=$id";
    echo $sql;
    
    if ($conn->query($sql) === TRUE) {
        echo "Record updated successfully";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

function delete($id){
    $conn = connect_db();
    $sql = "DELETE FROM peserta WHERE id=$id";
    echo $sql;
    
    if ($conn->query($sql) === TRUE) {
        echo "Record deleted successfully";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

?>

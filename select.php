<?php

$link = mysqli_connect("localhost", "root", "", "ujian_denia");
  
if(!$link){
    die("ERROR: Could not connect. " . mysqli_connect_error());
}
  
$sql = "SELECT * FROM nama_kelas";
if($result = mysqli_query($link, $sql)){
    if(mysqli_num_rows($result) > 0){
        echo "<table border='1'>";
            
            echo "<tr>";
                echo "<th>no</th>";
                echo "<th>kode</th>";
                echo "<th>kompetensi</th>";
                echo "<th>nis</th>";
                echo "<th>nama</th>";
                echo "<th>tahun_angkatan</th>";
                echo "<th>file_foto</th>";
            echo "</tr>";
            
            while($row = mysqli_fetch_array($result)){
                echo "<tr>";
                    echo "<td>" . $row['no'] . "</td>";
                    echo "<td>" . $row['kode'] . "</td>";
                    echo "<td>" . $row['kompeten'] . "</td>";
                    echo "<td>" . $row['nis'] . "</td>";
                    echo "<td>" . $row['nama'] . "</td>";
                    echo "<td>" . $row['tahun_angkatan'] . "</td>";
                    echo "<td><img src='uploads/" . $row['file_foto'] . "' width='100' height='100'></td>";
                    echo "<td><a href='delete.php?no=" . $row['no'] . "'>Delete</a></td>" ;
                echo "</tr>";
            }
        echo "</table>";

        mysqli_free_result($result);
    } else{
        echo "No records matching your query were found.";
    }
} else{
    echo "ERROR: Could not able to execute $sql. " . mysqli_error($link);
}
  
mysqli_close($link);
?>
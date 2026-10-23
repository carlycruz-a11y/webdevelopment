<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="	https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/css/bootstrap.min.css">
    <title>my employees</title>
</head>
<body>
    <div class = "container my-10">
        <h2> employees of cognito.inc </h2>
        <a class = "btn btn-primary" href ="/employee_track/create.php" role = button> New Client </a>
        <br>
        
    </div>
    <table class = "table">
        <thead>
            <tr>
                <th> ID </th>
                <th> First Name </th>
                <th> Last Name </th>
                <th> Email </th>
                <th> Joined at </th>
                <th> Action </th>
            </tr>
        </thead>
            <tbody>
                
                <?php
                    $servername = "localhost";
                    $username = "root";
                    $password = "";
                    $database = "employee_track";
                    $port = 3307; //please note that this is here because without it, mysql wont connect, if youre using a 3306 port, make this into a comment

                    $connection = new mysqli($servername, $username, $password, $database, $port);

                    if ($connection -> connect_error){
                        die("Connection Failed: " . $connection -> connect_error);
                    }

                    $sql = "SELECT * FROM employees"; //the database is called employee track, while the table is called employees, should have named it better
                    $results = $connection -> query($sql);

                    if (!$results) {
                        die("Invalid Query: ".$connection -> error);
                    }

                    while ($row = $results -> fetch_assoc()) {
                        echo "
                        <tr>
                            <td> $row[id] </td>
                            <td> $row[first_name] </td>
                            <td> $row[last_name] </td>
                            <td> $row[email] </td>
                            <td> $row[created_at] </td>
                            <td>
                                <a class = 'btn btn-primary btn-sm' href='/employee_track/edit.php?id=$row[id]'> Edit </a>
                                <a class = 'btn btn-danger btn-sm' href='/employee_track/delete.php?id=$row[id]'> Delete </a>
                            </td>
                        </tr>
                        ";
                    }
                ?>
                
            </tbody>
    </table>
    
</body>
</html>
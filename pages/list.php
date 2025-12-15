<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <title>Document</title>
</head>
<body>
<?php
require_once('./db.php')
?>

<?php
    $query          = "SELECT * FROM users ORDER BY ID ASC;";
    $result         =   $conn->query($query);
?>
    
        <div class="d-flex justify-content-between align-items-center mb-2">
            <h1 class="display-6 fs-1 fw-bold">User List</h1>
            <button class="btn btn-warning fs-3 m-3 bg-primary text-white">
                <a href="./create.php" class="text-decoration-none text-white fw-bold">Create New User</a>
            </button>
        </div>
   
    <table border="1" cellpadding="5"class="table table-bordered table-hover table-striped align-middle">
    <tr>
        <th>#</th>
        <th>Name</th>
        <th>Email</th>
        <th>Role</th>
        <th>Action</th>
    </tr>
<?php
    //var_dump($result)
//     if($result->num_rows > 0){
//         $row    = $result->fetch_assoc();
//         echo $row->email;
//    }
if($result->num_rows > 0):
    while($row = $result->fetch_assoc()):
       // print_r ($row);
?>
<tr>
    <td><?= $row["id"]?></td>
    <td><?= $row["name"]?></td>
    <td><?= $row["email"]?></td>
    <td><?= $row["role"]?></td>
    <td><a class="btn btn-danger" href="delete.php?id=<?=$row['id']?>">Delete</a></td>
</tr>
    
    <?php
    endwhile;
endif;
?>
    


    
    </body>
</html>
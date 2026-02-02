<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form</title>

    <!-- Bootstrap CSS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container d-flex justify-content-center align-items-center min-vh-100">
        <div class="card shadow-sm w-100" style="max-width: 500px;">
            <div class="card-header text-center bg-primary text-white">
                <h4 class="mb-0">User Form</h4>
            </div>

            <div class="card-body">
                <form action="insert.php" enctype="multipart/form-data" method="post">

                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" class="form-control" placeholder="Enter username">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Address</label>
                        <input type="text" name="address" class="form-control" placeholder="Enter address">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Phone</label>
                        <input type="number" name="phone" class="form-control" placeholder="Enter phone number">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Date & Time</label>
                        <input type="date" name="user_date" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Profile Image</label>
                        <input type="file" name="profile" class="form-control">
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">
                            Save
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
    <!-- Button trigger modal -->

    <div class="container px-5">
        <table class="table align-middle text-center">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Username</th>
                    <th>Address</th>
                    <th>Phone</th>
                    <th>dateOfbirt</th>
                    <th>Profile</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                include('db.php');
                try {
                    #select query 
                    $select = "SELECT * FROM `users-tb` ORDER BY `id` DESC";
                    #excecute code to db
                    $res = mysqli_query($config, $select);
                    if ($res) {
                        if (mysqli_num_rows($res) > 0) {
                            while ($data = $res->fetch_assoc()) {
                                echo '
                                <tr>
                                    <td>' . $data['id'] . '</td>
                                    <td>' . $data['username'] . '</td>
                                    <td>' . $data['address'] . '</td>
                                    <td>' . $data['phone'] . '</td>
                                    <td>' . $data['user_date'] . '</td>
                                    <td>
                                        <img src="./upload/' . $data['profile'] . '" width="80" style="border-radius: 50%;" height="80" alt="">
                                    </td>
                                    <td>
                                        <button type="button" data-bs-toggle="modal" data-bs-target="#exampleModal" class="btn btn-secondary">VIEW</button>
                                        <a href="#" class="btn btn-warning">EDITE</a>
                                        <a href="#" class="btn btn-danger">DELE</a>
                                    </td>
                                </tr>
                                ';
                            }
                        }
                    }
                } catch (Exception $e) {
                    echo 'Error' . $e->getMessage();
                }
                ?>

            </tbody>
        </table>
        <!-- Modal -->
        <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">View </h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form action="">

                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>

</body>

</html>
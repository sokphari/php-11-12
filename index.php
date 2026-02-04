<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</head>

<body>
    <div class="container px-5">
        <!-- Modal -->
        <!-- Button trigger modal -->
        <div class="d-flex justify-content-between pt-5">
            <h2>List Products</h2>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#staticBackdrop">
                +Add Product
            </button>
        </div>

        <!-- Modal -->
        <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="staticBackdropLabel">Add Product</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form method="post">
                            <div class="form-group my-3">
                                <input class="form-control" type="text" name="pro_name" id="pro_name" placeholder="Enter ProductName">
                            </div>
                            <div class="form-group my-3">
                                <input class="form-control" type="number" name="price" id="price" placeholder="Enter Price">
                            </div>
                            <div class="form-group my-3">
                                <input class="form-control" type="number" name="qty" id="qty" placeholder="Enter Qty">
                            </div>
                            <div class="form-group my-3">
                                <input class="form-control" type="number" name="stock" id="stock" placeholder="Enter Stock">
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <button type="button" class="btn btn-primary" onclick="insert()">Save</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script>
    $(document).ready(function() {

    })

    function insert() {
        //get values from form
        // const pro_name = document.getElementById('pro_name');
        var pro_name = $('#pro_name').val()
        var price = $('#price').val()
        var qty = $('#qty').val()
        var stock = $('#stock').val()

        //check validate data from form
        if (!pro_name || !price || !qty || !stock) {
            alert('Data invalide');
            return;
        }

        var formData = new FormData();
        formData.append('pro_name', pro_name);
        formData.append('price', price);
        formData.append('qty', qty);
        formData.append('stock', stock);


        $.ajax({
            type: "POST",
            url: "insert.php",
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                alert(response);
                if (response.trim() === 'success') {
                    alert('data insert success');
                } else {
                    alert('not found');
                }
            }
        });




    }
</script>

</html>
<?php
?>
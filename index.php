<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Split CRUD</title>
</head>

<body>

    <form id="frm">
        <input type="hidden" id="user_id" />

        <input type="text" id="username" placeholder="username">
        <input type="text" id="sex" placeholder="sex">
        <input type="text" id="address" placeholder="address">
        <input type="email" id="email" placeholder="email">
        <input type="text" id="password" placeholder="password">

        <button type="button" id="btnSave" onclick="save()">Save</button>
        <button type="button" onclick="resetForm()">Reset</button>
    </form>

    <table border="2" width="100%">
        <thead>
            <tr>
                <th>#</th>
                <th>username</th>
                <th>sex</th>
                <th>address</th>
                <th>email</th>
                <th>password</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody id="load"></tbody>
    </table>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script>
        fetchdata();

        function resetForm() {
            $("#user_id").val("");
            $("#frm")[0].reset();
            $("#btnSave").text("Save");
            $("#btnSave").attr("onclick", "save()");
        }

        function save() {
            let id = $("#user_id").val();
            let username = $("#username").val();
            let sex = $("#sex").val();
            let address = $("#address").val();
            let email = $("#email").val();
            let password = $("#password").val();

            let formData = new FormData();
            formData.append("id", id);
            formData.append("username", username);
            formData.append("sex", sex);
            formData.append("address", address);
            formData.append("email", email);
            formData.append("password", password);

            let url = (id === "") ? "insert.php" : "update.php";

            $.ajax({
                type: "POST",
                url: url,
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                    if (response.trim() === "success") {
                        alert(id === "" ? "Create success" : "Update success");
                        resetForm();
                        fetchdata();
                    } else {
                        alert("Error: " + response);
                    }
                }
            });
        }

        function fetchdata() {
            $.ajax({
                type: "GET",
                url: "fetch.php",
                success: function(response) {
                    $("#load").html(response);
                }
            });
        }

        // ✅ Edit: fill form + set hidden #id
        function editUser(user_id) {
            $.ajax({
                type: "POST",
                url: "get_one.php",
                data: {
                    user_id: user_id
                },
                success: function(response) {

                    if (response.trim() === "invalid" || response.trim() === "notfound") {
                        alert("User not found");
                        return;
                    }

                    let u = JSON.parse(response);

                    $("#user_id").val(u.user_id); // ✅ FIXED (was #user_id)
                    $("#username").val(u.username);
                    $("#sex").val(u.sex);
                    $("#address").val(u.address);
                    $("#email").val(u.email);
                    $("#password").val(u.password);

                    $("#btnSave").text("Update"); // ✅ show update mode
                    $("#btnSave").attr("onclick", "save()"); // ✅ still calls save()
                }
            });
        }

        function deleteUser(id) {
            if (!confirm("Delete this user?")) return;

            $.ajax({
                type: "POST",
                url: "delete.php",
                data: {
                    user_id: id
                },
                success: function(response) {
                    if (response.trim() === "success") {
                        alert("Delete success");
                        fetchdata(); // ✅ refresh table no reload
                    } else {
                        alert("Delete failed: " + response);
                    }
                }
            });
        }
    </script>
</body>

</html>
<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Users Table</title>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- DataTables CSS & JS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

    <style>
        body {
            font-family: sans-serif;
            margin: 20px;
        }
    </style>
</head>

<body>
    <h1>Users</h1>
    <table id="usersTable" class="display" style="width:100%">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
            </tr>
        </thead>
    </table>

    <script>
        $(document).ready(function () {
            $('#usersTable').DataTable({
                ajax: {
                    url: "http://127.0.0.1:8000/user",
                    dataSrc: "" // because Laravel returns an array, not { data: [...] }
                },
                columns: [
                    { data: "id" },
                    { data: "name" },
                    { data: "email" }
                ],
                // 👇 Pagination configuration
                pageLength: 5,             // default rows per page
                lengthMenu: [5, 10, 25, 50, 100], // dropdown options
            });
        });
    </script>
</body>

</html>
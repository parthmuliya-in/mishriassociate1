<?php
session_start();
require '../config.php';

if (!isset($_SESSION['admin_id'])) {

    header("Location: login.php");
    exit();
}

if (isset($_POST['delete_selected'])) {
    if (!empty($_POST['delete_ids'])) {
        $ids = $_POST['delete_ids'];
        $ids = array_map('intval', $ids);
        $id_list = implode(",", $ids);
        $delete_query = "DELETE FROM inquiries WHERE id IN ($id_list)";
        if ($conn->query($delete_query)) {
            $success = "Selected records deleted successfully.";
        } else {
            $error = "Delete failed.";
        }
    } else {
        $error = "Please select records.";
    }
}

$result = $conn->query("SELECT * FROM inquiries ORDER BY id DESC");

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Inquiries</title>
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="../assets/favicon.png">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f3f4f6;
            padding: 20px;
        }

        .container {
            width: 100%;
            max-width: 1400px;
            margin: auto;
            background: #fff;
            padding: 25px;
            border-radius: 18px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 25px;
        }

        h2 {
            font-size: 32px;
            font-weight: bold;
            background: linear-gradient(to right,
                    #cd5593,
                    #e7612d,
                    #cfb42b);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .logout {
            text-decoration: none;
            padding: 12px 18px;
            border-radius: 10px;
            background: #111827;
            color: #fff;
            font-weight: bold;
            transition: 0.3s;
        }

        .logout:hover {
            background: #000;
        }

        .action-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 20px;
        }

        .delete-btn {
            background: linear-gradient(to right,
                    #cd5593,
                    #e7612d,
                    #cfb42b);
            color: #fff;
            border: none;
            padding: 14px 22px;
            border-radius: 10px;
            cursor: pointer;
            font-size: 15px;
            font-weight: bold;
            transition: 0.3s;
        }

        .delete-btn:hover {
            transform: translateY(-2px);
            opacity: 0.9;
        }

        .success {
            background: #16a34a;
            color: #fff;
            padding: 14px;
            border-radius: 10px;
            margin-bottom: 18px;
        }

        .error {
            background: #dc2626;
            color: #fff;
            padding: 14px;
            border-radius: 10px;
            margin-bottom: 18px;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
            border-radius: 12px;
        }

        table {
            width: 100%;
            min-width: 1000px;
            border-collapse: collapse;
        }

        table th {
            background: #111827;
            color: #fff;
            padding: 16px;
            text-align: left;
            font-size: 14px;
            white-space: nowrap;
        }

        table td {
            padding: 15px;
            border-bottom: 1px solid #e5e7eb;
            font-size: 14px;
            color: #374151;
            vertical-align: top;
        }

        table tr:hover {
            background: #f9fafb;
        }

        input[type="checkbox"] {
            width: 18px;
            height: 18px;
            cursor: pointer;
        }

        .message-box {
            max-width: 250px;
            white-space: normal;
            line-height: 1.6;
        }

        @media(max-width:768px) {
            body {
                padding: 12px;
            }

            .container {
                padding: 18px;
            }

            .top-bar {
                flex-direction: column;
                align-items: flex-start;
            }

            h2 {
                font-size: 24px;
            }

            .logout {
                width: 100%;
                text-align: center;
            }

            .action-bar {
                flex-direction: column;
                align-items: stretch;
            }

            .delete-btn {
                width: 100%;
            }

            table {
                min-width: 850px;
            }

            table th {
                padding: 12px;
                font-size: 13px;
            }

            table td {
                padding: 12px;
                font-size: 13px;
            }
        }

        @media(max-width:480px) {
            h2 {
                font-size: 22px;
            }

            .container {
                padding: 15px;
            }

            .delete-btn {
                padding: 12px;
            }

            table {
                min-width: 750px;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="top-bar">
            <h2>Manage Inquiries</h2>
            <a href="logout.php" class="logout">
                Logout
            </a>
        </div>
        <?php if (isset($success)) { ?>
            <div class="success">
                <?php echo $success; ?>
            </div>
        <?php } ?>
        <?php if (isset($error)) { ?>
            <div class="error">
                <?php echo $error; ?>
            </div>
        <?php } ?>
        <form method="POST">
            <div class="action-bar">
                <button type="submit" name="delete_selected" class="delete-btn" onclick="return confirm('Delete selected records?')">Delete Selected</button>
            </div>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>
                                <input type="checkbox" id="selectAll">
                            </th>
                            <th>ID</th>
                            <th>Full Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Plan Type</th>
                            <th>Message</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()) { ?>
                            <tr>
                                <td>
                                    <input type="checkbox" name="delete_ids[]" value="<?php echo $row['id']; ?>">
                                </td>
                                <td>
                                    <?php echo $row['id']; ?>
                                </td>
                                <td>
                                    <?php echo htmlspecialchars($row['full_name']); ?>
                                </td>
                                <td>
                                    <?php echo htmlspecialchars($row['email']); ?>
                                </td>
                                <td>
                                    <?php echo htmlspecialchars($row['phone']); ?>
                                </td>
                                <td>
                                    <?php echo htmlspecialchars($row['plan_type']); ?>
                                </td>
                                <td class="message-box">
                                    <?php echo htmlspecialchars($row['message']); ?>
                                </td>
                                <td>
                                    <?php echo $row['created_at']; ?>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </form>
    </div>
    <script>
        document.getElementById('selectAll').addEventListener('click', function() {

            let checkboxes = document.querySelectorAll('input[name="delete_ids[]"]');

            for (let checkbox of checkboxes) {
                checkbox.checked = this.checked;
            }

        });
    </script>
</body>

</html>
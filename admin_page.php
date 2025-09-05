<?php

@include 'config.php';

session_start();

$admin_id = $_SESSION['admin_id'];

if(!isset($admin_id)){
    header('location:login.php');
};

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/admin_style.css">

    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #d7cde3;
            margin: 0;
            padding: 0;
        }

        .dashboard {
            max-width: 1200px;
            margin: 20px auto;
            padding: 20px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .dashboard .title {
            font-size: 28px;
            color: #333;
            text-align: center;
            margin-bottom: 30px;
        }

        .box-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }

        .box {
            background: #f9f9f9;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .box h3 {
            font-size: 24px;
            color: #333;
            margin-bottom: 10px;
        }

        .box p {
            font-size: 16px;
            color: #666;
        }

        .chart-wrapper {
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .info-wrapper {
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .info-wrapper p {
            font-size: 18px;
            line-height: 1.6;
            color: #333;
        }
    </style>
</head>
<body>

<?php @include 'admin_header.php'; ?>

<section class="dashboard">
    <h1 class="title">Admin Dashboard</h1>

    <div class="box-container">
        <div class="box">
            <?php
                $total_pendings = 0;
                $select_pendings = mysqli_query($conn, "SELECT * FROM orders WHERE payment_status = 'pending'") or die('query failed');
                while($fetch_pendings = mysqli_fetch_assoc($select_pendings)){
                    $total_pendings += $fetch_pendings['total_price'];
                };
            ?>
            <h3>Rs<?php echo $total_pendings; ?>/-</h3>
            <p>Total Pending Payments</p>
        </div>

        <div class="box">
            <?php
                $total_completes = 0;
                $select_completes = mysqli_query($conn, "SELECT * FROM orders WHERE payment_status = 'completed'") or die('query failed');
                while($fetch_completes = mysqli_fetch_assoc($select_completes)){
                    $total_completes += $fetch_completes['total_price'];
                };
            ?>
            <h3>Rs<?php echo $total_completes; ?>/-</h3>
            <p>Completed Payments</p>
        </div>

        <div class="box">
            <?php
                $select_orders = mysqli_query($conn, "SELECT * FROM orders") or die('query failed');
                $number_of_orders = mysqli_num_rows($select_orders);
            ?>
            <h3><?php echo $number_of_orders; ?></h3>
            <p>Total Orders</p>
        </div>

        <div class="box">
            <?php
                $select_products = mysqli_query($conn, "SELECT * FROM products") or die('query failed');
                $number_of_products = mysqli_num_rows($select_products);
            ?>
            <h3><?php echo $number_of_products; ?></h3>
            <p>Products Available</p>
        </div>

        <div class="box">
            <?php
                $select_users = mysqli_query($conn, "SELECT * FROM users WHERE user_type = 'user'") or die('query failed');
                $number_of_users = mysqli_num_rows($select_users);
            ?>
            <h3><?php echo $number_of_users; ?></h3>
            <p>Registered Users</p>
        </div>

        <div class="box">
            <?php
                $select_admin = mysqli_query($conn, "SELECT * FROM users WHERE user_type = 'admin'") or die('query failed');
                $number_of_admin = mysqli_num_rows($select_admin);
            ?>
            <h3><?php echo $number_of_admin; ?></h3>
            <p>Admin Accounts</p>
        </div>

        <div class="box">
            <?php
                $select_account = mysqli_query($conn, "SELECT * FROM users") or die('query failed');
                $number_of_account = mysqli_num_rows($select_account);
            ?>
            <h3><?php echo $number_of_account; ?></h3>
            <p>Total Accounts</p>
        </div>

        <div class="box">
            <?php
                $select_messages = mysqli_query($conn, "SELECT * FROM message") or die('query failed');
                $number_of_messages = mysqli_num_rows($select_messages);
            ?>
            <h3><?php echo $number_of_messages; ?></h3>
            <p>New Messages</p>
        </div>
    </div>

    <div style="display: flex; flex-wrap: wrap; margin-top: 30px; gap: 20px;">
        <div class="chart-wrapper" style="flex: 1; min-width: 300px;">
            <canvas id="paymentChart"></canvas>
        </div>

        <div class="info-wrapper" style="flex: 1; min-width: 300px;">
            <p>This dashboard provides an overview of the 2 Rings platform’s activity. There are currently <b><?php echo $number_of_orders; ?></b> orders, with <b>Rs<?php echo $total_pendings; ?>/-</b> pending payments and <b>Rs<?php echo $total_completes; ?>/-</b> completed payments. The system hosts <b><?php echo $number_of_products; ?></b> products and a user base of <b><?php echo $number_of_users; ?></b> users, managed by <b><?php echo $number_of_admin; ?></b> administrators.</p>
        </div>
    </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('paymentChart').getContext('2d');
    new Chart(ctx, {
        type: 'pie',
        data: {
            labels: ['Pending Payments', 'Completed Payments'],
            datasets: [{
                data: [<?php echo $total_pendings; ?>, <?php echo $total_completes; ?>],
                backgroundColor: ['pink', 'purple'],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom'
                },
                title: {
                    display: true,
                    text: 'Payment Status Distribution'
                }
            }
        }
    });
</script>
</body>
</html>
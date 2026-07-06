<?php
require "./order_functions.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>How It Works</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<main class="container">

    <h1>How It Works</h1>

    <nav>
        <a href="index.php">Order Form</a> |
        <a href="process_order.php">Latest Receipt</a>
    </nav>

    <section class="card">
        <h2>PHP Session Workflow</h2>

        <p>
            This project uses PHP sessions to remember the customer's dessert,
            drink, and drink size after the order is submitted.
        </p>

        <p>
            When the user submits the form, <strong>process_order.php</strong>
            calls the <strong>order()</strong> function inside
            <strong>order_functions.php</strong>. That function stores the
            selected values inside PHP session variables.
        </p>

        <p>
            When the user clicks <strong>Order Again</strong>, the form reads
            those saved session values and automatically restores each selected
            option. Clicking <strong>Forget Order</strong> destroys the session,
            causing the form to return to its default state.
        </p>

        <h3>Current Session Values</h3>

        <ul>
            <li>Dessert: <?= htmlspecialchars(sessionValue('dessert')); ?></li>
            <li>Drink: <?= htmlspecialchars(sessionValue('drink')); ?></li>
            <li>Drink Size: <?= htmlspecialchars(sessionValue('drinkSize')); ?></li>
        </ul>

    </section>

</main>

</body>
</html>
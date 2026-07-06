<?php
require "./order_functions.php";
$orderSummary = order();
?>
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Latest Receipt</title>
   <link rel="stylesheet" href="style.css">
</head>
<body>
   <main class="container">
      <h1>Latest Receipt</h1>

      <nav>
         <a href="index.php">Order Again</a>
         <a href="forget_order.php">Forget Order</a>
         <a href="about.php">How It Works</a>
      </nav>

      <section class="card">
         <h2>Your saved order</h2>
         <p><?= $orderSummary; ?></p>

         <p><strong>Feedback:</strong> <?= htmlspecialchars(completionMessage()); ?></p>
         <p><strong>Pairing:</strong> <?= htmlspecialchars(pairingSuggestion()); ?></p>
         <p><strong>Estimated total:</strong> <?= htmlspecialchars(formattedTotal()); ?></p>
         <p><strong>Order profile:</strong> <?= htmlspecialchars(orderProfile()); ?></p>
      </section>
   </main>
</body>
</html>
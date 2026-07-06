<?php require "./order_functions.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Bistro Order Studio</title>
   <link rel="stylesheet" href="style.css">
</head>
<body>
   <main class="container">
      <h1>Bistro Order Studio</h1>
      <p>Build a dessert-and-drink order and test how PHP sessions remember the selected values.</p>

      <nav>
         <a href="index.php">Order Form</a>
         <a href="process_order.php">Latest Receipt</a>
         <a href="about.php">How It Works</a>
      </nav>

      <section class="card">
         <h2>Create your order</h2>

         <p><strong>Progress:</strong> <?= htmlspecialchars(completionMessage()); ?></p>
         <p><strong>Pairing:</strong> <?= htmlspecialchars(pairingSuggestion()); ?></p>
         <p><strong>Estimated total:</strong> <?= htmlspecialchars(formattedTotal()); ?></p>
         <p><strong>Order profile:</strong> <?= htmlspecialchars(orderProfile()); ?></p>

         <form action="process_order.php" method="post">
            <label for="dessert">Dessert</label>
            <select name="dessert" id="dessert">
               <option value="none">Select one...</option>
               <option value="Cheesecake" <?= dessertSelected("Cheesecake"); ?>>Cheesecake</option>
               <option value="Chocolate Cake" <?= dessertSelected("Chocolate Cake"); ?>>Chocolate Cake</option>
               <option value="Carrot Cake" <?= dessertSelected("Carrot Cake"); ?>>Carrot Cake</option>
               <option value="Tiramisu" <?= dessertSelected("Tiramisu"); ?>>Tiramisu</option>
            </select>

            <label for="drink">Drink</label>
            <select name="drink" id="drink">
               <option value="none">Select one...</option>
               <option value="Coffee" <?= drinkSelected("Coffee"); ?>>Coffee</option>
               <option value="Hot Chocolate" <?= drinkSelected("Hot Chocolate"); ?>>Hot Chocolate</option>
               <option value="Root Beer" <?= drinkSelected("Root Beer"); ?>>Root Beer</option>
               <option value="Tea" <?= drinkSelected("Tea"); ?>>Tea</option>
               <option value="Milk" <?= drinkSelected("Milk"); ?>>Milk</option>
            </select>

            <fieldset>
               <legend>Drink size</legend>

               <label>
                  <input type="radio" name="drinkSize" value="Small" <?= drinkSizeSelected("Small"); ?>>
                  Small
               </label>

               <label>
                  <input type="radio" name="drinkSize" value="Medium" <?= drinkSizeSelected("Medium"); ?>>
                  Medium
               </label>

               <label>
                  <input type="radio" name="drinkSize" value="Large" <?= drinkSizeSelected("Large"); ?>>
                  Large
               </label>
            </fieldset>

            <button type="submit">Submit Order</button>
            <a class="button secondary" href="forget_order.php">Forget Saved Order</a>
         </form>
      </section>
   </main>
</body>
</html>
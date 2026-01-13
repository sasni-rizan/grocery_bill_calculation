<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>total bill</title>
</head>
<body>
<?php
$biscuits=$noodiles=$bread=$milk=$egg=$dhal="";
$total = "";
if($_SERVER["REQUEST_METHOD"]=="POST")

   {$biscuits=test($_POST["biscuits"]); 
    $noodiles=test($_POST["noodiles"]);
    $bread=test($_POST["bread"]);
    $milk=test($_POST["milk"]);
    $egg=test($_POST["egg"]);
    $dhal=test($_POST["dhal"]);   
    
    
    $total=($biscuits*50)+($noodiles*100)+($bread*40)+($milk*60)+($egg*5)+($dhal*75);
   }

    
function test($data) {
  $data = trim($data);
  $data = stripslashes($data);
  $data = htmlspecialchars($data);
  return $data;
}

?>



    <h1>Grocery Bill Calculation</h1>

<form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">
  Biscuits(Rs50 each): <input type="number" name="biscuits" value="<?php echo $biscuits; ?>"> <br> <br>
    Noodiles(Rs100 each): <input type="number" name="noodiles" value="<?php echo $noodiles; ?>"> <br> <br>
    bread(Rs40 each): <input type="number" name="bread" value="<?php echo $bread; ?>"> <br><br>
    Milk(Rs60 each letter): <input type="number" name="milk" value="<?php echo $milk; ?>"> <br><br>
    Egg(Rs5 each): <input type="number" name="egg" value="<?php echo $egg; ?>"> <br> <br>
    Dhal(Rs75 each kg): <input type="number" name="dhal" value="<?php echo $dhal; ?>"> <br> <br><br>
    <input type="submit" value="calculate bill">
    </form>



    <?php
    echo "<h1>Your Total Bill</h1>";
    echo "<h3>Total Bill: Rs $total</h3>";
    ?>
</body>
</html>
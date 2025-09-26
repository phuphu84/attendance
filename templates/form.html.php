<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Calculator Form</title>
  <link rel="stylesheet" href="../style.css">
</head>
<body>
  <h2>Basic Calculator</h2>

  <form action="" method="post" class="plain-form">
    <label>First number:</label>
    <input type="text" name="val1"><br><br>

    <label>Second number:</label>
    <input type="text" name="val2"><br><br>

    <label>Choose operation:</label><br>
    <input type="radio" name="calc" value="add" checked> Add<br>
    <input type="radio" name="calc" value="sub"> Subtract<br>
    <input type="radio" name="calc" value="mul"> Multiply<br>
    <input type="radio" name="calc" value="div"> Divide<br><br>

    <input type="submit" value="Calculate">
  </form>
</body>
</html>

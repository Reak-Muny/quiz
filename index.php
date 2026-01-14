<?php
function EMI($P,$R,$N){
 $r = $R/100/12;
 return $P*$r*pow(1+$r,$N)/(pow(1+$r,$N)-1);
}

if(isset($_POST['btn'])){
 $loan = $_POST['loan'];
 $year = $_POST['year'];
 $month = $_POST['month'];
 $rate = $_POST['rate'];

 // convert to total month
 $totalMonth = ($year*12)+$month;

 $emi = round(EMI($loan,$rate,$totalMonth),2);

 $balance = $loan;
 $totalInterest = 0;
 $table = [];

 for($i=1;$i<=$totalMonth;$i++){
  $interest = round($balance*($rate/100/12),2);
  $principal = round($emi-$interest,2);
  $balance = round($balance-$principal,2);

  $table[] = [$i,$emi,$principal,$interest,$balance];
  $totalInterest += $interest;
 }

 $totalPay = $emi*$totalMonth;
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>គណនាប្រាក់បំណុល</title>
<style>
body{
 font-family:arial;
 background:#f2f2f2
}
.box{
 max-width:650px;
 margin:20px auto;
 background:#fff;
 padding:20px;
 border-radius:10px
}
input,button{
 width:100%;
 padding:10px;
 margin:6px 0;
 border:1px solid #ccc;
 border-radius:5px
}
button{
 background:#3498db;
 color:#fff;
 border:none
}
.res{
 background:#eef6fb;
 padding:10px;
 margin:10px 0
}
table{
 width:100%;
 border-collapse:collapse;
 margin-top:10px
}
th,td{
 border:1px solid #ddd;
 padding:8px;
 text-align:center
}
th{
 background:#3498db;
 color:white
}
</style>
</head>

<body>
<div class="box">

<h3 align="center">គណនាប្រាក់បំណុល</h3>

<form method="post">

<label>ចំនួនប្រាក់ខ្ចី ($)</label>
<input type="number" name="loan" required>

<label>រយៈពេលខ្ចី (ឆ្នាំ)</label>
<input type="number" name="year" value="0" required>

<label>រយៈពេលខ្ចី (ខែ)</label>
<input type="number" name="month" required>

<label>អត្រាការប្រាក់ (%)</label>
<input type="number" name="rate" required>

<button name="btn">គណនា</button>

</form>

<?php if(isset($emi)){ ?>

<div class="res">
<p>ចំនួនបង់ប្រចាំខែ: <b>$<?= $emi ?></b></p>
<p>ប្រាក់ត្រូវបង់សរុប: <b>$<?= round($totalPay,2) ?></b></p>
<p>ការប្រាក់សរុប: <b>$<?= round($totalInterest,2) ?></b></p>
</div>

<table>
<tr>
<th>#</th>
<th>បង់ប្រចាំខែ</th>
<th>ដើម</th>
<th>ការប្រាក់</th>
<th>សមតុល្យ</th>
</tr>

<?php foreach($table as $r){ ?>
<tr>
<td><?= $r[0] ?></td>
<td>$<?= $r[1] ?></td>
<td>$<?= $r[2] ?></td>
<td>$<?= $r[3] ?></td>
<td>$<?= $r[4] ?></td>
</tr>
<?php } ?>

</table>

<?php } ?>

</div>
</body>
</html>

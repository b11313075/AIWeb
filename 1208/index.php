<html>
<body bgcolor=#66B3FF>
<marquee><h1>b11313075的拍賣會場</marquee>
<form action="" method="post">
	<p>一、飲品:<br>
	現調奶茶(50元) <input type=checkbox name="milktea" value=1>
	<img src=milktea.jpg width=250><br>
	大瓶可樂(371元) <input type=checkbox name="cocacola" value=1>
	<img src=cocacola.jpg width=250><br>
	<p>二、點心(25元)<img src=snack.jpg width=150><br>
	<input type=radio name='a' value=0 <label>0</label>
	<input type=radio name='a' value=1 <label>1</label>
	<input type=radio name='a' value=2 <label>2</label>
	<input type=radio name='a' value=3 <label>3</label>
	<p><input type="submit" value="結帳">
</form>
</body>
</html>

<?php
	error_reporting(0);
	$milktea = $_POST['milktea'];
	$cocacola = $_POST['cocacola'];
	$a = $_POST['a'];
	$sum=0;
	if($milktea) {echo "一杯奶茶"; $sum+=50;}
	if($cocacola){echo "一瓶可樂"; $sum+=371;}
	if($a) {echo " $a 個點心"; $sum+= $a*25;}
	if($milktea || $cocacola) echo"總價=$sum";
	else echo "至少買一個飲品";
?>
<?php
require_once __DIR__.'/includes/db.php';
$notice=''; $error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $name=trim($_POST['name']??''); $phone=preg_replace('/\D/','',$_POST['phone']??'');
  $code=strtoupper(trim($_POST['code']??''));
  if ($name==='' || strlen($phone)<10 || $code==='') $error='Enter your name, a valid phone number and the product code.';
  else {
    $stmt=$pdo->prepare('SELECT id, points_value, status, expires_at FROM product_codes WHERE code=? LIMIT 1');
    $stmt->execute([$code]); $productCode=$stmt->fetch();
    if (!$productCode) $error='This code is not valid. Check the code printed inside your product box.';
    elseif ($productCode['status']!=='unused') $error='This code has already been redeemed.';
    elseif ($productCode['expires_at'] && strtotime($productCode['expires_at'])<time()) $error='This code has expired.';
    else {
      try {
        $pdo->beginTransaction();
        $customer=$pdo->prepare('INSERT INTO customers(name,phone) VALUES(?,?) ON DUPLICATE KEY UPDATE name=VALUES(name)');
        $customer->execute([$name,$phone]);
        $q=$pdo->prepare('SELECT id FROM customers WHERE phone=? FOR UPDATE'); $q->execute([$phone]); $customerId=(int)$q->fetchColumn();
        $lock=$pdo->prepare("UPDATE product_codes SET status='redeemed', redeemed_at=NOW(), customer_id=? WHERE id=? AND status='unused'");
        $lock->execute([$customerId,$productCode['id']]);
        if ($lock->rowCount()!==1) throw new Exception('This code was just redeemed by another customer. Please try another code.');
        $pdo->prepare('INSERT INTO redemptions(customer_id,product_code_id,points_awarded) VALUES(?,?,?)')->execute([$customerId,$productCode['id'],$productCode['points_value']]);
        $pdo->prepare('UPDATE customers SET points=points+? WHERE id=?')->execute([$productCode['points_value'],$customerId]);
        $pdo->commit(); $notice='Success! '.$productCode['points_value'].' reward points have been added to your account.';
      } catch(Throwable $e) { if($pdo->inTransaction())$pdo->rollBack(); $error=$e instanceof PDOException?'Could not process this code. Please try again.':$e->getMessage(); }
    }
  }
}
$leader=$pdo->query('SELECT name,points FROM customers ORDER BY points DESC LIMIT 5')->fetchAll();
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>BoxBonus Rewards</title><link rel="stylesheet" href="assets/style.css"></head><body>
<header><h1>BoxBonus <span class="tag">Rewards</span></h1><nav><a href="index.php">Earn points</a><a href="balance.php">My rewards</a><a href="admin/login.php">Owner dashboard</a></nav></header>
<main><section class="hero"><h2>Every box brings you closer to a reward.</h2><p>Find the one-time reward code inside your product box, enter your details and collect points. Your phone number keeps your reward account connected when you return.</p></section>
<div class="grid"><section class="card"><h3>Redeem a product code</h3><p class="muted">Use the unique code printed inside the product packaging.</p>
<?php if($notice):?><div class="notice"><?=htmlspecialchars($notice)?></div><?php endif;?><?php if($error):?><div class="notice error"><?=htmlspecialchars($error)?></div><?php endif;?>
<form method="post"><label>Your name</label><input name="name" required maxlength="100" placeholder="e.g. Hiren Patel"><label>Mobile number</label><input name="phone" required inputmode="numeric" minlength="10" maxlength="15" placeholder="10-digit number"><label>Product reward code</label><input name="code" required maxlength="40" placeholder="BOX-XXXX-XXXX"><div class="actions"><button>Verify code & earn points</button></div></form></section>
<section class="card"><h3>How it works</h3><p><b>1.</b> Purchase a participating product.</p><p><b>2.</b> Open the box and find its hidden one-time code.</p><p><b>3.</b> Enter the code with your mobile number.</p><p><b>4.</b> Earn points and check your balance any time.</p><p class="muted">Each code can be redeemed once. Keep your code private until redemption.</p></section></div>
<section class="card" style="margin-top:18px"><h3>Top reward members</h3><div class="table-wrap"><table><tr><th>Customer</th><th>Points</th></tr><?php foreach($leader as $r):?><tr><td><?=htmlspecialchars($r['name'])?></td><td><?=number_format($r['points'])?></td></tr><?php endforeach;?></table></div></section></main><div class="footer">BoxBonus Rewards · Demo application</div></body></html>
<?php
$active=basename($_SERVER['PHP_SELF']);
?>
<nav class="customer-nav">
<a class="<?= $active==='customer.php'?'active':'' ?>" href="customer.php"><i>⌂</i><span>Home</span></a>
<a class="<?= $active==='verify.php'?'active':'' ?>" href="verify.php"><i>▦</i><span>Verify</span></a>
<a class="<?= $active==='rewards.php'?'active':'' ?>" href="rewards.php"><i>◇</i><span>Rewards</span></a>
<a class="<?= $active==='history.php'?'active':'' ?>" href="history.php"><i>◷</i><span>History</span></a>
<a class="<?= $active==='profile.php'?'active':'' ?>" href="profile.php"><i>○</i><span>Profile</span></a>
</nav>

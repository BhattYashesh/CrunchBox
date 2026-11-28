<?php $active=basename($_SERVER['PHP_SELF']); ?>
<aside class="admin-sidebar"><a class="admin-brand" href="admin.php"><span class="brand-mark small">C</span><span>Crunch<span>Box</span><small>OWNER CONSOLE</small></span></a>
<div class="sidebar-label">WORKSPACE</div>
<a class="side-link <?=$active==='admin.php'?'active':''?>" href="admin.php">▦ <span>Dashboard</span></a>
<div class="sidebar-label">MANAGEMENT</div>
<a class="side-link <?=$active==='products.php'?'active':''?>" href="products.php">▣ <span>Manage Products</span></a>
<a class="side-link <?=$active==='customers.php'?'active':''?>" href="customers.php">♙ <span>Manage Customers</span></a>
<a class="side-link <?=$active==='claims.php'?'active':''?>" href="claims.php">✓ <span>Purchase Verification</span></a>
<a class="side-link <?=$active==='codes.php'?'active':''?>" href="codes.php">▦ <span>QR Code Management</span></a>
<a class="side-link <?=$active==='manage_rewards.php'?'active':''?>" href="manage_rewards.php">◇ <span>Manage Rewards</span></a>
<a class="side-link <?=$active==='reports.php'?'active':''?>" href="reports.php">▥ <span>Reports & Analytics</span></a>
<div class="sidebar-bottom"><div class="admin-mini">● <span><?=e(current_user()['name'])?><small>Factory owner</small></span></div><a href="logout.php" class="logout-link">↪ Sign out</a></div></aside>

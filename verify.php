<?php
require_once 'functions.php'; require_customer(); $error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 try{
  $code=strtoupper(preg_replace('/\s+/','',trim($_POST['code']??'')));$invoice=trim($_POST['invoice_number']??'');$productId=(int)($_POST['product_id']??0);
  if($code===''||$invoice==='')throw new RuntimeException('Enter the product code and invoice number.');
  $q=$pdo->prepare("SELECT COUNT(*) FROM code_attempts WHERE user_id=? AND attempted_at > DATE_SUB(NOW(), INTERVAL 15 MINUTE) AND success=0");$q->execute([current_user()['id']]);
  if((int)$q->fetchColumn()>=5)throw new RuntimeException('Too many unsuccessful attempts. Please try again after 15 minutes.');
  $q=$pdo->prepare("SELECT * FROM product_codes WHERE code=?");$q->execute([$code]);$codeRow=$q->fetch();
  if(!$codeRow || $codeRow['status']!=='available'){
   $pdo->prepare("INSERT INTO code_attempts(user_id,code,success) VALUES(?,?,0)")->execute([current_user()['id'],$code]);
   throw new RuntimeException('This code is invalid, already claimed or currently reserved.');
  }
  $bill=upload_bill('bill'); if(!$bill)throw new RuntimeException('Please upload your purchase bill.');
  $pdo->beginTransaction();
  $q=$pdo->prepare("SELECT * FROM product_codes WHERE id=? FOR UPDATE");$q->execute([$codeRow['id']]);$locked=$q->fetch();
  if(!$locked || $locked['status']!=='available')throw new RuntimeException('This code has just been claimed. Please contact support.');
  $q=$pdo->prepare("SELECT id FROM claims WHERE invoice_number=? LIMIT 1");$q->execute([$invoice]);if($q->fetch())throw new RuntimeException('This invoice number has already been submitted.');
  $pid=(int)$locked['product_id']; if($productId && $productId!==$pid)throw new RuntimeException('The entered code does not match the selected product.');
  $pdo->prepare("INSERT INTO claims(user_id,product_id,code_id,invoice_number,bill_path,status) VALUES(?,?,?,?,?,'pending')")->execute([current_user()['id'],$pid,$locked['id'],$invoice,$bill]);
  $claimId=(int)$pdo->lastInsertId();
  $pdo->prepare("UPDATE product_codes SET status='reserved',claim_id=? WHERE id=?")->execute([$claimId,$locked['id']]);
  $pdo->prepare("INSERT INTO code_attempts(user_id,code,success) VALUES(?,?,1)")->execute([current_user()['id'],$code]);
  $pdo->commit(); flash('Purchase submitted. Your bill is pending admin verification.'); redirect('history.php');
 }catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();$error=$e->getMessage();}
}
$products=$pdo->query("SELECT id,name FROM products WHERE active=1 ORDER BY name")->fetchAll();
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Verify Purchase | CrunchBox</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link href="assets/style.css" rel="stylesheet"></head><body class="customer-body"><header class="customer-top"><a class="brand-name" href="customer.php">Crunch<span>Box</span></a><a href="logout.php" class="text-muted">Sign out ↪</a></header><main class="customer-main"><?php show_flash(); ?><div class="page-intro"><p class="eyebrow">TURN SNACKS INTO REWARDS</p><h1>Verify purchase</h1><p>Enter the unique code from your CrunchBox pack and upload your bill.</p></div><?php if($error): ?><div class="alert alert-danger"><?=e($error)?></div><?php endif; ?><div class="form-panel"><div class="step-line"><span>01</span><div><strong>Product code</strong><small>Scan the QR or type the scratch code</small></div></div><form method="post" enctype="multipart/form-data" class="vstack gap-3"><?=csrf_field()?><div><label class="form-label">Product QR / scratch code</label><input class="form-control form-control-lg text-uppercase" name="code" placeholder="E.G. A1B2C3D4E5F6" required><small class="form-text">QR scanning can be used with your phone camera; manual entry is also supported.</small></div><div><label class="form-label">Product (optional)</label><select class="form-select" name="product_id"><option value="0">Auto-detect from code</option><?php foreach($products as $p): ?><option value="<?=$p['id']?>"><?=e($p['name'])?></option><?php endforeach; ?></select></div><div class="step-line mt-3"><span>02</span><div><strong>Purchase bill</strong><small>Upload a clear invoice image or PDF (max 5 MB)</small></div></div><div><label class="form-label">Invoice number</label><input class="form-control" name="invoice_number" placeholder="Enter invoice / bill number" required></div><div class="upload-box"><input type="file" name="bill" accept=".jpg,.jpeg,.png,.pdf" required><span>＋</span><strong>Choose bill file</strong><small>JPG, PNG or PDF · Maximum 5 MB</small></div><button class="btn btn-crunch btn-lg w-100">Submit for verification →</button></form></div></main><?php include 'partials_customer.php'; ?><script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script></body></html>

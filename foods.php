<?php
require_once 'config.php'; require_login();
$title='Data Makanan'; $message='';
$criteria=$pdo->query('SELECT * FROM criteria ORDER BY id')->fetchAll();
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $id=(int)($_POST['id']??0); $name=trim($_POST['name']??''); $desc=trim($_POST['description']??'');
  if ($name==='') $message='Nama makanan wajib diisi.';
  else {
    if ($id) { $st=$pdo->prepare('UPDATE foods SET name=?,description=? WHERE id=?'); $st->execute([$name,$desc,$id]); $foodId=$id; }
    else { $st=$pdo->prepare('INSERT INTO foods(name,description) VALUES(?,?)'); $st->execute([$name,$desc]); $foodId=(int)$pdo->lastInsertId(); }
    foreach($criteria as $c) { $val=max(0,(float)($_POST['score'][$c['id']]??0)); $st=$pdo->prepare('INSERT INTO food_scores(food_id,criterion_id,score) VALUES(?,?,?) ON DUPLICATE KEY UPDATE score=VALUES(score)'); $st->execute([$foodId,$c['id'],$val]); }
    header('Location: foods.php?saved=1'); exit;
  }
}
if (isset($_GET['delete'])) { $st=$pdo->prepare('DELETE FROM foods WHERE id=?'); $st->execute([(int)$_GET['delete']]); header('Location: foods.php?deleted=1'); exit; }
$edit=null; $editScores=[];
if(isset($_GET['edit'])) { $st=$pdo->prepare('SELECT * FROM foods WHERE id=?');$st->execute([(int)$_GET['edit']]);$edit=$st->fetch(); if($edit){$st=$pdo->prepare('SELECT criterion_id,score FROM food_scores WHERE food_id=?');$st->execute([$edit['id']]);foreach($st as $r)$editScores[$r['criterion_id']]=$r['score'];}}
$foods=$pdo->query('SELECT * FROM foods ORDER BY id DESC')->fetchAll();
require 'partials/header.php';
?>
<?php if(isset($_GET['saved'])):?><div class="alert success">Data makanan berhasil disimpan.</div><?php endif;?>
<?php if(isset($_GET['deleted'])):?><div class="alert success">Data makanan berhasil dihapus.</div><?php endif;?>
<?php if($message):?><div class="alert danger"><?=e($message)?></div><?php endif;?>
<section class="panel"><div class="panel-head"><div><h3><?= $edit?'Edit':'Tambah' ?> alternatif makanan</h3><p class="muted">Isi nilai nutrisi untuk setiap kriteria.</p></div></div>
<form method="post" class="form-grid"><input type="hidden" name="id" value="<?=e($edit['id']??0)?>"><div class="field wide"><label>Nama makanan</label><input name="name" required value="<?=e($edit['name']??'')?>"></div><div class="field wide"><label>Keterangan</label><input name="description" value="<?=e($edit['description']??'')?>"></div>
<?php foreach($criteria as $c):?><div class="field"><label><?=e($c['name'])?> (<?=e($c['unit'])?>)</label><input type="number" step="0.001" min="0" name="score[<?=e($c['id'])?>]" value="<?=e($editScores[$c['id']]??0)?>" required></div><?php endforeach;?>
<div class="field wide form-actions"><button class="btn primary">Simpan makanan</button><?php if($edit):?><a class="btn secondary" href="foods.php">Batal edit</a><?php endif;?></div></form></section>
<section class="panel"><div class="panel-head"><div><h3>Daftar alternatif</h3><p class="muted"><?=count($foods)?> data makanan tersimpan.</p></div></div><div class="table-wrap"><table><thead><tr><th>Nama makanan</th><th>Keterangan</th><th>Aksi</th></tr></thead><tbody>
<?php foreach($foods as $f):?><tr><td><b><?=e($f['name'])?></b></td><td><?=e($f['description'])?></td><td><a class="action" href="?edit=<?=$f['id']?>">Edit</a><a class="action danger-text" onclick="return confirm('Hapus data ini?')" href="?delete=<?=$f['id']?>">Hapus</a></td></tr><?php endforeach;?>
<?php if(!$foods):?><tr><td colspan="3">Belum ada data.</td></tr><?php endif;?></tbody></table></div></section>
<?php require 'partials/footer.php'; ?>

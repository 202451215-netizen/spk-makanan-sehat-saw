<?php
require_once 'config.php'; require_login(); $title='Kriteria & Bobot'; $msg='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $sum=0; foreach($_POST['weight']??[] as $v)$sum+=(float)$v;
  if(abs($sum-1)>0.0001){$msg='Total bobot harus tepat 1,00. Total saat ini: '.number_format($sum,4,',','.');}
  else {foreach($_POST['weight'] as $id=>$w){$st=$pdo->prepare('UPDATE criteria SET weight=?,attribute=? WHERE id=?');$st->execute([(float)$w,$_POST['attribute'][$id],(int)$id]);}header('Location: criteria.php?saved=1');exit;}
}
$rows=$pdo->query('SELECT * FROM criteria ORDER BY id')->fetchAll();$sum=array_sum(array_column($rows,'weight'));
require 'partials/header.php';
?>
<?php if(isset($_GET['saved'])):?><div class="alert success">Kriteria berhasil diperbarui.</div><?php endif;?>
<?php if($msg):?><div class="alert danger"><?=e($msg)?></div><?php endif;?>
<section class="panel"><div class="panel-head"><div><h3>Pengaturan kriteria</h3><p class="muted">Bobot menunjukkan tingkat kepentingan setiap kriteria.</p></div><span class="pill">Total: <?=number_format((float)$sum,2)?></span></div>
<form method="post"><div class="table-wrap"><table><thead><tr><th>Kode</th><th>Kriteria</th><th>Bobot</th><th>Atribut</th><th>Satuan</th></tr></thead><tbody>
<?php foreach($rows as $r):?><tr><td><b><?=e($r['code'])?></b></td><td><?=e($r['name'])?></td><td><input class="small-input" type="number" name="weight[<?=$r['id']?>]" min="0" max="1" step="0.01" value="<?=e($r['weight'])?>" required></td><td><select name="attribute[<?=$r['id']?>]"><option value="benefit" <?=$r['attribute']==='benefit'?'selected':''?>>Benefit (semakin besar semakin baik)</option><option value="cost" <?=$r['attribute']==='cost'?'selected':''?>>Cost (semakin kecil semakin baik)</option></select></td><td><?=e($r['unit'])?></td></tr><?php endforeach;?>
</tbody></table></div><p class="muted small">Pastikan total bobot seluruh kriteria = 1,00.</p><button class="btn primary">Simpan pengaturan</button></form></section>
<section class="panel"><h3>Rumus normalisasi SAW</h3><div class="formula"><b>Benefit:</b> r<sub>ij</sub> = x<sub>ij</sub> / max(x<sub>ij</sub>)</div><div class="formula"><b>Cost:</b> r<sub>ij</sub> = min(x<sub>ij</sub>) / x<sub>ij</sub></div><div class="formula"><b>Nilai preferensi:</b> V<sub>i</sub> = Σ (w<sub>j</sub> × r<sub>ij</sub>)</div></section>
<?php require 'partials/footer.php'; ?>

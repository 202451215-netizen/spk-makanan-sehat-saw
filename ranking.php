<?php
require_once 'config.php'; require_login(); $title='Hasil Perankingan SAW';
$criteria=$pdo->query('SELECT * FROM criteria ORDER BY id')->fetchAll();
$foods=$pdo->query('SELECT * FROM foods ORDER BY id')->fetchAll();
$scores=[];$st=$pdo->query('SELECT food_id,criterion_id,score FROM food_scores');foreach($st as $r)$scores[$r['food_id']][$r['criterion_id']]=(float)$r['score'];
$maxMin=[];
foreach($criteria as $c){$vals=[];foreach($foods as $f)$vals[]=(float)($scores[$f['id']][$c['id']]??0);$maxMin[$c['id']]=['max'=>$vals?max($vals):0,'min'=>$vals?min($vals):0];}
$results=[];
foreach($foods as $f){$norm=[];$total=0;foreach($criteria as $c){$x=(float)($scores[$f['id']][$c['id']]??0);$mm=$maxMin[$c['id']];$r=0;
 if($c['attribute']==='benefit'){$r=$mm['max']>0?$x/$mm['max']:0;}else{$r=$x>0?$mm['min']/$x:0;}
 $norm[$c['id']]=$r;$total+=(float)$c['weight']*$r;
 }$results[]=['food'=>$f,'norm'=>$norm,'total'=>$total];}
usort($results,fn($a,$b)=>$b['total']<=>$a['total']);
require 'partials/header.php';
?>
<section class="panel"><div class="panel-head"><div><h3>Perbandingan hasil alternatif</h3><p class="muted">Peringkat disusun dari nilai preferensi tertinggi ke terendah.</p></div><span class="pill">Metode SAW</span></div>
<?php if(!$foods):?><div class="notice">Tambahkan alternatif makanan terlebih dahulu.</div><?php else:?>
<div class="table-wrap"><table><thead><tr><th>Rank</th><th>Alternatif</th><?php foreach($criteria as $c):?><th><?=e($c['code'])?></th><?php endforeach;?><th>Nilai V</th></tr></thead><tbody>
<?php foreach($results as $i=>$r):?><tr class="<?=$i===0?'winner':''?>"><td><span class="rank"><?=$i+1?></span></td><td><b><?=e($r['food']['name'])?></b><?php if($i===0):?><span class="best-label">Teratas</span><?php endif;?></td><?php foreach($criteria as $c):?><td><?=number_format($r['norm'][$c['id']],4,',','.')?></td><?php endforeach;?><td><b><?=number_format($r['total'],4,',','.')?></b><div class="score-bar"><span style="width:<?=max(0,min(100,$r['total']*100))?>%"></span></div></td></tr><?php endforeach;?>
</tbody></table></div><div class="notice"><b>Kesimpulan:</b> alternatif dengan nilai preferensi tertinggi adalah <b><?=e($results[0]['food']['name'])?></b> dengan nilai <?=number_format($results[0]['total'],4,',','.')?>. Hasil ini mengikuti data dan bobot yang tersimpan di aplikasi.</div>
<?php endif;?></section>
<section class="panel"><h3>Informasi perhitungan</h3><p class="muted">Setiap nilai awal dinormalisasi sesuai jenis kriteria. Kriteria benefit menggunakan nilai alternatif dibagi nilai maksimum, sedangkan cost menggunakan nilai minimum dibagi nilai alternatif. Nilai normalisasi dikalikan bobot, lalu dijumlahkan untuk memperoleh nilai preferensi.</p></section>
<?php require 'partials/footer.php'; ?>

<?php include 'includes/header.php';
$st=$pdo->prepare("SELECT p.*,d.name dname,d.country FROM packages p LEFT JOIN destinations d ON d.id=p.destination_id WHERE p.id=? AND p.status='active'");$st->execute([(int)($_GET['id']??0)]);$p=$st->fetch();?>
<section class="sec"><div class="wrap"><?php if(!$p):?><h2>Package not found</h2><a class="btn-o" href="index.php#packages">Back to packages</a><?php else:?>
<span class="lbl green"><?=e($p['category'])?></span><h2><?=e($p['title'])?></h2><p class="sub"><?=e($p['dname'])?>, <?=e($p['country'])?> · <?=e($p['duration'])?> · <?=e($p['price'])?></p>
<div class="pimg big" style="background-image:url('<?=e($p['image'])?>')"></div><p><?=e($p['description'])?></p><a class="btn-g" href="index.php?package=<?=$p['id']?>#booking">Book Now</a><?php endif;?></div></section>
<?php include 'includes/footer.php';?>

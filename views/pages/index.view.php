<div class="index-view">
  <h1>List of Cities</h1>

<ul>
  <?php foreach($entries AS $city): ?>
    <li>
      <a href="city.php?<?php echo http_build_query(['id'=>$city->id]) ?>">               
        <?= e($city->getCityWithCountry()); ?>
      </a> 
    </li>
  <?php endforeach ?>
</ul>
<?php 
$totalPage=($pagination['count']-3)/$pagination['prePage'];
$helfTotal=($totalPage-1)/2;
?>
<div class="pagination">
  <?php if($pagination['page']>1): ?>
    <a href="index.php?<?php echo http_build_query(['page'=>$pagination['page']-1]) ?>">Back</a>
  <?php endif ?>
  <a href="index.php?<?php echo http_build_query(['page'=>1]) ?>" 
    <?php if($pagination['page']==1):?> class="active" <?php endif; ?>>1</a>
  <a href="index.php?<?php echo http_build_query(['page'=>2]) ?>" 
  <?php if($pagination['page']==2):?> class="active" <?php endif; ?>>2</a>
  <a href="index.php?<?php echo http_build_query(['page'=>3]) ?>"
  <?php if($pagination['page']==3):?> class="active" <?php endif; ?>>3</a>
  <?php if($pagination['page']<$helfTotal && $pagination['page']>3): ?>
    <a href="index.php?<?php echo http_build_query(['page'=>$pagination['page']]) ?>" class="active"><?= $pagination['page'] ?></a>
  <?php endif ?>
  <span>.....</span>
  <?php if($pagination['page']>=$helfTotal): ?>
    <a href="index.php?<?php echo http_build_query(['page'=>$pagination['page']]) ?>" class="active"><?= $pagination['page'] ?></a>
  <?php endif ?>
  <?php if($pagination['page']<$totalPage-1 && $pagination['page'] !=$totalPage-1): ?>
    <a href="index.php?<?php echo http_build_query(['page'=>$totalPage-1]) ?>" <?php if($pagination['page']==$totalPage-1):?> class="active" <?php endif; ?>><?= $totalPage-1 ?></a>
  <?php endif ?>
  <?php if($pagination['page']!=$totalPage): ?>
    <a href="index.php?<?php echo http_build_query(['page'=>$totalPage]) ?>"
    <?php if($pagination['page']==$totalPage):?> class="active" <?php endif; ?>><?= $totalPage ?></a>
  <?php endif ?>
  <?php if($pagination['page']<$totalPage): ?>
    <a href="index.php?<?php echo http_build_query(['page'=>$pagination['page']+1]) ?>">Next</a>
  <?php endif; ?>
</div>



</div>
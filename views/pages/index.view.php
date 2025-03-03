<div class="index-view">
  <h1>List of Cities</h1>

<ul>
  <?php foreach($entries AS $city): ?>
    <li>
      <a href="city.php?<?php echo http_build_query(['id'=>$city->id]) ?>"><?= e($city->city); ?> (<?= e($city->country) ?>)</a> 
    </li>
  <?php endforeach ?>
</ul>
</div>
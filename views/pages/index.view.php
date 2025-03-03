<div class="index-view">
  <h1>List of Cities</h1>

<ul>
  <?php foreach($entries AS $city): ?>
    <li>
      <?= e($city->city); ?> (<?= e($city->country) ?>) 
    </li>
  <?php endforeach ?>
</ul>
</div>
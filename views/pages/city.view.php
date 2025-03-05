<?php
/**
* @var WorldCityModel $city
*/
?>
<style>
  
</style>
<div class="city-view">
  <h1>City: 
    <?= e($city->getCityWithCountry()); ?>
  </h1>
  <table>
    <tbody>
      <tr>
        <td>City name:</td>
        <td><?= e($city->city) ?></td>
      </tr>
      <tr>
        <td>City name (as):</td>
        <td><?= e($city->cityAscii) ?></td>
      </tr>
      <tr>
        <td>Country:</td>
        <td><?= e($city->country) ?></td>
      </tr>
      <tr>
        <td>Flag of country:</td>
        <td><?= e($city->getFlag()) ?></td>
      </tr>
      <tr>
        <td>ISO2 code of country:</td>
        <td><?= e($city->iso2) ?></td>
      </tr>
      <tr>
        <td>Population:</td>
        <td><?= e($city->population) ?></td>
      </tr>
    </tbody>
  </table>
  <a href="edit.php?<?php echo http_build_query(['id'=>$city->id])?>" class="edit">Edit</a>
</div>
<div class="index-view">
  <form action="edit.php?<?php echo http_build_query(['id'=>$city->id]); ?>" method="POST">
  <label for="city">City:</label>
  <input type="text" name="city" id="city" value="<?php echo e($city->city) ?>" require>

  <label for="cityAscii">City (ascii):</label>
  <input type="text" name="cityAscii" id="cityAscii" value="<?php echo e($city->cityAscii) ?>" require>

  <label for="country">Country:</label>
  <input type="text" name="country" id="country" value="<?php echo e($city->country) ?>" require>

  <label for="iso2">ISO-2:</label>
  <input type="text" name="iso2" id="iso2" value="<?php echo e($city->iso2) ?>" require>

  <label for="population">Population:</label>
  <input type="number" name="population" id="population" value="<?php echo e($city->population) ?>" require>

  <br>
  <input type="submit" value="Submit" id="submit">
</form>
</div>
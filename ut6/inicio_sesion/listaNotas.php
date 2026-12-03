<ul class="list-group">
  <?php
  foreach($notas as $nota){
    echo "<li class='list-group-item'>"
      . $nota["title"]
      . "</li>";
  }
  ?>
</ul>
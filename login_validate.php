<?php 


if(empty($_SESSION['user_id']))
{

  ?><script>

          window.location = 'login?err=Session has been expired';
          </script>
          <?php
    exit;
}
?>
<?php
/*
 * Template Name: Mouse Efect */

get_header();
?>
<style type="text/css">
.ball {
  pointer-events: none;
  position: absolute; 
  width: 10px;
  height: 10px;
  border-radius: 50%; 
  background: #EF5F3D;
  animation: implode 0.8s ease-in-out;
  animation-fill-mode: both;
  opacity: 1;
  z-index: 5000;
}

@keyframes implode {
  100% {transform: scale(0)}
}
</style>

<div id="mouseWrap" class="container-fluid" style="min-height: 500px">
</div>

<?php
get_footer();
?>

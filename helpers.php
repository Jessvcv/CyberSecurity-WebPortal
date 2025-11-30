<?php
function secure_filename($filename) {
  $filename = basename($filename);
  $filename = preg_replace('/[^A-Za-z0-9_.-]/', '_', $filename);
  return substr($filename, 0, 200);
}

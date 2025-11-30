<?php
require_once __DIR__ . '/includes/user.php';
// create demo users if not exist
$users = [
  ['prof','profpass','faculty'],
  ['stu1','stupass','student'],
  ['guest','guestpass','other']
];
foreach ($users as $u) {
  list($name,$pass,$role) = $u;
  try {
    create_user($name,$pass,$role);
    echo "Created user: $name\n";
  } catch (Exception $e) {
    echo "User $name may already exist\n";
  }
}
echo "Done.\n";

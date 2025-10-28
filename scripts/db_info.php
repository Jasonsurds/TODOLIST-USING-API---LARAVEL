<?php

use Illuminate\Support\Facades\DB;
use App\Models\User;

require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "CONFIG (database connection)\n";
print_r(config('database.connections.' . config('database.default')));

echo "\nDB STATUS\n";
try {
  $rows = DB::select('select database() as db, @@hostname as host, @@port as port, user() as user');
  print_r($rows);
} catch (Exception $e) {
  echo "DB error: " . $e->getMessage() . "\n";
}

echo "\nUSERS COUNT\n";
try {
  echo User::count() . "\n";
} catch (Exception $e) {
  echo "User count error: " . $e->getMessage() . "\n";
}

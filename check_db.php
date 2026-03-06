<?php
// check_db.php - Rebrand Moxie users to CRM in the Database

define('LARAVEL_START', microtime(true));
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

echo "<html><body style='font-family: sans-serif; padding: 20px; line-height: 1.6;'>";
echo "<h1 style='color: #2c3e50;'>CRM Rebranding Tool (Database)</h1>";

try {
    // 1. Rebrand Moxie Users to CRM
    if (isset($_GET['rebrand_users'])) {
        $moxieUsers = User::where('email', 'like', '%@moxie.com')->get();
        $count = $moxieUsers->count();
        
        foreach ($moxieUsers as $user) {
            $newEmail = str_replace('@moxie.com', '@crm.com', $user->email);
            $user->email = $newEmail;
            // Also reset password to 'password' for easy testing if needed
            $user->password = Hash::make('password');
            $user->save();
        }
        
        echo "<div style='padding:15px; background:#e8f5e9; color:#2e7d32; border:1px solid #c8e6c9; border-radius:5px;'>";
        echo "<strong>Success!</strong> $count users have been rebranded from @moxie.com to @crm.com. Passwords reset to 'password'.";
        echo "</div><br>";
    }

    // 2. Refresh List
    $users = User::all();
    echo "<h3>Current Users in Database:</h3>";
    echo "<table border='1' cellpadding='10' style='border-collapse: collapse; width: 100%;'>";
    echo "<tr style='background: #f8f9fa;'><th>ID</th><th>Name</th><th>Email</th><th>User Type</th><th>Status</th></tr>";
    
    $moxieFound = false;
    foreach ($users as $u) {
        $isMoxie = str_contains($u->email, '@moxie.com');
        if ($isMoxie) $moxieFound = true;
        
        $style = $isMoxie ? "style='background:#fff3e0;'" : "";
        echo "<tr $style>";
        echo "<td>{$u->id}</td>";
        echo "<td>{$u->name}</td>";
        echo "<td>{$u->email}</td>";
        echo "<td>{$u->user_type}</td>";
        echo "<td>{$u->status}</td>";
        echo "</tr>";
    }
    echo "</table>";

    if ($moxieFound) {
        echo "<br><div style='padding: 20px; background: #fff3e0; border: 1px solid #ffe0b2; border-radius: 5px;'>";
        echo "<h4 style='margin-top:0;'>⚠️ Moxie Branding Detected!</h4>";
        echo "<p>Some users are still using @moxie.com emails. This will cause login failures.</p>";
        echo "<a href='?rebrand_users=1' style='display:inline-block; background:#f39c12; color:white; padding:10px 20px; text-decoration:none; border-radius:5px; font-weight:bold;'>REBRAND ALL USERS TO @CRM.COM</a>";
        echo "</div>";
    } else {
         echo "<p style='color:green;'><strong>✔ All users are now on @crm.com.</strong></p>";
    }

} catch (\Exception $e) {
    echo "<p style='color:red;'>✘ Error: " . $e->getMessage() . "</p>";
}

echo "<br><br><a href='login' style='padding: 10px 20px; background: #3498db; color: white; border-radius: 5px; text-decoration: none;'>Go to CRM Login Page</a>";
echo "</body></html>";

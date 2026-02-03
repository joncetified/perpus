<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DeactivatePassiveUsers extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'users:deactivate-passive';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Deactivate users who have been inactive for more than 1 year';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $cutoffDate = Carbon::now()->subYear();
        
        $this->info("Checking for users inactive since: " . $cutoffDate->toDateString());

        // Logic:
        // 1. last_login_at < 1 year ago
        // 2. OR last_login_at IS NULL AND created_at < 1 year ago
        // 3. AND is_active = true
        // 4. AND level_id != 1 (Don't deactivate admins)
        
        $users = DB::table('users')
            ->where('is_active', true)
            ->where('level_id', '!=', 1) 
            ->where(function ($query) use ($cutoffDate) {
                $query->where('last_login_at', '<', $cutoffDate)
                      ->orWhere(function ($q) use ($cutoffDate) {
                          $q->whereNull('last_login_at')
                            ->where('created_at', '<', $cutoffDate);
                      });
            })
            ->get();

        if ($users->isEmpty()) {
            $this->info("No inactive users found.");
            return;
        }

        $count = 0;
        foreach ($users as $user) {
            $this->info("Deactivating user: {$user->name} (Last Login: " . ($user->last_login_at ?? 'Never') . ")");
            
            DB::table('users')
                ->where('id', $user->id)
                ->update([
                    'is_active' => false,
                    'updated_at' => now()
                ]);
                
            $count++;
        }

        $this->info("Deactivated $count users.");
    }
}

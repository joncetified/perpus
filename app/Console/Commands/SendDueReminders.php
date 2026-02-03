<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Services\WhatsAppService;
use Carbon\Carbon;

class SendDueReminders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'peminjaman:send-reminders';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send WhatsApp reminders for books due tomorrow (H-1)';

    /**
     * Execute the console command.
     */
    public function handle(WhatsAppService $waService)
    {
        $tomorrow = Carbon::tomorrow()->toDateString();
        
        $this->info("Checking for loans due on: $tomorrow");

        // Logic:
        // Due Date = tanggal_pinjam + 7 days
        // So, if due date is tomorrow, then tanggal_pinjam must be tomorrow - 7 days.
        $targetPinjamDate = Carbon::tomorrow()->subDays(7)->toDateString();

        $loans = DB::table('peminjaman_buku')
            ->join('users', 'peminjaman_buku.user_id', '=', 'users.id')
            ->join('books', 'peminjaman_buku.book_id', '=', 'books.id')
            ->leftJoin('peminjams', 'users.id', '=', 'peminjams.user_id') // Join to get phone number
            ->select(
                'peminjaman_buku.id', 
                'peminjaman_buku.tanggal_pinjam',
                'users.name',
                'peminjams.no_hp',
                'books.judul'
            )
            ->where('peminjaman_buku.status', 'dipinjam')
            ->whereDate('peminjaman_buku.tanggal_pinjam', $targetPinjamDate)
            ->where('peminjaman_buku.wa_notification_sent', false)
            ->whereNull('peminjaman_buku.deleted_at')
            ->get();

        if ($loans->isEmpty()) {
            $this->info("No loans found due for tomorrow.");
            return;
        }

        foreach ($loans as $loan) {
            if (empty($loan->no_hp)) {
                $this->warn("User {$loan->name} has no phone number. Skipped.");
                continue;
            }

            $message = "Halo {$loan->name}, mengingatkan bahwa buku '{$loan->judul}' yang Anda pinjam harus dikembalikan BESOK ({$tomorrow}). Mohon segera kembalikan atau perpanjang agar terhindar dari denda. Terima kasih!";

            $this->info("Sending reminder to {$loan->name} ({$loan->no_hp})...");
            
            $sent = $waService->send($loan->no_hp, $message);

            if ($sent) {
                DB::table('peminjaman_buku')
                    ->where('id', $loan->id)
                    ->update([
                        'wa_notification_sent' => true,
                        'updated_at' => now()
                    ]);
            }
        }

        $this->info("Process completed.");
    }
}

<?php

namespace App\Http\Controllers;

use App\Mail\ActivationEmail;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;
use Spatie\SimpleExcel\SimpleExcelWriter;
use Illuminate\Support\Facades\Http;

class MyController extends Controller
{
    // ================= HELPER & PERMISSION LOGIC =================

    // Helper to get Super Admin Level ID (cache potential?)
    
    // ================= HELPER & PERMISSION LOGIC =================
    
    // Helper to get Super Admin Level ID (cache potential?)
    public static function getSuperAdminLevelId() {
        return DB::table('levels')->where('nama_level', 'Super Admin')->value('id');
    }

    public static function isSuperAdmin() {
        $userLevel = session('level'); // Use session for speed
        $superId = self::getSuperAdminLevelId();
        return $userLevel == $superId;
    }

    // Helper to get Admin Level ID
    public static function getAdminLevelId() {
        return DB::table('levels')->where('nama_level', 'Admin')->value('id');
    }

    public static function isAdmin() {
        $userLevel = session('level');
        $adminId = self::getAdminLevelId();
        return $userLevel == $adminId;
    }

    // Helper simple to check access dynamic
    public static function checkAccess($pageName) {
        $userId = session('id');
        if(!$userId) return false;
        
        $levelId = DB::table('users')->where('id', $userId)->value('level_id');
        if(!$levelId) return false;

        // Admin (1) always true? Or strictly follow DB? Let's strictly follow DB for maximum flexibility,
        // but typically Admin should have access to permissions page at least.
        if($levelId == 1 && ($pageName == 'permissions' || $pageName == 'settings')) return true;

        $hasAccess = DB::table('page_permissions')
            ->where('level_id', $levelId)
            ->where('page_name', $pageName)
            ->where('is_accessible', 1)
            ->exists();
            
        return $hasAccess;
    }

    // Helper for Settings
    public static function getSetting($key, $default = null)
    {
        $setting = DB::table('settings')->where('key', $key)->first();
        return $setting ? $setting->value : $default;
    }

    public function permissionSettings()
    {
        // Allow Super Admin OR Admin
        if (! self::isSuperAdmin() && ! self::isAdmin()) {
             return redirect('/home')->with('error', 'Akses ditolak. Fitur ini hanya untuk Admin & Super Admin.');
        }

        $levels = DB::table('levels')->get();
        $permissions = DB::table('page_permissions')->get();
        
        $superAdminId = self::getSuperAdminLevelId();

        echo view('header');
        echo view('menu');
        echo view('permissions', compact('levels', 'permissions', 'superAdminId'));
        echo view('footer');
    }



    public function updatePermissions(Request $request)
    {
        // Allow Super Admin OR Admin
        if (! self::isSuperAdmin() && ! self::isAdmin()) {
             return redirect('/home')->with('error', 'Akses ditolak. Fitur ini hanya untuk Admin & Super Admin.');
        }

        $superAdminId = self::getSuperAdminLevelId();
        $isCurrentUserSuperAdmin = self::isSuperAdmin();

        $pages = ['data_master', 'data_user', 'laporan', 'koleksi', 'riwayat'];
        // Logic to determine which levels are editable by the current user
        // Must match the logic in permissions.blade.php to avoid overwriting hidden columns
        
        // Fetch current permissions to compare changes
        $currentPermsRaw = DB::table('page_permissions')->get();
        $currentPerms = [];
        foreach ($currentPermsRaw as $cp) {
            $currentPerms[$cp->level_id][$cp->page_name] = $cp->is_accessible;
        }

        $levelsData = DB::table('levels')->get(); // Restore this line
        $changesLog = [];

        foreach ($levelsData as $lvl) {
            $lvlId = $lvl->id;
            $lvlName = $lvl->nama_level;

            // 1. Super Admin: Always full access, never editable via form (hidden in view)
            if ($lvlId == $superAdminId || $lvlName === 'Super Admin') {
                 foreach ($pages as $pg) {
                    DB::table('page_permissions')->updateOrInsert(
                        ['level_id' => $lvlId, 'page_name' => $pg],
                        ['is_accessible' => 1, 'updated_at' => now()]
                    );
                 }
                 continue;
            }

            // 2. Admin: Editable ONLY if current user is Super Admin
            if ($lvlName === 'Admin' && !$isCurrentUserSuperAdmin) {
                continue; 
            }

            // 3. All other levels: Process changes
            foreach ($pages as $pg) {
                $newVal = (isset($request->permissions[$lvlId]) && isset($request->permissions[$lvlId][$pg])) ? 1 : 0;
                
                // Determine old value (default 0 if not set)
                $oldVal = isset($currentPerms[$lvlId][$pg]) ? $currentPerms[$lvlId][$pg] : 0;

                if ($newVal != $oldVal) {
                    $action = $newVal ? "Granted" : "Revoked";
                    $changesLog[] = "$action access to '$pg' for '$lvlName'";
                }

                DB::table('page_permissions')->updateOrInsert(
                    ['level_id' => $lvlId, 'page_name' => $pg],
                    ['is_accessible' => $newVal, 'updated_at' => now()]
                );
            }
        }

        // Log Activity with details
        $details = empty($changesLog) ? "No permission changes detected." : implode("; ", $changesLog);
        $this->logActivity('UPDATE PERMISSIONS', null, null, $details);

        return back()->with('success', 'Hak akses berhasil diperbarui.');
    }

    // ================= SETTINGS LOGIC =================
    public function settingsIndex()
    {
        if (! self::checkAccess('settings') && ! self::isAdmin() && ! self::isSuperAdmin()) {
             return redirect('/home')->with('error', 'Akses ditolak.');
        }

        $settings = DB::table('settings')->get();

        echo view('header');
        echo view('menu');
        echo view('settings', compact('settings'));
        echo view('footer');
    }

    public function settingsUpdate(Request $request)
    {
        if (! self::checkAccess('settings') && ! self::isAdmin() && ! self::isSuperAdmin()) {
             return redirect('/home')->with('error', 'Akses ditolak.');
        }

        // Process inputs
        // Note: Files work differently than text inputs in the loop
        
        $settings = DB::table('settings')->get();
        
        foreach($settings as $setting) {
            $key = $setting->key;
            
            // If image
            if ($setting->type == 'image') {
                if ($request->hasFile("settings.$key")) {
                     $path = $request->file("settings.$key")->store('settings', 'public');
                     DB::table('settings')->where('key', $key)->update(['value' => $path, 'updated_at' => now()]);
                }
            } else {
                // If text/textarea
                if(isset($request->settings[$key])) {
                     DB::table('settings')->where('key', $key)->update(['value' => $request->settings[$key], 'updated_at' => now()]);
                }
            }
        }

        
        // Log Activity
        $this->logActivity('UPDATE SETTINGS', null, null, 'Updated system settings.');

        return back()->with('success', 'Pengaturan berhasil disimpan.');
    }


    // ------------------- LOGIN -------------------
    // ------------------- LOGIN -------------------
    public function isOnline()
    {
        // 1. Try DNS Resolution (Fastest & most firewall friendly)
        if (checkdnsrr('www.google.com', 'A')) {
            return true;
        }

        // 2. Fallback: Try connecting to Google DNS IP
        $connected = @fsockopen("8.8.8.8", 53, $errno, $errstr, 2);
        if ($connected) {
            fclose($connected);
            return true;
        }

        return false;
    }

    // ------------------- LOGGING HELPER -------------------
    private function logActivity($action, $userId = null, $userName = null, $details = null)
    {
        try {
            $ip = request()->ip();
            $agent = request()->header('User-Agent');
            $location = 'Unknown';

            // Handle Localhost
            if ($ip == '127.0.0.1' || $ip == '::1') {
                $location = 'Localhost';
            } 
            // Simple GeoIP Lookup (only if online and not local)
            elseif ($this->isOnline()) {
                $detailsGeo = json_decode(@file_get_contents("http://ip-api.com/json/{$ip}"));
                if ($detailsGeo && $detailsGeo->status == 'success') {
                    $location = $detailsGeo->city . ', ' . $detailsGeo->country;
                }
            }

            DB::table('activity_logs')->insert([
                'user_id' => $userId ?? session('id'),
                'user_name' => $userName ?? session('name'),
                'action' => $action,
                'details' => $details,
                'ip_address' => $ip,
                'user_agent' => $agent,
                'location' => $location,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } catch (\Exception $e) {
            // Silently fail logging if something goes wrong to not disrupt app
        }
    }

    public function showlogin()
    {
        // Hybrid Captcha Logic
        // Use Google if Online AND Keys are configured. Else use Math.
        $useGoogleCaptcha = false;
        $siteKey = config('services.recaptcha.key') ?? env('RECAPTCHA_SITE_KEY');
        $secretKey = config('services.recaptcha.secret') ?? env('RECAPTCHA_SECRET_KEY');

        // Check keys exist. If they do, try to use Google Captcha.
        $hasKeys = !empty($siteKey) && !empty($secretKey);
        $isOnline = $this->isOnline();

        // Check keys exist. If they do, try to use Google Captcha.
        $hasKeys = !empty($siteKey) && !empty($secretKey);
        
        // Check keys exist. If they do, try to use Google Captcha.
        $hasKeys = !empty($siteKey) && !empty($secretKey);
        
        // Use Google if keys exist. Only fallback if offline detection is extremely sure it's offline.
        // We prioritize configuration (keys present) + ability to reach DNS.
        if ($this->isOnline() && $hasKeys) {
            $useGoogleCaptcha = true;
        }
        
        $captchaData = [];
        
        $captchaData = [];
        if (!$useGoogleCaptcha) {
            // Generate Math Captcha
            $ops = ['+', '-', '*', '/'];
            $operator = $ops[array_rand($ops)];
            $num1 = 0; 
            $num2 = 0;
            $answer = 0;

            switch ($operator) {
                case '+':
                    $num1 = rand(1, 10);
                    $num2 = rand(1, 10);
                    $answer = $num1 + $num2;
                    break;
                case '-':
                    $num1 = rand(5, 15);
                    $num2 = rand(1, $num1); // Ensure result is positive
                    $answer = $num1 - $num2;
                    break;
                case '*':
                    $num1 = rand(2, 6);
                    $num2 = rand(2, 6);
                    $answer = $num1 * $num2;
                    break;
                case '/':
                    // Generate a clean division (e.g., 8 / 2 = 4)
                    $num2 = rand(2, 5); 
                    $answer = rand(2, 5);
                    $num1 = $num2 * $answer; // Example: 2 * 4 = 8
                    break;
            }

            // Display 'x' or ':' for cleaner UI in some regions if preferred, but standard * / is fine.
             // Let's use standard math symbols for display.
             // If we use '/', make sure users understand it's division. Maybe use ':'?
             // The user asked for "distribution", which implies division. ':' is common in Indonesia/Europe.
             // User just said "multiplication, distribution". 
             // Let's use standard symbols, but maybe Map '*' -> 'x' and '/' -> ':' for display?
             // But for now, let's store the raw operator in $captchaData['operator'] and let view handle it or just pass normalized.
            
            $displayOperator = $operator;
            if ($operator == '*') $displayOperator = 'x';
            if ($operator == '/') $displayOperator = ':';
            
            $captchaData = ['num1' => $num1, 'num2' => $num2, 'operator' => $displayOperator];
            Session::put('captcha_answer', $answer);
        }

        return view('login', compact('useGoogleCaptcha', 'captchaData', 'siteKey'));
    }

    public function login(Request $request)
    {
        $input = $request->username;
        
        // --- CAPTCHA VALIDATION ---
        
        // 1. Determine which captcha was used based on input presence
        if ($request->has('g-recaptcha-response') && $request->input('g-recaptcha-response')) {
             // Validate Google Captcha
             $secret = config('services.recaptcha.secret') ?? env('RECAPTCHA_SECRET_KEY');
             $response = $request->input('g-recaptcha-response');
             
             try {
                $verifyResponse = Http::withoutVerifying()->asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
                    'secret' => $secret,
                    'response' => $response,
                    'remoteip' => $request->ip()
                ]);
                $captcha_success = $verifyResponse->json();
             } catch (\Exception $e) {
                 // In local environment, bypass captcha on network failure (e.g. offline)
                 if (env('APP_ENV') === 'local') {
                     $captcha_success = ['success' => true];
                 } else {
                     $captcha_success = ['success' => false];
                 }
             }
             
             if (!isset($captcha_success['success']) || !$captcha_success['success']) {
                 if (env('APP_ENV') === 'local') {
                     // Bypass: Localhost often fails domain checks. Allow login.
                 } else {
                     return back()->with('error', 'Verifikasi Google Captcha gagal. Silakan coba lagi.');
                 }
             }
             
        } else {
            // Validate Math Captcha (Default fallback logic)
            $userAnswer = $request->input('math_captcha');
            $realAnswer = Session::get('captcha_answer');
            
            if (is_null($userAnswer) || $userAnswer === '') {
                 return back()->with('error', 'Mohon isi jawaban Captcha.');
            }

            if ($userAnswer != $realAnswer) {
                 return back()->with('error', 'Jawaban Captcha Matematika salah.');
            }
        }
        
        // --------------------------

        $user = DB::table('users')
            ->where('email', $input)
            ->orWhere('name', $input)
            ->first();

        if ($user) {
            // Whitelist: akun test/dummy yang boleh login walau belum aktivasi (kecuali joncetified@gmail.com)
            $testAccounts = ['ho@gmail.com'];
            $isTestAccount = in_array($user->email, $testAccounts);
            $isProduction = $user->email === 'joncetified@gmail.com';

            // Require activation, kecuali akun test (dan bukan akun produksi)
            if (is_null($user->email_verified_at) && ! $isTestAccount) {
                return back()->with('error', 'Akun belum diaktivasi. Silakan cek email aktivasi.');
            }

            // Jika akun produksi, selalu harus teraktivasi (tidak boleh di test account list)
            if ($isProduction && is_null($user->email_verified_at)) {
                return back()->with('error', 'Akun belum diaktivasi. Silakan cek email aktivasi.');
            }

            $provided = $request->password;

            // Check hashed password first
            if (Hash::check($provided, $user->password)) {
                // ok
            } elseif ($user->password === $provided) {
                // Legacy plain-text password: upgrade to hashed
                $hashed = Hash::make($provided);
                DB::table('users')->where('id', $user->id)->update(['password' => $hashed]);
            } else {
                return back()->with('error', 'Username atau password salah');
            }

            Session::put('id', $user->id);
            Session::put('name', $user->name);
            Session::put('level', $user->level_id);

            // LOG ACTIVITY
            $this->logActivity('LOGIN', $user->id, $user->name);

            return redirect('/home');
        } else {
            return back()->with('error', 'Username atau password salah');
        }
    }

    public function home()
    {
        if (session('id') > 0) {
            $totalBooks = DB::table('books')->whereNull('deleted_at')->count();
            $totalUsers = DB::table('users')->whereNull('deleted_at')->count();
            $activeLoans = DB::table('peminjaman_buku')->whereNull('deleted_at')->where('status', 'dipinjam')->count();

            // Counts by Role
            $countSuperAdmin = DB::table('users')->where('level_id', 6)->whereNull('deleted_at')->count();
            $countAdmin = DB::table('users')->where('level_id', 1)->whereNull('deleted_at')->count();
            $countPetugas = DB::table('users')->where('level_id', 2)->whereNull('deleted_at')->count();
            $countAnggota = DB::table('users')->where('level_id', 3)->whereNull('deleted_at')->count();
            $countManager = DB::table('users')->where('level_id', 4)->whereNull('deleted_at')->count();
            $countTamu = DB::table('users')->where('level_id', 5)->whereNull('deleted_at')->count();

            // Additional Stats
            $countPending = DB::table('peminjaman_buku')->where('status', 'menunggu_persetujuan')->whereNull('deleted_at')->count();

            // Get Role Name
            $levelId = session('level');
            $roleName = DB::table('levels')->where('id', $levelId)->value('nama_level') ?? 'User';

            echo view('header');
            echo view('menu');
            echo view('home', compact(
                'totalBooks', 
                'totalUsers', 
                'activeLoans', 
                'roleName',
                'countSuperAdmin',
                'countAdmin',
                'countPetugas',
                'countAnggota',
                'countManager',
                'countTamu',
                'countPending'
            ));
            echo view('footer');
        } else {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }
    }

    public function logout()
    {
        // Log Activity before flushing session
        if (session('id')) {
            $this->logActivity('LOGOUT');
        }

        Session::flush();

        return redirect('/login');
    }

    // ------------------- REGISTER -------------------
    public function showRegister()
    {
        // Hybrid Captcha Logic
        $useGoogleCaptcha = false;
        // Check if Online AND Keys are set
        $siteKey = config('services.recaptcha.key') ?? env('RECAPTCHA_SITE_KEY');
        $secretKey = config('services.recaptcha.secret') ?? env('RECAPTCHA_SECRET_KEY');

        // Check keys exist. If they do, try to use Google Captcha.
        $hasKeys = !empty($siteKey) && !empty($secretKey);

        // Check keys exist. If they do, try to use Google Captcha.
        $hasKeys = !empty($siteKey) && !empty($secretKey);

        // Check keys exist. If they do, try to use Google Captcha.
        $hasKeys = !empty($siteKey) && !empty($secretKey);

        if ($this->isOnline() && $hasKeys) {
            $useGoogleCaptcha = true;
        }

        // DEBUG:
        // Session::flash('debug_captcha', "Online: " . ($this->isOnline() ? 'Y' : 'N') . " Keys: " . (!empty($siteKey) ? 'Y' : 'N'));

        $captchaData = [];
        if (!$useGoogleCaptcha) {
             // Generate Math Captcha
             $ops = ['+', '-', '*', '/'];
             $operator = $ops[array_rand($ops)];
             $num1 = 0; 
             $num2 = 0;
             $answer = 0;
 
             switch ($operator) {
                 case '+':
                     $num1 = rand(1, 10);
                     $num2 = rand(1, 10);
                     $answer = $num1 + $num2;
                     break;
                 case '-':
                     $num1 = rand(5, 15);
                     $num2 = rand(1, $num1);
                     $answer = $num1 - $num2;
                     break;
                 case '*':
                     $num1 = rand(2, 6);
                     $num2 = rand(2, 6);
                     $answer = $num1 * $num2;
                     break;
                 case '/':
                     $num2 = rand(2, 5); 
                     $answer = rand(2, 5);
                     $num1 = $num2 * $answer;
                     break;
             }
 
             $displayOperator = $operator;
             if ($operator == '*') $displayOperator = 'x';
             if ($operator == '/') $displayOperator = ':';
             
             $captchaData = ['num1' => $num1, 'num2' => $num2, 'operator' => $displayOperator];
             Session::put('captcha_answer', $answer);
        }

        return view('register', compact('useGoogleCaptcha', 'captchaData', 'siteKey'));
    }

    public function registerPost(Request $request)
    {
        // --- CAPTCHA VALIDATION ---
        
        // 1. Determine which captcha was used based on input presence
        if ($request->has('g-recaptcha-response') && $request->input('g-recaptcha-response')) {
             // Validate Google Captcha
             $secret = config('services.recaptcha.secret') ?? env('RECAPTCHA_SECRET_KEY');
             $response = $request->input('g-recaptcha-response');
             
             try {
                $verifyResponse = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
                    'secret' => $secret,
                    'response' => $response,
                    'remoteip' => $request->ip()
                ]);
                $captcha_success = $verifyResponse->json();
             } catch (\Exception $e) {
                 $captcha_success = ['success' => false];
             }
             
             if (!isset($captcha_success['success']) || !$captcha_success['success']) {
                 if (env('APP_ENV') === 'local') {
                     // Bypass: Localhost often fails domain checks. Allow registration.
                 } else {
                     return back()->with('error', 'Verifikasi Google Captcha gagal. Silakan coba lagi.');
                 }
             }
             
        } else {
            // Validate Math Captcha (Default fallback logic)
            $userAnswer = $request->input('math_captcha');
            $realAnswer = Session::get('captcha_answer');
            
            if (is_null($userAnswer) || $userAnswer === '') {
                 return back()->with('error', 'Mohon isi jawaban Captcha.');
            }

            if ($userAnswer != $realAnswer) {
                 return back()->with('error', 'Jawaban Captcha Matematika salah.');
            }
        }
        
        $request->validate([
            'name' => 'required|string|max:255|unique:users,name',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'terms' => 'accepted',
        ]);

        // Ensure consumer registrations always use the 'peminjam' level
        $peminjamLevelId = DB::table('levels')->where('nama_level', 'peminjam')->value('id');
        if (! $peminjamLevelId) {
            $peminjamLevelId = DB::table('levels')->insertGetId(['nama_level' => 'peminjam', 'created_at' => now(), 'updated_at' => now()]);
        }

        // generate activation token (6 digit OTP)
        $token = random_int(100000, 999999);

        $userId = DB::table('users')->insertGetId([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'level_id' => $peminjamLevelId,
            'activation_code' => $token,
            'email_verified_at' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('peminjams')->insert([
            'user_id' => $userId,
            'jenis_kelamin' => $request->jenis_kelamin ?? null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Log Activity
        $this->logActivity('USER REGISTRATION', $userId, $request->name, "Account pending activation");

        $this->sendDiscordNotification('New User Registration', "User '{$request->name}' ({$request->email}) has registered and is pending activation.", 65280); // Green

        // send activation email
        try {
            Mail::to($request->email)->send(new ActivationEmail($request->name, $token));
        } catch (\Exception $e) {
            // Log the error for debugging
            \Illuminate\Support\Facades\Log::error('Mail send failed: ' . $e->getMessage());
            // Flash error to user so they know it failed (temporary for debugging)
            return back()->with('error', 'Gagal mengirim email: ' . $e->getMessage());
        }

        // redirect user to a verification notice page instead of straight to login
        return redirect()->route('verification.form')->with('email', $request->email)->with('success', 'Email aktivasi telah dikirim. Masukkan kode di bawah.');
    }

    // show a notice asking the user to check their email and offering verify/resend options
    public function showVerificationNotice(Request $request)
    {
        $email = session('email') ?? $request->query('email');

        return view('verify_notice', compact('email'));
    }

    // show form where user can enter email + code to verify (or resend)
    public function showVerifyForm()
    {
        return view('verify');
    }

    public function verifyPost(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'token' => 'required|string',
        ]);

        $user = DB::table('users')
            ->where('email', $request->email)
            ->where('activation_code', $request->token)
            ->first();

        if (! $user) {
            return back()->with('error', 'Email atau kode aktivasi tidak valid.');
        }

        DB::table('users')->where('id', $user->id)->update([
            'email_verified_at' => now(),
            'activation_code' => null,
            'updated_at' => now(),
        ]);

        return redirect()->route('login')->with('success', 'Akun berhasil diaktivasi. Silakan login.');
    }

    public function resendActivation(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $user = DB::table('users')->where('email', $request->email)->first();
        if (! $user) {
            return back()->with('error', 'Email tidak ditemukan.');
        }

        if (! is_null($user->email_verified_at)) {
            return back()->with('error', 'Akun sudah aktif. Silakan login.');
        }

        $token = random_int(100000, 999999);
        DB::table('users')->where('id', $user->id)->update(['activation_code' => $token, 'updated_at' => now()]);

        try {
            Mail::to($request->email)->send(new ActivationEmail($user->name, $token));
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Resend Mail failed: ' . $e->getMessage());
        }

        // Log Activity
        $this->logActivity('RESEND ACTIVATION', $user->id, $user->name);

        return back()->with('success', 'Kode aktivasi baru telah dikirim ke email Anda.');
    }

    public function activate($token)
    {
        $user = DB::table('users')->where('activation_code', $token)->first();
        if (! $user) {
            return redirect()->route('login')->with('error', 'Token aktivasi tidak valid atau sudah digunakan.');
        }

        DB::table('users')->where('id', $user->id)->update([
            'email_verified_at' => now(),
            'activation_code' => null,
            'updated_at' => now(),
        ]);

        // Log Activity
        $this->logActivity('ACTIVATE ACCOUNT', $user->id, $user->name);

        return redirect()->route('login')->with('success', 'Akun sudah diaktivasi. Silakan login.');
    }

    public function storeUser(Request $request)
    {
        $user_id = DB::table('users')->insertGetId([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt('default123'),
            'level_id' => $request->level,
            'created_at' => now(),
        ]);

        if ($request->level == 2) {
            DB::table('petugas')->insert([
                'user_id' => $user_id,
                'created_at' => now(),
            ]);
        }

        if ($request->level == 3) {
            DB::table('peminjam')->insert([
                'user_id' => $user_id,
                'created_at' => now(),
            ]);
        }

        // Log Activity
        $this->logActivity('ADD USER (LEGACY)', null, null, "Added user: {$request->name}");

        return redirect('/datauser')->with('success', 'User added!');
    }

    // ------------------- FORGOT PASSWORD -------------------
    public function showForgotPassword()
    {
        return view('forgot_password');
    }

    public function submitForgotPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'method' => 'required|in:email,wa'
        ]);

        $user = DB::table('users')->where('email', $request->email)->first();

        // Method: WhatsApp (Contact Admin)
        if ($request->method == 'wa') {
            // Get Admin Phone Number. Try to find a 'penjaga' or 'admin' or get from settings.
            // Priority: 1. Settings, 2. First Super Admin with Phone, 3. Hardcoded Fallback.
            
            // Try get Super Admin (level 6) or Admin (level 1) phone
            $adminPhone = DB::table('users')
                ->join('penjagas', 'users.id', '=', 'penjagas.user_id')
                ->whereIn('users.level_id', [6, 1]) // Super Admin or Admin
                ->whereNotNull('penjagas.no_hp')
                ->value('penjagas.no_hp');

            // Fallback phone number if no admin has phone set
            if (!$adminPhone) {
                $adminPhone = '6281234567890'; // Replace with actual default admin/support number
            }

            // Format phone: ensure it starts with 62, remove + or 0
            $adminPhone = preg_replace('/^0/', '62', $adminPhone);
            $adminPhone = preg_replace('/^\+/', '', $adminPhone);

            $message = "Halo Admin, saya lupa password akun saya dengan email: " . $request->email . ". Mohon bantuannya untuk mereset password.";
            $waUrl = "https://wa.me/" . $adminPhone . "?text=" . urlencode($message);

            return redirect($waUrl);
        }

        // Method: Email (Send Link)
        if ($request->method == 'email') {
            $token = Str::random(60);

            // Store token in password_resets table
            // Check if entry exists
            $exists = DB::table('password_resets')->where('email', $request->email)->exists();
            if ($exists) {
                DB::table('password_resets')->where('email', $request->email)->update([
                    'token' => Hash::make($token), // Laravel standard uses hashed token, but we can verify hashed. Let's send raw token in link.
                    'created_at' => now(),
                ]);
            } else {
                DB::table('password_resets')->insert([
                    'email' => $request->email,
                    'token' => Hash::make($token),
                    'created_at' => now(),
                ]);
            }

            // Send Email
            try {
                Mail::to($request->email)->send(new \App\Mail\ResetPasswordEmail($user->name, $token));
                return back()->with('success', 'Link reset password telah dikirim ke email Anda.');
            } catch (\Exception $e) {
                return back()->with('error', 'Gagal mengirim email. Silakan coba lagi. Error: ' . $e->getMessage());
            }
        }
    }

    public function showResetPasswordForm($token)
    {
        return view('reset_password', ['token' => $token]);
    }

    public function submitResetPasswordForm(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'password' => 'required|min:6|confirmed',
            'token' => 'required'
        ]);

        // Verify Token
        $record = DB::table('password_resets')->where('email', $request->email)->first();

        if (!$record || !Hash::check($request->token, $record->token)) {
             return back()->with('error', 'Token tidak valid atau email salah.');
        }

        // Check expiration (e.g. 60 mins)
        if (now()->diffInMinutes($record->created_at) > 60) {
            return back()->with('error', 'Link sudah kadaluarsa. Silakan minta link baru.');
        }

        // Update Password
        DB::table('users')->where('email', $request->email)->update([
            'password' => Hash::make($request->password),
            'updated_by' => null, // Self
            'updated_at' => now(),
        ]);

        // Invalidate Token
        DB::table('password_resets')->where('email', $request->email)->delete();

        return redirect('/login')->with('success', 'Password berhasil direset! Silakan login.');
    }

    // ------------------- KATEGORI (NEW) -------------------
    public function kategori()
    {
        if (! self::checkAccess('data_master') && ! self::isSuperAdmin()) {
            return redirect('/home')->with('error', 'Akses ditolak.');
        }

        if (session('id') > 0) {
            $kategori = DB::table('kategori')->whereNull('deleted_at')->orderBy('id', 'desc')->get();
            
            echo view('header');
            echo view('menu');
            echo view('kategori', compact('kategori'));
            echo view('footer');
        } else {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }
    }

    public function storeKategori(Request $request)
    {
        if (! self::checkAccess('data_master') && ! self::isSuperAdmin()) {
            return redirect('/home')->with('error', 'Akses ditolak.');
        }

        DB::table('kategori')->insert([
            'nama_kategori' => $request->nama_kategori,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->logActivity('CREATE CATEGORY', null, null, "Created category: $request->nama_kategori");

        return redirect('/datakategori')->with('success', 'Data Kategori berhasil ditambahkan');
    }

    public function updateKategori(Request $request)
    {
        if (! self::checkAccess('data_master') && ! self::isSuperAdmin()) {
            return redirect('/home')->with('error', 'Akses ditolak.');
        }

        DB::table('kategori')->where('id', $request->id)->update([
            'nama_kategori' => $request->nama_kategori,
            'updated_at' => now(),
        ]);

        $this->logActivity('UPDATE CATEGORY', null, null, "Updated category ID $request->id to $request->nama_kategori");

        return redirect('/datakategori')->with('success', 'Data Kategori berhasil diperbarui');
    }

    public function deleteKategori($id)
    {
        if (! self::checkAccess('data_master') && ! self::isSuperAdmin()) {
            return redirect('/home')->with('error', 'Akses ditolak.');
        }

        // Check availability (Active Books)
        $count = DB::table('books')
            ->where('kategori_id', $id)
            ->whereNull('deleted_at')
            ->count();

        if ($count > 0) {
            return redirect('/datakategori')->with('error', 'Tidak dapat menghapus kategori karena masih digunakan oleh buku aktif.');
        }

        // Soft Delete
        DB::table('kategori')->where('id', $id)->update([
            'deleted_at' => now(),
            'updated_at' => now()
        ]);
        
        $this->logActivity('DELETE CATEGORY', null, null, "Deleted category ID $id (Soft Delete)");

        return redirect('/datakategori')->with('success', 'Data Kategori berhasil dihapus (Dipindahkan ke Sampah)');
    }

    // ------------------- BUKU -------------------
    public function books()
    {
        if (! self::checkAccess('data_master') && session('level') != 1) {
            return redirect('/home')->with('error', 'Akses ditolak.');
        }

        if (session('id') > 0) {
            $query = DB::table('books')
                ->join('penulis', 'books.penulis_id', '=', 'penulis.id')
                ->join('penerbit', 'books.penerbit_id', '=', 'penerbit.id')
                ->leftJoin('kategori', 'books.kategori_id', '=', 'kategori.id')
                ->leftJoin('users as creator', 'books.created_by', '=', 'creator.id')
                ->leftJoin('users as editor', 'books.updated_by', '=', 'editor.id')
                ->select(
                    'books.*', 
                    'penulis.nama_penulis', 
                    'penerbit.nama_penerbit', 
                    'kategori.nama_kategori',
                    'creator.name as created_by_name',
                    'editor.name as updated_by_name'
                );

            // Show active books only, unless viewing trash? 
            // For now, let's just default to active. We will add a separate "Trash" view or param.
            $query->whereNull('books.deleted_at');

            // If Super Admin wants to see Audit info, it's in the select.

            $buku = $query->get();

            $penulis = DB::table('penulis')->get();
            $penerbit = DB::table('penerbit')->get();
            $kategori = DB::table('kategori')->whereNull('deleted_at')->get();

            echo view('header');
            echo view('menu');
            echo view('books', compact('buku', 'penulis', 'penerbit', 'kategori'));
            echo view('footer');
        } else {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }
    }

    public function tambah()
    {
        if (session('id') > 0) {
            $penulis = DB::table('penulis')->get();
            $penerbit = DB::table('penerbit')->get();
            $kategori = DB::table('kategori')->whereNull('deleted_at')->get();

            return view('form', compact('penulis', 'penerbit', 'kategori'));
        } else {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }
    }

    public function simpant(Request $request)
    {
        if (session('id') > 0) {
            if (! self::checkAccess('data_master') && ! self::isSuperAdmin()) {
                 return redirect('/home')->with('error', 'Akses ditolak.');
            }

            $fotoPath = null;
            if ($request->hasFile('foto')) {
                $fotoPath = $request->file('foto')->store('covers', 'public');
            }

            DB::table('books')->insert([
                'judul' => $request->judul,
                'penulis_id' => $request->penulis_id,
                'penerbit_id' => $request->penerbit_id,
                'tahun' => $request->tahun,
                'kategori_id' => $request->kategori_id,
                'stok' => $request->stok,
                'foto' => $fotoPath,
                'created_by' => session('id'),
                'created_at' => now(),
            ]);
            
            // Log Activity
            $this->logActivity('ADD BOOK', null, null, "Added book: {$request->judul}");

            return redirect('/databuku')->with('success', 'Buku berhasil ditambahkan!');
        } else {
                return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }
    }

    public function edit($id)
    {
        if (session('id') > 0) {
            $buku = DB::table('books')->where('id', $id)->first();
            $penulis = DB::table('penulis')->get();
            $penerbit = DB::table('penerbit')->get();
            $kategori = DB::table('kategori')->whereNull('deleted_at')->get();

            return view('form', compact('buku', 'penulis', 'penerbit', 'kategori'));
        } else {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }
    }

    public function simpane(Request $request)
    {
        if (session('id') > 0) {
            if (! self::checkAccess('data_master') && ! self::isSuperAdmin()) {
                 return redirect('/home')->with('error', 'Akses ditolak.');
            }

            $fotoPath = $request->hasFile('foto') ? $request->file('foto')->store('covers', 'public') : null;

            $updateData = [
                'judul' => $request->judul,
                'penulis_id' => $request->penulis_id,
                'penerbit_id' => $request->penerbit_id,
                'tahun' => $request->tahun,
                'kategori_id' => $request->kategori_id,
                'stok' => $request->stok,
            ];

            if ($fotoPath) {
                $updateData['foto'] = $fotoPath;
            }

            DB::table('books')->where('id', $request->id)->update($updateData);

            // Log Activity
            $this->logActivity('UPDATE BOOK', null, null, "Updated book: {$request->judul}");

            return redirect('/databuku')->with('success', 'Buku berhasil diperbarui!');
        } else {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }
    }

    public function delete($id)
    {
        if (session('id') > 0) {
            if (! self::checkAccess('data_master') && ! self::isSuperAdmin()) {
                 return redirect('/home')->with('error', 'Akses ditolak.');
            }

            // Get data for logging
            $book = DB::table('books')->where('id', $id)->first();

            // Safety Check: Check for active loans
            $isActive = DB::table('peminjaman_buku')
                ->where('book_id', $id)
                ->where('status', 'dipinjam')
                ->whereNull('deleted_at')
                ->exists();

            if ($isActive) {
                 return redirect('/databuku')->with('error', 'Gagal menghapus! Buku ini sedang dipinjam.');
            }

            // Soft delete
            DB::table('books')->where('id', $id)->update([
                'deleted_at' => now(),
                'updated_by' => session('id') // track who deleted? or add deleted_by column
            ]);

            // Log Activity
            if ($book) {
                $this->logActivity('DELETE BUKU', null, null, "Deleted book: {$book->judul}");
            }

            return redirect('/databuku')->with('success', 'Buku berhasil dihapus (Soft Delete)!');
        } else {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }
    }

    // ------------------- DATA MASUK BUKU -------------------
    public function dataMasukBuku()
    {
        if (session('id') > 0) {
            $data = DB::table('data_masuk_buku')
                ->whereNull('data_masuk_buku.deleted_at') // Filter out soft-deleted records
                ->join('books', 'data_masuk_buku.book_id', '=', 'books.id')
                ->select(
                    'data_masuk_buku.id',
                    'books.judul',
                    'data_masuk_buku.jumlah',
                    'data_masuk_buku.tanggal_masuk',
                    'data_masuk_buku.book_id'
                )
                ->get();

            $books = DB::table('books')->select('id', 'judul')->whereNull('deleted_at')->get(); // Also filter books

            echo view('header');
            echo view('menu');
            echo view('databukumasuk', compact('data', 'books'));
            echo view('footer');
        } else {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }
    }

    public function tambahDataMasuk()
    {
        if (session('id') > 0) {
            $books = DB::table('books')->whereNull('deleted_at')->get();
            $data = null;

            echo view('header');
            echo view('menu');
            echo view('form_datamasuk', compact('books', 'data'));
            echo view('footer');
        } else {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }
    }

    public function simpanDataMasuk(Request $request)
    {
        if (session('id') > 0) {
            if (! self::checkAccess('data_master') && ! self::isSuperAdmin()) {
                 return redirect('/home')->with('error', 'Akses ditolak.');
            }

            DB::beginTransaction();
            try {
                DB::table('data_masuk_buku')->insert([
                    'book_id' => $request->book_id,
                    'jumlah' => $request->jumlah,
                    'tanggal_masuk' => $request->tanggal_masuk,
                    'created_by' => session('id'),
                    'created_at' => now(),
                ]);

                DB::table('books')->where('id', $request->book_id)->increment('stok', $request->jumlah);

                // Log Activity
                $this->logActivity('ADD BUKU MASUK', null, null, "Added stock for book ID: {$request->book_id} (+{$request->jumlah})");

                DB::commit();
                return redirect('/datamasuk')->with('success', 'Data buku masuk ditambahkan!');

            } catch (\Exception $e) {
                DB::rollBack();
                return back()->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage());
            }
        } else {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }
    }

    public function editDataMasuk($id)
    {
        if (session('id') > 0) {
            $data = DB::table('data_masuk_buku')->where('id', $id)->first();
            $books = DB::table('books')->whereNull('deleted_at')->get();

            echo view('header');
            echo view('menu');
            echo view('form_datamasuk', compact('data', 'books'));
            echo view('footer');
        } else {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }
    }

    public function updateDataMasuk(Request $request, $id = null)
    {
        $id = $request->id ?? $id;
        if (session('id') > 0) {
            if (! self::checkAccess('data_master') && ! self::isSuperAdmin()) {
                 return redirect('/home')->with('error', 'Akses ditolak.');
            }

            DB::beginTransaction();
            try {
                $oldEntry = DB::table('data_masuk_buku')->where('id', $id)->lockForUpdate()->first();
                
                // 1. Revert Old Stock (Decrement old amount from old book)
                if ($oldEntry) {
                    DB::table('books')->where('id', $oldEntry->book_id)->decrement('stok', $oldEntry->jumlah);
                }

                // 2. Apply New Stock (Increment new amount to new book)
                DB::table('books')->where('id', $request->book_id)->increment('stok', $request->jumlah);

                DB::table('data_masuk_buku')->where('id', $id)->update([
                    'book_id' => $request->book_id,
                    'jumlah' => $request->jumlah,
                    'tanggal_masuk' => $request->tanggal_masuk,
                    'updated_at' => now(),
                ]);

                // Log Activity
                $this->logActivity('UPDATE BUKU MASUK', null, null, "Updated Data Masuk ID: $id (Stock Adjusted)");

                DB::commit();
                return redirect('/datamasuk')->with('success', 'Data buku masuk diperbarui!');

            } catch (\Exception $e) {
                DB::rollBack();
                return back()->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage());
            }
        } else {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }
    }


    public function hapusDataMasuk($id)
    {
        if (session('id') > 0) {
            if (! self::checkAccess('data_master') && ! self::isSuperAdmin()) {
                 return redirect('/home')->with('error', 'Akses ditolak.');
            }

            DB::beginTransaction();
            try {
                // Get details for logging
                $bm = DB::table('data_masuk_buku')
                     ->join('books', 'data_masuk_buku.book_id', '=', 'books.id')
                     ->where('data_masuk_buku.id', $id)
                     ->select('books.judul', 'data_masuk_buku.jumlah', 'data_masuk_buku.book_id') // Ensure book_id is selected
                     ->first();

                // Soft delete
                DB::table('data_masuk_buku')->where('id', $id)->update([
                    'deleted_at' => now(),
                    'updated_at' => now()
                ]);

                // Fix: Revert Stock
                if ($bm) {
                     DB::table('books')->where('id', $bm->book_id)->decrement('stok', $bm->jumlah);
                }

                // Log Activity
                if ($bm) {
                    $this->logActivity('DELETE BUKU MASUK', null, null, "Deleted entry: {$bm->judul} (Qty: {$bm->jumlah}) - Stock Reverted");
                }

                DB::commit();
                return redirect('/datamasuk')->with('success', 'Data berhasil dipindahkan ke Trash Bin!');

            } catch (\Exception $e) {
                DB::rollBack();
                return back()->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage());
            }
        } else {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }
    }

    // ------------------- PEMINJAMAN -------------------
    public function peminjaman()
    {
        if (session('id') > 0) {
            $data = DB::table('peminjaman_buku')
                ->whereNull('peminjaman_buku.deleted_at') // Filter out soft-deleted records
                ->join('books', 'peminjaman_buku.book_id', '=', 'books.id')
                ->leftJoin('kategori', 'books.kategori_id', '=', 'kategori.id')
                ->join('users', 'peminjaman_buku.user_id', '=', 'users.id')
                ->select(
                    'peminjaman_buku.id',
                    'books.judul',
                    'users.name',
                    'peminjaman_buku.tanggal_pinjam',
                    'peminjaman_buku.tanggal_kembali',
                    'peminjaman_buku.status',
                    'peminjaman_buku.denda',
                    'peminjaman_buku.book_id',
                    'peminjaman_buku.user_id'
                )
                ->get();

            $books = DB::table('books')->select('id', 'judul', 'stok')->whereNull('deleted_at')->get();
            $users = DB::table('users')->select('id', 'name')->whereNull('deleted_at')->get();
            $holidays = DB::table('holidays')->select('date')->get();

            echo view('header');
            echo view('menu');
            echo view('datapeminjamanbuku', compact('data', 'books', 'users', 'holidays'));
            echo view('footer');
        } else {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }
    }

    public function tambahPeminjaman()
    {
        if (session('id') > 0) {
            $books = DB::table('books')->whereNull('deleted_at')->get();
            $users = DB::table('users')->whereNull('deleted_at')->get();
            $data = null;

            echo view('header');
            echo view('menu');
            echo view('form_peminjaman', compact('books', 'users', 'data'));
            echo view('footer');
        } else {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }
    }

    public function simpanPeminjaman(Request $request)
    {
        if (session('id') > 0) {
            if (! self::checkAccess('data_master') && ! self::isSuperAdmin()) {
                 return redirect('/home')->with('error', 'Akses ditolak.');
            }

            DB::beginTransaction();
            try {
                // Lock User to ensure limit checks are atomic
                DB::table('users')->where('id', $request->user_id)->lockForUpdate()->first();

                // Normalize status early
                $rawStatus = $request->status ?? 'dipinjam';
                $statusMap = [
                    'dipinjam' => 'dipinjam', 'dipinjam' => 'dipinjam', 'Dipinjam' => 'dipinjam',
                    'kembali' => 'dikembalikan', 'Kembali' => 'dikembalikan',
                    'dikembalikan' => 'dikembalikan', 'Dikembalikan' => 'dikembalikan',
                    'menunggu_persetujuan' => 'menunggu_persetujuan', 'pending' => 'menunggu_persetujuan',
                    'ditolak' => 'ditolak',
                ];
                $status = $statusMap[$rawStatus] ?? 'dipinjam';

                // Check Stock Availability ONLY if borrowing now (Dipinjam or Menunggu Persetujuan)
                if ($status == 'dipinjam' || $status == 'menunggu_persetujuan') {
                    // Validation: Prevent Duplicates
                    $isDuplicate = DB::table('peminjaman_buku')
                        ->where('user_id', $request->user_id)
                        ->where('book_id', $request->book_id)
                        ->whereIn('status', ['dipinjam', 'menunggu_persetujuan'])
                        ->whereNull('deleted_at')
                        ->exists();
                    
                    if ($isDuplicate) {
                         DB::rollBack();
                         return back()->with('error', 'User ini sedang meminjam buku yang sama.');
                    }

                    // Validation: Max 3 Books
                    $activeLoans = DB::table('peminjaman_buku')
                        ->where('user_id', $request->user_id)
                        ->whereIn('status', ['dipinjam', 'menunggu_persetujuan'])
                        ->whereNull('deleted_at')
                        ->count();

                    if ($activeLoans >= 3) {
                         DB::rollBack();
                         return back()->with('error', 'User ini sudah mencapai batas peminjaman 3 buku.');
                    }

                    // Validation: Block if User has OVERDUE books
                    $sevenDaysAgo = now()->subDays(7)->format('Y-m-d');
                    // Check if user has ANY overdue book
                    $hasOverdue = DB::selectOne("
                        SELECT EXISTS(
                            SELECT 1 FROM peminjaman_buku 
                            WHERE user_id = ? 
                            AND status = 'dipinjam' 
                            AND deleted_at IS NULL
                            AND tanggal_pinjam < ?
                        ) as is_overdue
                    ", [$request->user_id, $sevenDaysAgo])->is_overdue;

                    if ($hasOverdue) {
                        DB::rollBack();
                        return back()->with('error', 'User ini memiliki buku yang terlambat dikembalikan. Tidak dapat menambah peminjaman baru.');
                    }

                    $book = DB::table('books')->where('id', $request->book_id)->lockForUpdate()->first();
                     if (!$book || $book->stok < 1) {
                        DB::rollBack();
                        return back()->with('error', 'Stok buku habis (Sisa: ' . ($book ? $book->stok : '0') . ').');
                    }
                }

                DB::table('peminjaman_buku')->insert([
                    'book_id' => $request->book_id,
                    'user_id' => $request->user_id,
                    'tanggal_pinjam' => $request->tanggal_pinjam ? $request->tanggal_pinjam : now()->format('Y-m-d'),
                    'tanggal_kembali' => ($status == 'dipinjam' || $status == 'menunggu_persetujuan') ? null : (($status == 'dikembalikan' && empty($request->tanggal_kembali)) ? now() : $request->tanggal_kembali),
                    'status' => $status,
                    'created_by' => session('id'),
                    'created_at' => now(),
                ]);

                // Decrement Stock
                if ($status == 'dipinjam' || $status == 'menunggu_persetujuan') {
                    DB::table('books')->where('id', $request->book_id)->decrement('stok', 1);
                }

                $this->logActivity('ADD PEMINJAMAN', null, null, "Added loan for User ID: {$request->user_id}, Book ID: {$request->book_id} (Status: $status)");

                DB::commit();
                return redirect('/peminjaman')->with('success', 'Peminjaman ditambahkan!');

            } catch (\Exception $e) {
                DB::rollBack();
                return back()->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage());
            }

        } else {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }
    }

    public function editPeminjaman($id)
    {
        if (session('id') > 0) {
            $data = DB::table('peminjaman_buku')->where('id', $id)->first();
            $books = DB::table('books')->whereNull('deleted_at')->get();
            $users = DB::table('users')->whereNull('deleted_at')->get();

            echo view('header');
            echo view('menu');
            echo view('form_peminjaman', compact('data', 'books', 'users'));
            echo view('footer');
        } else {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }
    }

    public function updatePeminjaman(Request $request)
    {
        if (session('id') > 0) {
            if (! self::checkAccess('data_master') && ! self::isSuperAdmin()) {
                 return redirect('/home')->with('error', 'Akses ditolak.');
            }

            DB::beginTransaction();
            try {
                // Lock User First to avoid Deadlocks or Race conditions on limits
                DB::table('users')->where('id', $request->user_id)->lockForUpdate()->first();

                $oldLoan = DB::table('peminjaman_buku')->where('id', $request->id)->lockForUpdate()->first();
                if (!$oldLoan) {
                    DB::rollBack();
                    return back()->with('error', 'Data peminjaman tidak ditemukan.');
                }

                // Establish Target Book ID (Use Request or Fallback to Old)
                $targetBookId = $request->book_id ?? $oldLoan->book_id;

                $rawStatus = $request->status ?? 'dipinjam';
                $statusMap = [
                    'dipinjam' => 'dipinjam', 'Dipinjam' => 'dipinjam',
                    'kembali' => 'dikembalikan', 'Kembali' => 'dikembalikan',
                    'dikembalikan' => 'dikembalikan', 'Dikembalikan' => 'dikembalikan',
                    'menunggu_persetujuan' => 'menunggu_persetujuan', 'pending' => 'menunggu_persetujuan',
                    'ditolak' => 'ditolak',
                ];
                $newStatus = $statusMap[$rawStatus] ?? 'dipinjam';
                
                $tanggal_kembali = $request->tanggal_kembali;
                if ($newStatus == 'dipinjam' || $newStatus == 'menunggu_persetujuan') {
                    $tanggal_kembali = null;
                } elseif ($newStatus == 'dikembalikan' && empty($tanggal_kembali)) {
                    $tanggal_kembali = now();
                }

                // =========================================================
                // LOGIC: Revert Old Effect -> Validate New -> Apply New Effect
                // =========================================================
                
                // 1. Revert Old Effect on OLD Book (WRITE OPERATION 1)
                if ($oldLoan->status == 'dipinjam' || $oldLoan->status == 'menunggu_persetujuan') {
                    DB::table('books')->where('id', $oldLoan->book_id)->increment('stok', 1);
                }

                // 2. Validation (Must ROLLBACK if fails, because of Step 1)
                if ($newStatus == 'dipinjam' || $newStatus == 'menunggu_persetujuan') {
                    // Check Limits (Exclude Current Loan)
                     $activeLoans = DB::table('peminjaman_buku')
                        ->where('user_id', $request->user_id)
                        ->whereIn('status', ['dipinjam', 'menunggu_persetujuan'])
                        ->whereNull('deleted_at')
                        ->where('id', '!=', $request->id) // Exclude self
                        ->count();

                    if ($activeLoans >= 3) {
                         DB::rollBack();
                         return back()->with('error', "User ini sudah mencapai batas 3 peminjaman. Update dibatalkan.");
                    }

                    // Check Duplicates (Exclude Self)
                     $isDuplicate = DB::table('peminjaman_buku')
                        ->where('user_id', $request->user_id)
                        ->where('book_id', $targetBookId)
                        ->whereIn('status', ['dipinjam', 'menunggu_persetujuan'])
                        ->whereNull('deleted_at')
                        ->where('id', '!=', $request->id)
                        ->exists();
                    
                     if ($isDuplicate) {
                         DB::rollBack();
                         return back()->with('error', "User ini sedang meminjam buku yang sama. Update dibatalkan.");
                    }
                    
                    // Check Stock for NEW Book (using $targetBookId)
                    $bookTarget = DB::table('books')->where('id', $targetBookId)->lockForUpdate()->first();
                    
                    if (!$bookTarget || $bookTarget->stok < 1) {
                         DB::rollBack();
                         return back()->with('error', 'Stok buku tidak cukup untuk update ini (Sisa: ' . ($bookTarget ? $bookTarget->stok : '0') . ').');
                    }

                    // Strict Overdue Check during Update
                    $sevenDaysAgo = now()->subDays(7)->format('Y-m-d');
                    $hasOverdue = DB::selectOne("
                        SELECT EXISTS(
                            SELECT 1 FROM peminjaman_buku 
                            WHERE user_id = ? 
                            AND status = 'dipinjam' 
                            AND deleted_at IS NULL
                            AND id != ?
                            AND tanggal_pinjam < ?
                        ) as is_overdue
                    ", [$request->user_id, $request->id, $sevenDaysAgo])->is_overdue;

                    if ($hasOverdue) {
                        DB::rollBack();
                        return back()->with('error', 'User ini memiliki buku yang terlambat. Tidak dapat diubah statusnya menjadi Dipinjam.');
                    }
                    
                    // 3. Apply New Effect on NEW Book (WRITE OPERATION 2)
                    DB::table('books')->where('id', $targetBookId)->decrement('stok', 1);

                } 
                
                if ($newStatus == 'dikembalikan') {
                    // Update fine logic using helper
                    $denda = $this->calculateFineAmount($request->tanggal_pinjam, $tanggal_kembali);
                }
                
                $updateData = [
                    'user_id' => $request->user_id,
                    'book_id' => $targetBookId,
                    'tanggal_pinjam' => $request->tanggal_pinjam,
                    'tanggal_kembali' => $tanggal_kembali,
                    'status' => $newStatus,
                    'updated_at' => now(),
                ];
                
                if(isset($denda)) {
                    $updateData['denda'] = $denda;
                }

                DB::table('peminjaman_buku')->where('id', $request->id)->update($updateData);

                // Log Activity
                $this->logActivity('UPDATE PEMINJAMAN', null, null, "Updated loan ID {$request->id} (Status: $newStatus)");

                // Send Discord Notification
                $initiator = session('name');
                $bookTitle = DB::table('books')->where('id', $targetBookId)->value('judul') ?? 'Unknown Book';
                $borrowerName = DB::table('users')->where('id', $request->user_id)->value('name') ?? 'Unknown User';
                
                $msg = "**Buku:** {$bookTitle}\n**Peminjam:** {$borrowerName}\n**Status Baru:** " . strtoupper($newStatus) . "\n**Diupdate Oleh:** {$initiator}";
                $this->sendDiscordNotification("📢 Update Peminjaman", $msg, 16776960); // Yellow/Gold

                DB::commit();
                
                return redirect('/peminjaman')->with('success', 'Data peminjaman berhasil diperbarui.');

            } catch (\Exception $e) {
                DB::rollBack();
                return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
            }
        } else {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }
    }

    public function hapusPeminjaman($id)
    {
        if (session('id') > 0) {
            if (! self::checkAccess('data_master') && ! self::isSuperAdmin()) {
                 return redirect('/home')->with('error', 'Akses ditolak.');
            }

            DB::beginTransaction();
            try {
                // Get details and Lock
                $loan = DB::table('peminjaman_buku')
                    ->join('books', 'peminjaman_buku.book_id', '=', 'books.id')
                    ->join('users', 'peminjaman_buku.user_id', '=', 'users.id')
                    ->where('peminjaman_buku.id', $id)
                    ->select('peminjaman_buku.*', 'books.judul', 'users.name')
                    ->lockForUpdate()
                    ->first();

                if (!$loan) {
                    DB::rollBack();
                    return back()->with('error', 'Data tidak ditemukan.');
                }

                if ($loan->status == 'dipinjam' || $loan->status == 'menunggu_persetujuan') {
                    DB::table('books')->where('id', $loan->book_id)->increment('stok', 1);
                }

                DB::table('peminjaman_buku')->where('id', $id)->update([
                    'deleted_at' => now(), 
                    'updated_at' => now()
                ]);
                
                $this->logActivity('DELETE PEMINJAMAN', null, null, "Deleted loan: {$loan->judul} by {$loan->name} (Stock Restored: " . (($loan->status == 'dipinjam' || $loan->status == 'menunggu_persetujuan') ? 'Yes' : 'No') . ")");
        
                // Send Discord Notification
                $initiator = session('name');
                $msg = "**Buku:** {$loan->judul}\n**Peminjam:** {$loan->name}\n**Aksi:** Dihapus\n**Oleh:** {$initiator}";
                $this->sendDiscordNotification("🗑️ Hapus Peminjaman", $msg, 15548997); // Red

                DB::commit();
                return redirect('/peminjaman')->with('success', 'Data berhasil dipindahkan ke Trash Bin!');
                
            } catch (\Exception $e) {
                DB::rollBack();
                return back()->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage());
            }
        } else {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }
    }

    public function kembalikanPeminjaman($id)
    {
        if (session('id') > 0) {
            if (! self::checkAccess('data_master') && ! self::isSuperAdmin()) {
                 return redirect('/home')->with('error', 'Akses ditolak.');
            }

            DB::beginTransaction();
            try {
                $loan = DB::table('peminjaman_buku')
                    ->where('id', $id)
                    ->whereNull('deleted_at')
                    ->lockForUpdate()
                    ->first();
                
                if ($loan && $loan->status == 'dipinjam') {
                    // Calculate Fine using Helper (Centralized Logic with Holidays)
                    $now = now();
                    $denda = $this->calculateFineAmount($loan->tanggal_pinjam, $now);

                    DB::table('peminjaman_buku')->where('id', $id)->update([
                        'tanggal_kembali' => $now,
                        'status' => 'dikembalikan',
                        'denda' => $denda,
                    ]);
                    
                    DB::table('books')->where('id', $loan->book_id)->increment('stok', 1);

                    $msg = 'Buku dikembalikan!';
                    if ($denda > 0) {
                        $msg .= ' Denda keterlambatan: Rp ' . number_format($denda, 0, ',', '.');
                    }

                    $this->logActivity('RETURN BOOK (ADMIN)', null, null, "Marked returned: Loan ID $id (Denda: $denda)");

                    $this->logActivity('RETURN BOOK (ADMIN)', null, null, "Marked returned: Loan ID $id (Denda: $denda)");

                    // Send Discord Notification
                    $initiator = session('name');
                    $bookTitle = DB::table('books')->where('id', $loan->book_id)->value('judul') ?? 'Unknown Book';
                    $borrowerName = DB::table('users')->where('id', $loan->user_id)->value('name') ?? 'Unknown User';
                    
                    $msg = "**Buku:** {$bookTitle}\n**Peminjam:** {$borrowerName}\n**Aksi:** Dikembalikan (Admin)\n**Oleh:** {$initiator}";
                    $this->sendDiscordNotification("✅ Buku Dikembalikan", $msg, 5763719); // Green

                    DB::commit();
                    return redirect('/peminjaman')->with('success', $msg);
                }
                
                DB::rollBack();
                return redirect('/peminjaman')->with('error', 'Buku sudah dikembalikan, dibatalkan, atau data tidak valid.');

            } catch (\Exception $e) {
                DB::rollBack();
                return redirect('/peminjaman')->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage());
            }
        } else {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }
    }

    // ------------------- DATA USER -------------------
    public function dataUser()
    {
        if (session('id') > 0) {
            $users = DB::table('users')
                ->leftJoin('levels', 'users.level_id', '=', 'levels.id')
                ->leftJoin('peminjams', 'users.id', '=', 'peminjams.user_id')
                ->select('users.*', 'levels.nama_level', 'peminjams.jenis_kelamin')
                ->whereNull('users.deleted_at')
                ->orderBy('users.id', 'desc')
                ->get();

            $levels = DB::table('levels')->get();

            echo view('header');
            echo view('menu');
            echo view('datauser', compact('users', 'levels'));
            echo view('footer');
        } else {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }
    }

    public function resetPassword($id)
    {
        DB::table('users')->where('id', $id)->update([
            'password' => Hash::make('12345678'),
            'updated_by' => session('id'),
            'updated_at' => now(),
        ]);

        // Log Activity
        $this->logActivity('RESET PASSWORD', null, null, "Reset password for User ID: $id");

        return redirect('/datauser')->with('success', 'Password berhasil direset!');
    }

    public function deleteUser($id)
    {
        // STRICT: Only Super Admin can delete users
        if (! self::isSuperAdmin()) {
             return redirect('/datauser')->with('error', 'Hanya Super Admin yang dapat menghapus user!');
        }

        if (session('id') > 0) {
            // Prevent deleting self
            if ($id == session('id')) {
                 return redirect('/datauser')->with('error', 'Anda tidak dapat menghapus akun sendiri.');
            }

            // Security/Integrity Check: Check for active loans
            $activeLoans = DB::table('peminjaman_buku')
                ->where('user_id', $id)
                ->where('status', 'dipinjam')
                ->whereNull('deleted_at')
                ->exists();

            if ($activeLoans) {
                return redirect('/datauser')->with('error', 'Gagal menghapus! User ini masih meminjam buku. Harap kembalikan buku terlebih dahulu.');
            }

            DB::table('users')->where('id', $id)->update([
                 'deleted_at' => now(),
                 'updated_by' => session('id')
            ]);

            // Log Activity
            $this->logActivity('DELETE USER (SOFT DELETE)', null, null, "Soft deleted user ID: $id");

            $this->sendDiscordNotification('User Deleted', "User ID $id has been soft deleted by " . session('name'), 16711680); // Red

            return redirect('/datauser')->with('success', 'User berhasil dihapus (Soft Delete)!');
        } else {
             return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }
    }



    public function editUser($id)
    {
        if (! session('id')) {
            return view('404');
        }

        $user = DB::table('users')->where('id', $id)->first();

        if (! $user) {
            return abort(404);
        }

        return view('form_datauser', compact('user'));
    }

    public function storeUsers(Request $request)
    {
        // Determine 'tamu' level id (create if missing)
        $tamuLevelId = DB::table('levels')->where('nama_level', 'tamu')->value('id');
        if (! $tamuLevelId) {
            $tamuLevelId = DB::table('levels')->insertGetId(['nama_level' => 'tamu', 'created_at' => now(), 'updated_at' => now()]);
        }

        // Allow Admin or Super Admin to set level
        $isSuperAdmin = self::isSuperAdmin();
        
        // RESTRICT: Only Super Admin can add users
        if (! $isSuperAdmin) {
            return redirect('/datauser')->with('error', 'Hanya Super Admin yang dapat menambahkan user!');
        }

        $isAdmin = self::isAdmin();
        
        $levelToAssign = ($isSuperAdmin || $isAdmin) && $request->filled('level_id') ? $request->level_id : $tamuLevelId;

        $newUserId = DB::table('users')->insertGetId([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password ?? 'default123'),
            'level_id' => $levelToAssign,
            'created_by' => session('id'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $levelName = DB::table('levels')->where('id', $levelToAssign)->value('nama_level');

        if ($levelName == 'penjaga') {
            DB::table('penjagas')->insert([
                'user_id' => $newUserId,
                'jabatan_id' => 1,
                'no_hp' => '-',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

        } elseif ($levelName == 'peminjam') {
            DB::table('peminjams')->insert([
                'user_id' => $newUserId,
                'jenis_kelamin' => $request->jenis_kelamin ?? '-',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }



        // Log Activity
        $this->logActivity('ADD USER', null, null, "Added new user: {$request->name}");

        $this->sendDiscordNotification('User Added', "New user '{$request->name}' ({$request->email}) added by " . session('name'), 65280); // Green

        return redirect('/datauser')->with('success', 'User berhasil ditambahkan!');
    }



    public function updateUser(Request $request, $id = null)
    {
        // Fallback if ID is not in route but in request
        $id = $id ?? $request->id;

        return DB::transaction(function () use ($request, $id) {

            // Allow Admin or Super Admin to modify level_id
            $isSuperAdmin = self::isSuperAdmin();
            $isAdmin = self::isAdmin();

            $userData = [
                'name' => $request->name,
                'email' => $request->email,
                'updated_by' => session('id'),
                'updated_at' => now(),
            ];

            // Fetch target user to check if they are Super Admin
            $targetUser = DB::table('users')->where('id', $id)->first();
            $targetLevelId = $targetUser ? $targetUser->level_id : null;
            $superAdminId = self::getSuperAdminLevelId();
            
            // PROTECT SUPER ADMIN from being edited by normal Admin
            if ($targetLevelId == $superAdminId && ! $isSuperAdmin) {
                // If it's a normal Admin trying to edit a Super Admin -> DENY
                 return redirect('/datauser')->with('error', 'Admin tidak dapat mengedit Super Admin!');
            }

            if (($isSuperAdmin || $isAdmin) && $request->filled('level_id')) {
                // Allow level change
                
                // Extra check: A normal Admin should not be able to PROMOTE someone to Super Admin
                if (! $isSuperAdmin && $request->level_id == $superAdminId) {
                     return redirect('/datauser')->with('error', 'Admin tidak dapat mengangkat Super Admin!');
                }

                $userData['level_id'] = $request->level_id;
            }

            if ($request->filled('password')) {
                $userData['password'] = Hash::make($request->password);
            }

            DB::table('users')->where('id', $id)->update($userData);

            $levelRaw = DB::table('levels')->where('id', $request->level_id)->value('nama_level');
            $levelName = strtolower(trim($levelRaw)); // Biar aman (jadi huruf kecil semua)

            if ($levelName == 'penjaga') {
                $exist = DB::table('penjagas')->where('user_id', $id)->first();

                if (! $exist) {
                    $jabatan = DB::table('jabatans')->first();
                    $jabatanId = $jabatan ? $jabatan->id : 1;

                    DB::table('penjagas')->insert([
                        'user_id' => $id,
                        'jabatan_id' => $jabatanId,
                        'no_hp' => '-',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                DB::table('peminjams')->where('user_id', $id)->delete();

            } elseif ($levelName == 'peminjam') {
                $exist = DB::table('peminjams')->where('user_id', $id)->first();

                if (! $exist) {
                    DB::table('peminjams')->insert([
                        'user_id' => $id,
                        'jenis_kelamin' => '-',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                DB::table('penjagas')->where('user_id', $id)->delete();
                
                // Ensure peminjams record exists or update it
                DB::table('peminjams')->updateOrInsert(
                    ['user_id' => $id],
                    [
                        'jenis_kelamin' => $request->jenis_kelamin ?? '-',
                        'updated_at' => now()
                    ]
                );

            } else {
                DB::table('penjagas')->where('user_id', $id)->delete();
                // Ensure peminjams record exists or update it (for Admin/Super Admin gender display)
                if ($request->filled('jenis_kelamin')) {
                    DB::table('peminjams')->updateOrInsert(
                        ['user_id' => $id],
                        ['jenis_kelamin' => $request->jenis_kelamin, 'updated_at' => now()]
                    );
                }
            }


            
            // Log Activity
            $this->logActivity('UPDATE USER', null, null, "Updated user: {$request->name} (ID: $id)");

            return redirect('/datauser')->with('success', 'Data User berhasil diperbarui dan disinkronkan!');
        });
    }

    public function destroy($id)
    {
        DB::beginTransaction();
        try {
            // Restore stock for ANY active loans by this user before deleting
            $activeLoans = DB::table('peminjaman_buku')
                ->where('user_id', $id)
                ->where('status', 'dipinjam')
                ->get();
            
            foreach ($activeLoans as $loan) {
                DB::table('books')->where('id', $loan->book_id)->increment('stok', 1);
            }

            DB::table('penjagas')->where('user_id', $id)->delete();
            DB::table('peminjams')->where('user_id', $id)->delete();
            DB::table('peminjaman_buku')->where('user_id', $id)->delete();
            
            DB::table('users')->where('id', $id)->delete();
            
            $this->logActivity('DELETE USER (PERMANENT)', null, null, "Permanently deleted user ID: $id (Stock restored for " . count($activeLoans) . " loans)");
            
            DB::commit();
            return redirect('/datauser')->with('success', 'User berhasil dihapus selamanya!');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect('/datauser')->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage());
        }
    }

    // ================= KOLEKSI & RIWAYAT (UNTUK ANGGOTA) ==================
    public function koleksiBuku(Request $request)
    {
        if (! session('id')) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }
        
        if (! self::checkAccess('koleksi') && session('level') != 1) {
             return redirect('/home')->with('error', 'Akses ditolak.');
        }

        $kategoriList = DB::table('kategori')->orderBy('nama_kategori')->get();

        $query = DB::table('books')
            ->join('penulis', 'books.penulis_id', '=', 'penulis.id')
            ->leftJoin('kategori', 'books.kategori_id', '=', 'kategori.id')
            ->join('penerbit', 'books.penerbit_id', '=', 'penerbit.id')
            ->select(
                'books.*',
                'penulis.nama_penulis',
                'penerbit.nama_penerbit',
                'kategori.nama_kategori'
            )
            ->whereNull('books.deleted_at')
            ->orderBy('books.id', 'desc');

        // Filter: Category
        if ($request->has('kategori_id') && $request->kategori_id != '') {
            $query->where('books.kategori_id', $request->kategori_id);
        }

        // Filter: Search (Smart Search)
        if ($request->has('q') && $request->q != '') {
            $search = $request->q;
            $query->where(function($q) use ($search) {
                $q->where('books.judul', 'like', "%{$search}%")
                  ->orWhere('penulis.nama_penulis', 'like', "%{$search}%");
            });
        }

        $buku = $query->get();

        // Get Active Loans for UI Logic
        $activeLoansMap = DB::table('peminjaman_buku')
            ->where('user_id', session('id'))
            ->whereIn('status', ['dipinjam', 'menunggu_persetujuan'])
            ->whereNull('deleted_at')
            ->pluck('status', 'book_id')
            ->toArray();
            
        $activeLoanCount = count($activeLoansMap);

        // Get Bookmarks
        $bookmarks = DB::table('koleksi_pribadi')
            ->where('user_id', session('id'))
            ->pluck('book_id')
            ->toArray();

        echo view('header');
        echo view('menu');
        echo view('koleksibuku', compact('kategoriList', 'buku', 'activeLoansMap', 'activeLoanCount', 'bookmarks'));
        echo view('footer');
    }

    public function apiSearchBooks(Request $request)
    {
        $search = $request->q;
        if(empty($search)) return response()->json([]);

        $books = DB::table('books')
            ->join('penulis', 'books.penulis_id', '=', 'penulis.id')
            ->select('books.judul', 'books.foto', 'penulis.nama_penulis')
            ->whereNull('books.deleted_at')
            ->where(function($q) use ($search) {
                $q->where('books.judul', 'like', "%{$search}%")
                  ->orWhere('penulis.nama_penulis', 'like', "%{$search}%");
            })
            ->limit(5)
            ->get();
            
        return response()->json($books);
    }

    public function toggleBookmark($id)
    {
        $userId = session('id');
        if(!$userId) return response()->json(['status' => 'error', 'message' => 'Unauthorized'], 401);

        $exists = DB::table('koleksi_pribadi')
            ->where('user_id', $userId)
            ->where('book_id', $id)
            ->exists();

        if ($exists) {
            DB::table('koleksi_pribadi')
                ->where('user_id', $userId)
                ->where('book_id', $id)
                ->delete();
            return response()->json(['status' => 'removed']);
        } else {
            DB::table('koleksi_pribadi')->insert([
                'user_id' => $userId,
                'book_id' => $id,
                'created_at' => now(),
                'updated_at' => now()
            ]);
            return response()->json(['status' => 'added']);
        }
    }

    public function koleksiPribadi()
    {
        if (! session('id')) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $buku = DB::table('koleksi_pribadi')
            ->join('books', 'koleksi_pribadi.book_id', '=', 'books.id')
            ->join('penulis', 'books.penulis_id', '=', 'penulis.id')
            ->leftJoin('kategori', 'books.kategori_id', '=', 'kategori.id')
            ->select(
                'books.*',
                'penulis.nama_penulis',
                'kategori.nama_kategori',
                'koleksi_pribadi.created_at as saved_at'
            )
            ->where('koleksi_pribadi.user_id', session('id'))
            ->whereNull('books.deleted_at')
            ->orderBy('koleksi_pribadi.id', 'desc')
            ->get();
            
        // Reuse logic for buttons
        $activeLoansMap = DB::table('peminjaman_buku')
            ->where('user_id', session('id'))
            ->whereIn('status', ['dipinjam', 'menunggu_persetujuan'])
            ->whereNull('deleted_at')
            ->pluck('status', 'book_id')
            ->toArray();
            
        $activeLoanCount = count($activeLoansMap);

        echo view('header');
        echo view('menu');
        echo view('koleksipribadi', compact('buku', 'activeLoansMap', 'activeLoanCount'));
        echo view('footer');
    }

    public function riwayatPeminjaman()
    {
        if (! session('id')) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $riwayat = DB::table('peminjaman_buku')
            ->join('books', 'peminjaman_buku.book_id', '=', 'books.id')
            ->select(
                'peminjaman_buku.id',
                'books.judul',
                'peminjaman_buku.tanggal_pinjam',
                'peminjaman_buku.tanggal_kembali',
                'peminjaman_buku.status',
                'peminjaman_buku.perpanjangan',
                'peminjaman_buku.denda'
            )
            ->where('peminjaman_buku.user_id', session('id'))
            ->whereNull('peminjaman_buku.deleted_at')
            ->orderBy('peminjaman_buku.id', 'desc')
            ->get();
            
        $holidays = DB::table('holidays')->select('date')->get();

        echo view('header');
        echo view('menu');
        echo view('riwayatpeminjaman', compact('riwayat', 'holidays'));
        echo view('footer');
    }

    public function pinjamBuku($id)
    {
        if (! session('id')) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        if (! self::checkAccess('koleksi')) {
             return redirect('/home')->with('error', 'Akses ditolak.');
        }

        DB::beginTransaction();
        try {
            // Lock User to prevent "Max 3 Loans" bypass via concurrent requests
            DB::table('users')->where('id', session('id'))->lockForUpdate()->first();

            $buku = DB::table('books')->where('id', $id)->lockForUpdate()->first();

            if ($buku && $buku->stok > 0) {
                // 1. Validation: Max 3 Books
                $activeLoans = DB::table('peminjaman_buku')
                    ->where('user_id', session('id'))
                    ->whereIn('status', ['dipinjam', 'menunggu_persetujuan'])
                    ->whereNull('deleted_at')
                    ->count();
                
                if ($activeLoans >= 3) {
                     DB::rollBack();
                     return redirect('/koleksi')->with('error', 'Batas peminjaman buku adalah 3 buku.');
                }

                // 2. Validation: Block if User has OVERDUE books
                $sevenDaysAgo = now()->subDays(7)->format('Y-m-d');
                $overdueParams = [session('id'), $sevenDaysAgo];
                $hasOverdue = DB::selectOne("
                    SELECT EXISTS(
                        SELECT 1 FROM peminjaman_buku 
                        WHERE user_id = ? 
                        AND status = 'dipinjam' 
                        AND deleted_at IS NULL
                        AND tanggal_pinjam < ?
                    ) as is_overdue
                ", $overdueParams)->is_overdue;

                if ($hasOverdue) {
                    DB::rollBack();
                    return redirect('/koleksi')->with('error', 'Anda memiliki buku yang terlambat dikembalikan. Harap kembalikan terlebih dahulu.');
                }

                // 3. Validation: Prevent Duplicate Borrowing
                $isDuplicate = DB::table('peminjaman_buku')
                    ->where('user_id', session('id'))
                    ->where('book_id', $id)
                    ->whereIn('status', ['dipinjam', 'menunggu_persetujuan'])
                    ->whereNull('deleted_at')
                    ->exists();

                if ($isDuplicate) {
                    DB::rollBack();
                    return redirect('/koleksi')->with('error', 'Anda sedang meminjam buku ini. Tidak bisa meminjam judul yang sama.');
                }

                DB::table('peminjaman_buku')->insert([
                    'book_id' => $id,
                    'user_id' => session('id'),
                    'tanggal_pinjam' => now()->format('Y-m-d'),
                    'tanggal_kembali' => null,
                    'status' => 'menunggu_persetujuan',
                    'created_at' => now(),
                ]);

                DB::table('books')->where('id', $id)->decrement('stok', 1);

                $this->logActivity('BORROW BOOK (MEMBER)', null, null, "Borrowed Book ID: $id (" . ($buku->judul ?? 'Unknown') . ")");

                // Send Discord Notification
                $initiator = session('name');
                $bookTitle = DB::table('books')->where('id', $id)->value('judul') ?? 'Unknown Book';
                
                $msg = "**Buku:** {$bookTitle}\n**Peminjam:** {$initiator}\n**Aksi:** Pengajuan Peminjaman";
                $this->sendDiscordNotification("🆕 Pengajuan Peminjaman", $msg, 3447003); // Blue

                DB::commit();
                return back()->with('success', 'Permintaan peminjaman berhasil diajukan. Cek status di menu Riwayat.');
            }

            DB::rollBack(); // Ensure rollback if stock is 0
            return redirect('/koleksi')->with('error', 'Buku tidak tersedia.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect('/koleksi')->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage());
        }
    }

    private function checkOperatingHours() 
    {
        $start = DB::table('settings')->where('key', 'app_start_hour')->value('value') ?? '08:00';
        $end = DB::table('settings')->where('key', 'app_end_hour')->value('value') ?? '16:00';
        
        $now = now()->setTimezone('Asia/Jakarta'); 
        $currentTime = $now->format('H:i');
        
        if ($currentTime < $start || $currentTime > $end) {
            return false;
        }
        return true;
    }

    public function approvePeminjaman($id)
    {
        if (session('id') > 0) {
            if (! self::checkAccess('data_master') && ! self::isSuperAdmin()) {
                 return redirect('/home')->with('error', 'Akses ditolak.');
            }

            // Check Operating Hours
            if (! $this->checkOperatingHours()) {
                $start = DB::table('settings')->where('key', 'app_start_hour')->value('value') ?? '08:00';
                $end = DB::table('settings')->where('key', 'app_end_hour')->value('value') ?? '16:00';
                return back()->with('error', "Layanan peminjaman hanya diproses pada jam operasional ({$start} - {$end}).");
            }
 
            DB::beginTransaction();
            try {
                // Lock the record
                $loan = DB::table('peminjaman_buku')
                    ->where('id', $id)
                    ->whereNull('deleted_at')
                    ->lockForUpdate()
                    ->first();

                if (!$loan) {
                    DB::rollBack();
                    return back()->with('error', 'Data tidak ditemukan atau telah dibatalkan.');
                }

                // Strictly only allow approving 'menunggu_persetujuan'
                if ($loan->status == 'menunggu_persetujuan') {

                    // --- CHECK LIMITS AGAIN (Double Safety) ---
                    $activeLoansCount = DB::table('peminjaman_buku')
                        ->where('user_id', $loan->user_id)
                        ->whereIn('status', ['dipinjam', 'menunggu_persetujuan'])
                        ->whereNull('deleted_at')
                        ->count();

                    if ($activeLoansCount > 3) {
                         DB::rollBack();
                         return back()->with('error', 'User sudah mencapai batas peminjaman (Max 3). Gagal menyetujui.');
                    }

                    // Check Overdue
                    $sevenDaysAgo = now()->subDays(7)->format('Y-m-d');
                    $hasOverdue = DB::selectOne("
                        SELECT EXISTS(
                            SELECT 1 FROM peminjaman_buku 
                            WHERE user_id = ? 
                            AND status = 'dipinjam' 
                            AND deleted_at IS NULL
                            AND tanggal_pinjam < ?
                        ) as is_overdue
                    ", [$loan->user_id, $sevenDaysAgo])->is_overdue;

                    if ($hasOverdue) {
                        DB::rollBack();
                        return back()->with('error', 'User memiliki buku terlambat. Tidak dapat menyetujui.');
                    }

                    // ------------------------------------------------------------

                    DB::table('peminjaman_buku')->where('id', $id)->update([
                        'status' => 'dipinjam',
                        // Optional: Reset tanggal_pinjam to approval date? Or keep request date?
                        // Let's keep existing logic: Reset to NOW.
                        'tanggal_pinjam' => now()->format('Y-m-d'), 
                        'updated_at' => now(),
                    ]);

                    $this->logActivity('APPROVE LOAN', null, null, "Approved Loan ID: $id");

                    // Send Email Notification
                    try {
                        $loanData = DB::table('peminjaman_buku')
                            ->join('users', 'peminjaman_buku.user_id', '=', 'users.id')
                            ->join('books', 'peminjaman_buku.book_id', '=', 'books.id')
                            ->select('peminjaman_buku.status', 'users.email', 'users.name as user_name', 'books.judul')
                            ->where('peminjaman_buku.id', $id)
                            ->first();

                        if ($loanData && $loanData->email) {
                            \Illuminate\Support\Facades\Mail::to($loanData->email)->send(new \App\Mail\PeminjamanStatusMail($loanData));
                        }
                    } catch (\Exception $e) {
                         // Log email error but don't fail transaction
                        \Illuminate\Support\Facades\Log::error("Failed sending email for loan $id: " . $e->getMessage());
                    }

                    DB::commit();
                    
                    // Send Discord Notification
                    $initiator = session('name');
                    $bookTitle = DB::table('books')->where('id', $loan->book_id)->value('judul') ?? 'Unknown Book';
                    $borrowerName = DB::table('users')->where('id', $loan->user_id)->value('name') ?? 'Unknown User';
                    
                    $msg = "**Buku:** {$bookTitle}\n**Peminjam:** {$borrowerName}\n**Aksi:** Disetujui\n**Oleh:** {$initiator}";
                    $this->sendDiscordNotification("👍 Peminjaman Disetujui", $msg, 5763719); // Green
                    return back()->with('success', 'Peminjaman disetujui.');
                } else {
                    DB::rollBack();
                    return back()->with('error', 'Hanya status Menunggu Persetujuan yang dapat disetujui.');
                }
            } catch (\Exception $e) {
                DB::rollBack();
                return back()->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage());
            }

        } else {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }
    }

    public function rejectPeminjaman($id)
    {
        if (session('id') > 0) {
            if (! self::checkAccess('data_master') && ! self::isSuperAdmin()) {
                 return redirect('/home')->with('error', 'Akses ditolak.');
            }

            // Check Operating Hours
            if (! $this->checkOperatingHours()) {
                return back()->with('error', "Layanan peminjaman hanya diproses pada jam operasional.");
            }

            DB::beginTransaction();
            try {
                $loan = DB::table('peminjaman_buku')
                    ->where('id', $id)
                    ->whereNull('deleted_at')
                    ->lockForUpdate()
                    ->first();
                
                if (!$loan) {
                    DB::rollBack();
                    return back()->with('error', 'Data tidak ditemukan atau telah dibatalkan.');
                }

                // Allow rejecting 'menunggu_persetujuan' (standard) or 'dipinjam' (correction)
                if ($loan->status == 'menunggu_persetujuan' || $loan->status == 'dipinjam') {
                    
                    // Increment stock back
                    DB::table('books')->where('id', $loan->book_id)->increment('stok', 1);

                    DB::table('peminjaman_buku')->where('id', $id)->update([
                        'status' => 'ditolak',
                        'updated_at' => now(),
                    ]);

                    $this->logActivity('REJECT LOAN', null, null, "Rejected Loan ID: $id (Stock Restored)");

                    // Send Email Notification
                    try {
                        $loanData = DB::table('peminjaman_buku')
                            ->join('users', 'peminjaman_buku.user_id', '=', 'users.id')
                            ->join('books', 'peminjaman_buku.book_id', '=', 'books.id')
                            ->select('peminjaman_buku.status', 'users.email', 'users.name as user_name', 'books.judul')
                            ->where('peminjaman_buku.id', $id)
                            ->first();

                        if ($loanData && $loanData->email) {
                            \Illuminate\Support\Facades\Mail::to($loanData->email)->send(new \App\Mail\PeminjamanStatusMail($loanData));
                        }
                    } catch (\Exception $e) {
                        \Illuminate\Support\Facades\Log::error("Failed sending email for loan $id: " . $e->getMessage());
                    }

                    DB::commit();

                    // Send Discord Notification
                    $initiator = session('name');
                    $bookTitle = DB::table('books')->where('id', $loan->book_id)->value('judul') ?? 'Unknown Book';
                    $borrowerName = DB::table('users')->where('id', $loan->user_id)->value('name') ?? 'Unknown User';
                    
                    $msg = "**Buku:** {$bookTitle}\n**Peminjam:** {$borrowerName}\n**Aksi:** Ditolak\n**Oleh:** {$initiator}";
                    $this->sendDiscordNotification("🚫 Peminjaman Ditolak", $msg, 15548997); // Red
                    return back()->with('success', 'Peminjaman ditolak dan stok dikembalikan.');
                } else {
                    DB::rollBack();
                    return back()->with('error', 'Hanya status Menunggu Persetujuan atau Dipinjam yang dapat ditolak.');
                }
            } catch (\Exception $e) {
                DB::rollBack();
                return back()->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage());
            }

        } else {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }
    }

    public function kembalikanBukuAnggota($id)
    {
        if (session('id') > 0) {
           DB::beginTransaction();
           try {
                $pinjam = DB::table('peminjaman_buku')
                    ->where('id', $id)
                    ->whereNull('deleted_at')
                    ->lockForUpdate()
                    ->first();

                if (! $pinjam || $pinjam->user_id != session('id')) {
                     DB::rollBack();
                     return redirect('/riwayat')->with('error', 'Akses ditolak atau data tidak ditemukan.');
                }

                if ($pinjam && $pinjam->status == 'dipinjam') {
                    // Calculate Fine using Helper
                    $now = now();
                    $denda = $this->calculateFineAmount($pinjam->tanggal_pinjam, $now);

                    DB::table('peminjaman_buku')->where('id', $id)->update([
                        'tanggal_kembali' => $now,
                        'status' => 'dikembalikan',
                        'denda' => $denda,
                    ]);
                    
                    DB::table('books')->where('id', $pinjam->book_id)->increment('stok', 1);
                    
                    $this->logActivity('RETURN BOOK (MEMBER)', null, null, "Returned Loan ID: $id" . ($denda > 0 ? " (Denda: $denda)" : ""));

                    // Send Discord Notification
                    $initiator = session('name');
                    $bookTitle = DB::table('books')->where('id', $pinjam->book_id)->value('judul') ?? 'Unknown Book';
                    
                    $msg = "**Buku:** {$bookTitle}\n**Peminjam:** {$initiator}\n**Aksi:** Dikembalikan (Mandiri)";
                    $this->sendDiscordNotification("✅ Buku Dikembalikan", $msg, 5763719); // Green

                    DB::commit();

                    $msg = 'Buku berhasil dikembalikan!';
                    if ($denda > 0) {
                         $msg .= ' Anda dikenakan denda Rp ' . number_format($denda, 0, ',', '.') . ' (Hari libur tidak dihitung). Harap hubungi petugas.';
                    }
        
                    return redirect('/riwayat')->with('success', $msg);
                }
        
                DB::rollBack();
                return redirect('/riwayat')->with('error', 'Data peminjaman tidak valid atau status bukan dipinjam.');

           } catch (\Exception $e) {
                DB::rollBack();
                return redirect('/riwayat')->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage());
           }
        } else {
             return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }
    }     

    /**
     * Helper to Calculate Due Date (Shift if falls on Holiday/Sunday)
     */
    private function calculateDueDate($startDate)
    {
        $date = \Carbon\Carbon::parse($startDate)->startOfDay()->addDays(7);
        $holidays = DB::table('holidays')->pluck('date')->toArray();

        // Check if Due Date is Holiday or Sunday, shift forward if so
        // Limit loop to avoid infinite (e.g. if 365 days are holidays)
        $attempts = 0;
        while ($attempts < 30) {
            $isSunday = $date->dayOfWeek === \Carbon\Carbon::SUNDAY;
            $isHoliday = in_array($date->format('Y-m-d'), $holidays);

            if (!$isSunday && !$isHoliday) {
                break;
            }
            $date->addDay();
            $attempts++;
        }
        
        return $date;
    }

    private function calculateFineAmount($tanggalPinjam, $tanggalKembali)
    {
        if (!$tanggalPinjam) return 0;
        
        $tglKembali = $tanggalKembali ? \Carbon\Carbon::parse($tanggalKembali)->startOfDay() : now()->startOfDay();
        
        // Calculate Adjusted Due Date
        $dueDate = $this->calculateDueDate($tanggalPinjam);
        
        // If returned on or before Due Date
        if ($tglKembali->lte($dueDate)) {
            return 0;
        }
        
        // Calculate Late Days (excluding further Sundays/Holidays)
        $holidays = DB::table('holidays')->pluck('date')->toArray();
        $finePerDay = (int) self::getSetting('denda_per_hari', 1000);
        
        $effectiveLateDays = 0;
        $current = $dueDate->copy()->addDay();
        
        while ($current->lte($tglKembali)) {
            $isSunday = $current->dayOfWeek === \Carbon\Carbon::SUNDAY;
            $isHoliday = in_array($current->format('Y-m-d'), $holidays);
            
            if (!$isSunday && !$isHoliday) {
                $effectiveLateDays++;
            }
            
            $current->addDay();
        }
        
        return $effectiveLateDays * $finePerDay;
    }

    public function batalkanPeminjamanAnggota($id)
    {
        if (! session('id')) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        DB::beginTransaction();
        try {
            $pinjam = DB::table('peminjaman_buku')
                ->where('id', $id)
                ->whereNull('deleted_at')
                ->lockForUpdate()
                ->first();

            // Security: Ensure the loan belongs to the logged-in user
            if ($pinjam && $pinjam->user_id != session('id')) {
                 DB::rollBack();
                 return redirect('/riwayat')->with('error', 'Akses ditolak. Bukan peminjaman Anda.');
            }

            // Only allow cancelling 'menunggu_persetujuan'
            if ($pinjam && $pinjam->status == 'menunggu_persetujuan') {
                
                // Refund Stock
                $book = DB::table('books')->where('id', $pinjam->book_id)->lockForUpdate()->first();
                // Safety: Even though we reserved it, confirm book exists (rare case of book deletion)
                if($book) {
                     DB::table('books')->where('id', $pinjam->book_id)->increment('stok', 1);
                }

                // Soft Delete the request (Cancel it)
                DB::table('peminjaman_buku')->where('id', $id)->update([
                    'deleted_at' => now(),
                    'updated_at' => now()
                ]);

                $this->logActivity('CANCEL LOAN (MEMBER)', null, null, "Cancelled Loan ID: $id (Stock Restored)");

                // Send Discord Notification
                $initiator = session('name');
                $bookTitle = DB::table('books')->where('id', $pinjam->book_id)->value('judul') ?? 'Unknown Book';
                
                $msg = "**Buku:** {$bookTitle}\n**Peminjam:** {$initiator}\n**Aksi:** Dibatalkan (oleh Peminjam)";
                $this->sendDiscordNotification("🗑️ Peminjaman Dibatalkan", $msg, 15548997); // Red

                DB::commit();
                return redirect('/riwayat')->with('success', 'Permintaan peminjaman berhasil dibatalkan.');
            }

            DB::rollBack();
            return redirect('/riwayat')->with('error', 'Peminjaman tidak dapat dibatalkan ( mungkin telah disetujui petugas).');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect('/riwayat')->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage());
        }
    }
    
    public function perpanjangBuku($id)
    {
        if (! session('id')) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        DB::beginTransaction();
        try {
            $pinjam = DB::table('peminjaman_buku')
                ->where('id', $id)
                ->whereNull('deleted_at')
                ->lockForUpdate()
                ->first();

            // 1. Validation: Access Control
            if (! $pinjam || $pinjam->user_id != session('id')) {
                 DB::rollBack();
                 return redirect('/riwayat')->with('error', 'Akses ditolak. Bukan peminjaman Anda.');
            }

            // 2. Validation: Status must be 'dipinjam'
            if ($pinjam->status != 'dipinjam') {
                DB::rollBack();
                return redirect('/riwayat')->with('error', 'Hanya buku yang sedang dipinjam yang dapat diperpanjang.');
            }

            // 3. Validation: Overdue check using ADJUSTED due date
            $dueDate = $this->calculateDueDate($pinjam->tanggal_pinjam);

            if (now()->startOfDay()->gt($dueDate)) {
                DB::rollBack();
                return redirect('/riwayat')->with('error', 'Buku sudah terlambat (' . $dueDate->format('d M Y') . '). Harap kembalikan dan bayar denda.');
            }

            // 4. Validation: Max Extension Limit
            if ($pinjam->perpanjangan >= 1) {
                DB::rollBack();
                return redirect('/riwayat')->with('error', 'Batas perpanjangan sudah habis (Max 1x).');
            }

            // ACTION: Renew
            // Reset tanggal_pinjam to NOW to give fresh 7 days (plus holiday shift)
            DB::table('peminjaman_buku')->where('id', $id)->update([
                'tanggal_pinjam' => now()->format('Y-m-d'),
                'perpanjangan' => $pinjam->perpanjangan + 1,
                'updated_at' => now(),
            ]);

            $this->logActivity('EXTEND LOAN', null, null, "Extended Loan ID: $id (Count: " . ($pinjam->perpanjangan + 1) . ")");

            // Send Discord Notification
            $initiator = session('name');
            $bookTitle = DB::table('books')->where('id', $pinjam->book_id)->value('judul') ?? 'Unknown Book';
            
            $msg = "**Buku:** {$bookTitle}\n**Peminjam:** {$initiator}\n**Aksi:** Diperpanjang\n**Count:** " . ($pinjam->perpanjangan + 1);
            $this->sendDiscordNotification("⏳ Peminjaman Diperpanjang", $msg, 16776960); // Gold

            DB::commit();
            return redirect('/riwayat')->with('success', 'Peminjaman berhasil diperpanjang 7 hari dari sekarang.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect('/riwayat')->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage());
        }
    }




    // ========================= LAPORAN GRAFIK =========================
    public function laporanGrafik(Request $request)
    {
        if (! session('id')) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        if (! self::checkAccess('laporan') && ! self::isSuperAdmin()) {
             return redirect('/home')->with('error', 'Akses ditolak.');
        }

        $periode = $request->get('periode', 'bulanan'); // harian, mingguan, bulanan, tahunan
        $year = $request->get('tahun', date('Y'));
        $month = $request->get('bulan', date('m'));
        
        $labels = [];
        $dataGraph = [];
        $title = "Grafik Peminjaman";

        if ($periode == 'harian') {
            $title = "Grafik Peminjaman Harian (Bulan $month Tahun $year)";
            // Get data for specific month
            $data = DB::table('peminjaman_buku')
                ->select(DB::raw('DATE(tanggal_pinjam) as date'), DB::raw('count(*) as total'))
                ->whereYear('tanggal_pinjam', $year)
                ->whereMonth('tanggal_pinjam', $month)
                ->whereNull('deleted_at')
                ->groupBy('date')
                ->orderBy('date', 'asc')
                ->get();

            // Map Data
            $dailyData = [];
            foreach($data as $d) {
                $dailyData[$d->date] = $d->total;
            }

            // Generate all days in month
            $daysInMonth = \Carbon\Carbon::createFromDate($year, $month)->daysInMonth;
            for ($d = 1; $d <= $daysInMonth; $d++) {
                $dateString = sprintf('%04d-%02d-%02d', $year, $month, $d);
                $labels[] = date('d', strtotime($dateString)); // Just day number to save space or 'd M'
                $dataGraph[] = isset($dailyData[$dateString]) ? $dailyData[$dateString] : 0;
            }

        } elseif ($periode == 'mingguan') {
            $title = "Grafik Peminjaman Mingguan (Tahun $year)";
            // Group by Week of Year
            $perWeek = DB::table('peminjaman_buku')
                ->select(DB::raw('WEEK(tanggal_pinjam) as week'), DB::raw('count(*) as total'))
                ->whereYear('tanggal_pinjam', $year)
                ->whereNull('deleted_at')
                ->groupBy('week')
                ->orderBy('week', 'asc')
                ->get();
            
            foreach($perWeek as $d) {
                $labels[] = "Minggu ke-" . $d->week;
                $dataGraph[] = $d->total;
            }

        } elseif ($periode == 'tahunan') {
             $title = "Grafik Peminjaman Tahunan";
              $perYear = DB::table('peminjaman_buku')
                ->select(DB::raw('YEAR(tanggal_pinjam) as year'), DB::raw('count(*) as total'))
                ->whereNull('deleted_at')
                ->groupBy('year')
                ->orderBy('year', 'asc')
                ->get();
            
            foreach($perYear as $d) {
                $labels[] = $d->year;
                $dataGraph[] = $d->total;
            }

        } else { 
            // Default: Bulanan (Monthly for a specific Year)
            $title = "Grafik Peminjaman Bulanan (Tahun $year)";
            $perMonth = DB::table('peminjaman_buku')
                ->select(DB::raw('MONTH(tanggal_pinjam) as month'), DB::raw('count(*) as total'))
                ->whereYear('tanggal_pinjam', $year)
                ->whereNull('deleted_at')
                ->groupBy('month')
                ->orderBy('month', 'asc')
                ->get();
            
            // Map 1-12 to Jan-Dec
            $months = [];
            foreach($perMonth as $d) {
                $months[$d->month] = $d->total;
            }
            
            for($i=1; $i<=12; $i++) {
                $dateObj   = \DateTime::createFromFormat('!m', $i);
                $monthName = $dateObj->format('F'); // English names
                $labels[] = $monthName;
                $dataGraph[] = isset($months[$i]) ? $months[$i] : 0;
            }
        }
        
        $chartType = $request->get('chartType', 'default');

        echo view('header');
        echo view('menu');
        echo view('laporan_grafik', compact('labels', 'dataGraph', 'title', 'periode', 'year', 'month', 'chartType'));
        echo view('footer');
    }

    // ========================= LAPORAN PEMINJAMAN =========================





    public function laporanPeminjaman(Request $request)
    {
        if (! self::checkAccess('laporan') && session('level') != 1) {
            return redirect('/home')->with('error', 'Akses ditolak.');
        }

        if (session('id') > 0) {
            $query = DB::table('peminjaman_buku')
                ->join('books', 'peminjaman_buku.book_id', '=', 'books.id')
                ->leftJoin('kategori', 'books.kategori_id', '=', 'kategori.id')
                ->join('users', 'peminjaman_buku.user_id', '=', 'users.id')
                ->select(
                    'peminjaman_buku.id',
                    'users.name as nama_peminjam',
                    'kategori.nama_kategori as kategori',
                    'books.judul as judul_buku',
                    'peminjaman_buku.tanggal_pinjam',
                    'peminjaman_buku.tanggal_kembali',
                    'peminjaman_buku.status'
                )
                ->whereNull('peminjaman_buku.deleted_at')
                ->orderBy('peminjaman_buku.id', 'desc');

            // filter tanggal jika diisi
            // filter tanggal jika diisi
            if ($request->from) {
                $query->where('peminjaman_buku.tanggal_pinjam', '>=', $request->from);
            }
            if ($request->to) {
                $query->where('peminjaman_buku.tanggal_pinjam', '<=', $request->to);
            }

            // Filter Status
            if ($request->status && in_array(strtolower($request->status), ['dipinjam', 'dikembalikan'])) {
                $query->where('peminjaman_buku.status', $request->status);
            }

            $laporan = $query->get();

            // --- NEW: Automated Reporting Stats ---
            
            // 1. Total Fines (from the filtered result)
            $totalDenda = $laporan->sum('denda');

            // 2. Top 5 Borrowers (Overall, or filtered by date range if needed? Let's do Overall for "All Time" context, or filtered?)
            // The user request implies "who borrowed them most often" (Generic). 
            // Let's make it respect the DATE FILTER if present, but ignore status filter to show valid "borrowing" activity.
            
            $topBorrowersQuery = DB::table('peminjaman_buku')
                ->join('users', 'peminjaman_buku.user_id', '=', 'users.id')
                ->select('users.name', DB::raw('count(*) as total'))
                ->whereNull('peminjaman_buku.deleted_at')
                ->groupBy('users.id', 'users.name')
                ->orderByDesc('total')
                ->limit(5);

            if ($request->from) {
                $topBorrowersQuery->where('peminjaman_buku.tanggal_pinjam', '>=', $request->from);
            }
            if ($request->to) {
                $topBorrowersQuery->where('peminjaman_buku.tanggal_pinjam', '<=', $request->to);
            }
            
            $topBorrowers = $topBorrowersQuery->get();

            echo view('header');
            echo view('menu');
            echo view('laporanpeminjaman', [
                'laporan' => $laporan,
                'from' => $request->from,
                'to' => $request->to,
                'status' => $request->status,
                'totalDenda' => $totalDenda,
                'topBorrowers' => $topBorrowers
            ]);
            echo view('footer');
        } else {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }
    }

    public function printPeminjaman(Request $request)
    {
        if (! session('id') || (! self::checkAccess('laporan') && ! self::isSuperAdmin())) {
            return redirect('/home')->with('error', 'Akses ditolak.');
        }
        
        // Log Activity
        $this->logActivity('EXPORT REPORT', null, null, "Printed Peminjaman Report");

        $query = DB::table('peminjaman_buku')
            ->join('books', 'peminjaman_buku.book_id', '=', 'books.id')
            ->leftJoin('kategori', 'books.kategori_id', '=', 'kategori.id')
            ->join('users', 'peminjaman_buku.user_id', '=', 'users.id')
            ->select(
                'users.name as nama_peminjam',
                'books.judul as judul_buku',
                'peminjaman_buku.tanggal_pinjam',
                'peminjaman_buku.tanggal_kembali',
                'peminjaman_buku.status',
                'kategori.nama_kategori as kategori'
            )
            ->whereNull('peminjaman_buku.deleted_at')
            ->orderBy('peminjaman_buku.id', 'desc');

        if ($request->from) {
            $query->where('peminjaman_buku.tanggal_pinjam', '>=', $request->from);
        }
        if ($request->to) {
            $query->where('peminjaman_buku.tanggal_pinjam', '<=', $request->to);
        }

        // Filter Status
        if ($request->status && in_array(strtolower($request->status), ['dipinjam', 'dikembalikan'])) {
            $query->where('peminjaman_buku.status', $request->status);
        }

        $laporan = $query->get();

        return view('print_peminjaman', [
            'laporan' => $laporan,
            'from' => $request->from,
            'to' => $request->to,
            'status' => $request->status,
        ]);
    }

    public function pdfPeminjaman(Request $request)
    {
        if (! session('id') || (! self::checkAccess('laporan') && ! self::isSuperAdmin())) {
             return redirect('/home')->with('error', 'Akses ditolak.');
        }

        // Log Activity
        $this->logActivity('EXPORT REPORT', null, null, "Downloaded Peminjaman PDF");
        
        $query = DB::table('peminjaman_buku')
            ->join('books', 'peminjaman_buku.book_id', '=', 'books.id')
            ->leftJoin('kategori', 'books.kategori_id', '=', 'kategori.id')
            ->join('users', 'peminjaman_buku.user_id', '=', 'users.id')
            ->select(
                'users.name as nama_peminjam',
                'books.judul as judul_buku',
                'peminjaman_buku.tanggal_pinjam',
                'peminjaman_buku.tanggal_kembali',
                'peminjaman_buku.status',
                'kategori.nama_kategori as kategori'
            )
            ->whereNull('peminjaman_buku.deleted_at')
            ->orderBy('peminjaman_buku.id', 'desc');

        if ($request->from) {
            $query->where('peminjaman_buku.tanggal_pinjam', '>=', $request->from);
        }
        if ($request->to) {
            $query->where('peminjaman_buku.tanggal_pinjam', '<=', $request->to);
        }
        
        // Filter Status
        if ($request->status && in_array(strtolower($request->status), ['dipinjam', 'dikembalikan'])) {
            $query->where('peminjaman_buku.status', $request->status);
        }

        $laporan = $query->get();

        $pdf = Pdf::loadView('print_peminjaman', [
        'laporan' => $laporan,
        'from' => $request->from,
        'to' => $request->to,
        'status' => $request->status,
        'isPdf' => true // Flag to distinguish PDF vs Web Print if needed
    ]);

    return $pdf->download('laporan_peminjaman.pdf');
}
    public function excelPeminjaman(Request $request)
    {
        if (! session('id') || (! self::checkAccess('laporan') && ! self::isSuperAdmin())) {
             return redirect('/home')->with('error', 'Akses ditolak.');
        }
        
        // Log Activity
        $this->logActivity('EXPORT REPORT', null, null, "Downloaded Peminjaman Excel");

        $query = DB::table('peminjaman_buku')
            ->join('books', 'peminjaman_buku.book_id', '=', 'books.id')
            ->join('users', 'peminjaman_buku.user_id', '=', 'users.id')
            ->leftJoin('kategori', 'books.kategori_id', '=', 'kategori.id')
            ->select(
                'users.name as nama_peminjam',
                'books.judul as judul_buku',
                'kategori.nama_kategori as kategori',
                'peminjaman_buku.tanggal_pinjam as tanggal_pinjam',

                'peminjaman_buku.tanggal_kembali as tanggal_kembali',
                'peminjaman_buku.status as status',
                'peminjaman_buku.denda as denda'
            )
            ->whereNull('peminjaman_buku.deleted_at')
            ->orderBy('peminjaman_buku.id', 'desc');

        if ($request->from) {
            $query->where('peminjaman_buku.tanggal_pinjam', '>=', $request->from);
        }
        if ($request->to) {
            $query->where('peminjaman_buku.tanggal_pinjam', '<=', $request->to);
        }
        
        // Filter Status
        if ($request->status && in_array(strtolower($request->status), ['dipinjam', 'dikembalikan'])) {
            $query->where('peminjaman_buku.status', $request->status);
        }
            
        $laporan = $query->get()
            ->map(function ($item) {
                $item->tanggal_pinjam = $item->tanggal_pinjam ? \Carbon\Carbon::parse($item->tanggal_pinjam)->format('Y-m-d') : '';
                $item->tanggal_kembali = (strtolower($item->status) == 'dipinjam') ? '' : ($item->tanggal_kembali ? \Carbon\Carbon::parse($item->tanggal_kembali)->format('Y-m-d') : '');
                return $item;
            });

        // Gather Company Info
        $companyName = (string) self::getSetting('company_name', 'Perpustakaan Daerah');
        $companyAddress = (string) self::getSetting('company_address', 'Jl. Pendidikan No. 123');
        $companyPhone = (string) self::getSetting('company_phone', '(021) 555-0123');

        $from = $request->from;
        $to = $request->to;

        $logo = self::getSetting('logo_path');
        $logoPath = $logo ? public_path('storage/' . $logo) : null;

        return Excel::download(new \App\Exports\PeminjamanExport($laporan, $companyName, $companyAddress, $companyPhone, $from, $to, $logoPath), 'laporan_peminjaman.xlsx');
    }

    // ========================= LAPORAN BUKU MASUK =========================
    public function laporanMasuk()
    {
        if (session('id') > 0) {
            $laporan = DB::table('data_masuk_buku')
                ->join('books', 'data_masuk_buku.book_id', '=', 'books.id')
                ->leftJoin('kategori', 'books.kategori_id', '=', 'kategori.id')
                ->leftJoin('penulis', 'books.penulis_id', '=', 'penulis.id')
                ->select(
                    'data_masuk_buku.id',
                    'books.judul',
                    'penulis.nama_penulis',
                    'kategori.nama_kategori',
                    'data_masuk_buku.tanggal_masuk',
                    'data_masuk_buku.jumlah'
                )
                ->whereNull('data_masuk_buku.deleted_at')
                ->orderBy('data_masuk_buku.id', 'desc')
                ->get();

            echo view('header');
            echo view('menu');
            echo view('laporanmasuk', compact('laporan'));
            echo view('footer');
        } else {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }
    }

    public function printMasuk(Request $request)
    {
        if (! session('id') || (! self::checkAccess('laporan') && ! self::isSuperAdmin())) {
             return redirect('/home')->with('error', 'Akses ditolak.');
        }

        // Log Activity
        $this->logActivity('EXPORT REPORT', null, null, "Printed Masuk Report");

        $query = DB::table('data_masuk_buku')
            ->join('books', 'data_masuk_buku.book_id', '=', 'books.id')
            ->join('penulis', 'books.penulis_id', '=', 'penulis.id')
            ->select('books.judul', 'penulis.nama_penulis', 'data_masuk_buku.tanggal_masuk', 'data_masuk_buku.jumlah')
            ->whereNull('data_masuk_buku.deleted_at')
            ->orderBy('data_masuk_buku.id', 'desc');

        if ($request->from) {
            $query->where('data_masuk_buku.tanggal_masuk', '>=', $request->from);
        }
        if ($request->to) {
            $query->where('data_masuk_buku.tanggal_masuk', '<=', $request->to);
        }

        $laporan = $query->get();

        return view('print_masuk', [
            'laporan' => $laporan,
            'from' => $request->from,
            'to' => $request->to,
        ]);
    }

    public function pdfMasuk(Request $request)
    {
        if (! session('id') || (! self::checkAccess('laporan') && ! self::isSuperAdmin())) {
             return redirect('/home')->with('error', 'Akses ditolak.');
        }
        
        // Log Activity
        $this->logActivity('EXPORT REPORT', null, null, "Downloaded Masuk PDF");

        $query = DB::table('data_masuk_buku')
            ->join('books', 'data_masuk_buku.book_id', '=', 'books.id')
            ->join('penulis', 'books.penulis_id', '=', 'penulis.id')
            ->select('books.judul', 'penulis.nama_penulis', 'data_masuk_buku.tanggal_masuk', 'data_masuk_buku.jumlah')
            ->whereNull('data_masuk_buku.deleted_at')
            ->orderBy('data_masuk_buku.id', 'desc');

        if ($request->from) {
            $query->where('data_masuk_buku.tanggal_masuk', '>=', $request->from);
        }
        if ($request->to) {
            $query->where('data_masuk_buku.tanggal_masuk', '<=', $request->to);
        }

        $laporan = $query->get();

        $pdf = Pdf::loadView('print_masuk', [
            'laporan' => $laporan,
            'from' => $request->from,
            'to' => $request->to,
            'isPdf' => true
        ]);

        return $pdf->download('laporan_buku_masuk.pdf');
    }

    public function excelMasuk(Request $request)
    {
        if (! session('id') || (! self::checkAccess('laporan') && ! self::isSuperAdmin())) {
             return redirect('/home')->with('error', 'Akses ditolak.');
        }
        
        // Log Activity
        $this->logActivity('EXPORT REPORT', null, null, "Downloaded Masuk Excel");

        $query = DB::table('data_masuk_buku')
            ->join('books', 'data_masuk_buku.book_id', '=', 'books.id')
            ->join('penulis', 'books.penulis_id', '=', 'penulis.id')
            ->select(
                'books.judul as judul',
                'penulis.nama_penulis as nama_penulis',
                'data_masuk_buku.tanggal_masuk as tanggal_masuk',
                'data_masuk_buku.jumlah as jumlah'
            )
            ->whereNull('data_masuk_buku.deleted_at')
            ->orderBy('data_masuk_buku.id', 'desc');

        if ($request->from) {
            $query->where('data_masuk_buku.tanggal_masuk', '>=', $request->from);
        }
        if ($request->to) {
            $query->where('data_masuk_buku.tanggal_masuk', '<=', $request->to);
        }
            
        $laporan = $query->get()
            ->map(function ($item) {
                // Formatting date for Tidy display
                $item->tanggal_masuk = $item->tanggal_masuk ? \Carbon\Carbon::parse($item->tanggal_masuk)->format('Y-m-d') : '';
                return $item;
            });

        // Gather Company Info
        $companyName = (string) self::getSetting('company_name', 'Perpustakaan Daerah');
        $companyAddress = (string) self::getSetting('company_address', 'Jl. Pendidikan No. 123');
        $companyPhone = (string) self::getSetting('company_phone', '(021) 555-0123');

        $from = $request->from;
        $to = $request->to;

        $logo = self::getSetting('logo_path');
        $logoPath = $logo ? public_path('storage/' . $logo) : null;

        return Excel::download(new \App\Exports\MasukExport($laporan, $companyName, $companyAddress, $companyPhone, $from, $to, $logoPath), 'laporan_buku_masuk.xlsx');
    }

    // ================= PROFILE =================

    public function myProfile()
    {
        $id = session('id');
        if (! $id) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // 1. Get User Data
        $user = DB::table('users')
            ->where('users.id', $id)
            ->leftJoin('levels', 'users.level_id', '=', 'levels.id')
            ->leftJoin('penjagas', 'users.id', '=', 'penjagas.user_id')
            ->leftJoin('peminjams', 'users.id', '=', 'peminjams.user_id')
            ->select(
                'users.*', 
                'levels.nama_level',
                'penjagas.no_hp',
                'peminjams.jenis_kelamin'
            )
            ->first();

        // 2. Statistics
        $totalBorrowed = DB::table('peminjaman_buku')
            ->where('user_id', $id)
            ->where('status', 'dipinjam') // or 'dikembalikan'? Usually "Total History" implies everything. 
            // Let's make it "Current" and "Total History"
            ->count(); 
        
        // Total bookings/active loans (including pending)
        $activeLoansCount = DB::table('peminjaman_buku')
            ->where('user_id', $id)
            ->whereIn('status', ['dipinjam', 'menunggu_persetujuan'])
            ->whereNull('deleted_at')
            ->count();

        // Total Finished Loans
        $historyCount = DB::table('peminjaman_buku')
            ->where('user_id', $id)
            ->where('status', 'dikembalikan')
            ->whereNull('deleted_at')
            ->count();

        // 3. Active Loans Data (List)
        $activeLoans = DB::table('peminjaman_buku')
            ->join('books', 'peminjaman_buku.book_id', '=', 'books.id')
            ->select(
                'peminjaman_buku.*',
                'books.judul',
                'books.foto as gambar'
            )
            ->where('peminjaman_buku.user_id', $id)
            ->whereIn('peminjaman_buku.status', ['dipinjam', 'menunggu_persetujuan'])
            ->whereNull('peminjaman_buku.deleted_at')
            ->orderBy('peminjaman_buku.tanggal_pinjam', 'desc')
            ->get();

        // 4. Determine Account Status (Restricted if overdue)
        $isRestricted = false;
        $overdueItems = 0;
        
        // Check for any overdue books (status 'dipinjam' AND due date < now)
        // Re-using logic consistent with simpanPeminjaman block
        $overdueCheck = DB::table('peminjaman_buku')
            ->where('user_id', $id)
            ->where('status', 'dipinjam')
            ->whereNull('deleted_at')
            ->where('tanggal_kembali', '<', now()) // Assuming strict check
            // Note: In some systems 'tanggal_kembali' is the DUE DATE when status is 'dipinjam'. 
            // Let's verify schema. Usually 'tanggal_kembali' is NULL or Set.
            // Wait, looking at previous code: 
            // In 'updatePeminjaman': if ($newStatus == 'dipinjam') $tanggal_kembali = null;
            // AND the overdue check in 'simpanPeminjaman':
            // $hasOverdue = DB::select("SELECT * FROM peminjaman_buku WHERE user_id = ? AND status = 'dipinjam' AND DATEDIFF(NOW(), tanggal_pinjam) > 7", [$request->user_id]);
            // So the logic is DATE(now) - DATE(tanggal_pinjam) > 7 days.
            ->get();

        // We need to calculate overdue manually based on tanggal_pinjam + 7 days
        foreach ($activeLoans as $loan) {
            if ($loan->status == 'dipinjam') {
                $tglPinjam = \Carbon\Carbon::parse($loan->tanggal_pinjam);
                $dueDate = $tglPinjam->copy()->addDays(7);
                
                // Add calculation property to object for View
                $loan->dueDate = $dueDate;
                $loan->daysLate = 0;

                if (now()->gt($dueDate)) {
                    $isRestricted = true;
                    $overdueItems++;
                    $loan->isOverdue = true;
                    $loan->daysLate = now()->diffInDays($dueDate);
                } else {
                    $loan->isOverdue = false;
                }
            } else {
                // Pending
                $loan->dueDate = null;
                $loan->isOverdue = false;
            }
        }

        // 5. Recent History (Limit 5)
        $recentHistory = DB::table('peminjaman_buku')
            ->join('books', 'peminjaman_buku.book_id', '=', 'books.id')
            ->select(
                'peminjaman_buku.*',
                'books.judul'
            )
            ->where('peminjaman_buku.user_id', $id)
            ->whereIn('peminjaman_buku.status', ['dikembalikan', 'ditolak'])
            ->whereNull('peminjaman_buku.deleted_at')
            ->orderBy('peminjaman_buku.updated_at', 'desc') // Use updated_at for return time usually
            ->limit(5)
            ->get();

        echo view('header');
        echo view('menu');
        echo view('profile', compact('user', 'activeLoans', 'historyCount', 'activeLoansCount', 'isRestricted', 'recentHistory', 'overdueItems'));
        echo view('footer');
    }

    public function updateProfile(Request $request)
    {
        $id = session('id');
        if (! $id) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // 1. Update Basic Info
        $userData = [
            'name' => $request->name,
            'updated_by' => $id,
            'updated_at' => now(),
        ];

        if ($request->filled('password')) {
            $userData['password'] = Hash::make($request->password);
        }

        DB::table('users')->where('id', $id)->update($userData);
        
        // Sync session name
        session(['name' => $request->name]);

        // 2. Update Role Specific Info
        $level = strtolower(session('level_name')); // We need to be sure this session key exists or fetch it
        
        // Fetch level name if session might be unreliable or empty
        if (! $level) {
            $levelId = DB::table('users')->where('id', $id)->value('level_id');
            $level = strtolower(DB::table('levels')->where('id', $levelId)->value('nama_level'));
        }

        if ($level == 'penjaga' || $level == 'admin' || $level == 'super admin') {
            // Check if exists, if not create (robustness)
            $exists = DB::table('penjagas')->where('user_id', $id)->exists();
            if ($exists) {
                DB::table('penjagas')->where('user_id', $id)->update(['no_hp' => $request->no_hp]);
            } else {
                DB::table('penjagas')->insert([
                    'user_id' => $id,
                    'jabatan_id' => 1, // Default
                    'no_hp' => $request->no_hp,
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            }
        } elseif ($level == 'peminjam' || $level == 'tamu') {
             $exists = DB::table('peminjams')->where('user_id', $id)->exists();
             if ($exists) {
                 DB::table('peminjams')->where('user_id', $id)->update(['jenis_kelamin' => $request->jenis_kelamin]);
             } else {
                 DB::table('peminjams')->insert([
                     'user_id' => $id,
                     'jenis_kelamin' => $request->jenis_kelamin,
                     'created_at' => now(),
                     'updated_at' => now()
                 ]);
             }
        }

        // Log Activity
        $this->logActivity('UPDATE PROFILE', null, null, "Updated own profile");

        return redirect('/profile')->with('success', 'Profil berhasil diperbarui!');
    }
    public function activityLogs()
    {
        if (session('id') && self::isSuperAdmin()) {
            $logs = DB::table('activity_logs')
                ->orderBy('created_at', 'desc')
                ->paginate(20);

            echo view('header');
            echo view('menu');
            echo view('activity_logs', compact('logs'));
            echo view('footer');
        } else {
            return redirect('/home')->with('error', 'Akses ditolak.');
        }
    }
    // ================= HOLIDAY MANAGEMENT =================
    public function holidays()
    {
        if (! self::checkAccess('data_master') && ! self::isSuperAdmin()) {
             return redirect('/home')->with('error', 'Akses ditolak.');
        }
        
        $holidays = DB::table('holidays')->orderBy('date', 'desc')->get();
        
        echo view('header');
        echo view('menu');
        echo view('holidays', compact('holidays'));
        echo view('footer');
    }

    public function storeHoliday(Request $request)
    {
        if (! self::checkAccess('data_master') && ! self::isSuperAdmin()) {
             return redirect('/home')->with('error', 'Akses ditolak.');
        }

        $request->validate([
            'date' => 'required|date|unique:holidays,date',
            'description' => 'required|string|max:255',
        ]);

        DB::table('holidays')->insert([
            'date' => $request->date,
            'description' => $request->description,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Hari libur berhasil ditambahkan.');
    }

    public function deleteHoliday($id)
    {
        if (! self::checkAccess('data_master') && ! self::isSuperAdmin()) {
             return redirect('/home')->with('error', 'Akses ditolak.');
        }

        DB::table('holidays')->where('id', $id)->delete();
        return back()->with('success', 'Hari libur berhasil dihapus.');
    }

    // ================= TRASH BIN =================
    // ================= TRASH BIN =================
    public function trash()
    {
        if (! self::checkAccess('data_master') && ! self::isSuperAdmin()) {
             return redirect('/home')->with('error', 'Akses ditolak.');
        }

        // 1. Deleted Users
        $deletedUsers = DB::table('users')
            ->leftJoin('levels', 'users.level_id', '=', 'levels.id')
            ->select('users.*', 'levels.nama_level')
            ->whereNotNull('users.deleted_at')
            ->get();

        // 2. Deleted Books
        $deletedBooks = DB::table('books')
            ->join('penulis', 'books.penulis_id', '=', 'penulis.id')
            ->join('penerbit', 'books.penerbit_id', '=', 'penerbit.id')
            ->leftJoin('kategori', 'books.kategori_id', '=', 'kategori.id')
            ->select('books.*', 'penulis.nama_penulis', 'penerbit.nama_penerbit', 'kategori.nama_kategori')
            ->whereNotNull('books.deleted_at')
            ->get();

        // 3. Deleted Kategori
        $deletedKategori = DB::table('kategori')
            ->whereNotNull('deleted_at')
            ->get();

        // 4. Deleted Data Masuk
        $deletedDataMasuk = DB::table('data_masuk_buku')
            ->join('books', 'data_masuk_buku.book_id', '=', 'books.id')
            ->select('data_masuk_buku.*', 'books.judul as judul_buku')
            ->whereNotNull('data_masuk_buku.deleted_at')
            ->get();

        // 5. Deleted Peminjaman
        $deletedPeminjaman = DB::table('peminjaman_buku')
            ->join('books', 'peminjaman_buku.book_id', '=', 'books.id')
            ->join('users', 'peminjaman_buku.user_id', '=', 'users.id')
            ->select('peminjaman_buku.*', 'books.judul as judul_buku', 'users.name as nama_peminjam')
            ->whereNotNull('peminjaman_buku.deleted_at')
            ->get();

        echo view('header');
        echo view('menu');
        echo view('trash', compact('deletedUsers', 'deletedBooks', 'deletedKategori', 'deletedDataMasuk', 'deletedPeminjaman'));
        echo view('footer');
    }

    public function restore($table, $id)
    {
        if (! self::checkAccess('data_master') && ! self::isSuperAdmin()) {
             return redirect('/home')->with('error', 'Akses ditolak.');
        }

        $validTables = ['users', 'books', 'kategori', 'data_masuk_buku', 'peminjaman_buku'];
        if (!in_array($table, $validTables)) {
            return back()->with('error', 'Tabel tidak valid.');
        }

        // Custom Logic for specific tables
        if ($table == 'data_masuk_buku') {
            // Restore Stock (Add back because it was an Incoming supply)
             $entry = DB::table('data_masuk_buku')->where('id', $id)->first();
             if ($entry) {
                 DB::table('books')->where('id', $entry->book_id)->increment('stok', $entry->jumlah);
             }
        }
        
        // Logic for Peminjaman
        if ($table == 'peminjaman_buku') {
            $loan = DB::table('peminjaman_buku')->where('id', $id)->first();
            
            // If restoring a loan that is still considered "Active" (Dipinjam/Pending)
            // We must ensure the book stock is decremented again (because deleting it incremented it)
            if ($loan && ($loan->status == 'dipinjam' || $loan->status == 'menunggu_persetujuan')) {
                 $book = DB::table('books')->where('id', $loan->book_id)->first();
                 
                 // Check if book exists and has stock
                 if ($book) {
                     if ($book->stok > 0) {
                        DB::table('books')->where('id', $loan->book_id)->decrement('stok', 1);
                     } else {
                        // Edge Case: Stock is 0. 
                        // Technically we can't restore a "Borrowed" status if we don't have the book.
                        // But maybe the "Deleted" loan *was* the one counting against it?
                        // No, when we deleted, we incremented. So stock should be >= 1.
                        // If stock is 0, someone else borrowed it in the meantime.
                        return back()->with('error', 'Gagal restore! Stok buku habis (mungkin sudah dipinjam user lain).'); 
                     }
                 } else {
                     return back()->with('error', 'Buku terkait tidak ditemukan.');
                 }
            }
        }

        DB::table($table)->where('id', $id)->update(['deleted_at' => null]);
        
        $this->logActivity('RESTORE', null, null, "Restored data ID $id from table $table");

        $this->sendDiscordNotification('Data Restored', "Data ID $id from table '$table' has been restored by " . session('name'), 65280); // Green

        return redirect('/trash')->with('success', 'Data berhasil dipulihkan.');
    }

    public function forceDelete($table, $id)
    {
        if (! self::checkAccess('data_master') && ! self::isSuperAdmin()) {
             return redirect('/home')->with('error', 'Akses ditolak.');
        }

        $validTables = ['users', 'books', 'kategori', 'data_masuk_buku', 'peminjaman_buku'];
        if (!in_array($table, $validTables)) {
            return back()->with('error', 'Tabel tidak valid.');
        }

        DB::table($table)->where('id', $id)->delete();

        $this->logActivity('FORCE DELETE', null, null, "Permanently deleted data ID $id from table $table");

        $this->sendDiscordNotification('Data Permanently Deleted', "Data ID $id from table '$table' has been PERMANENTLY deleted by " . session('name'), 16711680); // Red

        return redirect('/trash')->with('success', 'Data berhasil dihapus selamanya.');
    }
    // ------------------- DISCORD NOTIFICATION HELPER -------------------
    private function sendDiscordNotification($title, $message, $color = 3447003) 
    {
        $webhookUrl = config('services.discord.webhook_url');
        
        if (!$webhookUrl) {
            return;
        }

        try {
            Http::post($webhookUrl, [
                'embeds' => [
                    [
                        'title' => $title,
                        'description' => $message,
                        'color' => $color, // Decimal color
                        'timestamp' => now()->toIso8601String(),
                        'footer' => [
                            'text' => 'Perpustakaan System Notification'
                        ]
                    ]
                ]
            ]);
        } catch (\Exception $e) {
            // Log error but don't stop execution
            \Illuminate\Support\Facades\Log::error('Discord Notification Failed: ' . $e->getMessage());
        }
    }
}

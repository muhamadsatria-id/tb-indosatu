<?php

namespace App\Providers;

use App\Models\User;
use App\Support\Runtime;
use Database\Seeders\UserSeeder;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;
use Native\Desktop\Contracts\ProvidesPhpIni;
use Native\Desktop\Facades\Window;
use Throwable;

class NativeAppServiceProvider implements ProvidesPhpIni
{
    /**
     * Dijalankan setiap aplikasi NativePHP dibuka.
     */
    public function boot(): void
    {
        if (Runtime::isWeb()) {
            Log::debug('Boot NativePHP dilewati karena aplikasi berjalan dalam mode web.');

            return;
        }

        $this->migrateDatabase();
        $this->seedInitialDatabase();
        try {
            Artisan::call('backup:email');
        } catch (Throwable $exception) {
            Log::warning('Pemeriksaan backup otomatis NativePHP gagal.', [
                'message' => $exception->getMessage(),
            ]);
        }

        Window::open()
            ->title(config('app.name', 'Aplikasi POS'))
            ->width(1280)
            ->height(800)
            ->minWidth(1024)
            ->minHeight(650);
    }

    /**
     * Pastikan skema database desktop selalu mutakhir setiap aplikasi dibuka.
     * NativePHP hanya menjalankan migrasi saat file database baru dibuat,
     * sehingga database lama bisa kehilangan tabel baru (mis. riwayat cetak).
     */
    private function migrateDatabase(): void
    {
        try {
            // native:migrate memaksa koneksi nativephp, termasuk saat file
            // database sudah ada tetapi skemanya masih lama.
            Artisan::call('native:migrate', ['--force' => true]);

            $output = trim(Artisan::output());
            if ($output !== '') {
                Log::debug('Migrasi database NativePHP selesai.', ['output' => $output]);
            }
        } catch (Throwable $exception) {
            Log::error('Migrasi database NativePHP gagal.', [
                'message' => $exception->getMessage(),
            ]);

            throw $exception;
        }
    }

    /**
     * Membuat akun admin hanya jika belum tersedia.
     */
    private function seedInitialDatabase(): void
    {
        try {
            $adminExists = User::query()
                ->where('username', 'admin')
                ->exists();

            if ($adminExists) {
                return;
            }

            Artisan::call('db:seed', [
                '--class' => UserSeeder::class,
                '--force' => true,
            ]);

            Log::info('Database awal berhasil di-seed.', [
                'output' => Artisan::output(),
            ]);
        } catch (Throwable $exception) {
            Log::error('Database awal gagal di-seed.', [
                'message' => $exception->getMessage(),
            ]);

            throw $exception;
        }
    }

    /**
     * Konfigurasi PHP bawaan NativePHP.
     */
    public function phpIni(): array
    {
        return [
            'memory_limit' => '512M',
            'max_execution_time' => '300',
            // Bawaan PHP NativePHP hanya 2M; file cadangan SQLite bisa jauh lebih besar.
            'upload_max_filesize' => '64M',
            'post_max_size' => '72M',
        ];
    }
}

<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Faker\Factory as Faker;

class GenerateFakeUsers extends Command
{
    /**
     * The name and signature of the console command.
     *
     * Options:
     *  --count    how many users to create (default: 1000000)
     *  --batch    how many rows per DB insert (default: 5000)
     *  --password password for all generated users (default: "secret")
     *  --admin    optional flag to create a single admin user first
     */
    protected $signature = 'generate:fake-users
                            {--count=1000000}
                            {--batch=5000}
                            {--password=secret}
                            {--admin}';

    protected $description = 'Generate many fake users using chunked bulk inserts (memory-friendly)';

    public function handle()
    {
        $total = (int) $this->option('count');
        $batchSize = (int) $this->option('batch');
        $plainPassword = $this->option('password');
        $createAdmin = $this->option('admin');

        if ($total <= 0) {
            $this->error('Count must be > 0');
            return 1;
        }
        if ($batchSize <= 0) {
            $this->error('Batch size must be > 0');
            return 1;
        }

        $this->info("Preparing to insert {$total} users in batches of {$batchSize}...");

        // Speed / memory: disable query log and any other memory retaining features
        if (method_exists(DB::getPdo(), 'setAttribute')) {
            // nothing special here, just an indicator; primary thing is disabling query log:
        }
        DB::disableQueryLog();

        // Pre-hash password once to save CPU
        $passwordHash = Hash::make($plainPassword);

        // Optional: create single admin user first
        if ($createAdmin) {
            DB::table('users')->insert([
                'name' => 'Admin User',
                'email' => 'admin@example.com',
                'email_verified_at' => now(),
                'password' => $passwordHash,
                'role' => 'admin',
                'remember_token' => Str::random(10),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $this->info("Admin created: admin@example.com / {$plainPassword}");
        }

        $faker = Faker::create();

        $batches = (int) ceil($total / $batchSize);
        $inserted = 0;

        // Progress bar counts records (not batches) so user sees accurate progress
        $bar = $this->output->createProgressBar($total);
        $bar->start();

        for ($b = 0; $b < $batches; $b++) {
            $currentBatchSize = min($batchSize, $total - ($b * $batchSize));
            $rows = [];

            // compute a stable base number so emails are unique (and deterministic)
            $base = $b * $batchSize;

            for ($i = 0; $i < $currentBatchSize; $i++) {
                $index = $base + $i + 1; // start at 1
                $rows[] = [
                    'name' => $faker->name(),
                    // deterministic unique email to avoid collisions with DB unique index
                    'email' => "user{$index}@example.test",
                    'email_verified_at' => now(),
                    'password' => $passwordHash,
                    'role' => 'customer',
                    'remember_token' => Str::random(10),
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }

            // Insert this batch (single query)
            try {
                DB::table('users')->insert($rows);
            } catch (\Exception $e) {
                $this->newLine();
                $this->error("Failed inserting batch #{$b}: " . $e->getMessage());
                return 1;
            }

            $inserted += $currentBatchSize;
            $bar->advance($currentBatchSize);
            // free memory
            unset($rows);
        }

        $bar->finish();
        $this->newLine(2);
        $this->info("Done. Inserted {$inserted} users (role = customer).");
        $this->info("Default password for all users: {$plainPassword}");

        return 0;
    }
}
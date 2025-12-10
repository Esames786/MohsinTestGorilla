<?php

namespace App\Console\Commands;

use Database\Seeders\LargeTranslationSeeder;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class TranslationsSeedLarge extends Command
{
    protected $signature = 'translations:seed-large {--fresh}';

    protected $description = 'Seed a large dataset of translations for performance testing';

    public function handle(): int
    {
        if ($this->option('fresh')) {
            if (! $this->confirm('This will truncate translation tables. Do you wish to continue?')) {
                $this->info('Operation cancelled.');

                return self::SUCCESS;
            }

            Schema::disableForeignKeyConstraints();

            DB::table('translation_key_tag')->truncate();
            DB::table('translation_values')->truncate();
            DB::table('translation_keys')->truncate();
            DB::table('tags')->truncate();

            Schema::enableForeignKeyConstraints();

            $this->info('Translation tables truncated.');
        }

        $this->call('db:seed', [
            '--class' => LargeTranslationSeeder::class,
        ]);

        $this->info('Large translations dataset seeded.');

        return self::SUCCESS;
    }
}

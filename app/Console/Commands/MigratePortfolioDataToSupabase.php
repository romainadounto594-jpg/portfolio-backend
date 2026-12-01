<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class MigratePortfolioDataToSupabase extends Command
{
    private const DATA_TABLES = [
        'users',
        'categories',
        'projects',
        'testimonials',
        'contact_messages',
        'profile_settings',
        'site_settings',
        'skills',
    ];

    protected $signature = 'portfolio:migrate-data-to-supabase';

    protected $description = 'Copier les données du portfolio local vers PostgreSQL Supabase';

    public function handle(): int
    {
        $source = DB::connection();

        if ($source->getDriverName() !== 'mysql') {
            $this->error('Migration refusée : la base source doit être MySQL.');

            return self::FAILURE;
        }

        if ($source->getDatabaseName() !== 'video_portfolio') {
            $this->error('Migration refusée : seule la base video_portfolio peut être copiée.');

            return self::FAILURE;
        }

        if (!extension_loaded('pdo_pgsql')) {
            $this->error('Le pilote PHP pdo_pgsql est requis pour se connecter à PostgreSQL.');

            return self::FAILURE;
        }

        $sourceSchema = $source->getSchemaBuilder();

        foreach (self::DATA_TABLES as $table) {
            if (!$sourceSchema->hasTable($table)) {
                $this->error("Table source manquante : {$table}.");

                return self::FAILURE;
            }
        }

        $databaseUrl = $this->secret('URL PostgreSQL Supabase (entrée masquée)');

        if (!$databaseUrl) {
            $this->error('Une URL PostgreSQL Supabase est nécessaire.');

            return self::FAILURE;
        }

        $targetConfig = config('database.connections.pgsql');
        $targetConfig['url'] = $databaseUrl;
        config(['database.connections.portfolio_migration' => $targetConfig]);

        DB::purge('portfolio_migration');
        $target = DB::connection('portfolio_migration');

        if ($target->getDriverName() !== 'pgsql') {
            $this->error('La base cible doit être PostgreSQL.');

            return self::FAILURE;
        }

        $targetSchema = $target->getSchemaBuilder();

        foreach (self::DATA_TABLES as $table) {
            if (!$targetSchema->hasTable($table)) {
                $this->error("Table cible manquante : {$table}. Déploie d’abord les migrations Render.");

                return self::FAILURE;
            }

            if ($target->table($table)->exists()) {
                $this->error("La table cible {$table} n’est pas vide. Aucune donnée n’a été copiée.");

                return self::FAILURE;
            }
        }

        $target->transaction(function () use ($source, $target, $targetSchema): void {
            foreach (self::DATA_TABLES as $table) {
                $booleanColumns = [];

                foreach ($targetSchema->getColumns($table) as $column) {
                    if (in_array(strtolower($column['type_name'] ?? ''), ['bool', 'boolean'], true)) {
                        $booleanColumns[] = $column['name'];
                    }
                }

                $source->table($table)->orderBy('id')->chunkById(100, function ($records) use ($target, $table, $booleanColumns): void {
                    $rows = [];

                    foreach ($records as $record) {
                        $row = (array) $record;

                        foreach ($booleanColumns as $column) {
                            if (array_key_exists($column, $row) && $row[$column] !== null) {
                                $row[$column] = (bool) $row[$column];
                            }
                        }

                        $rows[] = $row;
                    }

                    if ($rows !== []) {
                        $target->table($table)->insert($rows);
                    }
                });

                $sequence = $target->selectOne(
                    "SELECT pg_get_serial_sequence(?, 'id') AS sequence",
                    ["public.{$table}"],
                );

                if ($sequence && $sequence->sequence) {
                    $wrappedTable = $target->getQueryGrammar()->wrap($table);
                    $target->statement(
                        "SELECT setval(?, COALESCE(MAX(id), 1), COUNT(*) > 0) FROM {$wrappedTable}",
                        [$sequence->sequence],
                    );
                }
            }
        });

        foreach (self::DATA_TABLES as $table) {
            $this->line("{$table} : ".$target->table($table)->count().' ligne(s)');
        }

        $this->info('Copie terminée. Les jetons d’accès et les données de cache/session ne sont pas transférés.');

        return self::SUCCESS;
    }
}

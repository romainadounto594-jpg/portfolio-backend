<?php

namespace Tests\Feature;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class MigratePortfolioDataCommandTest extends TestCase
{
    public function test_it_refuses_to_copy_from_a_non_mysql_source(): void
    {
        $exitCode = Artisan::call('portfolio:migrate-data-to-supabase');

        $this->assertSame(Command::FAILURE, $exitCode);
        $this->assertStringContainsString('la base source doit être MySQL', Artisan::output());
    }
}

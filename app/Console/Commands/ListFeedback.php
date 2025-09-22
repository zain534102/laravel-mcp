<?php

namespace App\Console\Commands;

use App\Models\Feedback;
use Illuminate\Console\Command;

use function Laravel\Prompts\table;

class ListFeedback extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:list-feedback';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'List all the feedback added via the MCP server';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        table(
            headers: ['ID', 'Content', 'Created At'],
            rows: Feedback::all(['id', 'content', 'created_at'])->toArray()
        );
    }
}
